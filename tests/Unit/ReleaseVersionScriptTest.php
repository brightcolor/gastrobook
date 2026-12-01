<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * bin/release-version vergibt beim Merge die Version: Commit und Tag kommen
 * gemeinsam auf den Server oder gar nicht, und ein erneuter Lauf holt nach,
 * was fehlt. Jeder Test arbeitet mit einem eigenen Wegwerf-Repository samt
 * „Server“ (bare), der Pushes über einen Hook ablehnen kann.
 */
final class ReleaseVersionScriptTest extends TestCase
{
    private string $root;

    private string $server;

    private string $work;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = str_replace('\\', '/', sys_get_temp_dir()).'/release-'.bin2hex(random_bytes(6));
        $this->server = $this->root.'/server.git';
        $this->work = $this->root.'/work';
        mkdir($this->work.'/bin', 0o777, true);
        mkdir($this->work.'/config', 0o777, true);

        $this->git($this->root, 'init', '-q', '--bare', '--initial-branch=main', $this->server);
        $this->git($this->work, 'init', '-q', '--initial-branch=main');
        foreach (['user.name' => 'Test', 'user.email' => 'test@example.test', 'commit.gpgsign' => 'false', 'tag.gpgsign' => 'false', 'core.autocrlf' => 'false', 'core.hooksPath' => '.git/hooks'] as $key => $value) {
            $this->git($this->work, 'config', $key, $value);
        }
        $this->git($this->server, 'config', 'core.hooksPath', 'hooks');

        foreach (['next-version', 'release-version'] as $script) {
            $source = __DIR__.'/../../bin/'.$script;
            if (is_file($source)) {
                copy($source, $this->work.'/bin/'.$script);
                chmod($this->work.'/bin/'.$script, 0o755);
            }
        }
        $this->write('config/version.php', "<?php\n\nreturn [\n    'number' => '1.4.0',\n];\n");
        $this->write('CHANGELOG.md', "# Changelog\n\n## [1.4.0]\n");
        $this->write('README.md', "Der Platzhalter @@VERSION@@ bleibt in dieser Zeile.\n");
        $this->commit('Anfang');
        $this->git($this->work, 'tag', '-a', 'v1.4.0', '-m', 'Version 1.4.0');
        $this->git($this->work, 'remote', 'add', 'origin', $this->server);
        $this->git($this->work, 'push', '-q', 'origin', 'main', 'v1.4.0');
    }

    protected function tearDown(): void
    {
        $this->remove($this->root);

        parent::tearDown();
    }

    public function test_commit_and_tag_arrive_together(): void
    {
        $this->mergedPullRequest(7);

        [$code, $log, $outputs] = $this->release(7, 'minor');

        $this->assertSame(0, $code, $log);
        $this->assertSame(['new' => '1.5.0', 'dispatch' => 'true'], $outputs);
        $this->assertSame('Version 1.5.0 (Pull Request #7)', $this->serverSubject('main'));
        $this->assertSame($this->serverCommit('main'), $this->serverCommit('v1.5.0'));
        $this->assertStringContainsString("'number' => '1.5.0'", $this->git($this->server, 'show', 'main:config/version.php'));
        $this->assertStringContainsString('## [1.5.0]', $this->git($this->server, 'show', 'main:CHANGELOG.md'));
        $this->assertStringContainsString('Platzhalter @@VERSION@@', $this->git($this->server, 'show', 'main:README.md'));
    }

    public function test_a_rejected_tag_leaves_main_untouched(): void
    {
        $this->mergedPullRequest(7);
        $before = $this->serverCommit('main');
        $this->rejectTags(times: 99);

        [$code, $log, $outputs] = $this->release(7, 'minor', ['RELEASE_PUSH_ATTEMPTS' => '2']);

        $this->assertSame(1, $code, $log);
        $this->assertSame([], $outputs);
        $this->assertSame($before, $this->serverCommit('main'));
        $this->assertSame('', $this->git($this->server, 'tag', '--list', 'v1.5.0'));
        $this->assertStringContainsString('2-mal', $log);
        $this->assertStringContainsString('nichts geändert', $log);
        $this->assertStringContainsString('neu starten', $log);
    }

    public function test_a_single_rejection_is_covered_by_the_next_attempt(): void
    {
        $this->mergedPullRequest(7);
        $this->rejectTags(times: 1);

        [$code, $log] = $this->release(7, 'patch');

        $this->assertSame(0, $code, $log);
        $this->assertSame($this->serverCommit('main'), $this->serverCommit('v1.4.1'));
        $this->assertSame(1, substr_count($this->git($this->server, 'log', '--format=%s', 'main'), 'Version 1.4.1'));
    }

    public function test_the_number_of_attempts_is_a_setting(): void
    {
        $this->mergedPullRequest(7);
        $this->rejectTags(times: 1);

        [$code, $log] = $this->release(7, 'patch', ['RELEASE_PUSH_ATTEMPTS' => '1']);

        $this->assertSame(1, $code, $log);
        $this->assertStringContainsString('1-mal', $log);
    }

    public function test_an_unusable_setting_is_refused_with_the_next_step(): void
    {
        $this->mergedPullRequest(7);

        [$code, $log] = $this->release(7, 'patch', ['RELEASE_PUSH_ATTEMPTS' => '0']);

        $this->assertSame(1, $code);
        $this->assertStringContainsString('RELEASE_PUSH_ATTEMPTS', $log);
        $this->assertStringContainsString('1 bis 10', $log);
    }

    /** Der Fall vom 01.12.2026: Der Versions-Commit liegt auf main, das Tag fehlt. */
    public function test_a_rerun_adds_the_missing_tag_to_the_existing_version_commit(): void
    {
        $this->mergedPullRequest(7);
        $halfDone = $this->versionCommitWithoutTag('1.5.0', 7);

        [$code, $log, $outputs] = $this->release(7, 'minor');

        $this->assertSame(0, $code, $log);
        $this->assertSame(['new' => '1.5.0', 'dispatch' => 'true'], $outputs);
        $this->assertSame($halfDone, $this->serverCommit('main'), 'Es entsteht kein weiterer Commit.');
        $this->assertSame($halfDone, $this->serverCommit('v1.5.0'));
    }

    public function test_the_next_merge_repairs_a_missing_tag_and_takes_the_following_number(): void
    {
        $this->mergedPullRequest(7);
        $halfDone = $this->versionCommitWithoutTag('1.5.0', 7);
        $this->mergedPullRequest(8);

        [$code, $log, $outputs] = $this->release(8, 'patch');

        $this->assertSame(0, $code, $log);
        $this->assertSame(['new' => '1.5.1', 'dispatch' => 'true'], $outputs);
        $this->assertSame($halfDone, $this->serverCommit('v1.5.0'));
        $this->assertSame($this->serverCommit('main'), $this->serverCommit('v1.5.1'));
    }

    public function test_a_rerun_after_success_only_starts_the_build_again(): void
    {
        $this->mergedPullRequest(7);
        $this->release(7, 'patch');
        $after = $this->serverCommit('main');

        [$code, $log, $outputs] = $this->release(7, 'patch');

        $this->assertSame(0, $code, $log);
        $this->assertSame(['new' => '1.4.1', 'dispatch' => 'true'], $outputs);
        $this->assertSame($after, $this->serverCommit('main'));
    }

    /** Ein Build für ein älteres Tag schöbe „latest“ zurück, und Watchtower rollte die alte Fassung aus. */
    public function test_a_rerun_of_an_outdated_run_starts_no_build(): void
    {
        $this->mergedPullRequest(7);
        $this->release(7, 'patch');
        $this->mergedPullRequest(8);
        $this->release(8, 'patch');

        [$code, $log, $outputs] = $this->release(7, 'patch');

        $this->assertSame(0, $code, $log);
        $this->assertSame(['new' => '1.4.1', 'dispatch' => 'false'], $outputs);
        $this->assertStringContainsString('neuere Version 1.4.2', $log);
    }

    /**
     * @param  array<string, string>  $settings
     * @return array{int, string, array<string, string>} Rückgabewert, Protokoll, Ausgaben für den Workflow
     */
    private function release(int $number, string $labels, array $settings = []): array
    {
        $outputFile = $this->root.'/outputs-'.bin2hex(random_bytes(4));
        file_put_contents($outputFile, '');
        $environment = array_merge(getenv(), [
            'NUMBER' => (string) $number, 'LABELS' => $labels, 'TITLE' => 'Änderung '.$number,
            'GITHUB_OUTPUT' => $outputFile, 'RELEASE_PUSH_WAIT_SECONDS' => '0',
        ], $settings);

        // Als Zeile, wie in NextVersionScriptTest: Unter Windows fände ein Aufruf als Liste zuerst die Bash von WSL.
        [$code, $log] = $this->process('bash bin/release-version', $this->work, $environment);

        $outputs = [];
        foreach (array_filter(explode("\n", trim((string) file_get_contents($outputFile)))) as $line) {
            [$key, $value] = explode('=', $line, 2);
            $outputs[$key] = $value;
        }

        return [$code, $log, $outputs];
    }

    private function mergedPullRequest(int $number): void
    {
        $this->git($this->work, 'fetch', '-q', 'origin');
        $this->git($this->work, 'checkout', '-q', '-B', 'main', 'origin/main');
        $this->write('feature-'.$number.'.txt', "Änderung {$number}\n");
        $changelog = (string) file_get_contents($this->work.'/CHANGELOG.md');
        $this->write('CHANGELOG.md', str_replace("# Changelog\n\n", "# Changelog\n\n## [@@VERSION@@]\n\n", $changelog));
        $this->commit('feat: Änderung '.$number);
        $this->git($this->work, 'push', '-q', 'origin', 'main');
    }

    private function versionCommitWithoutTag(string $version, int $number): string
    {
        $this->write('config/version.php', "<?php\n\nreturn [\n    'number' => '{$version}',\n];\n");
        $this->commit("Version {$version} (Pull Request #{$number})");
        $this->git($this->work, 'push', '-q', 'origin', 'main');

        return $this->serverCommit('main');
    }

    /** Der Server lehnt die nächsten $times Pushes eines neuen Tags ab. */
    private function rejectTags(int $times): void
    {
        file_put_contents($this->server.'/rejections', (string) $times);
        $hook = $this->server.'/hooks/update';
        file_put_contents($hook, <<<'SH'
            #!/bin/sh
            case "$1" in
              refs/tags/*)
                left=$(cat rejections)
                if [ "$left" -gt 0 ]; then
                  echo $((left - 1)) > rejections
                  echo "Tag abgelehnt (Test)" >&2
                  exit 1
                fi
                ;;
            esac
            exit 0

            SH);
        chmod($hook, 0o755);
    }

    private function serverCommit(string $ref): string
    {
        return $this->git($this->server, 'rev-parse', $ref.'^{commit}');
    }

    private function serverSubject(string $ref): string
    {
        return $this->git($this->server, 'log', '-1', '--format=%s', $ref);
    }

    private function write(string $path, string $content): void
    {
        file_put_contents($this->work.'/'.$path, $content);
    }

    private function commit(string $subject): void
    {
        $this->git($this->work, 'add', '-A');
        $this->git($this->work, 'commit', '-q', '-m', $subject);
    }

    private function git(string $directory, string ...$arguments): string
    {
        [$code, $output] = $this->process(['git', ...$arguments], $directory, getenv());
        $this->assertSame(0, $code, 'git '.implode(' ', $arguments).': '.$output);

        return trim($output);
    }

    /**
     * @param  list<string>|string  $command
     * @param  array<string, string>  $environment
     * @return array{int, string} Rückgabewert und Ausgabe samt Fehlerausgabe
     */
    private function process(array|string $command, string $directory, array $environment): array
    {
        $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes, $directory, $environment);
        $this->assertIsResource($process);
        $output = (string) stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        return [proc_close($process), $output];
    }

    private function remove(string $path): void
    {
        if (is_dir($path) && ! is_link($path)) {
            foreach (array_diff((array) scandir($path), ['.', '..']) as $entry) {
                $this->remove($path.'/'.$entry);
            }
            @rmdir($path);

            return;
        }
        if (is_file($path)) {
            // Git legt Objekte schreibgeschützt an; unter Windows scheitert sonst das Löschen.
            @chmod($path, 0o666);
            @unlink($path);
        }
    }
}
