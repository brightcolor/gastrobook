# Changelog

## [@@VERSION@@] – 2026-12-10

### Belegte Tische rot, freie grün

- Alle Tischpläne zeigen freie Tische grün und belegte rot: der Plan auf der
  Buchungsseite, die Tischwahl beim Anlegen einer Reservierung und der
  Tischplan unter **Service**. Gäste sehen beim Antippen oder Überfahren
  zusätzlich „frei“ oder „belegt“.
- Die Legende auf der Buchungsseite erklärt jetzt auch die gelben Tische
  („Größe passt nicht“).
- Das No-Show-Risiko ist im Tischplan jetzt lila, damit Rot allein „belegt“
  bedeutet.
- Die Reservierungsbestätigung per Mail nennt den Tisch. Selbst angepasste
  Vorlagen bleiben, wie sie sind; dort hilft der Platzhalter `{table_name}`.
- Neue Einstellungen `SWAYY_UI_TABLE_FREE_COLOR` (Vorgabe `#22c55e`) und
  `SWAYY_UI_TABLE_OCCUPIED_COLOR` (Vorgabe `#dc2626`), dazu je eine für „passt
  nicht“, „nicht buchbar“ und das No-Show-Risiko.

## [1.145.2] – 2026-12-01

### Buchbare Saison auch im Salon

- Behoben: Die Buchungsseite eines Salons bot außerhalb der buchbaren Saison
  Uhrzeiten an; erst das Absenden wurde abgelehnt. Jetzt zeigt sie dort keine
  Uhrzeiten und erklärt wie beim Restaurant, ab wann es weitergeht. Das gilt
  auch beim Ändern eines Termins.
- Behoben: Der Kalender im Salon endet jetzt wie beim Restaurant am letzten
  buchbaren Saisontag.

## [1.145.1] – 2026-12-01

### Versionsvergabe verträgt abgelehnte Pushes

- Der Lauf „Version vergeben“ pusht Versions-Commit und Tag jetzt gemeinsam:
  Auf GitHub kommen beide an oder keines. Am 01.12.2026 fehlte nach einem
  abgelehnten Push das Tag, und die neue Version wurde nicht ausgerollt.
- Ein neu gestarteter Lauf holt nur nach, was fehlt. Fehlt beim nächsten Merge
  noch ein Tag, wird es zuerst nachgeholt.

## [1.145.0] – 2026-12-01

### Saison einmalig mit Jahreszahl

- Neu unter **Einstellungen › Platz & Zeiten › Öffnungszeiten › Buchbare
  Saison**: Ohne den Haken „Jedes Jahr wiederholen“ gilt eine Saison einmal,
  etwa vom 23.11.2026 bis zum 10.01.2027. Bestehende Saisons bleiben jährlich.
- Eine abgelaufene einmalige Saison bleibt in der Liste und ist als abgelaufen
  gekennzeichnet. Außerhalb aller Saisons ist nichts buchbar.
- Ist ab heute kein Tag mehr buchbar, sagt die Buchungsseite, dass zurzeit
  online keine Reservierungen angenommen werden.
- Behoben: Die öffentliche Warteliste nahm per direkter Anfrage Tage außerhalb
  der Saison an.
- Behoben: Lehnte die Warteliste auf der Buchungsseite eine Eingabe ab, stand
  dort nur „Eintragen fehlgeschlagen“. Jetzt erscheint der Grund.
- Behoben: Die Ablehnung außerhalb der Saison nennt jetzt den Tag als Ursache;
  das Team erfährt, wo sich die Saison ergänzen lässt.
- Neue Einstellung `SWAYY_OPENING_HOURS_SEASON_YEARS_AHEAD` (Vorgabe 5): so
  viele Jahre im Voraus darf eine einmalige Saison liegen. Die Migration legt
  zwei Spalten an.

## [1.144.0] – 2026-11-27

### Wärmerer Hinweis nach dem Annahmeschluss

- Ist die Online-Buchung für heute geschlossen, lädt der Hinweis im Restaurant
  jetzt ein, spontan vorbeizukommen: „mit ein bisschen Glück“ ist noch ein Platz
  frei. Die Einladung erscheint, solange „Walk-ins erfassen“ eingeschaltet ist.
- Der Hinweis ist freundlicher formuliert und in Absätze gegliedert, mit „du“
  und „Sie“. Eine eingetragene Telefonnummer steht weiter dabei.
- Neu je Standort unter **Buchungsregeln**: „Hinweis nach dem Annahmeschluss“
  für einen eigenen Text (`SWAYY_BOOKING_CLOSED_NOTICE_MAX`, Vorgabe 800
  Zeichen). Migration legt nur die Spalte an.

### Reservierung ändern wie buchen

- Behoben: Beim Ändern ließ sich jede Zahl bis zur „Größten Gruppe“ wählen,
  etwa 30. Jetzt zeigt die Seite dieselben Knöpfe wie beim Buchen samt „Mehr“
  und der Adresse für größere Gruppen. Die schon gebuchte Zahl bleibt wählbar.
- Behoben: Beim Ändern fehlte der Hinweis nach dem Annahmeschluss und zur
  Saisonpause; die Seite meldete nur „keine Zeiten verfügbar“.
- Die Zahl der Knöpfe ist einstellbar (`SWAYY_BOOKING_PARTY_BUTTONS`).

## [1.143.0] – 2026-11-27

### Newsletter-Anmeldung über MailWizz

- Neu unter **Einstellungen › Verbindungen › Newsletter › Anmeldung beim
  Buchen**: eigener Text neben dem Häkchen (Buchungsseite, Salon und Events),
  Name des Knopfes der Bestätigungsmail, Double-Opt-in an oder aus und die
  Felder für Herkunft und Veranstaltung.
- Swayy speichert bei jeder Zustimmung den Text, den der Gast gesehen hat.
- Nach einer Buchung mit Häkchen weist die Seite auf die Bestätigungsmail des
  Newsletters, ihren Knopf und den Spam-Ordner hin.
- Behoben: Das Aktualisieren und das Abmelden in MailWizz riefen Adressen auf,
  die es in der MailWizz-Schnittstelle nicht gibt. Swayy sucht die Adresse
  jetzt und ändert den gefundenen Eintrag.
- Behoben: Der Abmeldelink in Swayy-Mails meldete nur in Swayy ab. Er trägt die
  Adresse jetzt auch im Newsletter-System aus.
- Neue Einstellungen: `SWAYY_NEWSLETTER_CONSENT_TEXT_MAX`,
  `SWAYY_NEWSLETTER_CONFIRM_BUTTON_MAX`, `SWAYY_NEWSLETTER_FIELD_VALUE_MAX`.
- Migration legt nur neue Spalten an.

## [1.142.7] – 2026-11-27

### Zweig wip/gast-link-anrede aufgearbeitet

- Der nie ausgelieferte Zweig (Stand 1.134.3) wollte zwei Dinge: die Anrede im
  Schlusssatz der Link-Mails und einen Browsertitel der Bestätigungsseite, der
  den Stand der Buchung nennt. Beides ist auf dem heutigen Stand schon gelöst.
  Übernommen wird der Test `ConfirmationPageTitleTest`, angepasst an die
  heutige Seite: Er hält für Restaurant und Salon, mit „du“ und „Sie“, fest,
  dass der Titel „E-Mail-Adresse bestätigen“, „Anfrage erhalten“, „Zahlung
  ausstehend“ oder „bestätigt“ lautet. Für Gäste ändert sich nichts.

## [1.142.6] – 2026-11-27

### Wochentage an einer Stelle, Index für Tischsperren

- Die Namen der Wochentage standen in sechs Dateien (Anzahlungen,
  Mitarbeiter, Öffnungszeiten, Einrichtungsassistent, Bestätigungsseite),
  einmal mit Sonntag als erstem Tag. Jetzt kommen sie aus
  `App\Support\Weekdays` (Woche ab Montag, wie die Spalten der Datenbank); ein
  Test meldet jede neue eigene Liste. Für Gäste und Team ändert sich nichts.
- Neuer Index `table_blocks_location_end_idx` auf `table_blocks`
  (`location_id`, `ends_at`) für die Liste der Ausnahmen. Migration legt nur
  den Index an.

## [1.142.5] – 2026-11-27

### Widget-Skripte laden wieder

- **Reservierungsknopf und eingebettetes Buchungsfenster laden wieder auf den
  Websites der Betriebe.** Seit 1.129.1 (07.10.2026) lieferte nginx jede
  Adresse mit Dateiendung als statische Datei aus und antwortete mit 404, wenn
  es sie nicht gab. Die Widget-Skripte `/embed/{betrieb}.js` und
  `/widget/{betrieb}/popup.js` erzeugt aber die Anwendung; sie kamen nie dort
  an. Jetzt reicht nginx fehlende Dateien an die Anwendung weiter; vorhandene
  Dateien liefert es wie bisher direkt aus.
- `docker/nginx.conf` ist ein Bind-Mount: Wer selbst betreibt, übernimmt die
  Datei aus dem Repository und erzeugt den Container `web` neu
  (`docker compose up -d --force-recreate web`).

## [1.142.4] – 2026-11-27

### Widget-Skripte: Salon-Wortlaut und Namen nur als Text

- **Salons buchen Termine, auch im Widget.** Das eingebundene Buchungsfenster
  (`embed.js`) hieß für Screenreader „Tisch reservieren – …“, das Popup
  „Reservierung – …“ mit dem Knopf „Jetzt reservieren“, auch bei Salons. Jetzt
  heißt es dort „Termin buchen – …“ und „Terminbuchung – …“, der Knopf ohne
  eigenen Text „Termin buchen“ wie im Baukasten. Die Farbvorschau im
  Onboarding folgt dem.
- **Namen und Knopftext nur als Text.** Das Popup setzte Knopftext, Name des
  Standorts und Titel als HTML in die Website des Betriebs. Ein
  Anführungszeichen im Standortnamen brach das Fenster auf, Markup in
  `data-label` lief als HTML. Jetzt entstehen Knopf und Fenster aus
  Elementen und Text.
- Beide Skripte übernehmen die Höhe der Buchungsseite nur noch von deren
  eigener Adresse und nur als Zahl; das Popup gibt den Empfänger beim
  Schließen wieder frei.

## [1.142.3] – 2026-11-27

### „So wirkt es“ nennt den Folgetag

- Bei Öffnungszeiten über Mitternacht stand im Satz „So wirkt es“ der
  Ausnahmen etwa „zwischen 18:00 und 02:00, letzte Uhrzeit 00:30“. Dass
  02:00 und 00:30 schon am nächsten Tag liegen, stand nirgends. Jetzt heißt
  es „zwischen 18:00 und 02:00 am Folgetag, letzte Uhrzeit 00:30 am
  Folgetag“. Dasselbe gilt für Grenzen und Sperren, deren Zeitraum über
  Mitternacht reicht („gesperrt von 22:00 bis 02:00 am Folgetag“).

## [1.142.2] – 2026-11-27

### Ausnahmen speichern in Sammel-Inserts

- Beim Speichern einer Ausnahme entstand jede Zeile einzeln: zwei Wochen
  Sperre für zwölf Tische waren 168 Anfragen nur für die Tischsperren, alle
  in einer Transaktion. Jetzt schreibt Swayy Sondertage, Sperrzeiten und
  Tischsperren je Tabelle in Blöcken, mit denselben Werten und Zeitstempeln.
- Neue Einstellung `SWAYY_EXCEPTIONS_INSERT_CHUNK` (Vorgabe 500, 1 bis 5000):
  so viele Zeilen schreibt ein Sammel-Insert.

## [1.142.1] – 2026-11-26

### Ausnahmen-Seite lädt die Seitenleiste zum Bearbeiten erst beim Öffnen

- Die Seite „Ausnahmen“ legte für jede bearbeitbare Ausnahme eine eigene
  Seitenleiste samt vollständigem Formular mit allen Räumen und Tischen an.
  Bei vielen Ausnahmen wurde die Seite entsprechend groß und langsam. Jetzt
  trägt sie nur noch die Seitenleiste „Neue Ausnahme“. Die zum Bearbeiten
  holt „Bearbeiten“ beim ersten Öffnen vom Server, ein Direktlink
  (`#ausnahme-…`) funktioniert wie bisher.
- Lässt sich eine Ausnahme nicht mehr bearbeiten, weil sie inzwischen
  gelöscht, vorbei oder eine ältere Sperre ist, nennt ein Hinweis den Grund.
  Scheitert das Laden, sagt der Hinweis, was zu tun ist.

## [1.142.0] – 2026-11-26

### Versionsnummern vergibt die CI

- Beim Merge eines Pull Requests nach `main` setzt GitHub die nächste
  Version: Die Stufe kommt aus dem Label `major`, `minor` oder `patch` am
  Pull Request, ohne Label gilt `patch`. Der Lauf schreibt die Nummer in
  `config/version.php` und ins Changelog, setzt das Tag `vX.Y.Z` und startet
  den Bau des Abbilds. Gleichzeitige Pull Requests bekommen so nacheinander
  eindeutige Nummern.
- `latest` entsteht nur noch aus Versions-Tags. Bisher schob auch jeder Push
  auf `main` ein `latest`, und Watchtower startete nach einem Merge die
  Container zweimal neu, einmal davon mit der alten Nummer.

## [1.141.1] – 2026-11-26

### Annahmeschluss für den laufenden Tag

- **Neue Einstellung „Annahmeschluss für heute“** unter Einstellungen ›
  Buchungsregeln, je Standort. Ab dieser Uhrzeit, etwa 12:00, nimmt die
  Online-Buchung für den laufenden Tag nichts mehr an, auch nicht für die
  Uhrzeiten nach Mitternacht, die noch zu den heutigen Öffnungszeiten gehören.
  Leer heißt: kein Annahmeschluss, wie bisher.
- Gäste sehen auf der Buchungsseite einen Hinweis mit der Uhrzeit, der
  Telefonnummer des Standorts und einem Knopf zum nächsten Tag. Das gilt auch
  für Salons und für das Umbuchen durch den Gast. Das Team trägt im
  Reservierungsbuch weiter für heute ein.
- Vorlauf, Annahmeschluss und Vorausbuchung prüft jetzt eine Stelle
  (`OnlineBookingWindow`) für Buchungsseite, Tischplan, Umbuchung und
  Salonkalender.
- Verständlichere Meldungen, wenn die freien Zeiten nicht laden.
- Migration: neue Spalte `location_settings.same_day_cutoff`, leer für alle
  bestehenden Standorte.

## [1.141.0] – 2026-11-26

### Erinnerung vor Ablauf des Bestätigungslinks, Spam-Ordner in jeder Mail-Meldung

- **Erinnerung an den Gast.** Hat ein Gast den Bestätigungslink seiner
  Buchung noch nicht angeklickt, bekommt er sechs Stunden vor dessen Ablauf
  eine Erinnerung mit demselben Link, Datum, Uhrzeit und dem Zeitpunkt, an dem
  der Tisch wieder frei wird. Nur der Gast, genau einmal je Buchung. Anlass:
  Bisher verfiel eine Buchung ohne jede Nachricht. Der Vorlauf steht in
  `SWAYY_GUEST_VERIFY_REMINDER_MINUTES` (Vorgabe 360, `0` schaltet ab); gilt
  der Link kürzer als der Vorlauf, entfällt die Erinnerung. Neuer Lauf
  `RemindUnconfirmedReservations`, viertelstündlich. Die Erinnerung steht
  wie jede Mail mit Zustellstatus in der Liste „E-Mails“ der Reservierung.
- **Spam-Ordner in jeder Meldung, die eine Mail ankündigt** (Vorgabe von
  Mathias): Buchungsformular, Bestätigungsseite, Seite nach dem Klick,
  Anmeldelink fürs Kundenkonto, Warteliste, Passwort zurücksetzen,
  Tarifanfrage nach der Testphase und Testmail einer Kampagne. Der Text steht
  einmal in `App\Support\MailNotice` (Baustein `<x-spam-hint>`); der neue
  `MailNoticeGuardTest` wird rot, sobald eine Meldung eine Mail ankündigt und
  den Hinweis nicht nutzt.
- Die Gültigkeit von Anmeldelink und Bestätigungslink der Tarifanfrage kommt
  auf den Seiten aus den Einstellungen statt fest „60 Minuten“ und
  „72 Stunden“.

## [1.140.0] – 2026-11-26

### Zustellstatus der Mails: sehen, wer welche Mail bekommen hat

- **Liste „E-Mails“ an jeder Reservierung.** Der Admin zeigt jede Mail zur
  Buchung mit Empfänger, Betreff, Uhrzeit und Zustand: wartet, übergeben,
  zugestellt, verzögert, zurückgehalten, nicht zustellbar, zurückgekommen.
  Bei einem Fehler steht die Antwort des Mailservers darunter.
- **Postal meldet die Zustellung.** Neuer Webhook `POST /webhooks/postal/delivery`
  für MessageSent, MessageDelayed, MessageDeliveryFailed, MessageHeld und
  MessageBounced, signiert mit dem Postal-Schlüssel aus
  `SWAYY_GUEST_MAIL_RELAY_PUBLIC_KEY`. Jede Mail trägt dafür eine eigene
  Message-ID aus dem Versandprotokoll. Ältere Meldungen überschreiben neuere
  nicht; ein Rückläufer nach der Zustellung gilt.
- **Buchungsseite wartet auf die Zustellung** (`SWAYY_MAIL_DELIVERY_WAIT=true`).
  Die Erfolgsmeldung kommt erst, wenn Postal die Mail als zugestellt meldet.
  Bis dahin bittet die Seite den Gast, sie nicht zu verlassen, und warnt beim
  Schließen. Kommt die Mail nicht an, nennt sie den Grund (Adresse gibt es
  nicht, Postfach voll, zurückgehalten, abgelehnt), die Telefonnummer des
  Standorts und den nächsten Schritt. Nach der eingestellten Wartezeit gilt
  der Hinweis „noch nicht bestätigt“. Die Reservierung im Admin wartet genauso.
  Gewartet wird nur auf Mails an den Gast; Mails an Betrieb und Team
  (`SWAYY_MAIL_DELIVERY_OPERATOR_TEMPLATES`) stehen nur in der Liste.
- **Die Bestätigungsmail steht jetzt im Versandprotokoll.** Bisher fehlte sie
  dort ganz. Scheitert ihr Versand, bricht die Buchung nicht mehr mit einem
  Serverfehler ab; die Seite zeigt dem Gast, was passiert ist.
- **Versandprotokoll zeigt den echten Zustand.** Bisher stand jede Mail für
  immer auf „queued“. Jetzt setzt die Annahme durch den Mailserver „übergeben“,
  ein endgültiger Fehler in der Warteschlange „nicht zustellbar“.
- Neue Einstellungen `SWAYY_MAIL_DELIVERY_*` (README, „Zustellstatus“).
  Die Anonymisierung eines Gastes leert auch Antwort des Mailservers und
  Message-ID.
- Migration: neue Spalten `notification_logs.message_id`, `status_detail`,
  `status_changed_at`, Indizes auf `message_id` und
  `(reservation_id, created_at)`.

## [1.139.0] – 2026-11-26

### Erst der Klick im Bestätigungslink macht aus dem Wunsch eine Anfrage

- **Neuer Wartestatus.** Verlangt ein Standort die Bestätigung der
  E-Mail-Adresse, steht eine Online-Buchung bis zum Klick auf „Wartet auf
  E-Mail-Bestätigung“ (`pending_confirmation`). Bisher stand sie sofort als
  Anfrage im Buch und zählte bei „Offene Anfragen“ mit, obwohl der Gast seine
  Adresse noch nicht bestätigt hatte. Der Tisch bleibt gehalten; verfällt der
  Link, wird er wie bisher frei.
- **Der Klick entscheidet den nächsten Schritt.** Bei sofortiger Bestätigung
  ist die Reservierung damit fest, und der Gast bekommt die
  Reservierungsbestätigung. Bei Freigabe von Hand wird die Buchung erst jetzt
  zur Anfrage, der Gast bekommt die Eingangsbestätigung und nach der Freigabe
  durch das Team die Reservierungsbestätigung.
- **Die Mail „Neue Reservierung“ an den Betrieb kommt nach dem Klick.** Bisher
  ging sie schon beim Anlegen raus und meldete bei sofortiger Bestätigung
  fälschlich „wartet auf Ihre Bestätigung“. Mit Anzahlung kommt sie zusammen
  mit der Zahlungsaufforderung.
- **Der Gast liest vor dem Absenden, wie es weitergeht.** Über dem Knopf steht,
  ob eine Mail mit Bestätigungslink kommt, wie lange der Link gilt und ob der
  Betrieb die Anfrage noch prüft. Bei Freigabe von Hand heißt der Knopf
  „Reservierung anfragen“ bzw. „Termin anfragen“.
- **Ohne Adresse kein Durchschlupf.** Mit Bestätigung ist die E-Mail beim
  Buchen Pflicht, auch wenn das Buchungsformular sie als freiwillig führt.
  Bisher kam eine Buchung ohne Adresse ganz ohne Bestätigungslink durch.
- **Ab Werk an.** Neue Standorte verlangen die Bestätigung der Adresse.
  Gespeicherte Einstellungen bestehender Standorte bleiben unverändert;
  Standorte ohne gespeicherte Buchungsregeln folgen der neuen Vorgabe.
- Ein Bestätigungslink wird unter Sperre genau einmal eingelöst. Zwei
  gleichzeitige Klicks gaben die Buchung bisher zweimal frei.
- Die Bestätigungsseite zeigt den Wartestatus auch nach dem Neuladen, und die
  Gültigkeit des Links kommt aus `SWAYY_GUEST_VERIFY_LINK_MINUTES` statt fest
  „24 Stunden“.
- Buchungen, die vor dieser Fassung als Anfrage auf den Klick warteten,
  laufen unverändert weiter.
- Schnittstelle und Webhooks: `reservation.created` meldet bei Buchungen mit
  Bestätigungslink jetzt den Status `pending_confirmation`; der Klick löst
  `reservation.updated` (Anfrage) oder `reservation.confirmed` aus.
- Ohne Migration: Die neue Vorgabe steht im Modell `LocationSettings`, über
  das jeder Standort angelegt wird. Gespeicherte Zeilen bleiben unverändert.

## [1.138.5] – 2026-11-26

### Gelöschte Räume nehmen ihre alten Tische nicht mehr mit

- **Räume werden weich gelöscht.** Ein Raum lässt sich löschen, sobald keine
  aktiven Tische mehr darin stehen. Gelöschte Tische, die noch an vergangenen
  Reservierungen hängen, löschte die Datenbank bisher endgültig mit, und diese
  Reservierungen verloren ihre Tischzuordnung. Jetzt bleibt der Raum im
  Hintergrund erhalten, samt Tischen und Zuordnung, auch beim Datenexport.
  In der Verwaltung, im Tischplan und bei der Buchung taucht er nicht mehr auf.
- **Anzahlungsregeln schützen ihren Raum.** Gilt eine Anzahlungsregel für den
  Raum, bleibt er stehen, und die Meldung nennt die Regel. Bisher galt die
  Regel nach dem Löschen stillschweigend für den ganzen Standort.
- Zonen und Hintergrundbild des Raums werden beim Löschen entfernt, wie
  bisher die Zonen.
- Migration: neue Spalte `rooms.deleted_at`. Bestehende Räume bleiben
  unverändert.

## [1.138.4] – 2026-11-26

### Gelöschte Leistungen und Personen bleiben an vergangenen Terminen

- Eine gelöschte Leistung verschwand aus allen vergangenen Terminen: Terminplan,
  Gastbereich, Bestätigungs- und Verwaltungsseite zeigten nur noch die übrigen
  Leistungen oder gar keine. Dasselbe galt für eine gelöschte Person. Jetzt
  bleiben beide an den Terminen stehen, an denen sie gebucht waren.
- Der Datenexport nimmt die vollständige Zusammenstellung eines Termins mit,
  auch gelöschte Leistungen samt Preis und Dauer. Beim Umzug ging sie bisher
  verloren.

## [1.138.3] – 2026-11-26

### Tarifgrenzen halten auch bei gleichzeitigen Anfragen und beim Import

- **Der Import prüft die Tarifgrenzen.** Eine Export-Datei konnte beliebig
  viele Standorte, Tische und Events in einen Betrieb bringen, auch über die
  Grenzen des Tarifs hinaus. Jetzt wird die Datei ganz abgelehnt, wenn sie
  eine Grenze sprengen würde, mit einer Meldung wie „3 Tische, erlaubt sind 2“.
  Ein Betrieb, der schon über einer Grenze liegt, kann weiter Dateien
  einspielen, die daran nichts ändern.
- **Standorte, Events und Zugänge entstehen unter Sperre.** Bisher prüfte
  Swayy nur am Anfang der Anfrage, ob noch Platz ist. Zwei gleichzeitige
  Anfragen sahen beide den letzten freien Platz und legten beide an. Jetzt
  sperrt das Anlegen den Betrieb und zählt neu, wie es für Tische schon galt.
  Das gilt für neue Standorte, neue Events, das Einladen eines vorhandenen
  Kontos und den Import.
- **Einladungen belegen einen Zugang erst beim Annehmen, und dann nur, wenn
  einer frei ist.** Offene Einladungen zählen weiter nicht gegen die Grenze.
  Ist beim Annehmen kein Zugang mehr frei, bleibt die Einladung offen, und die
  Person liest, dass sie die einladende Person um einen freien Zugang bitten
  soll.
- Die Meldung bei erreichter Event-Grenze nennt jetzt die Zahl aus dem Tarif
  und den Weg zum Tarifwechsel.

## [1.138.2] – 2026-11-25

### Längengrenzen für E-Mail-Adressen und Telefonnummern

- **Überlange E-Mail-Adressen bekommen eine Meldung.** Buchung, Warteliste,
  Events, Gastbereich, Reservierungsbuch, Gästeprofil, Schnittstelle,
  Anmeldung und Passwort vergessen prüften die Länge der Adresse nicht. Eine
  Adresse mit mehr als 255 Zeichen lief bis in die Datenbank und scheiterte
  dort mit einem Fehler 500. Jetzt heißt es „E-Mail-Adresse darf höchstens
  254 Zeichen lang sein.“, die Schnittstelle antwortet mit 422.
- **Eine Einstellung für alle Formulare.** `SWAYY_CONTACT_EMAIL_MAX`
  (Vorgabe 254, 30 bis 255) gilt überall, auch für Registrierung,
  Einladungen, Rechnungsanfrage, Kontaktformular, die Adresse für große
  Gruppen und die Verwaltung, die bisher feste Grenzen von 200 oder 255
  hatten. `SWAYY_CONTACT_PHONE_MAX` (Vorgabe 40, 10 bis 255) ersetzt die
  feste Grenze der Telefonfelder. Eigene Grenzen behalten Standortadresse,
  Info an den Betrieb und Antwortadresse der Gast-Mails.

## [1.138.1] – 2026-11-25

### Kein widersprüchlicher Hinweis bei vergebenem Wunschtisch

- War der Wunschtisch beim Absenden schon vergeben oder gehalten, stand unter
  dem Formular zusätzlich „Dieser Zeitpunkt ist leider nicht mehr verfügbar“,
  und als Alternative wurde genau die gewählte Uhrzeit angeboten. Ist die
  Uhrzeit mit einem anderen Tisch weiter buchbar, entfällt dieser Hinweis
  jetzt. Der Gast liest nur die Meldung zum Tisch und sieht im Tischplan die
  freien Tische. Ist die Uhrzeit wirklich ausgebucht, schlägt Swayy wie bisher
  andere Zeiten vor.

## [1.138.0] – 2026-11-25

### Tisch beim Buchen halten, Tisch löschen während einer Buchung

- **Tisch beim Buchen halten (neue Einstellung, ab Werk aus).** Unter
  Einstellungen › Platz & Zeiten › Kapazität & Dauer hält Swayy auf Wunsch den
  Tisch für einen Gast fest, sobald er eine Uhrzeit wählt. Hat er im Tischplan
  einen Tisch angeklickt, hält Swayy genau diesen. Andere Gäste sehen ihn so
  lange als belegt, der Gast liest „Wir halten den Tisch bis 19:42 Uhr für Sie.“
  Die Haltezeit ist einstellbar (Vorgabe 3 Minuten, höchstens 15). Läuft sie ab,
  bucht der Gast trotzdem, solange der Tisch frei ist. Buchungen im
  Adminbereich bleiben unberührt. Vorgabe, Grenze und Drosselung stehen in
  `SWAYY_BOOKING_HOLD_*`.
- **Gelöschter Tisch während einer Buchung.** Die Buchung liest die Tische vor
  dem Speichern unter einer Sperre. Wird ein Tisch genau in diesem Moment
  gelöscht, erfährt der Gast vor der Bestätigung: „Der gewählte Tisch steht
  leider nicht mehr zur Verfügung.“ Vorher konnte die Buchung auf dem
  gelöschten Tisch landen. Umgekehrt lehnt das Löschen einen Tisch mit
  kommender Reservierung weiter ab und nennt sie.
- **Klarere Meldung für Gäste.** Ist der gewählte Tisch beim Absenden schon
  vergeben, heißt es jetzt „Der gewählte Tisch ist zu dieser Zeit leider nicht
  mehr frei. Bitte wählen Sie einen anderen Tisch oder eine andere Uhrzeit.“,
  in der Anrede des Betriebs.

## [1.137.2] – 2026-11-25

### Abhängigkeiten aktualisiert

Die offenen Dependabot-Vorschläge sind in einem Stand zusammengefasst und gemeinsam
geprüft. Für Gäste und Team ändert sich nichts Sichtbares.

- **PHP-Pakete.** Laravel 13.35 → 13.42, Sanctum 4.5, Tinker 3.2, Pint 1.32.3,
  Pail 1.3, Larastan 3.15, Collision 8.9.6, Mockery 1.6.15.
- **JavaScript-Pakete.** Vite 8.3.8, Vitest 5.1, jsdom 31, Tailwind CSS und
  `@tailwindcss/vite` 4.3.5, laravel-vite-plugin 3.2.1, concurrently 10,
  fontkit 3.
- **GitHub Actions.** docker/build-push-action 7.4, docker/login-action 4.7,
  setup-php 2.40, setup-node 7.1.
- **Lockfile auf PHP 8.3 festgelegt.** `composer.json` setzt
  `config.platform.php` auf 8.3.0. Die Anwendung verlangt PHP ^8.3, und die CI
  prüft 8.3. Ohne diese Angabe hatte Dependabot phpunit 13 vorgeschlagen, das
  PHP 8.4 braucht.
- **Typangaben für Larastan 3.15.** Die Beziehungen `tables()` an
  `Reservation` und `TableCombination` nennen ihr Zielmodell. Larastan erkennt
  damit `withTrashed()` im Export.

## [1.137.1] – 2026-11-03

### Sperrzeit-Meldung nennt dem Team Raum, Zeitraum und Grund

Beim Anlegen einer Reservierung im Adminbereich kam bei einer Sperrzeit die
Gast-Meldung „Zu diesem Zeitpunkt sind wir leider geschlossen. Bitte wählen Sie
einen anderen Tag.“ Das stimmte oft nicht: War nur ein einzelner Raum gesperrt,
waren die übrigen Räume frei, und das Team musste die passende Sperrzeit selbst
suchen.

- **Neue Meldung für das Team.** `ReservationLifecycleService::teamBlockMessage`
  nennt bei einer Sperrzeit, ob ein Raum („Der Raum „…“ ist … gesperrt.“) oder
  der ganze Betrieb gesperrt ist, den Zeitraum (am selben Tag „am … von … bis …
  Uhr“, sonst „vom … bis …“), den eingetragenen Grund und den Weg zur Sperrzeit
  unter Einstellungen › Ausnahmen. Bei einem Raum schlägt sie Tische in einem
  anderen Raum vor. Andere Ablehnungsgründe behalten die bisherige Team-Meldung.
- **Wo sie erscheint.** Anlegen im Adminbereich (`create()` mit angemeldeter
  Person und einer Quelle außer `online`), Umbuchen durch das Team, Wieder-
  freigeben einer Reservierung und Walk-ins. Online-Buchungen und die
  Schnittstelle ohne angemeldete Person zeigen weiter die Gast-Meldung, ohne
  den internen Grund.
- **Eine Abfrage für Prüfung und Meldung.**
  `ReservationAvailabilityService::blockingBlackout` liefert die Sperrzeit, an
  der ein Zeitraum scheitert: zuerst eine für den ganzen Betrieb, sonst eine
  für den Raum eines gewählten Tisches. `bookingBlockReason` und die
  Slot-Prüfung nutzen dieselben Abfragen, damit Prüfung und Meldung nicht
  auseinanderlaufen.
- Tests: `BlackoutMessageTest` (Raum, ganzer Betrieb über mehrere Tage, ohne
  Grund, Schnittstelle, Online-Buchung, Umbuchen durch das Team).

## [1.137.0] – 2026-10-27

### Reservierungsbuch: Reservierungen wieder freigeben und in der Übersicht bearbeiten

Ein Kunde fragte, wie sich eine stornierte Reservierung nachträglich wieder
freigeben und ändern lässt. Stornieren, Ablehnen und die Absage des Gastes waren
Endstationen, und Datum und Uhrzeit konnte nur der Gast über seinen Link ändern.
Das Team half sich mit Neuanlegen und Stornieren; der Gast bekam dabei die
Stornomail.

- **Wieder freigeben.** Stornierte, abgelehnte und vom Gast abgesagte
  Reservierungen gehen in „Bestätigt“ zurück (`ReservationStatus::transitions()`,
  nur für das Team; Gast, System und Schnittstelle bleiben bei den bisherigen
  Regeln, ein später Zahlungseingang belebt nichts wieder). Vorher prüft
  `ReservationLifecycleService::claimForReopen`: Zeit nicht vorbei, keine
  Rückerstattung der Anzahlung, Öffnungs- und Sperrzeiten, Platz. Die alten
  Tische bleiben, wenn sie frei sind, sonst vergibt Swayy neu; im Salon prüft es
  die Mitarbeiterin. Passt nichts mehr, bleibt der Status, und die Meldung nennt
  den Grund. Überbuchen gibt es nur mit dem Recht `overbook.manual` und einem
  Haken. Der Stornozeitpunkt entfällt, die Absage des Gastes fällt aus dem
  Zähler im Gastprofil, der Gast bekommt die Bestätigung (abwählbar). Die
  Sammelaktion überspringt das Freigeben.
- **Bearbeiten.** Neue Route `admin.reservations.reschedule` (Recht
  `reservations.update`) ändert Datum, Uhrzeit und im Restaurant die Personenzahl
  aktiver Reservierungen. `reschedule()` kennt dafür Team-Regeln: ohne Vorlauf,
  Vorausbuchungsgrenze und Online-Personengrenzen (`online => false` in
  `checkExact`), Meldungen an das Team statt an den Gast (`reasonMessage`),
  gewählte Tische bleiben, solange sie frei sind (`currentTablesIfFree`). Die
  Gastmail lässt sich abwählen. Der Weg des Gastes ist unverändert.
- **Oberfläche.** In der Liste steht in der Spalte „Aktionen“ „Bearbeiten“
  (Dialog mit Datum, Uhrzeit, Personen) und bei stornierten Zeilen „Wieder
  freigeben“ (Dialog mit Hinweisen und Haken). Die Detailseite hat dieselben
  Formulare; „Bestätigen“ der Aktionsliste weicht dort dem Formular zum
  Freigeben.
- Handbuch: *Das Reservierungsbuch* (neue Abschnitte „Eine Reservierung ändern“
  und „Wieder freigeben“), Verweise bei den Fristen.
- Tests: `ReservationReopenAndEditTest` (22 Tests, 71 Prüfungen). Die
  überschreibende Methode in `PaymentSafetyNetTest` trägt die zwei neuen
  optionalen Parameter von `transition()`.
- Keine Migration, keine neue Einstellung.

## [1.136.0] – 2026-10-12

### Newsletter: Leerer Haken bei einer weiteren Buchung lässt die Einwilligung stehen

Bisher zählte jede Buchung ohne Newsletter-Haken als Widerruf. Wer zum zweiten
Mal buchte und den Haken nicht noch einmal setzte, verlor seine Einwilligung und
wurde aus der MailWizz-Liste ausgetragen. Auf swayy.de betraf das drei Gäste
eines Betriebs.

- Ein leerer Haken lässt eine erteilte Einwilligung bestehen; abgemeldet wird
  über den Abmeldelink. Gilt für Tischbuchungen, Salontermine und
  Veranstaltungen (`GuestProfileService::recordBookingConsents`).
- Neue Einstellung je Betrieb unter Einstellungen › Betrieb › Allgemein ›
  Newsletter-Einwilligung: „Leerer Haken zählt als Abmeldung“
  (`tenants.newsletter_unticked_revokes`, Vorgabe aus, Recht
  `tenant.settings.manage`, Protokoll „Newsletter-Einwilligung eingestellt“).
  Fehlt das Feld in einer Anfrage, bleibt der gespeicherte Zustand.
- `php artisan swayy:newsletter-consent-restore` stellt Einwilligungen wieder
  her, die nur eine solche Buchung widerrufen hatte (ohne `--apply` nur
  Anzeige). Der Eintrag in der Einwilligungshistorie trägt den Kanal
  `correction`, das Protokoll „Newsletter-Einwilligung wiederhergestellt“.
- Seite „Allgemein“ spricht bei Salons von „Kunden“.
- Datenschutzerklärung (Abschnitt 10), Handbuch (Marketing) und README
  beschreiben die Einstellung.
- Neue Spalte `newsletter_unticked_revokes` in `tenants`; die Migration lässt
  sich mehrfach ausführen.

## [1.135.0] – 2026-10-12

### Neue Verwaltungsoberfläche

- Navigation nach Arbeitsbereichen: Seitenleiste am Computer, untere Leiste mit
  „Mehr“ auf dem Smartphone, Suche in den Einstellungen mit Suchbegriffen. Eine
  Quelle für alle Ansichten: `config/navigation.php`.
- Einstellungen auf eigene Seiten verteilt (Betrieb, Platz & Zeiten, Buchungen,
  Gästekommunikation, Zahlungen, Verbindungen). Jede Seite speichert nur ihre
  Felder, zeigt ihren Geltungsbereich und meldet Änderungen in einer
  Speicherleiste mit Verwerfen. Anlegen und Bearbeiten laufen in Seitenleisten,
  Löschen mit Rückfrage in der Zeile.
- Öffnungszeiten mit Vorschau „So sehen Gäste es“ (letzte Uhrzeit je Fenster),
  Zeitfenstern über Mitternacht und Übertragen auf andere Tage. Ausnahmen
  bündeln Sonderzeiten, Sperrzeiten und Tischsperren in einem Eintrag mit „So
  wirkt es“. „Tisch sperren…“ steht im Tischplan und unter Räume & Tische.
- Benachrichtigungen, Vorlagen, Absender & Antworten, SMS-Versand,
  Zahlungsanbieter, Anzahlungen, Newsletter, API-Schlüssel und Webhooks im
  neuen Muster, mit Statusanzeige und Hinweisen zur nächsten Aktion.
- Eigene Fehlerseiten (402, 403, 404, 419, 429, 500, 503) mit Ursache und
  nächstem Schritt. „Passwort ändern“ unter Mein Konto. Protokoll mit Suche und
  lesbaren Werten.
- `/admin/settings` führt auf die erste Seite, die die Rolle öffnen darf. Alte
  Sprungmarken wie `#zeiten` und `#widget` leiten auf die neuen Seiten weiter.
- Der Einrichtungsassistent speichert nur die Felder seines Schritts. Die
  Besuchsdauer ist ein sichtbares Feld.
- Vorgabefarbe für neue Betriebe, Mitarbeiter und Widget `#0f766e` (vorher
  `#0d9488`), wegen des Kontrasts.
- Das Handbuch (`docs/handbuch`) beschreibt die neuen Wege „Einstellungen ›
  Gruppe › Seite“, die Fehlerseiten und alte Lesezeichen.
- Neue Einstellungen (Umgebungsvariablen, alle mit Vorgabe und Grenzen in
  `.env.example`):
  - Oberfläche und Navigation:
    `SWAYY_UI_TOAST_MS`, `SWAYY_UI_RELOAD_DELAY_MS`, `SWAYY_UI_PREVIEW_DELAY_MS`,
    `SWAYY_UI_DEFAULT_BRAND_COLOR`, `SWAYY_UI_DEFAULT_STAFF_COLOR`,
    `SWAYY_UI_DEFAULT_LABEL_COLOR`, `SWAYY_UI_WIDGET_LABEL_MAX`,
    `SWAYY_UI_TAG_NAME_MAX`, `SWAYY_NAV_MOBILE_BAR_MAX`,
    `SWAYY_NAV_HEADING_MIN_ITEMS`.
  - Anmeldung, Fehlerseiten, Protokoll, Daten: `SWAYY_PASSWORD_MIN_LENGTH`,
    `SWAYY_PASSWORD_CHANGE_PER_MINUTE`, `SWAYY_SUPPORT_EMAIL`, `SWAYY_DONT_FLASH`,
    `SWAYY_AUDIT_PER_PAGE`, `SWAYY_AUDIT_SEARCH_MAX`, `SWAYY_IMPORT_MAX_KB`.
  - Standorte:
    `SWAYY_DEFAULT_TIMEZONE`, `SWAYY_LOCATION_INTRO_MAX`, `SWAYY_LOGO_MAX_KB`,
    `SWAYY_LOGO_TYPES`, `SWAYY_LOGO_DIRECTORY`, `SWAYY_LOCATION_NAME_MAX`,
    `SWAYY_LOCATION_PHONE_MAX`, `SWAYY_LOCATION_EMAIL_MAX`,
    `SWAYY_LOCATION_ADDRESS_MAX`, `SWAYY_LOCATION_POSTAL_CODE_MAX`,
    `SWAYY_LOCATION_CITY_MAX`.
  - Öffnungszeiten und Ausnahmen:
    `SWAYY_OPENING_HOURS_WINDOWS_PER_DAY_MAX`, `SWAYY_OPENING_HOURS_NAME_MAX`,
    `SWAYY_OPENING_HOURS_SEASON_LABEL_MAX`,
    `SWAYY_OPENING_HOURS_PREVIEW_GROUPS_MAX`, `SWAYY_OPENING_HOURS_TIME_STEP_MINUTES`,
    `SWAYY_EXCEPTIONS_MAX_DAYS`,
    `SWAYY_EXCEPTIONS_WINDOWS_MAX`, `SWAYY_EXCEPTIONS_LABEL_MAX`,
    `SWAYY_EXCEPTIONS_COVERS_MAX`, `SWAYY_EXCEPTIONS_PAST_MONTHS`.
  - Kapazität, Dauer und Buchungsregeln:
    `SWAYY_BOOKING_SLOT_INTERVALS`, `SWAYY_BOOKING_DURATION_MIN`,
    `SWAYY_BOOKING_DURATION_MAX`, `SWAYY_BOOKING_BUFFER_MAX`,
    `SWAYY_BOOKING_DURATION_RULES_MAX`, `SWAYY_BOOKING_RULE_DURATION_MIN`,
    `SWAYY_BOOKING_RULE_DURATION_MAX`, `SWAYY_BOOKING_RULE_PARTY_MAX`,
    `SWAYY_BOOKING_COVERS_MAX`, `SWAYY_BOOKING_LEAD_MAX`,
    `SWAYY_BOOKING_ADVANCE_MAX`, `SWAYY_BOOKING_DEADLINE_MAX`,
    `SWAYY_BOOKING_PARTY_ONLINE_MAX`.
  - Benachrichtigungen, Vorlagen, SMS:
    `SWAYY_REMINDER_HOURS_MIN`, `SWAYY_REMINDER_HOURS_MAX`,
    `SWAYY_FEEDBACK_HOURS_MIN`, `SWAYY_FEEDBACK_HOURS_MAX`,
    `SWAYY_FEEDBACK_URL_MAX`, `SWAYY_FEEDBACK_LOOKBACK_GRACE_DAYS`,
    `SWAYY_OWNER_EMAIL_MAX`, `SWAYY_TEMPLATE_SUBJECT_MAX`,
    `SWAYY_TEMPLATE_BODY_MAX`, `SWAYY_SMS_SENDER_ID_MAX`,
    `SWAYY_SMS_SENDER_ID_TEXT_MAX`, `SWAYY_SMS_API_KEY_MAX`.
  - Absender, Newsletter, API und Webhooks:
    `SWAYY_GUEST_MAIL_FROM_NAME_MAX`, `SWAYY_GUEST_MAIL_REPLY_TO_MAX`,
    `SWAYY_NEWSLETTER_API_URL_MAX`, `SWAYY_NEWSLETTER_API_KEY_MAX`,
    `SWAYY_NEWSLETTER_LIST_UID_MAX`, `SWAYY_WEBHOOK_URL_MAX`,
    `SWAYY_API_TOKEN_NAME_MAX`.
  - Zahlungen und Anzahlungen:
    `SWAYY_PAYMENT_SECRET_MAX`, `SWAYY_DEPOSIT_AMOUNT_MAX`,
    `SWAYY_DEPOSIT_DEADLINE_MIN`, `SWAYY_DEPOSIT_DEADLINE_MAX`,
    `SWAYY_DEPOSIT_DEADLINE_DEFAULT`, `SWAYY_DEPOSIT_PARTY_SIZE_MAX`,
    `SWAYY_DEPOSIT_NAME_MAX`.
  - Räume, Tische, Leistungen und Mitarbeiter:
    `SWAYY_TABLE_CAPACITY_MAX`, `SWAYY_ROOM_SIZE_MAX_M`, `SWAYY_TABLE_NAME_MAX`,
    `SWAYY_ROOM_NAME_MAX`, `SWAYY_COMBINATION_NAME_MAX`,
    `SWAYY_SERVICE_DURATION_MIN`, `SWAYY_SERVICE_DURATION_MAX`,
    `SWAYY_SERVICE_PRICE_MAX`, `SWAYY_SERVICE_NAME_MAX`,
    `SWAYY_SERVICE_DESCRIPTION_MAX`, `SWAYY_STAFF_NAME_MAX`,
    `SWAYY_STAFF_BIO_MAX`, `SWAYY_STAFF_HOURS_MAX`, `SWAYY_ABSENCE_REASON_MAX`,
    `SWAYY_ABSENCE_WINDOW_YEARS`.
  - Mails und Kundenpanel (siehe die Abschnitte darunter):
    `SWAYY_MAIL_OWNER_ADDRESS`, `SWAYY_MAIL_POWERED_BY`,
    `SWAYY_MAIL_LOGO_MAX_KB`, `SWAYY_MAIL_LOGO_HEIGHT`,
    `SWAYY_MAIL_CONTRAST_MIN`, `SWAYY_MAIL_DETAILS_MIN_ROWS`,
    `SWAYY_MAIL_LABEL_MAX`, `SWAYY_MAIL_BUTTON_LABEL_MAX`,
    `SWAYY_GUEST_LOGIN_LINK_MINUTES`, `SWAYY_GUEST_VERIFY_LINK_MINUTES`,
    `SWAYY_BILLING_CONFIRM_HOURS`, `PROVISIONING_KEYS`,
    `PROVISIONING_SERVICE_CODE`, `PROVISIONING_MAX_SKEW_SECONDS`,
    `PROVISIONING_IDEMPOTENCY_DAYS`, `PROVISIONING_ALLOWED_NETWORKS`,
    `PROVISIONING_MAX_FAILURES`, `PROVISIONING_LOCK_SECONDS`,
    `PROVISIONING_CLEANUP_TIME`, `LOGIN_LINK_SECONDS`, `PANEL_BASE_URL`,
    `PANEL_ORDER_URL`.
- Neue Spalte `exception_group` in `special_opening_hours`,
  `blackout_periods` und `table_blocks`. Die Migration lässt sich mehrfach
  ausführen.
- Hinweise zum Update für Betriebe und Betreiber:
  - Öffnungszeiten: Eine Woche mit sich überschneidenden Zeitfenstern weist die
    Seite beim nächsten Speichern mit einer Meldung ab. Sie nennt das Fenster und
    das Fenster, mit dem es sich überschneidet, auch über Mitternacht und von
    Sonntag zu Montag. Gleiche Uhrzeit bei „Öffnet“ und „Schließt“ ergibt ein
    Fenster von 24 Stunden.
  - Ausnahmen: Alte Sondertage, Sperrzeiten und Tischsperren erscheinen als
    einzelne Einträge unter „Platz & Zeiten › Ausnahmen“. Die Zeilen eines
    Sondertags am selben Datum, etwa Mittag und Abend aus dem alten Formular,
    bilden einen Eintrag; Bearbeiten ersetzt sie durch eine Ausnahme. Eine ältere
    Sperre, die durchgehend über mehrere Tage läuft, lässt sich löschen und neu
    anlegen.
  - In der Zählweise „Nach Personen“ vergibt Swayy keine Tische. Die Ausnahmen
    bieten dort „Weniger Gäste“ für den ganzen Betrieb an; Sperren von Räumen und
    Tischen wirken in den Zählweisen „Nach Tischen“ und „Beides“. Bestehende
    Einträge mit Raum oder Tisch tragen in der Liste einen Hinweis.
  - Browser-Tabs, die vor dem Update offen waren, melden beim Speichern einen
    Fehler: Die alten Speicherwege `/admin/settings/booking-rules`,
    `/admin/settings/special-hours`, `/admin/settings/blackouts`,
    `/admin/settings/table-blocks` und `/admin/settings/logo` sind entfallen.
    Die Seite neu zu laden führt auf die neue Oberfläche.
  - Die PHP-Erweiterung `intl` ist Voraussetzung (`ext-intl` in
    `composer.json`). Das Docker-Image bringt sie mit; bei einer eigenen
    Installation zeigt `php -m`, ob sie geladen ist.
- Eingabegrenzen und Sortierung: Die Felder eines Standorts (Name, Telefon,
  E-Mail, Straße, PLZ, Ort) lesen ihre Höchstlängen aus den Einstellungen und
  tragen sie als `maxlength`. Das Kürzel eines Standorts passt auch bei 255
  Zeichen in seine Spalte. Räume, Tische, Kombinationen, Leistungen und
  Mitarbeiter stehen in Namensreihenfolge mit Umlauten und Zahlen („Älteste“
  zwischen „Abend“ und „Bart“, „T2“ vor „T10“). Die Sortierung nutzt die
  PHP-Erweiterung `intl`; `composer.json` verlangt sie jetzt ausdrücklich.
- Öffnungszeiten und Ausnahmen prüfen die Zahl der Zeilen vor der Prüfung der
  Überschneidung. Eine Woche nimmt höchstens das Siebenfache der Fenster je Tag
  an; eine größere Liste weist die Seite mit Ursache und nächstem Schritt ab.
- Fehlertexte: Das Reservierungsdetail zeigt die Meldung des Servers oder einen
  Satz zur Verbindung, wenn das Speichern der Tags scheitert. Die Meldung zum
  Überbuchen nennt den nächsten Schritt. Der Einrichtungsassistent und alle
  Kopierknöpfe der Verwaltung nennen bei einer verweigerten Zwischenablage die
  Ursache.
- Protokoll in den Worten des Betriebs: Ein Salon liest „Termin“ und „Kunde“
  in Einträgen, Bereichsauswahl und Suche. Bereiche, die nur ein Restaurant
  kennt (Tisch, Raum, Tischkombination, Tischplan, Tischsperre, Zone), stehen in
  der Auswahl eines Salons nur, wenn der Betrieb Einträge darin hat.
- Der Vorlageneditor zeigt den Standardtext in der Anrede des gewählten
  Standorts und nennt sie in der Seitenleiste.
- Die Lizenzseite hat das Layout der Fehlerseiten, spricht mit „du“ und nennt
  die Supportadresse aus `SWAYY_SUPPORT_EMAIL`. Dieselbe Adresse steht in den
  übrigen Seiten, die bisher `info@swayy.de` trugen. Die Seite 402 führt
  Plattform-Administratoren zurück in die Plattform.
- Der Containerstart meldet einen Fehler des Schritts „Oberadmin anlegen“ mit
  der Ursache aus der Ausgabe des Befehls und läuft weiter.
- Node-Version: `.nvmrc` nennt 22, `engines` in `package.json` verlangt
  ^22.22.2 oder ^24.15.0.

### Neues Mail-Design

- Alle Mails haben einen gemeinsamen, hochwertigen Rahmen: Überschrift je
  Mailart, Angaben als Tabelle, Links als Knöpfe, Fußbereich mit
  Adresse, Kontakt, Impressum und Datenschutz, Dunkelmodus, gut lesbar auf dem
  Handy. Gast-Mails tragen Name, Logo und Markenfarbe des Betriebs; Mails an
  Betriebe und von Swayy den Swayy-Auftritt.
- Bestätigungs- und Anmeldelink für Gäste sowie alle Swayy-Mails kommen jetzt
  mit HTML-Teil; nichts wird von außen geladen.
- Kampagnen-Mails tragen `List-Unsubscribe` mit Abmeldung per Klick (RFC 8058).
- Neue Einstellungen `SWAYY_MAIL_*` (Anrede der Swayy-Mails, Vorgabe du),
  `SWAYY_GUEST_LOGIN_LINK_MINUTES`, `SWAYY_GUEST_VERIFY_LINK_MINUTES`,
  `SWAYY_BILLING_CONFIRM_HOURS`.

### Anschluss an das Kundenpanel von bright color

swayy wird nach vipinvit.es der zweite Dienst im Kundenpanel
(panel.kundenberei.ch). Das Panel übernimmt Registrierung, Probe, Tarif, Sperre
und Kündigung neuer Betriebe.

- Bereitstellungs-Schnittstelle `/provisioning/v1` (Version 1): `info`,
  Betrieb anlegen und übernehmen, Stand, Freigabe, Sperre, Kündigung samt
  Rücknahme, Tarif mit Prüfung und Erzwingen, Anmeldelink, Löschen. Signiert mit
  HMAC, Drossel nach Fehlversuchen, Antworten je Aufrufkennung wiederholbar.
- Ein Datenbankfehler während eines Aufrufs kommt als 503 `database_unavailable`
  mit Satz im Vertragsformat an und steht im Serverlog. Das Panel wiederholt
  den Aufruf dann nach Plan. 409 `idempotency_busy` bleibt dem echten
  Kennungskonflikt vorbehalten.
- Betriebe mit Vertrag: Zustand und die Grenzen „Standorte“ und „Tische“ aus dem
  Panel, keine eigene Probefrist, Sperrseite mit Weg in den Kundenbereich.
- „Zum Dienst“ meldet den Inhaber über einen einmaligen Link an; „Tarif und
  Rechnungen“ (`/admin/tarif`) führt signiert zurück ins Panel.
- `/register` leitet auf die Bestellseite des Panels, sobald `PANEL_ORDER_URL`
  gesetzt ist.
- Neue Einstellungen `PROVISIONING_*`, `LOGIN_LINK_SECONDS`, `PANEL_BASE_URL`,
  `PANEL_ORDER_URL` mit Vorgaben und Grenzen; tägliches Aufräumen um
  `PROVISIONING_CLEANUP_TIME`.
- „Betrieb löschen“ und das Löschen aus dem Panel nutzen denselben Dienst und
  nehmen jetzt auch das Logo des Betriebs von der Platte.
- Meldung „Dieser Mandant ist gesperrt.“ nennt den nächsten Schritt.

## [1.134.8] – 2026-10-11

### Sicherheitsfix: Inhaber vor der Administration geschützt

Rolle ändern, Standorte beschneiden, aus dem Betrieb entfernen und Konto
löschen prüften nur die neue Rolle bzw. ob der letzte Inhaber betroffen ist.
Gab es zwei Inhaber, konnte die Administration (`users.roles.manage`) einen
davon zur Servicekraft herabstufen, aus dem Betrieb entfernen oder sein Konto
löschen und so den Betrieb übernehmen.

- Neue Regel in `App\Support\RoleAssignment::managementRefusal`: Wer eine
  Rolle nicht vergeben darf, nimmt sie auch niemandem. Sie gilt für alle vier
  Wege und folgt wie die Vergabe allein den Rollenrechten in
  `config/permissions.php`.
- Die Meldung nennt den Weg: „Einen Inhaber ändert oder entfernt nur ein
  Inhaber des Betriebs. Bitte einen Inhaber darum.“
- Die Teamseite zeigt für solche Mitglieder keine Rollenauswahl, keine
  Standortfreigabe und keine Knöpfe zum Entfernen oder Löschen.
- Inhaber verwalten weiter alle Mitglieder, die Administration weiter alle
  außer Inhabern.
- Tests: `tests/Feature/RoleAssignmentTest.php`.

### Sicherheitsfix: Namen von Tags und Kombinationen maskiert

Einige Skripte der Verwaltung setzten Namen, die das Team eingibt, per
`innerHTML` in die Seite. Wer Tags anlegen darf (`reservations.update`),
konnte einen Tag-Namen wie `<img src=x onerror=…>` speichern. Das Skript lief
dann bei allen, die das Reservierungsdetail oder die Einstellungen öffneten,
auch bei Inhabern. Dasselbe galt für Namen von Tischkombinationen und Tischen
in der Kombinationsliste des Tischplans (`tables.manage`).

- Betroffen waren die Tag-Auswahl im Reservierungsdetail, die Tag-Liste der
  Einstellungen und die Kombinationsliste im Tischplan. Diese Stellen setzen
  Namen und Farben jetzt über `esc()` ein.
- Board, Tischplan-Kacheln und Popups maskierten Namen schon vorher.
- Test: `tests/Feature/AdminScriptEscapingTest.php` prüft die drei Ansichten.

## [1.134.7] – 2026-10-11

### Sicherheitsfix: Online-Buchungen ordnen Gäste nur über die E-Mail-Adresse zu

Eine Online-Buchung fiel dem Gastprofil mit derselben Telefonnummer zu, wenn
keine Adresse passte. Zwei Folgen:

- Wer mit bekannter Nummer und neuer Adresse buchte, bekam den
  Bestätigungslink an die alte Adresse aus dem Profil. Alle anderen
  Buchungsmails und die Bestätigungsseite nannten die neue. Die Buchung blieb
  unbestätigt und verfiel; ein Klick auf den Link hätte eine Adresse
  bestätigt, die der Buchende nie angegeben hatte.
- Hatte das Profil keine Adresse, etwa nach einer telefonischen Buchung,
  rückte die eingegebene hinein. Ein Fremder mit der Nummer eines Gastes
  bekam so den Anmeldelink für dessen Kundenkonto und sah alle Buchungen des
  Gastes. Seine Buchung schrieb außerdem die Einwilligungen ins fremde Profil
  und widerrief damit die Newsletter-Einwilligung des Gastes.

Neu:

- Online-Buchungen, Salontermine, angenommene Wartelisten-Angebote und
  Veranstaltungen ordnen nur über die E-Mail-Adresse zu. Passt nur die
  Nummer, entsteht ein neues Profil. Das Personal sieht es im Gästeprofil
  unter „Mögliche Dublette“ und führt beide bei Bedarf zusammen.
- Reservierungsbuch, Telefon, Walk-in und Schnittstelle ordnen weiter auch
  über die Telefonnummer zu. Welche Wege das dürfen, steht in
  `SWAYY_GUEST_PHONE_MATCH_SOURCES` (Vorgabe
  `manual,phone,walk_in,api,phone_assistant`, „-“ für nur über die Adresse).
  Die Online-Buchung lässt sich dort nicht eintragen.
- Der Bestätigungslink geht an die Adresse aus der Buchung
  (`guest_email_snapshot`), wie alle anderen Buchungsmails.
- Der Klick bestätigt die Adresse im Profil nur, wenn sie mit der Adresse aus
  der Buchung übereinstimmt (Groß- und Kleinschreibung zählen nicht). Die
  Buchung selbst gilt in jedem Fall als bestätigt.
- Datenschutzerklärung Abschnitt 6, README und `.env.example` beschreiben die
  Zuordnung.
- Tests: `tests/Feature/OnlineGuestMatchingTest.php`,
  `tests/Unit/GuestProfileConfigTest.php`, auch mit anderen Quellenlisten als
  der Vorgabe.

**Beim Zusammenführen mit `new-ui`:** `GuestAuthService::sendVerification`
ist dort umgebaut. Nach dem Merge muss gelten: Die Methode bricht ab, wenn
`$reservation->guest_email_snapshot` leer ist, und versendet mit
`Mail::to($reservation->guest_email_snapshot, $name)`.

## [1.134.6] – 2026-10-10

### Sicherheitsfix: Rollenvergabe beim Einladen begrenzt

Wer Mitglieder einladen, aber keine Rollen verwalten darf, vergibt jetzt nur
Rollen, deren Rechte die eigene Rolle vollständig enthält. Bisher schloss die
Prüfung allein die Inhaberrolle aus. Die Betriebsleitung (`users.invite` ohne
`users.roles.manage`) konnte deshalb eine zweite eigene Mailadresse als
Verwaltung (`tenant_admin`, alle Rechte) einladen und sich so selbst
hochstufen, ebenso als Marketing mit dem Gäste-Export. Das galt für jede Rolle
mit `users.invite` ohne `users.roles.manage` und für beide Wege: Einladung an
eine neue Adresse und sofortige Mitgliedschaft für ein bestehendes Konto.

- Die Regel steht in `App\Support\RoleAssignment`. `App\Rules\AssignableRole`
  prüft sie beim Einladen und beim Ändern einer Rolle; die Rollenauswahl im
  Formular kommt aus derselben Regel.
- Inhaber und SaaS-Admins vergeben weiter jede Rolle, wer Rollen verwalten
  darf, jede außer Inhaber.
- Die Grenze folgt allein den Rollenrechten in `config/permissions.php`. Eine
  neue Rolle oder ein geändertes Recht wirkt ohne weitere Eintragung.
- Eine abgelehnte Rolle bekommt eine Meldung mit Grund und nächstem Schritt
  („Diese Rolle kannst du nicht vergeben, weil sie Rechte enthält, die deine
  eigene Rolle nicht hat …“). Unbekannte Rollen und die Inhaberrolle haben
  eigene Meldungen.
- Folge für bestehende Betriebe: Marketing lädt jetzt jemand mit
  Rollenverwaltung ein; der Betriebsleitung fehlt dafür `guests.export`.
- Tests: `tests/Feature/RoleAssignmentTest.php`, auch mit geänderten
  Rollenrechten. Handbuch (Anmelden & Rollen) und README beschreiben die Regel.

**Beim Zusammenführen mit `new-ui`:** Der dortige `UserManagementController`
baut `roleOptions` ebenfalls aus `assignableRoles()`. Nach dem Merge muss gelten:

- `assignableRoles()` gibt `RoleAssignment::assignable($user, $tenant)` zurück.
- `invite()` und `updateRole()` prüfen die Rolle mit
  `['required', new AssignableRole($request->user(), $tenant)]`. Die Regel
  `in:` entfällt und mit ihr der Eintrag `'role.in'` in den Meldungsarrays
  beider Methoden, weil `AssignableRole` die Meldung selbst liefert.
- `RoleAssignmentTest` läuft auch auf `new-ui` grün; der Formulartest prüft
  nur `value="…"` und passt damit zu den Radio-Buttons der neuen Oberfläche.

## [1.134.5] – 2026-10-10

### PostgreSQL-Testjob startet PHPUnit direkt

Der Job `tests-pgsql` ruft jetzt `vendor/bin/phpunit -c phpunit.pgsql.xml` auf.
`php artisan test` hängt selbst `phpunit.xml` als Konfiguration an; mit der
zweiten Angabe meldete PHPUnit eine Warnung und Exit-Code 1, obwohl alle Tests
bestanden. Deshalb blieb 1.134.4 ohne Docker-Image und wurde nie ausgeliefert.
Diese Fassung enthält die Änderungen von 1.134.4 vollständig.

## [1.134.4] – 2026-10-10

### Tests laufen auch gegen PostgreSQL

Die CI prüft die ganze Testsuite zusätzlich gegen PostgreSQL 17 mit PHP 8.4,
so wie swayy.de läuft (Job `tests-pgsql`, Konfiguration `phpunit.pgsql.xml`).
Das Docker-Image entsteht erst, wenn auch dieser Job grün ist. Die Anleitung
für den lokalen Lauf steht im README unter „Tests & Codequalität“.

### GoCardless-Webhook: Doppelprüfung mit `insertOrIgnore`

Der Webhook merkt sich jede Ereignis-ID, damit eine wiederholte Zustellung nur
einmal wirkt. Er trägt die ID jetzt mit `insertOrIgnore` ein und erkennt eine
schon bekannte ID daran, dass keine Zeile entsteht. Bisher löste eine bekannte
ID einen Datenbankfehler aus, den der Code abfing. Unter PostgreSQL macht so ein
Fehler eine umgebende Transaktion unbrauchbar. Im Betrieb läuft der Webhook
ohne Transaktion und arbeitete deshalb korrekt; jetzt bleibt er es auch, wenn
er einmal innerhalb einer Transaktion läuft.

### Testdaten passend zur Spaltenlänge

Ein Test legte Reservierungen mit 15 Zeichen langen Codes an, die Spalte fasst
12. SQLite prüft die Länge nicht, PostgreSQL schon. Der Test überlässt den Code
jetzt dem Modell, das ihn wie im Betrieb erzeugt.

## [1.134.3] – 2026-10-09

### Datumsfilter der Buchungsliste und des Exports geprüft

Ein unleserliches Datum in der Adresse der Buchungsliste oder des CSV-Exports
(`from`, `to`, `until`, `date`) brach bisher mit einem Serverfehler ab, weil die
Datenbank den Wert nicht als Datum lesen konnte. Solche Werte kommen von
manipulierten Adressen oder Sicherheitsscannern. Jetzt prüft die Anwendung die
Datumsgrenzen vorab und antwortet mit einer verständlichen Meldung, die das
erwartete Format nennt (JJJJ-MM-TT). Gültige Filter arbeiten unverändert.

Der Befund stammt aus einem lokalen Penetrationstest; eine SQL-Injection war es
nicht (die Werte gehen gebunden in die Abfrage), wohl aber ein unsauberer
Fehlerweg.

### Abhängigkeiten und Sicherheitsupdates

- Laravel 13.35.0, Sanctum 4.3.3; Pint 1.32.1, Pao 1.1.5, Collision 8.9.5 für die
  Entwicklung. Symfony bleibt auf 7.4, Guzzle auf 7.15. `composer audit` meldet
  nichts.
- Vite 8.3.2, laravel-vite-plugin 3.2.0, Tailwind CSS 4.3.3, die Schriften Inter
  und Fraunces 5.3.0.
- Sicherheitsfixes vom 09.10.2026 im Build-Werkzeug: `concurrently` 9.2.5 und
  `shell-quote` 1.12.0 (kritisch), `source-map-js` 1.2.2 (hoch). `npm audit`
  meldet nichts.
- GitHub Actions: `actions/checkout` 7.0.1, `actions/setup-node` 7.0.0,
  `docker/setup-buildx-action` 4.4.1, `docker/login-action` 4.6.0,
  `docker/metadata-action` 6.2.0, jeweils auf den Commit der Fassung festgelegt.

### Sicherheitstest-Kit unter `security/`

Das Werkzeug des lokalen Penetrationstests liegt als wiederholbares Kit im
Repository: Compose-Override, Seed mit zwei Testbetrieben, Prüfskript für
Anmeldezwang, Mandantentrennung, Rollen und CSRF sowie ZAP und Nuclei. Die
Anleitung steht in `security/README.md`. Eine neue `.dockerignore` hält den
Ordner aus dem Anwendungs-Image heraus; Pint lässt ihn aus.

## [1.134.2] – 2026-10-08

### Sicherheitsprüfung wieder lösbar: CSP passt zum Cap-Captcha

Seit der vollständigen Content-Security-Policy (1.129.1, 07.10.2026) konnte
niemand mehr online buchen: Das Captcha lud zwar, seine Browserprüfung brach aber
ab. Cap prüft den Browser mit einem Skript in einem srcdoc-iframe, das unsere
CSP erbt und `eval`/`new Function` aufruft – das blockierte die Richtlinie. Das
Widget wartete 20 Sekunden („instr_timeout") und lieferte kein Token; Gäste sahen
„Fehler. Erneut versuchen".

- **Ist das Cap-Captcha aktiv, ergänzt die Anwendung die CSP selbst** um den
  Cap-Server (`script-src`, `connect-src`), `'unsafe-eval'`,
  `'wasm-unsafe-eval'` und `worker-src 'self' blob:`. Der Server kommt aus
  `CAP_SERVER_URL`.
- `'unsafe-eval'` kostet wenig zusätzlichen Schutz, weil `script-src` ohnehin
  `'unsafe-inline'` erlaubt; dafür bleibt Caps Erkennung automatisierter Browser
  aktiv.
- Ist das Captcha aus, bleibt die Richtlinie eng.
- Die Hilfseinstellung `SWAYY_CSP_BASE` in der `.env` ist damit überflüssig.

## [1.134.1] – 2026-10-07

### „Max. Gäste" einer Sperrzeit wirkt in jedem Modus und auch je Raum

Eine Sperrzeit mit „Max. Gäste" begrenzte die Gästezahl nur, wenn der Betrieb
nach Plätzen oder gemischt bucht, und nur für den ganzen Betrieb. Im
Standardmodus „nach Tischen" und bei jeder Grenze für einen einzelnen Raum
wurde die Angabe gespeichert und blieb ohne Wirkung: Online und im Admin waren
weiter alle Tische buchbar.

- **Grenze für den ganzen Betrieb:** zählt in jedem Kapazitätsmodus die
  Personen aller aktiven Reservierungen, die sich mit dem gewünschten Zeitraum
  überschneiden. Ist sie erreicht, ist die Zeit nicht mehr buchbar („alle
  Plätze vergeben"). Im Modus „nach Plätzen" gilt zusätzlich wie bisher die
  feste Grenze je Zeitfenster.
- **Grenze für einen Raum:** zählt nur Reservierungen an Tischen dieses Raums
  und begrenzt nur Buchungen in diesem Raum. Die automatische Tischwahl weicht
  in andere Räume aus; ein von Hand gewählter Tisch im vollen Raum wird mit
  „alle Plätze vergeben" abgelehnt. Der Tischplan zeigt die Tische dieses Raums
  als gesperrt, im Admin und auf der Buchungsseite.
- **Umbuchen:** Die eigene Reservierung zählt beim Verschieben nicht gegen die
  Grenze.
- **Salons:** Jeder Termin zählt als eine Person. Eine Grenze für den ganzen
  Betrieb begrenzt damit die gleichzeitigen Termine, beim Buchen und beim
  Verschieben, mit eigener Meldung „alle Termine vergeben".
- **Einstellungen:** Eine Sperrzeit mit „Max. Gäste" lässt sich jetzt auch für
  einen einzelnen Raum und im Modus „nach Tischen" speichern.

## [1.134.0] – 2026-10-07

### Kalender beginnt am ersten Saisontag

Ist eine buchbare Saison gesetzt, lässt sich im Kalender der Buchungsseite erst
ab dem ersten Saisontag ein Datum wählen, und er endet am letzten buchbaren Tag im
Buchungshorizont. Gebucht werden kann weiter schon heute – nur eben für Tage in
der Saison. Ein Weihnachtsmarkt ab dem 23. November zeigt im Oktober also direkt
den 23. November als ersten wählbaren Tag.

- Gilt auch für die Umbuchungsseite.
- Ohne Saison bleibt der Kalender wie bisher (heute bis Buchungshorizont).
- Liegen zwischen mehreren Saisons Lücken, bleiben diese Tage wählbar und zeigen
  den freundlichen Saison-Hinweis mit Sprung-Knopf.

## [1.133.1] – 2026-10-07

### Saison-Hinweis: Buchen geht schon jetzt

Der Hinweis außerhalb der Saison lautete „Reservierungen nehmen wir wieder ab
dem 23. November entgegen" und klang, als ließe sich erst ab dann buchen. Gebucht
werden kann aber jederzeit – nur der gewählte Tag liegt außerhalb der Saison.

- Neuer Text: „An diesem Tag haben wir geschlossen. Reservieren können Sie schon
  jetzt – wählen Sie einfach einen Tag ab dem 23. November." (Ton Sie/du)
- Knopf „Zum 23. November" stellt den ersten buchbaren Tag direkt im Formular
  ein, sofern er im Buchungshorizont liegt.

## [1.133.0] – 2026-10-07

### Buchbare Saison für Saisonbetriebe

Saisonbetriebe legen jetzt fest, in welchen Zeiträumen online gebucht werden
kann, statt die geschlossene Zeit mit vielen Sperren auszuschließen. Mehrere
wiederkehrende Fenster je Standort sind möglich (z. B. Sommersaison und
Weihnachtsmarkt), auch über den Jahreswechsel.

- **Einstellung „Buchbare Saison"** (neben den Sperrzeiten): „Von Tag/Monat bis
  Tag/Monat", gilt jedes Jahr. Ohne Eintrag bleibt das ganze Jahr buchbar.
- **Außerhalb der Saison** nimmt die Online-Buchung keine Reservierung an und
  zeigt dem Gast einen warmen Hinweis mit dem nächsten Saisonstart.
- Sperrzeiten gelten weiter als Ausnahmen innerhalb der Saison; das Personal
  kann eine Buchung außerhalb der Saison von Hand übersteuern.

## [1.132.0] – 2026-10-07

### Sperrzeiten: klar bedienbar und ohne stille Fehleingaben

Eine gemeinte Betriebsschließung ließ sich versehentlich als „Raum X, weniger
Gäste" anlegen und wirkte dann gar nicht, ohne jeden Hinweis – genau so war bei
einem Betrieb eine Schließung eingetragen, und man konnte trotzdem buchen. Das
Formular führt jetzt verständlich durch die Auswahl.

- **Klares Formular:** zuerst der Bereich („Ganzer Betrieb" oder ein Raum), dann
  die Art („Komplett geschlossen" oder „Weniger Gäste als sonst"). „Weniger
  Gäste" steht nur dort, wo es wirkt – beim ganzen Betrieb und wenn nach Plätzen
  gebucht wird; sonst ausgegraut samt Hinweis.
- **Keine stillen Fehleingaben:** Eine Gästezahl-Begrenzung für einen einzelnen
  Raum oder im Modus „nach Tischen" wird mit einer verständlichen Meldung
  abgelehnt, die den nächsten Schritt nennt.
- **Bestehende wirkungslose Sperren** erscheinen in der Liste mit der Markierung
  „wirkt nicht", damit sie auffallen und sich korrigieren lassen.

## [1.131.2] – 2026-10-07

### Reservierung mit eigener Dauer legt wieder an

Das Reservierungsformular schickt jedes Feld als Text. Eine eingetragene Dauer
kam dadurch als Zeichenkette bis in die Zeitberechnung und ließ das Anlegen mit
einem Serverfehler (500) abbrechen. Die „integer"-Regel der Validierung prüft
den Wert, wandelt ihn aber nicht um.

- Die Dauer wird beim Anlegen einer Reservierung als Zahl behandelt.
  Reservierungen mit eigener Dauer gehen wieder durch.

## [1.131.1] – 2026-10-07

### Großgruppen-Hinweis nennt die passende Personenzahl

Die Buchungsseite zeigt höchstens neun Personen-Knöpfe (von der kleinsten
erlaubten Gruppe an). Lässt ein Betrieb hinten mehr zu – etwa 30 für
Kombinationen über die interne Maske –, richtete sich der „Mehr"-Hinweis nach
diesem rohen Maximum und nannte eine zu hohe Zahl.

- Die Schwelle folgt jetzt der letzten wählbaren Personenzahl. Bei Knöpfen bis
  10 lautet der Hinweis „ab 11 Personen".

## [1.131.0] – 2026-10-07

### Große Gruppen bekommen einen warmen Weg zur Anfrage

Hinter der größten online buchbaren Personenzahl steht jetzt ein „Mehr"-Knopf.
Ein Klick deckt einen freundlichen Hinweis auf: Für größere Runden genügt eine
kurze E-Mail an den Betrieb, der übrige Teil des Formulars tritt dafür zurück.

- **Neue Einstellung je Standort** unter Buchungsregeln › „E-Mail für große
  Gruppen". Steht dort eine Adresse, erscheint der „Mehr"-Knopf; leer blendet
  ihn aus.
- **Schwelle richtet sich nach „Max. Personen online".** Der Hinweis nennt
  automatisch die nächste Gruppengröße (etwa „ab 11 Personen") und übernimmt
  den Ton aus der Anrede (Sie/du).
- **E-Mail mit Betreff** „Gruppenanfrage – <Standort>", damit die Anfrage beim
  Betrieb gleich zugeordnet ist.

## [1.130.3] – 2026-10-07

### Antwortadresse: Schlüssel samt abschließendem Semikolon annehmen

`postal default-dkim-record` beendet den Eintrag mit `;`. Wer den Wert hinter
`p=` herauskopiert, bekommt das Semikolon mit, und der Schlüssel war dann
unlesbar: Jede Gästeantwort wäre mit 401 abgewiesen worden. Beim Scharfschalten
auf swayy.de ist genau das aufgefallen.

- `SWAYY_GUEST_MAIL_RELAY_PUBLIC_KEY` behält vom nackten p=-Wert nur die
  base64-Zeichen. Ein abschließendes `;`, Anführungszeichen und Umbrüche stören
  nicht mehr.
- Tests mit dem exakten Format aus Postal (Eintrag mit `;` am Ende, p=-Wert mit
  `;`, Wert in Anführungszeichen).

## [1.130.2] – 2026-10-07

### Antwortadresse: Signatur so prüfen, wie Postal sie schickt

Der Abgleich mit dem laufenden Postal (3.3.7) zeigte zwei Abweichungen, die
jede echte Gästeantwort mit 401 abgewiesen hätten. Beide sind behoben, bevor die
Antwortadresse scharf geschaltet wird.

- **Richtige Kopfzeile:** Postal schickt die SHA-256-Signatur in
  `X-Postal-Signature-256`; `X-Postal-Signature` trägt die SHA-1-Signatur.
  Geprüft wird jetzt die zum eingestellten Verfahren passende Kopfzeile
  (Vorgabe SHA-256). Neue Einstellung `SWAYY_GUEST_MAIL_RELAY_SIGNATURE_HEADER`,
  leer heißt: passend zum Verfahren. Ein unbekanntes Verfahren meldet das Log und
  fällt auf SHA-256 zurück.
- **Schlüssel wie Postal ihn ausgibt:** `SWAYY_GUEST_MAIL_RELAY_PUBLIC_KEY`
  nimmt den Wert hinter `p=` aus `postal default-dkim-record`, den ganzen
  DKIM-Eintrag oder einen PEM-Block. Lässt sich der Schlüssel nicht lesen,
  nennt eine Warnung im Log die Variable und den richtigen Wert.
- Tests bilden den Aufruf von Postal nach: Format `RawMessage`, Body als JSON,
  base64 mit Zeilenumbrüchen, beide Signaturkopfzeilen.

## [1.130.1] – 2026-10-07

### Bezahlte Betriebe werden nicht mehr von einer alten Testfrist ausgesperrt

Wechselte ein Betrieb vom Test- auf einen bezahlten Tarif, blieb sein altes
`trial_ends_at` stehen. Lief diese Frist ab, sperrte die Anwendung den
zahlenden Betrieb aus (Weiterleitung auf die Seite "Testphase abgelaufen"),
und ein erneutes Setzen des Tarifs half nicht, weil die Frist blieb.

- **Ein bezahlter Tarif unterliegt keiner Testfrist mehr.** Ein Betrieb auf
  einem Tarif ohne Testtage wird nie wegen einer abgelaufenen Frist gesperrt;
  ein dadurch faelschlich gesperrter Betrieb wird beim naechsten Aufruf wieder
  aktiv geschaltet.
- **Der Tarifwechsel richtet die Frist am Tarif aus:** bezahlter Tarif ohne
  Frist, Testtarif mit frischer Frist, und der Betrieb wird aktiv. So greift
  das Speichern des Tarifs sofort.

## [1.130.0] – 2026-10-07

### Antwortadresse über Swayy: Gästeantworten landen im Verlauf und beim Betrieb

Aufbauend auf der direkten Antwortadresse (1.129.0) kann jeder Betrieb eine
Swayy-eigene Antwortadresse nutzen. Gäste antworten an
`<slug>+<code>.<hmac>@<Antwort-Domain>`; Swayy nimmt die Antwort über Postal an,
ordnet sie der Buchung zu, legt sie im Buchungsverlauf und Gästeprofil ab und
leitet sie an den Betrieb weiter. Antworten des Betriebs gehen per Reply-To
direkt an den Gast.

- **Opt-in je Betrieb** unter Einstellungen › E-Mails an Gäste, Vorgabe aus.
  Ohne Aktivierung, ohne eingerichtete Domain oder bei Mails ohne Buchungsbezug
  gilt weiter die direkte Antwortadresse aus 1.129.0.
- **Eingangs-Webhook** `POST /webhooks/postal`: prüft die Postal-Signatur,
  ordnet über einen HMAC aus dem Reservierungscode der Buchung zu und erkennt
  Doppelzustellungen, automatische Mails und zu große Nachrichten.
- **Zuordnung und Weiterleitung:** Passt nur der Slug, geht die Mail mit Vermerk
  „nicht zugeordnet“ an den Betrieb; bei unbekanntem Slug bleibt ein
  Protokolleintrag. Anhänge gehen an den Betrieb, bei Swayy stehen Text und
  Anhang-Metadaten (Name, Größe, Typ).
- **Datenschutz:** Die Antworten hängen an Buchung und Gast; Löschung und
  Anonymisierung greifen mit. Die Datenschutzerklärung führt die neue
  Verarbeitung (Abschnitt 9).
- **Alles einstellbar** in `config/swayy.php` → `guest_mail_relay`: Domain,
  HMAC-Länge, Trenner, Public Key, Signaturverfahren, Größengrenze,
  Betreff-Präfix, Schleifen-Marker, Ratengrenze.
- Die Subdomain mit MX auf Postal, die Postal-Eingangsroute und der Public Key
  werden beim Betreiber eingerichtet. Bis die Domain gesetzt ist, bleibt das
  Verhalten wie in 1.129.x.

## [1.129.1] – 2026-10-07

### Härtung der Sicherheitskopfzeilen

Ein lokaler ZAP-Vollscan (angemeldet, aktiv, über 6.500 Adressen) und eine
eigene Prüfung fanden keine hohe Lücke und keine Verletzung der
Mandantentrennung. Offen blieben Punkte bei den Antwort-Kopfzeilen, die hiermit
geschlossen werden.

- **Vollständige Content-Security-Policy** statt nur `frame-ancestors`:
  `default-src 'self'`, dazu `base-uri`, `form-action`, `object-src 'none'`,
  `img-src`/`font-src` mit `data:`, `connect-src` und `frame-src`. Das schließt
  die ZAP-Funde „Wildcard“ und „fehlendes Fallback“. `script-src`/`style-src`
  behalten `'unsafe-inline'`, weil die Oberfläche Inline-Handler und -Stile
  nutzt; eine strengere Fassung über Nonces ist ein eigener Umbau. Die
  Richtlinie steht als Einstellung `SWAYY_CSP_BASE` (Vorgabe in
  `config/swayy.php`), die Middleware hängt nur `frame-ancestors` an – `'none'`
  für Verwaltung und Anmeldung, `*` für Buchungsseiten und Widgets.
- **Sicherheitskopfzeilen auch für statische Dateien:** nginx setzt
  `X-Content-Type-Options: nosniff` und (über TLS) HSTS jetzt auch auf CSS, JS,
  Schriften und Bilder, die es direkt ausliefert. Dynamische Antworten bleiben
  Sache der Middleware, damit kein Header doppelt steht.
- **Keine PHP-Version mehr im Header:** `expose_php = Off` entfernt
  `X-Powered-By` aus jeder Antwort.

## [1.129.0] – 2026-10-06

### Antworten von Gästen landen beim Betrieb

Antwortete ein Gast auf eine Mail aus Swayy, ging die Antwort an die
Absenderadresse der Plattform und erreichte niemanden. Jetzt trägt jede Mail an
Gäste die Antwortadresse des Betriebs als Reply-To. Absender bleibt die Adresse
der Plattform, damit SPF und DKIM passen; ein eigenes SMTP je Betrieb ist dafür
unnötig.

- **Neue Karte „E-Mails an Gäste“** unter Einstellungen › Allgemein:
  Absendername und Antwortadresse, mit verständlichen Meldungen bei
  ungültigen Eingaben. Die Karte zeigt, was ohne eigene Angabe gilt, und
  warnt, wenn Antworten niemanden erreichen würden.
- **Ohne eigene Angabe** gilt zuerst die E-Mail des Standorts aus den
  Stammdaten, danach die Adresse für Betreiber-Benachrichtigungen. Als
  Absendername erscheint der Name des Standorts. Beide Reihenfolgen sind
  einstellbar (`SWAYY_GUEST_MAIL_REPLY_TO_FALLBACKS`,
  `SWAYY_GUEST_MAIL_FROM_NAME_FALLBACKS`).
- **Gilt für alle Mails an Gäste:** Buchungs- und Statusmails, Erinnerungen,
  Tischänderung, Warteliste, Event-Buchungen, Marketing sowie Bestätigungs-
  und Anmeldelink.
- **Benachrichtigung über eine neue Buchung:** Antwortet der Betrieb darauf,
  geht die Mail direkt an den Gast (`SWAYY_GUEST_MAIL_OWNER_REPLY_TO_GUEST`,
  Vorgabe an).
- Datenschutzhinweise ergänzt: Antworten gehen an den Betrieb.

## [1.128.6] – 2026-10-06

### Freigabe von Hand: Gäste hören nach dem Bestätigungsklick von uns

Verlangt ein Standort die Bestätigung der E-Mail-Adresse und gibt er Buchungen
selbst frei, bekam der Gast nach dem Klick auf den Bestätigungslink bisher
keine Mail. Die Eingangsbestätigung wurde beim Anlegen zurückgehalten, weil die
Adresse noch offen war, und danach nie verschickt. Erst die Freigabe durch den
Betrieb brachte die erste Nachricht, mitunter Tage später.

- **Nach dem Klick kommt die Eingangsbestätigung,** genau einmal, auch wenn
  der Link ein zweites Mal geöffnet wird oder ein Mailscanner ihn vorher
  abruft.
- **Der Gast erfährt an jeder Station, dass das Team persönlich entscheidet:**
  auf der Seite nach dem Absenden, auf der Seite nach dem Klick und in der
  Mail. Die Seite nach dem Absenden sagt bei Freigabe von Hand, dass der Klick
  die Anfrage zum Betrieb bringt; bei Sofortbestätigung bleibt es bei
  „erst dann ist Ihr Tisch reserviert“.
- **Neue Vorgabe für die Mail „Anfrage eingegangen“** in Du- und Sie-Form:
  freundlicher Ton, alle Eckdaten der Buchung und der Link zum Ansehen oder
  Zurückziehen. Eigene Vorlagen eines Betriebs bleiben unverändert.
- Die Regel „Betrieb gibt selbst frei“ steht an einer Stelle
  (`LocationSettings::freigabeVonHand()`) und gilt für Anlegen und Klick
  gleichermaßen.

## [1.128.5] – 2026-10-06

### Einstellungsseite: Fehlermeldungen kommen an

Die Formulare der Einstellungsseite speichern per fetch. Lehnte der Server
eine Eingabe ab, antwortete Laravel mit einer Weiterleitung, der die Seite still
folgte; sie meldete dann „Gespeichert ✓“, und die eigentliche Meldung ging
verloren. Fragt eine Seite der Verwaltung nach JSON, antwortet der Server jetzt
auch im Fehlerfall mit JSON. Das gilt für alle Formulare der Seite und
ebenso für die übrigen Verwaltungsseiten, die per fetch speichern.

- **Die Meldung bleibt am Formular stehen,** bis es erneut abgeschickt wird,
  und die betroffenen Felder sind markiert. Unten rechts erscheint sie
  zusätzlich kurz eingeblendet.
- **„Gespeichert“ meldet die Seite nur, wenn der Server das Speichern
  bestätigt.** Kommt keine verwertbare Antwort, sagt sie, dass die Seite neu
  geladen und die Änderung geprüft werden sollte.
- **Jede Meldung ist deutsch und nennt den nächsten Schritt:** deutsche
  Feldnamen in den Prüfmeldungen, eigene Texte für abgelaufene Anmeldung oder
  Sitzung, fehlende Berechtigung, gelöschte Einträge, zu große Dateien, zu
  viele Anfragen, Serverfehler und Verbindungsabbrüche. Einzelheiten
  unerwarteter Fehler stehen nur im Log.
- Stripe, PayPal und seven.io nennen genau, welche Angabe fehlt und wo sie zu
  finden ist. Sperrzeiten, Tischsperren und neue Tische mit einem Raum oder
  Tisch eines anderen Standorts erklären sich ebenfalls. Tags und die
  Raumgröße zeigen den Grund einer Ablehnung.

### Webhooks: Endpunkt bleibt bei gestörter Namensauflösung eingeschaltet

Lässt sich der Servername eines Endpunkts gerade nicht auflösen, zählt das als
Fehlversuch: Die Zustellung wird später wiederholt, und der Endpunkt bleibt
eingeschaltet. Bisher schaltete schon eine kurze Störung der Namensauflösung
den Endpunkt ab. Lehnt die Zielprüfung die Adresse selbst ab, etwa weil sie in
ein internes Netz führt, schaltet sich der Endpunkt wie bisher sofort ab.

- **Das Zustellprotokoll nennt den Grund,** wenn nichts bei der Gegenstelle
  ankam: pausierter Endpunkt, abgelehnte Adresse, nicht auflösbarer Name,
  Gegenstelle nicht erreichbar.
- **Nach dem letzten Versuch endet der Job.** Ein endgültig gescheitertes
  Ereignis steht im Zustellprotokoll und erscheint nicht mehr zusätzlich unter
  den fehlgeschlagenen Jobs.
- **Neue Einstellungen,** bisher fest im Code: `SWAYY_WEBHOOK_TIMEOUT`
  (10 Sekunden), `SWAYY_WEBHOOK_TRIES` (5), `SWAYY_WEBHOOK_BACKOFF`
  (60,300,1800,7200), `SWAYY_WEBHOOK_DISABLE_AFTER` (20 gescheiterte
  Ereignisse in Folge), `SWAYY_WEBHOOK_RESPONSE_LIMIT` (2000 Zeichen der
  Antwort im Protokoll) und `SWAYY_WEBHOOK_LOG_ENTRIES` (25 Einträge im
  Zustellprotokoll der Webhook-Seite). Ein ungültiger Wert legt nichts lahm:
  Es gilt die Voreinstellung oder die nächste Grenze, und eine Warnung im Log
  nennt die Variable. Die Hinweise auf der Webhook-Seite folgen den
  Einstellungen.

## [1.128.4] – 2026-10-05

### Sicherheitsupdates für Laravel und Flysystem, feste Stände im Build

Zwei Abhängigkeiten stehen jetzt auf der kleinsten Version mit den aktuellen
Sicherheitskorrekturen. Geändert hat sich dafür nur `composer.lock`.

- **laravel/framework 13.15.0 → 13.30.0** (CVE-2026-102279), Korrektur der
  Fehlerseite im Debug-Modus.
- **league/flysystem 3.34.0 → 3.35.3** (CVE-2026-102601), Korrektur in der
  Pfadprüfung.

Für Fremdcode in Build und Entwicklung gelten feste Regeln:

- **CI:** Jede GitHub Action steht auf einem festen Commit, die Version steht als
  Kommentar dahinter. Der `GITHUB_TOKEN` hat im Workflow Leserechte auf den
  Code, der Docker-Job zusätzlich das Schreibrecht für die Registry.
- **Wartezeit für neue Versionen:** Dependabot schlägt Versions-Updates erst
  vor, wenn eine Version sieben Tage veröffentlicht ist (`cooldown` in
  `.github/dependabot.yml`); Sicherheitsupdates kommen sofort. npm löst neue
  Versionen ab npm 11.10 ebenfalls erst nach sieben Tagen auf
  (`min-release-age` in `.npmrc`). `npm ci` installiert weiter genau die
  Versionen aus `package-lock.json`.
- `SupplyChainSettingsTest` prüft diese Regeln bei jedem CI-Lauf.

## [1.128.3] – 2026-10-05

### MailWizz-Anbindung: dieselbe Zielprüfung wie bei Webhooks

Ausgehende Anfragen an die MailWizz-Adresse laufen jetzt über dieselbe
Zielprüfung wie Webhooks. Die API-URL muss mit `https://` beginnen und auf eine
öffentlich erreichbare Adresse zeigen. Geprüft wird beim Speichern, beim
Verbindungstest und vor jeder Übertragung eines Gastes. Jede Anfrage geht
genau an die geprüfte Adresse und folgt keiner Weiterleitung.

**Besteht eine gespeicherte Adresse die Prüfung nicht mehr,** steht die
Anbindung auf „Fehler“, und die Einstellungsseite nennt den Grund. Weitere
Übertragungen ruhen, bis die Einstellungen neu gespeichert sind; dabei wird die
Adresse erneut geprüft. Lässt sich der Servername nur vorübergehend nicht
auflösen, versucht der Job es später noch einmal, und die Anbindung bleibt
eingeschaltet.

**Die Meldungen nennen Grund und nächsten Schritt:** fehlendes https,
Zugangsdaten in der Adresse, nicht auflösbarer Name, internes Netz. Der
Verbindungstest unterscheidet außerdem Weiterleitung, abgelehnten API-Key und
unbekannte Liste. Ein Fehler beim Speichern erscheint jetzt auch auf der
Einstellungsseite; bisher meldete sie in diesem Fall „Gespeichert“.
Webhook-Endpunkte nutzen dieselbe Prüfregel und zeigen dieselben Meldungen.

**Die Prüfung selbst ist enger gefasst.** Als öffentlich gilt eine Adresse,
wenn sie laut IANA-Verzeichnis global geroutet wird. Servernamen mit Zeichen
außerhalb eines DNS-Namens lehnt sie ab, damit Prüfung und HTTP-Client
denselben Host sehen. Beides gilt auch für Webhooks.

**Neue Einstellungen:**

- `SWAYY_OUTBOUND_ALLOWED_NETWORKS` gibt Netze frei, die ausgehende Anfragen
  trotzdem erreichen dürfen, etwa eine MailWizz-Installation im internen Netz
  einer Selbstinstallation. Voreinstellung: leer, also nur öffentliche Ziele.
- `SWAYY_NEWSLETTER_TIMEOUT` (10 Sekunden), `SWAYY_NEWSLETTER_TRIES` (3) und
  `SWAYY_NEWSLETTER_BACKOFF` (60,600) standen bisher fest im Code. Ein
  ungültiger Wert legt nichts lahm: Es gilt die Voreinstellung oder die
  nächste Grenze, und eine Warnung im Log nennt die Variable.

## [1.128.2] – 2026-10-05

### Sicherheitsupdates für vier Abhängigkeiten

Die Sicherheitsscanner meldeten bekannte Lücken in Guzzle, CommonMark,
shell-quote und PostCSS. Jedes Paket steht jetzt auf der kleinsten Version, die
die gemeldeten Lücken schließt. Geändert haben sich nur die Lockfiles.

- **guzzlehttp/guzzle 7.11.1 → 7.15.2**, dazu guzzlehttp/psr7 2.11.0 → 2.13.0
  und guzzlehttp/promises 2.5.0 → 2.5.1, die Guzzle 7.15.2 voraussetzt
  (CVE-2026-69246). curl dekodierte Prozentzeichen im Host einer Anfrage
  selbst und verband sich mit dem Ergebnis. Das betraf
  die Zielprüfung der Webhooks: Sie löst den Namen so auf, wie er geschrieben
  steht, und nagelt die Anfrage auf die geprüften Adressen fest. Ein Host mit
  Prozentzeichen konnte je nach Resolver trotzdem bei einer anderen Adresse
  landen. Guzzle 7.15.2 lehnt solche Hosts vor jeder Verbindung ab.
- **league/commonmark 2.8.2 → 2.10.2.** Präpariertes Markdown konnte die
  Rechenzeit quadratisch wachsen lassen, und in der Attributes-Erweiterung ließ
  sich der Filter für `on*`-Attribute umgehen. Swayy rendert Markdown nur für
  Impressum, Datenschutz und AGB, die der Betreiber selbst pflegt, und bindet
  keine der betroffenen Zusatzerweiterungen ein.
- **concurrently 9.2.1 → 9.2.4** bringt shell-quote 1.9.0 mit (vorher 1.8.3).
  In 1.8.3 maskierte `quote()` keine Zeilenumbrüche, und `parse()` lief
  quadratisch. concurrently startet nur die lokale Entwicklungsumgebung
  (`composer dev`).
- **postcss 8.5.15 → 8.5.23**, dazu nanoid 3.3.12 → 3.3.18. Ein
  `sourceMappingURL`-Kommentar im CSS konnte `.map`-Dateien außerhalb des
  Projekts lesen. Der erste Fix in 8.5.18 griff nur mit gesetztem `from`,
  vollständig ist er ab 8.5.23. PostCSS verarbeitet beim Bau der Assets nur das
  eigene CSS.

Dazu ein Test, der nachts und vormittags fehlschlug: `TableSharingTest` legte
Walk-ins zur echten Uhrzeit an und landete zwischen 23 und 12 Uhr außerhalb der
Öffnungszeiten der Testeinrichtung. Er läuft jetzt mit fester Uhr um 19 Uhr.

## [1.128.1] – 2026-09-18

Auslieferung von 1.128.0. Dort brach der Bau an einer Formatierungsregel ab, ein
Abbild ist nie entstanden; inhaltlich ist diese Fassung dieselbe.

Dazu ein Test, der nur donnerstags und freitags fehlschlug: Er wählte „heute plus
zwei Tage“ und landete damit am Wochenende — für das die Testeinrichtung keine
Öffnungszeiten anlegte. Sie entstehen jetzt für alle Wochentage.

## [1.128.0] – 2026-09-18

### Spamschutz für alle öffentlichen Formulare

Jedes Formular, das ohne Anmeldung erreichbar ist, löst etwas aus: eine Mail an
eine fremde Adresse, eine SMS, einen belegten Reservierungsplatz, einen
Anmeldeversuch. Davor stand bisher ein verstecktes Feld, das automatische
Skripte ausfüllen und Menschen leer lassen. Es fängt die einfachen Fälle ab.

Dazu kommt jetzt **Cap**, ein selbst gehosteter Proof-of-Work-CAPTCHA. Der
Browser rechnet eine kleine Aufgabe, bevor das Formular abgeschickt werden darf.
Für den Besucher bleibt es bei einem Klick auf „Ich bin ein Mensch“ — die
Rechnung läuft im Hintergrund, ohne Bilderrätsel und ohne verzerrte Schrift. Wer
massenhaft Formulare abschickt, zahlt dafür Rechenzeit.

Geschützt sind Reservierung und Terminbuchung, Eventbuchung, Warteliste,
Anmeldelink fürs Gastkonto, Kontakt, Registrierung, Anmeldung und „Passwort
vergessen“. Formulare, die nur über einen Einmal-Token aus einer Mail erreichbar
sind — Stornierung, Umbuchung, Feedback, Einladung, Passwort-Reset — bleiben
ohne CAPTCHA: Ihre Adresse ist unratbar, und wer dort ankommt, will meist gerade
etwas absagen.

**Eingerichtet wird es über vier Angaben in der `.env`** (`CAP_ENABLED`,
`CAP_SERVER_URL`, `CAP_SITE_KEY`, `CAP_SECRET_KEY`). Fehlt eine davon, bleibt der
Schutz aus — ein halb eingerichteter CAPTCHA soll kein Formular blockieren. Jedes
Formular lässt sich einzeln abschalten.

**Wenn der Cap-Server schweigt,** weist die Anwendung die Anfrage ab und sagt,
dass die Prüfung gerade nicht erreichbar ist. Für den Störfall gibt es
`CAP_FAIL_OPEN=true`: Dann laufen Anfragen ungeprüft durch, und jede einzelne
davon steht als Fehler im Log. Ein Token, den der Cap-Server ausdrücklich
abgelehnt hat, bleibt auch dann abgelehnt — sonst käme man mit Unsinn durch,
indem man die Ablehnung provoziert.

**Datenschutz:** Widget und WebAssembly kommen vom eigenen Cap-Server, der
pako-Entpacker aus dem eigenen öffentlichen Verzeichnis. Die Voreinstellung des
Widgets wäre ein öffentliches CDN gewesen — damit hätte jede Buchungsseite die
IP-Adresse ihrer Gäste an einen Dritten weitergereicht. Die Datenschutzerklärung
hat dafür einen eigenen Abschnitt bekommen, die bisherige Zusage „keine externen
Inhalte“ ist entsprechend präzisiert.

Zwei Tests wachen mit: Einer meldet jedes neue öffentliche Formular, das ohne
Schutz dazukommt, der andere hält Wache und Widget auf denselben Namen — sonst
löst ein Besucher eine Aufgabe, die niemand prüft, oder wird geprüft, ohne eine
Aufgabe zu bekommen.

## [1.127.1] – 2026-08-23

Die Anwendung verlangt jetzt selbst HTTPS für ein Jahr im Voraus (nur über eine
verschlüsselte Verbindung gesendet, ohne Subdomains und ohne Voreintrag – beides
ist eine Einbahnstrasse und gehört entschieden, nicht mitgeliefert). Damit
braucht es dafür keinen Eintrag mehr im vorgelagerten Webserver.

## [1.127.0] – 2026-08-23

### Sicherheitsprüfung: Schutz gehört in die Anwendung

Eine Prüfung der ganzen Anwendung gegen die üblichen Angriffsklassen. Das
meiste hat gehalten – Mandantentrennung, SSRF-Schutz beim Webhook-Versand,
Uploads, Formelinjektion in CSV-Exporten, Escaping in Mails und Widgets,
Drosselung der Anmeldung. Fünf Punkte sind nachgezogen.

**Der Klickschutz lag ausserhalb der Anwendung – und legte die Einbett-Widgets
still.** Er kam vom vorgelagerten Webserver, pauschal für alles. Zwei Folgen:
Wer die Anwendung selbst betreibt, hatte gar keinen – auch nicht im
Adminbereich, wo Stornierung und Erstattung liegen. Und die Einbett-Skripte
(`embed.js`, `popup.js`) bauen genau das iframe auf, das derselbe Header
verbot: Bei jedem Kunden, der sie eingebunden hat, blieb die Fläche leer.

Die Anwendung setzt die Header jetzt selbst und unterscheidet dabei:
Adminbereich, Anmeldung und alle Seiten mit Zugriffstoken verbieten die
Einbettung, die öffentlichen Buchungsseiten und die Widget-Skripte erlauben sie
ausdrücklich.

**Die Uploadgrenzen der Anwendung lagen bis zum Fünfundzwanzigfachen über denen
des Servers.** Erlaubt waren 8 MB je Anhang, 4 MB je Eventbild und 50 MB je
Kontoimport – PHP verwarf alles über 2 MB, bevor die Anwendung die Datei
überhaupt sah. Die Meldung lautete dann „Bitte eine Datei wählen", oberhalb von
8 MB verschwand der ganze Vorgang samt Sicherheitsmerkmal und die Seite meldete
eine abgelaufene Sitzung. Alle Schichten stehen jetzt auf demselben Wert; der
Kontoimport nimmt 20 MB, weil so viel auch wirklich durchgeht.

**Der Schutz gegen umgelenkte Namensauflösung war unvollständig.** Die
Webhook-Adresse wurde vor dem Versand geprüft, danach löste der Aufruf den
Namen selbst noch einmal auf – dazwischen kann eine Angreiferdomain auf eine
interne Adresse umschwenken. Der Aufruf hält jetzt genau die Adressen fest, die
geprüft wurden.

**Der Anmeldelink für das Gästekonto war der einzige Zugang ohne Drosselung.**

**Und das Sitzungsmerkmal ist jetzt ausdrücklich auf „nur über HTTPS" gesetzt**
statt es dem Zufall des Anfrageschemas zu überlassen; der Webserver verlangt
zusätzlich HTTPS für ein Jahr im Voraus.

## [1.126.0] – 2026-08-23

### Die Erstattung, die die nächste blockierte

Drei Durchsichten über die vorige Version. Sie haben drei Fehler gefunden, die
erst mit ihr entstanden sind – alle drei auf dem Geldweg, alle drei an derselben
Stelle: der automatischen Rückzahlung eines Betrags, der nicht zur Anzahlung
passt.

**Diese Rückzahlung blockierte jede spätere Erstattung derselben Buchung.** Sie
belegte den Platz „offene Erstattung dieser Reservierung", und zwar dauerhaft.
Zahlte der Gast danach richtig und stornierte später, lief die Stornoerstattung
ins Leere – ohne Fehler, ohne Eintrag, ohne Geld. Sie zählt jetzt nicht mehr als
Stornoerstattung mit.

**Und sie holte sich ihr Geld von der falschen Zahlung.** Wartete sie auf
Freigabe – die Voreinstellung, also der Normalfall –, und zahlte der Gast
zwischenzeitlich den richtigen Betrag, ging die Rückzahlung von der neuen,
guten Zahlung ab. Die falsche blieb beim Zahlungsanbieter liegen. Jede
Erstattung hält jetzt selbst fest, zu welcher Belastung sie gehört.

**Ein zweiter falscher Betrag verschwand ganz.** Wer zwei alte Bezahlseiten
offen hatte und auf beiden zahlte, bekam nur die erste zurück.

**Ein alter Fehlversuch liess sich weiterhin wiederholen.** Die Zwanzig-Stunden-
Grenze aus v1.125.0 hing am Zeitpunkt des letzten Versuchs – und den setzt jeder
Versuch neu. Zwei Fehlversuche mit einem Tag Abstand liefen damit am Schutz
gegen die doppelte Auszahlung vorbei. Für hängengebliebene Erstattungen gab es
gar keine Grenze, ausgerechnet in dem Fall, in dem die Auszahlung am ehesten
doch gelaufen ist. Gemessen wird jetzt am ersten Anlauf.

**Ohne Belegnummer des Anbieters** endete der Fall wortlos: keine Erstattung –
das geht dann nicht – aber auch keine Meldung. Der Betrieb erfährt jetzt davon,
gerade weil das Geld in diesem Fall am schwersten zu finden ist. Und der
Rückweg mailt nicht mehr bei jedem Neuladen.

**Scheitert die Bestätigung nach dem Zahlungseingang**, bleibt die Buchung auf
„wartet auf Zahlung" stehen – und weil Geld an ihr hängt, lässt die Frist sie
bewusst in Ruhe. Auch das meldet die Anwendung jetzt.

**Wartelisten-Angebote aus der Zeit vor v1.125.0** hielten keinen Tisch fest und
zählten deshalb gegen gar nichts. Beim Ausrollen hätte der gerade behobene
Fehler damit für die Lebensdauer dieser Angebote wieder offengestanden. Solche
Angebote zählen jetzt wieder grob mit – lieber eine Zusage zu wenig als zwei auf
denselben Tisch.

**Und ein Angebot löst jetzt ein, was es verspricht:** Ein Tisch, der nicht
online buchbar ist, wurde zugesagt und war beim Annehmen dann „nicht mehr frei" –
für einen Tisch, der die ganze Zeit dastand.

**Salontermine nach Mitternacht liessen sich gar nicht buchen.** Die Terminliste
bot 00:30 an, das Buchen wies es als ausserhalb der Arbeitszeit ab: Eine Schicht
von 18:00 bis 02:00 gehört zu dem Tag, an dem sie beginnt.

**Der Import bricht nicht mehr an einem einzigen Verweis ab.** Ein vierter Fall
derselben Art steckte noch im Bestand (ein Tisch ohne auflösbaren Raum), und die
Absicherung aus v1.125.0 hätte ihn nicht gefunden – sie prüfte eine Liste, nicht
den Import. Jetzt entscheidet die Datenbank selbst, welcher Verweis verzichtbar
ist, und ein Test schickt eine Datei voller kaputter Verweise durch den
kompletten Import.

**Weitere Korrekturen**

- Geburtstagskinder vom 29. Februar bekamen ihren Gruss nur alle vier Jahre.
- Das Protokoll zeigt alle Vorgänge in Klartext; ein Test lässt keine neue
  Aktion mehr ohne deutsche Bezeichnung durch.
- Ein geteilter Walk-in achtet auf Sperrzeiten und Platzlimit – bisher nur auf
  die Öffnungszeiten.
- Die Auswahl „nach Mitternacht" beim Wartelisten-Angebot erscheint nur noch bei
  Betrieben, die über Mitternacht geöffnet haben.
- Ein Salontermin nach Mitternacht steht in der Terminliste unter einer eigenen
  Überschrift statt ganz oben unter „Vormittag".
- Erstattungen und Zahlungen ohne jeden Bezug werden beim Import nicht mehr
  angelegt.

## [1.125.0] – 2026-08-23

### Kassiertes Geld, das liegen blieb – und Zusagen ohne Deckung

Eine weitere Durchsicht der letzten Versionen, diesmal auf den Geldweg, die
Warteliste und die Verfügbarkeit. Wieder waren einige der Funde erst mit den
vorherigen Korrekturen entstanden.

**Ein unpassender Betrag wurde kassiert und dann liegen gelassen.** Seit v1.124.0
verweigert die Anwendung die Buchung, wenn der beim Anbieter kassierte Betrag
nicht zur hinterlegten Anzahlung passt – aber das Geld war trotzdem eingezogen.
Es gab keine Erstattung, keine Meldung an den Betrieb, und der Hinweis für den
Gast wurde zwar erzeugt, aber von keiner Ansicht ausgegeben: Er sah eine
unveränderte Seite mit dem Knopf „Jetzt Anzahlung bezahlen". Danach verfiel die
Buchung still an ihrer Frist. Jetzt wird der kassierte Betrag automatisch
zurückerstattet, der Betrieb per E-Mail informiert, und der Hinweis steht auf
der Verwaltungsseite – bei Reservierungen wie bei Eventbuchungen.

**PayPal prüfte den Betrag gar nicht.** Der Abgleich gab es nur für Stripe. Und
verglichen wurde bisher nur die Zahl, nie die Währung – sechzig ist nicht
sechzig, wenn das eine Euro und das andere Złoty sind.

**Wartelisten-Angebote wurden falsch gegengerechnet.** Die Prüfung addierte die
Personen aller offenen Angebote auf die eigene Gruppe und suchte dann *einen*
Platz für die Summe. Das ging in beide Richtungen schief: Zwei Vierergruppen
brauchen keinen Achtertisch – der zweite Gast wurde abgewiesen, während ein
Vierertisch leer stand. Und zwei Zweiergruppen passen nicht deshalb beide an
einen Zehnertisch, weil vier kleiner ist als zehn – beide bekamen die Mail „Ein
Tisch ist frei geworden", und wer zweiter klickte, bekam eine Fehlermeldung.
Jedes Angebot hält jetzt fest, welche Tische es verspricht; das nächste rechnet
sie als belegt.

**Nach einem Eingabefehler buchte das Formular eine Nacht zu früh.** Bei
Öffnungszeiten über Mitternacht gehört 00:30 zum Kalendertag danach. Das Formular
merkt sich das seit v1.123.0 – aber beim Wiederaufbau nach einem Eingabefehler
ging die Angabe verloren, und der Knopf „nächster freier Termin" traf sogar den
Tag *dahinter*. Der Salonpfad kannte das Verfahren gar nicht.

**Ein geteilter Walk-in übersprang mehr als nur die Tischsuche.** Seit v1.124.0
gelten für ihn wieder die Öffnungszeiten, aber Sperrzeiten und das Platzlimit
liefen weiter an ihm vorbei. Ein geteilter Tisch ging an einem für eine
Privatfeier geschlossenen Abend also durch, ein normaler nicht.

**Ein alter Erstattungs-Fehlversuch liess sich erneut auslösen.** Der Schutz
gegen die doppelte Auszahlung ist ein Wiedererkennungsschlüssel beim
Zahlungsanbieter, und der hält 24 Stunden. Danach löste derselbe Knopf eine
zweite echte Rückzahlung aus – ausgerechnet in dem Fall, der die Erstattung
überhaupt als gescheitert markiert hat: Sie lief, nur die Antwort kam nicht an.
Der Knopf gilt jetzt zwanzig Stunden und weist danach mit einer eigenen Meldung
auf den Zahlungsanbieter.

**Ein Fehler beim Bestätigen zog die Zahlung mit zurück.** Der Statuswechsel nach
dem Zahlungseingang verschickt Mails und Webhooks; scheiterte dabei etwas, wurde
auch der bereits verbuchte Zahlungsstand zurückgenommen. Der steht jetzt fest,
bevor der Wechsel überhaupt beginnt.

**Zahlungen auf Eventbuchungen** werden unter derselben Sperre verbucht wie die
auf Reservierungen – eine Absage unmittelbar davor galt sonst als nicht
geschehen. Und wie dort meldet sich der Betrieb jetzt auch bei einer Zahlung auf
eine abgesagte Eventbuchung.

**Weitere Korrekturen**

- Ein Angebot lässt sich für einen Termin nach Mitternacht aussprechen; bisher
  landete es 24 Stunden zu früh.
- Ein entfernter Wartelisteneintrag schliesst sein offenes Angebot mit. Vorher
  hielt es bis zu acht Stunden Tische für einen Gast frei, den niemand mehr
  erwartete – und sein Annehmen-Link funktionierte weiter.
- Die Standortfreigabe eines Mitglieds prüft jetzt, dass ein Standort auch zum
  eigenen Betrieb gehört, und rührt die Freigaben desselben Menschen bei einem
  anderen Betrieb nicht an.
- Die Benutzerverwaltung stellte pro Mitglied und Standort eine eigene Abfrage –
  bei elf Mitgliedern und zehn Standorten hundert zusätzliche für eine Seite.
- Das Protokoll zeigt die Vorgänge rund um Zahlungen in Klartext statt in
  englischen Bruchstücken.
- Der Abbruch einer verzögerten Zahlung setzt nur noch einen wirklich offenen
  Vorgang auf „gescheitert"; eine bereits erstattete Zahlung blieb sonst als
  Fehlversuch stehen.
- Ein Import bricht nicht mehr komplett ab, weil eine als optional geführte
  Spalte in Wirklichkeit einen Wert verlangt: Ein Test hält die Liste jetzt gegen
  das Datenbankschema.
- Verwaltungsseiten für Eventbuchungen, Einladungen, Adressbestätigung und
  Abrechnungsfreigabe werden jetzt beim Testen wirklich gerendert.

## [1.124.0] – 2026-08-23

### Nachgezogen aus vier Gegenprüfungen
Vier unabhängige Durchsichten der letzten sieben Versionen. Sie haben zwei
Fehler gefunden, die schon vorher da waren, und – wichtiger – fünf, die erst
mit den Korrekturen selbst entstanden sind.

**Eine bezahlte Buchung konnte weiterhin verfallen.** Der Fristablauf und der
Zahlungseingang arbeiten seit v1.118.0 unter derselben Sperre – aber unter ihr
gelesen wurde nur der Status, nicht der Zahlungsstand. Zwischen dem Verbuchen
der Zahlung und dem Statuswechsel steht die Buchung genau dazwischen, und dort
griff die Frist zu. Der Statuswechsel danach scheiterte, weil „verfallen"
endgültig ist: Geld beim Betrieb, kein Tisch beim Gast, keine Erstattung, keine
Meldung. Beides läuft jetzt in einem Zug unter der Sperre.

**Der verbuchte Betrag konnte vom kassierten abweichen.** Ein wiederverwendeter
Zahlungsvorgang zieht seit v1.117.0 den neuen Betrag nach, und der Rückweg
akzeptiert seit v1.118.0 jede Sitzung, die dieser Vorgang je gesehen hat. Zusammen
liess das eine ältere Sitzung über zehn Euro eine Anzahlung über sechzig Euro
abschliessen. Die Anwendung vergleicht jetzt mit dem, was der Anbieter wirklich
kassiert hat, und verweigert die Buchung bei Abweichung.

**Der Ablauf einer alten Bezahlsitzung riss die laufende mit.** Wer den
Bezahllink zweimal öffnet, hat beim Anbieter zwei Sitzungen; lief die erste nach
einer Stunde ab, setzte das den ganzen Vorgang zurück, während die zweite noch
offen war.

**Zahlungen auf abgesagte Eventbuchungen** werden jetzt genauso behandelt wie die
auf abgesagte Reservierungen: volle Erstattung, Eintrag im Protokoll.

**Erstattungen tragen einen Wiedererkennungsschlüssel.** Ein erneuter Anlauf auf
eine hängengebliebene Erstattung holt damit das vorhandene Ergebnis, statt ein
zweites Mal auszuzahlen.

**Ein Datenbankfehler beim Import zeigte weiterhin Gastdaten im Formular.** Die
Absicherung aus v1.121.0 griff nicht: Der Fehlertyp der Datenbank erbt von
derselben Klasse, die für die eigenen, harmlosen Meldungen gefangen wurde. Der
Importer hat jetzt eine eigene.

**Salontermine liessen sich nicht mehr überbuchen.** Die Prüfung aus v1.119.0 lief
auch dann, wenn jemand mit dem entsprechenden Recht ausdrücklich überbuchen wollte
– der Knopf tat stillschweigend nichts.

**„Gast von der Warteliste übernehmen" scheiterte, sobald irgendein anderer Gast
ein offenes Angebot für dieselbe Zeit hatte.** Die Sperre aus v1.123.0 hing am
Zeitfenster statt an der Kapazität; ein Betrieb mit vierzig Tischen konnte damit
nur noch ein einziges Angebot pro Abend halten. Und ein abgelehnter Anlauf nahm
dem Gast sein bereits verschicktes, gültiges Angebot weg. Gerechnet wird jetzt
gegen die tatsächliche Kapazität, „jetzt platzieren" ist davon ausgenommen, und
geprüft wird vor dem Verwerfen.

**Die Umbuchungsseite buchte weiterhin die falsche Nacht.** Bei Öffnungszeiten
über Mitternacht hat v1.119.0 nur das Buchungsformular repariert – die
Umbuchungsseite holt ihre Zeiten vom selben Endpunkt und landete 24 Stunden zu
früh. Dasselbe galt für den Tischplan, der die Belegung der Nacht davor zeigte,
und für das Formular nach einem Eingabefehler.

**Geburtstagsgrüsse gingen zum Jahreswechsel doppelt raus.** Das Nachholfenster
aus v1.123.0 greift über die Jahresgrenze zurück, der Merkschlüssel hing aber am
Jahr des Laufs – jeder Gast mit Geburtstag zwischen dem 29. und 31. Dezember bekam
seine Mail zweimal.

**Ein geteilter Walk-in ging auch bei geschlossenem Betrieb durch.** „Tisch
teilen" übersprang die gesamte Prüfung, also auch die Öffnungszeiten.

**Die Kulanzfrist nach Ablauf der Testphase traf auch bereits freigeschaltete
Kunden.** Wer den Bestätigungslink erst anklickte, nachdem der Zugang schon
dauerhaft freigeschaltet war, bekam nachträglich eine Frist verpasst. Ausserdem
endete die Frist ohne Vorwarnung, weil die Warnung für diese Testphase längst
verbraucht war. Und wer die Seite ohne Abrechnungsrecht erreichte – die einzige,
die ihm offensteht – füllte das ganze Formular aus, um am Ende abgewiesen zu
werden.

**Standortfreigaben lassen sich wieder ändern.** Die Absicherung aus v1.120.0 hat
den einzigen Weg dorthin mit geschlossen; ein Mitglied, das zusätzlich an einem
zweiten Standort arbeitet, hätte entfernt und neu eingeladen werden müssen. Dafür
gibt es jetzt eine eigene Stelle in der Benutzerliste, hinter demselben Recht wie
die Rollenänderung.

**Der Supportzugriff steht jetzt wirklich im Protokoll.** Die handelnde Person
wurde nie mitgeschrieben – jede Handlung im Supportzugriff lief als gewöhnliche
Handlung des Betriebs.

**Der Import verwarf ganze Datensätze.** Seit v1.121.0 liess ein nicht auflösbarer
Verweis auf Raum, Leistung oder Event die ganze Zeile fallen – schlimmer als der
falsche Verweis davor. Solche Verweise werden jetzt geleert, die Zeile bleibt.

**Die Löschung erreicht jetzt auch Bewertungstexte** und die Zusatzangaben im
Änderungsprotokoll.

**Der Statuswechsel las den Zahlungsstand aus dem alten Stand.** Traf die Zahlung
währenddessen ein, löschte das Bestätigen den Nachweis einer Anzahlung, die
tatsächlich gezahlt wurde.

**Datumsgrenzen rechnen in der Zeitzone des Betriebs**, nicht in UTC – sonst
weisen sie abends legitime Buchungen für denselben Tag ab.

**Das Konfetti meldete seinen Grössenwächter nie ab.**

### Prüfungen
Der Test, der die Vorlagen auf die Blade-Falle absucht, prüfte nur eine von
sechs brechenden Varianten – und sein Suchmuster enthielt ein Steuerzeichen, das
ihn ganz wirkungslos machte. Er kompiliert jetzt jede Ansicht wirklich und
prüft sich zusätzlich an gebauten Fällen selbst. Zwei „genau-einmal"-Tests
bestanden auch mit dem alten Code, weil sie den Abbruch gar nicht nachstellten;
sie brechen den Versand jetzt mitten im Lauf ab. Dazu neue Tests für die
Einengung der Schnittstellenrechte, für die restlichen Gästeseiten und für jeden
der oben genannten Fehler.

## [1.123.0] – 2026-08-23

### Die Läufe im Hintergrund
Sie verschicken Post und Geld, ohne dass jemand zusieht — jeder Fehler dort
fällt erst auf, wenn ein Gast anruft. Letzter Teil der Vollprüfung.

**Erinnerungen und Feedback-Anfragen konnten doppelt rausgehen.** Beide Läufe
verschickten erst und buchten danach aus. Starb der Prozess dazwischen — der
Worker bricht nach 60 Sekunden ab —, bekam der Gast beim nächsten Anlauf alles
erneut: Erinnerungsmail, Erinnerungs-SMS und eine zweite Bewertungsanfrage mit
eigenem Link. Die SMS kostet den Betrieb bei jedem Versand echtes Geld. Jetzt
wird der Platz erst beansprucht und dann verschickt.

**Ein einziger Betrieb konnte alle Feedback-Anfragen lahmlegen.** Wer die
Funktion abschaltet, wurde erst nach dem Laden aussortiert und blieb damit
dauerhaft in der Auswahl — als älteste Einträge belegten seine Buchungen das
ganze Fenster, und kein anderer Betrieb bekam noch eine Anfrage.

**Eine Erinnerung folgte der Bestätigung auf dem Fuss.** Wer kurzfristig bucht,
liegt sofort innerhalb der Vorwarnzeit — die Erinnerung ging dann fünfzehn
Minuten nach der Buchungsbestätigung raus. Dasselbe bei der Zahlungserinnerung,
wenn der Standort die Bestätigung der E-Mail-Adresse verlangt: Gerechnet wurde
ab dem Buchungszeitpunkt statt ab der Aufforderung, und die Halbzeit lag damit
bereits in der Vergangenheit.

**Ein Webhook-Ziel wurde nach vier Ereignissen abgeschaltet statt nach zwanzig.**
Gezählt wurde jeder einzelne Zustellversuch. Ein Empfänger, der einen halben
Abend nicht erreichbar ist, verschwand damit stillschweigend — und nichts
schaltete ihn wieder ein.

**Ein Webhook aus der Wartelisten-Annahme ging nie raus.** Der Auftrag lag in
der Warteschlange, bevor die Daten geschrieben waren; der Bearbeiter fand nichts
und kehrte still zurück. Kein Fehler, keine Wiederholung. Das gilt jetzt für
alle Webhooks, unabhängig vom Aufrufer.

**Ein ausgefallener Kampagnenlauf verlor seine Empfänger endgültig.** Geburtstage
und Wiederbuchungen arbeiteten auf einem Fenster von genau einem Tag, das mit dem
Ausführungstag weiterwanderte. Ein Lauf holt jetzt drei Tage nach, ohne jemandem
zweimal zu schreiben.

**Die Warnung vor Ablauf der Testphase übersprang Betriebe.** Ab mehr als tausend
gleichzeitig betroffenen wurde jede zweite Seite ausgelassen.

### Weiteres aus derselben Prüfung
**Ein Salontermin am Telefon entstand stillschweigend ohne Mitarbeiterin**, wenn
zum gewünschten Zeitpunkt niemand frei war. Er tauchte in keinem Kalender auf und
wurde von niemandem bedient, während die Oberfläche „angelegt" meldete.

**„Tisch teilen" rechnete kommende Reservierungen nicht mit.** Die Anzeige meldete
freie Plätze an einem Tisch, an dem in zwanzig Minuten eine bestätigte Buchung
beginnt — der reservierte Gast stand dann vor einem belegten Tisch.

**Nach einer manuellen Bestätigung blieb die Anzahlungsforderung stehen.**
Bestätigt der Betrieb telefonisch und erlässt die Anzahlung oder kassiert bar,
sah der Gast in seiner Ansicht weiter „Jetzt bezahlen" — und das Geld musste
danach wieder zurück.

**Ein Fehlklick beim Einchecken liess sich nicht zurücknehmen.** Der einzige
Ausweg war „Abgeschlossen", und der trägt einen Besuch in ein Gastprofil ein,
dessen Gast nie da war. Zurück auf „Bestätigt" oder „Abgesagt" geht jetzt, und
der Check-in-Zeitstempel fällt dabei weg.

**Manuell gewählte Tische ignorierten die Wende- und Reinigungszeit** — auch beim
Verschieben im Tischplan.

**Zwei überlappende Buchungen an der 06:00-Grenze liefen aneinander vorbei.** Die
Sperre hängt am Betriebstag; eine Buchung um 05:30 und eine um 06:00 bekamen
verschiedene Schlüssel und konnten denselben Tisch belegen.

**Ein Wartelistenangebot hielt den Platz nicht.** Zwei Gästen liess sich dasselbe
Fenster anbieten — beide bekamen „Ein Tisch ist frei geworden", nur der schnellere
bekam einen. Ein überschneidendes Angebot wird jetzt abgelehnt, und Fehlschläge
zeigt die Oberfläche an, statt in eine Fehlerseite zu laufen.

**Event-Erstattungen liefen immer sofort raus**, auch bei einem Betrieb, der
Erstattungen bewusst gebündelt fahren lässt.

**Die Webhook-Schnittstelle prüfte das Tarifmerkmal nicht.** Der gleichwertige Weg
über die Verwaltung tat es seit jeher.

**Die Selbstfreischaltung nach Ablauf der Testphase gilt jetzt befristet.** Ein
Klick auf den eigenen Bestätigungslink hob die Sperre bisher dauerhaft auf, ohne
dass irgendwo eine Zahlung hinterlegt oder auch nur erwartet war. Der Zugang
bleibt 21 Tage offen; endgültig freigeschaltet wird er wie bisher durch den
Plattformbetreiber, der dabei auch den Tarif umstellt.

**Eine Migration verwies auf eine Spalte, die erst danach entsteht.** Auf einer
frischen Installation mit MySQL wäre der Start damit in einer Neustartschleife
geendet.

## [1.122.0] – 2026-08-23

### Die Verwaltungsseite war kaputt
**Wer seine Reservierung über den Link aus der Bestätigungsmail öffnen wollte,
bekam einen Serverfehler.** Seit v1.116.0, unbemerkt: Die vorhandenen Tests
prüften nur, ob die Anwendung dorthin weiterleitet, nie die Seite selbst. Ursache
war eine Eigenheit der Vorlagensprache, die zwei benachbarte PHP-Abschnitte
zusammenzieht und alles dazwischen verschluckt. Behoben, und ein Test rendert
jetzt jede Gästeseite wirklich — plus einer, der diese Kombination in allen
Vorlagen sucht statt nur in dieser einen.

### Gästeseite und Sicherheit
**Betriebsangaben liefen als Markup auf die Gästeseite.** Telefonnummer und
Zonennamen wurden roh in die Seite geschrieben — ein Skript darin wäre auf
derselben Domain gelaufen wie Gastkonto und Verwaltung. Beides geht jetzt als
Text, nicht als Auszeichnung.

**Die Bestätigungsseite lud ein Skript von einem fremden Netzwerk.** Damit ging
die IP-Adresse jedes Gastes, der gerade gebucht hat, ohne Einwilligung an einen
Dritten — auf einer Seite, die Buchungscode und Verwaltungstoken im Link trägt,
ohne Integritätsprüfung. Der Effekt ist jetzt selbst gezeichnet, die Seiten laden
nichts mehr von aussen.

**Anmeldung im Gastkonto erneuert die Sitzungskennung.** Ohne das trägt eine
vorab bekannte Kennung nach der Anmeldung das Konto samt Reservierungshistorie.
Beim Abmelden wird die Sitzung jetzt verworfen statt nur der Eintrag.

**Der Pflichthaken für die Datenschutzhinweise verwies auf nichts.** Die Adresse
liess sich nirgends hinterlegen — jeder Gast bestätigte, etwas gelesen zu haben,
das auf der Seite gar nicht erreichbar war. Impressum, Datenschutzhinweise und
AGB lassen sich jetzt unter Einstellungen → Allgemein eintragen; ohne Eintrag
steht dort ein Satz, der ohne Bezugstext trägt.

**Ein abgewählter Newsletter-Haken wurde verschluckt.** Wer beim ersten Mal
zugestimmt und beim zweiten Mal bewusst nicht angehakt hat, blieb im Verteiler —
der Widerruf landete weder im Profil noch in der Einwilligungshistorie.

**Ein zu langer Stornogrund brach die Stornierung ab.** Der Gast sah eine
Fehlerseite, die Buchung blieb stehen, und der Betrieb hielt einen Tisch für
jemanden frei, der nicht kommt. Das Feld ist jetzt begrenzt und geprüft.

**Eine fehlgeschlagene Wartelisten-Annahme blieb unsichtbar.** Die Seite lud
unverändert neu: derselbe Knopf, keine Meldung, kein Tisch.

**?paid=1 in der Adresszeile meldete eine Anzahlung, die nie eingegangen war** —
und blendete zugleich den Bezahlknopf aus, sodass die Buchung an der
Zahlungsfrist verfiel. Massgeblich ist jetzt allein der Zahlungsstand.

**Das eingebundene Buchungsskript lieferte einen Serverfehler**, sobald ein
Betrieb von einem auf zwei Standorte wuchs — auf der eigenen Website des Kunden
verschwand damit der Reservierungsknopf.

**Ein Wartelisteneintrag für ein vergangenes Datum wurde bestätigt**, war aber
sofort abgelaufen und wurde nie einem Angebot zugeordnet. Die Personenzahl folgt
dort jetzt denselben Grenzen wie im Buchungsformular.

## [1.121.0] – 2026-08-22

### Umzug und Löschung
Weiter aus der Vollprüfung: was beim Wechsel auf ein anderes System erhalten
bleiben muss, und wie weit eine Löschung reicht.

**Gelöschte Tische, Leistungen und Mitarbeiter standen nach dem Umzug wieder
aktiv da.** Der Export nimmt sie bewusst mit, weil alte Buchungen daran hängen –
der Import warf die Löschmarkierung weg. Ein Tisch, den der Betrieb aus dem Raum
genommen hatte, stand danach wieder im Tischplan, war online buchbar und wurde
von der Tischvergabe wieder belegt.

**Reservierungen konnten am falschen gleichnamigen Tisch landen.** Verknüpft
wurde über den Tischnamen, und der ist nicht eindeutig – durch weiches Löschen
sogar regelmässig doppelt („T2" gelöscht, „T2" neu). Alle Buchungen beider
Tische hingen danach am selben. Verknüpft wird jetzt über die Kennung, der Name
ist nur noch der Rückfall für ältere Dateien. Ausserdem verloren Buchungen an
einem gelöschten Tisch ihre Zuordnung beim Export ganz.

**Der Buchungszeitpunkt kippte auf den Importtag.** Jede übernommene Buchung
zeigte danach das Umzugsdatum als „Gebucht am", und der Statusverlauf stand in
beliebiger Reihenfolge, weil alle Schritte dieselbe Sekunde trugen. Nebenwirkung:
Die Aufbewahrungsuhr der Gästeprofile begann von vorn.

**Der Lieblingstisch eines Gastes zeigte ins Leere – oder auf einen fremden
Betrieb.** Die hinterlegten Vorlieben trugen die Kennungen der alten Anlage
weiter. Auf einer frischen Installation brach der Import daran ab, auf einer
geteilten zeigte das Profil still auf Standort, Raum oder Tisch eines anderen
Betriebs. Dasselbe galt für den Raum eines Events und den Ersatztisch.

**Gast-Markierungen gingen verloren.** Stammgast, Allergiker, Hausverbot – nach
dem Umzug trug kein Gast mehr eine Markierung, während die Markierungen selbst
als leere Hüllen dastanden.

**Salontermine verloren ihre Zusammenstellung.** Aus „Schnitt + Farbe + Tönung"
wurde ein „Schnitt", während die Zeit weiter für alle drei belegt war und die
vereinbarten Preise fehlten.

**Ein fehlgeschlagener Import zeigte die rohe Datenbankmeldung im Formular** –
samt der eingesetzten Werte, also Gastdaten aus der Datei. Sie steht jetzt im
Serverprotokoll, im Formular steht ein Satz.

### Löschung reicht weiter
**Das Änderungsprotokoll blieb bei einer Anonymisierung unangetastet.** Dort
stehen Vorname, Nachname, E-Mail, Telefon, Geburtstag und Allergien im Klartext,
und der Betrieb zeigt sie auch an – nach der „Löschung" las sie dort jeder
weiter. Die Werte werden jetzt entfernt; Aktion, Zeitpunkt und handelnde Person
bleiben nachweisbar, wie es die Rechenschaftspflicht verlangt.

**Interne Notizen an der Reservierung blieben stehen.** Genau dort notiert der
Betrieb, was er über den Gast weiss.

**Die Auskunft nach Art. 15 liess sensible Notizen weg.** Der Filter stammte aus
der Sichtbarkeitsregel gegenüber Mitarbeitern – gegenüber dem Betroffenen gilt
er nicht. Der Auskunftsexport enthält jetzt alle Notizen, mit ihrer
Kennzeichnung.

**Anhänge wurden innerhalb der Transaktion von der Platte genommen.** Brach ein
späterer Schritt ab, waren die Dateien weg und der Gast galt weiter als nicht
anonymisiert. Sie werden jetzt erst nach dem erfolgreichen Abschluss gelöscht.

**CSV-Exporte führten Gasteingaben als Formel aus.** Tabellenkalkulationen
behandeln eine Zelle, die mit `=`, `+`, `-` oder `@` beginnt, als Formel – in
einem Export stehen dort Name, Notiz und Telefonnummer. Betroffen waren die
Gäste-, Reservierungs- und Teilnehmerlisten.

## [1.120.0] – 2026-08-22

### Schranken zwischen Betrieben, Standorten und Rollen
Weiter aus der Vollprüfung: Wer wohin darf, und was der Scheduler wirklich tut.

**Tische liessen sich standortübergreifend zuweisen.** Wer mehrere Standorte
betreut, öffnet über das Gastprofil auch Buchungen anderer Standorte – die
Tischauswahl darunter zeigte aber die Tische des gerade aktiven. Ein so
zugewiesener Tisch stand an der falschen Buchung und galt am eigenen Standort
weiter als frei, wurde also ein zweites Mal vergeben. Massgeblich ist jetzt der
Standort der Reservierung, und ein fremder Tisch wird abgewiesen. Der
Tischwechsel nimmt ausserdem dieselbe Sperre wie Neuanlage und Umbuchung.

**Ohne freigegebenen Standort fiel die Standortschranke ganz aus.** Ein
Mitglied mit „nur bestimmte Standorte" und keinem einzigen freigegebenen kam
über die Detailseite an die Reservierungen sämtlicher Standorte des Betriebs –
lesend und schreibend, inklusive Anhängen. Die Prüfung ist jetzt schliessend
formuliert.

**„Benutzer einladen" konnte Standortfreigaben erweitern.** Eine bestehende
Mitgliedschaft wird über diese Route nicht mehr verändert, und niemand ändert
darüber seine eigene Freigabe. Jede andere Änderung an einer Mitgliedschaft lag
längst hinter einem eigenen Recht.

**Der Betriebswechsel verlangt eine Mitgliedschaft.** Die Ausnahme für
Plattform-Administratoren war ein zweiter, stiller Weg in jeden fremden
Betrieb: ohne Rollenprüfung, ohne Grund, ohne Protokolleintrag – während
derselbe Zugriff über die Supportfunktion all das verlangt. Supportzugriff
läuft jetzt ausschliesslich dort.

**Der Abrechnungsantrag verlangt das Abrechnungsrecht.** Er übermittelt die
Rechnungsdaten des Betriebs und hebt die Testphase dauerhaft auf – auslösen
konnte das bisher jedes Mitglied, auch mit der Rolle „nur lesen", und den
Bestätigungslink an eine beliebige Adresse schicken lassen. Der Antrag steht
jetzt ausserdem im Protokoll.

**API-Token folgen der Rolle.** Ein einmal ausgestellter Token behielt die
Rechte von damals: Wer vom Inhaber auf „nur lesen" herabgestuft wurde, konnte
über die Schnittstelle weiter Reservierungen anlegen, die Gästeliste auslesen
und Webhook-Ziele setzen. In der Oberfläche wirkte die Herabstufung sofort,
auf dem Schnittstellenweg gar nicht. Ausserdem sieht die Tokenliste jetzt den
Bestand des ganzen Betriebs – vorher gab es keinen Weg, den Token eines
Kollegen zu widerrufen, ausser dessen Zugang komplett zu löschen.

**Das eigene Konto lässt sich nicht mehr löschen, solange ein anderer Betrieb
dadurch ohne Inhaber zurückbliebe.** Geprüft wurde bisher nur der gerade
aktive.

**Der Scheduler übersprang Minuten.** Die Schleife wartete 60 Sekunden plus der
Laufzeit des Durchlaufs; der Aufrufzeitpunkt wanderte damit nach hinten, und
irgendwann wurde eine Minute nie abgetastet. Tägliche Läufe fielen an dem Tag
komplett aus – ohne Fehler, ohne Nachholen. Betroffen waren unter anderem die
Aufbewahrungsfrist um 03:30 und die Gastkampagnen um 09:00. Zwei Aufgaben, die
bisher im Scheduler selbst liefen, stehen jetzt in der Warteschlange.

**Die Aufbewahrungsfrist lief nur für aktive Betriebe.** Gesperrte und
gekündigte arbeiten nicht mehr mit den Daten – dort ist die Frist am
wichtigsten, und dort lief sie nie. Die Anonymisierung ist eine gesetzliche
Pflicht, keine Funktion des Tarifs.

**Ein angenommener Wartelisteneintrag konnte auf „wartet" zurückfallen.** Der
Aufräumlauf setzte den Eintrag zu jedem abgelaufenen Angebot zurück, ohne
seinen Stand anzusehen – der Gast stand danach wieder in der Liste, mit
hinterlegter Reservierung. Ein zweites Mal bedient, hätte er zwei Tische
blockiert. Ein neues Angebot schliesst jetzt ausserdem die älteren.

## [1.119.0] – 2026-08-22

### Grenzen, die nur galten, wenn die Anwendung den Tisch selbst suchte
Sobald eine Buchung einen Tisch mitbrachte – über den öffentlichen Tischplan
oder die interne Maske –, lief sie an mehreren Prüfungen vorbei. Dieselbe
Anfrage ohne Tisch wurde abgelehnt, mit Tisch ging sie durch.

**Vorlaufzeit, Buchungshorizont, Platzlimit und Pufferzeit gelten jetzt auf
beiden Wegen.** Vorher liess sich mit gewähltem Tisch eine Uhrzeit buchen, die
heute schon vorbei war, ein Jahr im Voraus reservieren, das Platzlimit
überschreiten und ein Tisch direkt im Anschluss an eine laufende Buchung
belegen – ohne die Wende- und Reinigungszeit dazwischen.

**Der Tischplan lässt sich wieder wirklich abschalten.** Die Ansicht war
abgesichert, das Formularfeld nicht: Wer die Anfrage von Hand schickte, konnte
sich trotzdem einen Tisch aussuchen und damit die gesamte Tischzuteilung
aushebeln. Ist der öffentliche Tischplan aus, wird die Tischwahl jetzt
verworfen und wie bisher automatisch zugeteilt.

**Salontermine liessen sich in der Vergangenheit anlegen.** Im Salonpfad fehlte
die Datumsgrenze, und Vorlaufzeit wie Buchungshorizont wurden dort nie geprüft
– die passenden Fehlermeldungen standen zwar im Code, waren aber unerreichbar.
Ein Termin von gestern zählt als aktiv und verstopft den Kalender.

**Zwei Gäste konnten dieselbe Mitarbeiterin auf denselben Termin buchen.** Die
Prüfung lief vor dem Anlegen, das Anlegen selbst übersprang sie. Die Sperre
bestimmte damit nur, wer zuerst schreibt – beide Anfragen beruhten auf
demselben veralteten „ist frei". Geprüft wird jetzt unter der Sperre.

**Zeiten nach Mitternacht buchten die falsche Nacht.** Bei Öffnungszeiten über
Mitternacht – etwa 18:00 bis 02:00 – bot die Seite „00:00" beim gewählten Tag
an, die Buchung landete aber 24 Stunden früher. Jeder angebotene Zeitpunkt
trägt sein Datum jetzt selbst mit. In der Liste stehen diese Zeiten unter
„Nach Mitternacht" statt ganz oben unter „Vormittag".

## [1.118.0] – 2026-08-22

### Der Zahlungsweg von oben bis unten nachgezogen
Zehn Fehler aus derselben Vollprüfung, alle auf dem Weg, auf dem Geld fliesst.

**Lastschrift und Sofortüberweisung galten sofort als bezahlt.** Bei diesen
Zahlarten meldet der Anbieter die Bezahlseite als abgeschlossen, während das
Geld noch unterwegs ist – oder nie ankommt. Die Anwendung buchte das trotzdem
als Zahlungseingang: Bestätigungsmail an den Gast, Tisch belegt, und wenn die
Zahlung Tage später scheiterte, änderte sich nichts mehr. Erstatten liess sich
der Vorgang auch nicht, weil er nie als offen galt. Jetzt zählt nur eine
Zahlung, die der Anbieter auch als bezahlt meldet; die spätere Erfolgs- oder
Fehlermeldung wird verarbeitet und gibt den Tisch im Fehlerfall wieder frei.

**Wer den Bezahlvorgang abbrach, wurde seine Buchung nie mehr los.** Ein Klick
auf „Jetzt bezahlen" setzte die Buchung auf „Zahlung läuft" – und es gab
keinen Weg zurück. Stornieren antwortete ab dann dauerhaft mit „Deine Zahlung
wird gerade verarbeitet", und der automatische Verfall greift bei der
Standardeinstellung nicht. Der Tisch blieb bis zum Termin gesperrt, und der
Gast bekam am Ende noch die Erinnerungsmail zu einer Buchung, die er loswerden
wollte. Jetzt gibt eine abgelaufene Bezahlsitzung die Buchung wieder frei, und
Stornieren blockiert nur noch, solange wirklich ein Bezahlvorgang läuft.

**Eine bezahlte Buchung konnte kurz danach als verfallen enden.** Der Lauf,
der die Zahlungsfrist überwacht, las den Stand ohne Sperre. Ging die Zahlung
in genau diesem Moment ein, gewann der spätere Schreibvorgang: Am Ende stand
„verfallen" auf einer bezahlten, bestätigten Buchung. Geld beim Betrieb, kein
Tisch beim Gast, keine Erstattung. Beide Seiten arbeiten jetzt unter derselben
Sperre.

**Zwei Klicks auf den Bezahllink erzeugten zwei bezahlbare Vorgänge.** Wer in
beiden zahlte, zahlte doppelt – im System stand eine Anzahlung, und die
Erstattung fand die zweite Zahlung nicht. Die Datenbank lässt pro Buchung jetzt
nur noch einen offenen Zahlungsvorgang zu.

**Zahlte der Gast in einem älteren Tab, kam das Geld nie an.** Der Rückweg
prüfte nur die zuletzt erzeugte Bezahlsitzung und wies alles andere ab –
obwohl bezahlt worden war. Jetzt kennt ein Vorgang alle seine Sitzungen. Wird
doch einmal eine unbekannte Kennung vorgelegt, steht das im Protokoll statt
kommentarlos abgewiesen zu werden.

**Der Knopf „Erneut versuchen" konnte eine zweite echte Erstattung auslösen.**
Zwei Klicks kurz hintereinander drehten den Stand einer gerade laufenden
Auszahlung zurück und gaben sie ein zweites Mal frei.

**Erstattungen konnten für immer in „in Bearbeitung" hängenbleiben.** Stirbt
der Prozess zwischen dem Beanspruchen und dem Anbieteraufruf – Zeitlimit,
Neustart beim Ausrollen –, erreichte die Zeile danach niemand mehr. Der Gast
bekam sein Geld nie, und im Betrieb sah es aus, als liefe es noch. Solche
Zeilen sind jetzt als hängend gekennzeichnet und lassen sich erneut anstossen,
mit dem ausdrücklichen Hinweis, vorher beim Anbieter nachzusehen.

**Mehrere Erstattungen konnten zusammen mehr auszahlen als eingegangen war.**
Geprüft wurde nur die einzelne Erstattung gegen den Zahlbetrag, nie die Summe.
Zwei Erstattungen zu je der Hälfte galten auch danach als „teilweise
erstattet", obwohl alles zurückgeflossen war.

**Zahlte jemand auf eine Buchung, die es nicht mehr gibt, passierte nichts.**
Bei der Standardeinstellung „keine Erstattungen" behielt der Betrieb das Geld,
der Gast hatte keinen Tisch, und ausser einem Protokolleintrag geschah nichts.
Für so eine Zahlung gibt es keine Kulanzentscheidung zu treffen – sie steht
jetzt in voller Höhe in der Liste der Rückerstattungen, und der Betrieb bekommt
eine Nachricht.

**Ein SEPA-Abo konnte doppelt angelegt werden.** Das Abo wurde innerhalb der
Datenbanktransaktion beim Anbieter angelegt. Brach die Transaktion danach ab,
blieb das Abo bestehen, ohne dass die Anwendung davon wusste – der nächste
Einrichtungsversuch legte ein zweites an, und der Kunde wurde monatlich doppelt
eingezogen. Jetzt wird erst das Mandat festgeschrieben und danach das Abo
angelegt, mit Nachschlagen beim Anbieter und einem Wiedererkennungsschlüssel.
Ausserdem hängt das Kündigen nicht mehr am zweiten Schritt: Scheitert nur das
Kündigen des Mandats, ist die Lastschrift trotzdem beendet – vorher liess sich
dieser Zustand weder kündigen noch neu einrichten.

**Ein fehlgeschlagenes Lastschrift-Ereignis wurde stumm verworfen.** Es galt
als erledigt, bevor es verarbeitet war; die Wiederholung des Anbieters lief in
die Doppelprüfung. Ein fehlgeschlagener Einzug wäre nie aufgefallen.

## [1.117.0] – 2026-08-22

### Drei schwere Fehler aus einer Vollprüfung
Eine Durchsicht der gesamten Anwendung hat drei Fehler gefunden, die still
Geld oder Arbeitszeit kosten. Alle drei sind behoben.

**Walk-ins liessen sich überhaupt nicht platzieren.** Wer Laufkundschaft am
Tresen eintrug, bekam „Zu dieser Uhrzeit haben wir leider geschlossen" – zu
jeder Uhrzeit, auch mitten im Betrieb. Der Grund: Geprüft wurde gegen das
Raster der Online-Zeitfenster, und die echte Uhrzeit mit Sekunden trifft ein
Raster aus halben Stunden praktisch nie. Für Belegungen ab jetzt zählt
jetzt nur noch, ob der Betrieb geöffnet hat. Damit klappt auch der Gast, der
zehn Minuten vor Feierabend hereinkommt – dafür gab es vorher gar keinen
gültigen Zeitpunkt mehr. Derselbe Fehler steckte im Knopf „Gast von der
Warteliste übernehmen"; auch der geht wieder.

Schlägt ein Walk-in doch fehl, erscheint die Begründung jetzt am Tischplan.
Bisher beantwortete die Anwendung den Fehlschlag mit einer Weiterleitung, die
der Tischplan nicht anzeigen kann – am Tresen blieb der Bildschirm stumm.

**Eine Erstattung konnte doppelt ausgezahlt werden.** Zwei gleichzeitige
Stornierungen derselben Buchung – der Gast klickt zweimal, oder Gast und
Betrieb sagen zeitgleich ab – konnten zwei Erstattungen anlegen und zweimal
Geld an den Anbieter schicken. Die vorhandene Absicherung griff nur, wenn es
bereits eine Erstattung gab; beim ersten Mal lief sie ins Leere. Jetzt
serialisiert eine Sperre auf der Buchung selbst, und die Datenbank lässt pro
Buchung nur noch eine offene Erstattung zu. Ein Fehlversuch beim Anbieter
blockiert einen neuen Anlauf weiterhin nicht.

**Umbuchen umging die Anzahlung vollständig.** Ein Gast konnte für zwei
Personen an einem ruhigen Dienstag buchen – ohne Anzahlung – und die Buchung
danach per Änderungslink auf zwölf Personen am Samstagabend schieben. Betrag,
Regel und Frist blieben stehen, der Betrieb bekam nichts. Umbuchen bewertet
die Anzahlungspflicht jetzt neu:

- Ist noch nichts gezahlt, gelten Betrag und Frist des neuen Zeitpunkts. Wird
  eine Anzahlung fällig, geht die Aufforderung raus; entfällt sie, wird die
  Buchung bestätigt statt weiter auf eine Zahlung zu warten, die niemand mehr
  verlangt.
- Ist bereits gezahlt und der neue Zeitpunkt verlangt mehr, kommt der Gast
  nicht durch. Der Betrieb schon – dort steht die Differenz im Protokoll.
- Verlangt der neue Zeitpunkt weniger, bleibt die Zahlung stehen. Ob etwas
  zurückgeht, entscheidet der Betrieb.

Ein bereits offener Bezahlvorgang trug ausserdem den Betrag von vor der
Umbuchung. Er wird beim nächsten Aufruf des Bezahllinks nachgezogen.

**Zwei gleichzeitige Umbuchungen konnten denselben Tisch belegen.** Die
Umbuchung nahm die Sperre nicht, die die Neuanlage längst nimmt.

## [1.116.0] – 2026-08-22

### Nachgezogen aus einer Code-Durchsicht
Eine externe Durchsicht der letzten fünf Versionen hat einen schweren und vier
weitere Fehler gefunden. Alle behoben.

**Eine Zahlung konnte zweimal verarbeitet werden.** Seit der Rückweg von Stripe
die Zahlung selbst abschliesst, treffen zwei Schreiber aufeinander – der
Browser des Gastes und die Meldung des Anbieters, im Normalfall sekundengleich.
Die bisherige Prüfung las den Status und schrieb ihn danach; dazwischen lag ein
kompletter Aufruf zum Anbieter. Trafen beide zusammen, entstanden zwei
Statuswechsel, **zwei Bestätigungsmails an denselben Gast** und zwei ausgehende
Meldungen an die Kasse des Betriebs. Jetzt beansprucht der erste Schreiber den
Vorgang mit einem bedingten Schreibvorgang; der zweite merkt es und hört auf.

**Bei PayPal konnte eine Anzahlung doppelt kassiert werden.** Lehnte PayPal
einen Bezahlvorgang ab, weil zur Rechnungsnummer bereits kassiert worden war,
hat die Anwendung es kurzerhand ohne Rechnungsnummer erneut versucht – und
damit genau den Schutz ausgehebelt, den die Nummer bietet. Der Gast zahlt jetzt
nicht mehr ein zweites Mal: Er kommt mit einem Hinweis zurück auf seine
Buchungsseite, und der Betrieb bekommt einen Eintrag ins Protokoll, damit
jemand nachsieht, wo das Geld liegt.

**Die Zahlungsfrist lief, bevor der Gast von ihr erfahren konnte.** Verlangt ein
Betrieb die Bestätigung der E-Mail-Adresse und zugleich eine Anzahlung, wurde
die Aufforderung bis zum Bestätigungsklick zurückgehalten – die Frist lief
trotzdem ab dem Buchen. Wer abends bucht und morgens liest, hatte den Tisch
längst verloren. Die Frist startet jetzt mit dem Klick.

**Weiteres**
- Die Bestätigungsseite behauptete bei einer längst abgelaufenen Buchung, sie
  werde bearbeitet. Sie sagt jetzt, dass der Platz wieder frei ist – mit einem
  Knopf zum Neubuchen.
- Keine Zahlungserinnerung mehr an Gäste, die nie eine Aufforderung bekommen
  haben.
- Unbestätigte Buchungen mit Anzahlung geben den Tisch jetzt ebenfalls wieder
  frei; bisher griff der Aufräumlauf nur bei reinen Anfragen.
- Zwei Indizes auf den Bestätigungslinks, und verbrauchte Links werden nach
  einer Woche entfernt – die Tabelle wächst seit 1.114.0 mit jeder Buchung.
- Auf dem Kontoauszug wird der Betriebsname sauber abgeschnitten; in der
  Zahlungskennung überlebt jetzt die Buchungsnummer statt des Betriebsnamens.
- Handbuch: Spaltenübersicht des Reservierungsbuchs und Inhalt des CSV-Exports
  ergänzt. README an zwei Stellen richtiggestellt.

## [1.115.1] – 2026-08-21

### Beta-Zeichen am Wortzeichen
Das Wortzeichen trägt jetzt ein hochgestelltes β – auf der Website, in den
Anmeldeseiten, im Adminbereich und in der Plattformverwaltung.

**Die Buchungsseiten der Betriebe bleiben frei davon.** Dort tritt der Gastronom
als Anbieter auf; ein Beta-Zeichen an seiner Buchungsstrecke würde seine Gäste
verunsichern. Ein Test hält die Grenze fest.

Das Zeichen bringt seine eigene Schriftfamilie mit: Die Anzeigeschrift enthält
keine griechischen Glyphen, ohne Vorgabe sähe das β an jeder Stelle anders aus.

## [1.115.0] – 2026-08-20

### Zahlungen im PayPal- oder Stripe-Konto wiederfinden
Ein Zahlungskonto wird selten nur für dieses System genutzt. Bisher stand an
einer PayPal-Zahlung nur eine nackte Vorgangsnummer – von der Kontoseite her
liess sich nicht sagen, welche Zahlung aus dem Buchungssystem stammt und zu
welcher Reservierung sie gehört. Die Zuordnung ging nur in eine Richtung.

Mit jedem Zahlungsvorgang geht jetzt eine wiedererkennbare Kennung mit:

| Feld | Inhalt |
|---|---|
| PayPal `custom_id`, Stripe-Metadaten | `swayy:{betrieb}:res:{nummer}` bzw. `:event:{nummer}` |
| PayPal `invoice_id` | fortlaufende Rechnungsnummer |
| PayPal `soft_descriptor` | Name des Betriebs auf dem Kontoauszug des Gastes |

**Im Anbieterkonto findet man alles aus dem Buchungssystem über den Präfix
`swayy:`**, und die Reservierungsnummer in der Kennung führt direkt zur Buchung.
Der Name des Betriebs auf dem Kontoauszug senkt nebenbei Rückbuchungen – Gäste
erkennen die Abbuchung wieder.

Die Rechnungsnummer ist bei PayPal eindeutig: Eine zweite Zahlung zum selben
Vorgang wird abgewiesen, was doppelte Anzahlungen verhindert. Damit das keinen
Gast aussperrt, wird die Anfrage in diesem Fall einmal ohne Rechnungsnummer
wiederholt.

Beide Anbieter bauen ihre Kennung an derselben Stelle, damit sie nicht
auseinanderlaufen. Die Datenschutzerklärung nennt die übermittelten Angaben.

## [1.114.0] – 2026-08-20

### E-Mail-Bestätigung bei jeder Buchung – gegen Reservierungen auf Vorrat
Die Einstellung „E-Mail-Bestätigung verlangen" griff nur beim **ersten** Mal.
Gegen Buchungen auf Vorrat war sie damit wirkungslos: Genau die kommen von
jemandem, der längst bestätigt hat. Wer fünf Termine blockieren wollte,
brauchte dafür eine einzige Bestätigung – und in elf Minuten fünf Formulare.

- **Jede Online-Buchung braucht jetzt ihren eigenen Bestätigungsklick.** Wer
  fünf Termine will, muss fünf E-Mails öffnen. Der Link hing ohnehin schon an
  der einzelnen Reservierung, nicht am Gast.
- **Die Abschlussseite sagt jetzt, was noch fehlt.** Vorher stand dort „Anfrage
  erhalten" und der Hinweis auf die E-Mail lief als Nebensatz mit. Jetzt ist er
  die Hauptaussage – mit der Adresse, an die geschickt wurde, dem ausdrücklichen
  **Hinweis auf den Spam- und Werbeordner** und der Angabe, dass der Link
  24 Stunden gilt.
- **Unbestätigte Buchungen geben den Tisch wieder frei.** Bisher hing eine
  Buchung ohne Bestätigung für immer auf „Anfrage" – und blockierte den Tisch,
  weil dieser Status als aktiv gilt. Ohne diesen Teil hätte die Verschärfung das
  Problem vergrößert statt gelöst. Abgeräumt wird ausschließlich, was an einem
  abgelaufenen, nie angeklickten Link hängt; Anfragen, die der Betrieb selbst
  freigeben will, bleiben unberührt.

## [1.113.0] – 2026-08-20

### Stripe: Zahlungen hängen nicht mehr allein am Webhook
Bisher bestätigte ausschließlich die Meldung von Stripe eine Reservierung. Der
Rücksprung des Gastes setzte nur ein Anzeige-Häkchen. War der Webhook-Endpunkt
in Stripe nicht richtig eingerichtet – was die Anwendung nicht prüfen kann –,
dann hatte der Gast bezahlt, sah eine Bestätigung, und die Reservierung verfiel
trotzdem nach Fristablauf. Geld weg, Tisch weg, und niemand hätte gewusst warum.

- **Der Rücksprung von Stripe fragt die Zahlung jetzt selbst ab** und schließt
  sie ab. Der Webhook bleibt als zweite Spur für den Fall, dass der Gast den
  Tab vorher schließt. Doppelte Meldungen sind harmlos.
- Steht die Zahlung noch aus – bei Lastschrift oder Sofortüberweisung dauert
  das ein paar Sekunden – wird nichts auf Verdacht bestätigt. Dasselbe, wenn
  Stripe gerade nicht erreichbar ist.
- **Die Einstellungsseite zeigt, ob sich der Webhook je gemeldet hat.** Steht
  der Hinweis nach der ersten Zahlung immer noch da, ist der Endpunkt in Stripe
  nicht eingerichtet. Vorher war das von außen nicht zu erkennen.

Bei PayPal war das nie ein Thema – dort erfasst der Rücksprung die Zahlung
schon immer selbst.

## [1.112.0] – 2026-08-20

### Reservierungsbuch: Tag, Wochentag und Buchungseingang
In der Liste stand nur die Uhrzeit. Weil der Zeitraum standardmäßig auf „Alle"
steht, lagen Tage bunt untereinander – 15:00 konnte heute sein oder in drei
Wochen, und man musste jede Zeile einzeln öffnen, um es zu erfahren.

- Die erste Spalte heißt jetzt **Wann** und nennt den Tag über der Uhrzeit:
  „Heute", „Morgen", „Gestern" – sonst Wochentag und Datum, das Jahr nur, wenn
  es nicht das laufende ist.
- Neue Spalte **Gebucht**: wann die Reservierung eingegangen ist. Zeigt auf
  einen Blick, was langfristig geplant war und was kurzfristig reinkam.
- Die Personenspalte hieß **P.** und war ohne Mauszeiger nicht zu erraten.
  Jetzt **Pers.**
- Die Detailansicht nennt beim Datum den Wochentag mit und zeigt ebenfalls,
  wann gebucht wurde.
- Der CSV-Export bekommt die beiden Spalten **Wochentag** und **Gebucht am**.

## [1.111.0] – 2026-08-20

### Anzahlungen: der Gast erfährt jetzt auch davon
Der No-Show-Schutz war zur Hälfte gebaut. Eine Reservierung über der
Anzahlungsschwelle wurde korrekt auf „Zahlung ausstehend" gesetzt, der Betrag
berechnet und die Frist gesetzt – **aber der Gast bekam keine einzige
Nachricht darüber**. Den Zahlungslink sah er nur auf der Bestätigungsseite
direkt nach der Buchung. Wer den Tab schloss, verlor seinen Tisch, ohne je
erfahren zu haben, warum.

Drei Nachrichten laufen jetzt von selbst:

| Wann | Nachricht |
|---|---|
| direkt nach der Buchung | Zahlungsaufforderung mit Betrag, Link und Frist |
| nach der halben Frist | Erinnerung, dass die Anzahlung noch aussteht |
| nach Fristablauf | Absage, sobald der Platz wieder freigegeben wird |

Alle drei sind unter *Einstellungen → Nachrichtenvorlagen* anpassbar, in beiden
Anreden. Dafür gibt es die neuen Platzhalter `{payment_link}`,
`{payment_amount}` und `{payment_deadline}`.

**Wer pünktlich zahlt, behält seinen Tisch.** Ein begonnener Bezahlvorgang
schützt die Buchung 15 Minuten über die Frist hinaus. Vorher konnte es
passieren, dass ein Gast bei Minute 58 auf „Jetzt bezahlen" klickte, der Tisch
bei Minute 60 weiterverkauft wurde und die Zahlung bei Minute 61 eintraf – das
Geld ging automatisch zurück, aber der Abend war weg.

**Weiteres**
- Nach Fristablauf steht die Reservierung auf `Zahlungsfrist abgelaufen` statt
  weiter auf „Zahlung ausstehend" – im Reservierungsbuch ist damit auf einen
  Blick unterscheidbar, worauf man noch wartet und was schon verfallen ist.
- Die Ablauflogik lag bisher als Codeblock im Scheduler und war dadurch nicht
  prüfbar. Sie steckt jetzt in einem eigenen Lauf mit Tests und arbeitet alle
  fünf Minuten statt alle zehn – bei kurzen Zahlungsfristen kam die Erinnerung
  sonst erst nach dem Ablauf.
- Die drei neuen Vorlagen stehen im Vorlagen-Editor zur Bearbeitung bereit.

**Beim Fertigstellen mit aufgefallen**
- **Im Live-Board führte „Ablehnen" bei einer wartenden Anzahlung ins Leere.**
  Der Knopf zielte auf einen Status, den der Ablauf aus „Zahlung ausstehend"
  gar nicht zulässt – statt abzusagen erschien eine Fehlermeldung. Dort steht
  jetzt „Absagen", und der Gast bekommt seine Stornobestätigung.
- **Wer seine E-Mail-Adresse erst bestätigen musste, erfuhr nie von der
  Anzahlung.** Die Aufforderung wurde in dieser Kombination unterdrückt und nie
  nachgeholt; die Buchung verfiel wortlos. Sie geht jetzt raus, sobald die
  Adresse bestätigt ist.
- **Eine Anzahlungsregel über 0 € hielt Buchungen auf.** Betrag pro Person und
  Grundbetrag dürfen beide leer bleiben – das Ergebnis war eine Aufforderung
  über 0,00 € und ein Bezahlvorgang, den kein Anbieter annimmt. Solche Regeln
  greifen jetzt nicht mehr.
- Der Platzhalter `{payment_link}` bleibt leer, wenn nichts zu zahlen ist.
  Vorher stand dort auch in gewöhnlichen Bestätigungsmails eine Adresse, die
  den Gast nur auf eine Fehlerseite geführt hätte.

## [1.110.0] – 2026-08-08

### Hinweis „noch nicht in Betrieb", solange Impressum und AGB fehlen
Eine Installation, deren Rechtstexte noch die mitgelieferte Vorlage enthalten,
sagt das jetzt auch. Auf **allen Seiten der Plattform** – Startseite, Kontakt,
Rechtstexte, Anmeldung, Registrierung, Passwort vergessen, Einladung – steht
ein Hinweis, dass hier nichts in Betrieb ist, keine Verträge zustande kommen
und keine echten Daten eingegeben werden sollten.

- **Verschwindet von selbst**, sobald die Texte gepflegt sind. Kein Schalter,
  kein Wegklicken, nichts, was man später wieder ausbauen muss.
- Erkannt wird die Vorlage an ihren Musterangaben (`Musterfirma`,
  `Max Mustermann`, `kontakt@example.com`, `[Firmenname]` …) und am Warnkasten
  am Dateikopf. In der Datenschutzerklärung zählen nur die Betreiberangaben –
  Klammern wie `[Stripe]`, die eine Entscheidung markieren, halten den Hinweis
  nicht künstlich am Leben.
- Bei der AGB gibt es keine Musterdaten. Dort gilt das Entfernen des
  Warnkastens als bewusstes „geprüft und übernommen".
- **Die Buchungsseiten der Betriebe bleiben unberührt.** Dort tritt der
  Gastronom als Anbieter auf; ein „nicht in Betrieb" wäre gegenüber seinen
  Gästen falsch. Zwei Tests halten das fest.

**Nebenbei aufgefallen und mit behoben**
- Die **Warteliste auf der Buchungsseite verlinkte auf die Datenschutz­erklärung
  der Plattform** statt auf die des Betriebs – anders als die beiden
  Zustimmungszeilen direkt daneben. Ein Gast bestätigte damit die falschen
  Hinweise; seit dieser Version zeigt auch die Warteliste auf
  `tenant.privacy_url` (inklusive des fehlenden `rel="noopener"`).
- **Der Ablageort der Rechtstexte wurde überall falsch angegeben**: Doku,
  Kommandobeschreibung und die Vorlagentexte selbst nannten
  `storage/app/legal/`, gelesen wird aber aus `storage/app/private/legal/`.
  Wer der Anleitung folgte, bearbeitete eine Datei, die nie ausgeliefert wird.
- Das Plattform-Dashboard unter `/saas` zeigt dem Betreiber, welche Dateien
  noch offen sind und wo sie liegen.
- Die Rechtstextseiten lesen ihre Dateien jetzt über denselben Weg wie die
  Prüfung – zwei Lesepfade wären früher oder später auseinandergelaufen.

## [1.109.2] – 2026-08-08

### Hotfix: Host-Prüfung sperrte die eigene Seite aus
Die in 1.108.0 eingeführte Bindung des Host-Headers an `APP_URL` konnte eine
Installation komplett unerreichbar machen: **jede** Anfrage endete in „400 Bad
Request". Ausgelöst wurde das durch ein `APP_URL`, das noch auf den lokalen
Port hinter dem Reverse Proxy zeigte statt auf die öffentliche Domain.

Ursache war eine Fehlannahme über Laravels `trustHosts(subdomains: true)`: Der
Schalter hängt zusätzlich ein aus `APP_URL` abgeleitetes Muster an – auch an
eine absichtlich leere Liste. Aus „keine Einschränkung" wurde so „nur
localhost erlaubt".

- Die Ableitung steckt jetzt in `App\Support\TrustedHosts` und bringt das
  Subdomain-Muster selbst mit (`subdomains: false`). Leer heißt wieder leer.
- Unit-Tests halten alle drei Fälle fest: echte Domain (mit Subdomains, aber
  ohne `swayy.de.angreifer.test`), lokale Adresse, reine IP.
- **Der Container warnt beim Start**, wenn `APP_ENV=production` mit einem
  `APP_URL` auf localhost zusammentrifft. Auch ohne die Host-Prüfung ist das
  ein Fehler: Magic-Links, Passwort-Reset und Zahlungsrücksprung zeigen dann
  ins Leere.
- **Der Healthcheck prüft jetzt die Anwendung statt nur den Port.** Der alte
  prüfte, ob PHP-FPM auf 9000 lauscht – der Container galt deshalb die ganze
  Zeit als „healthy", während er jede Anfrage ablehnte. Der neue geht über
  nginx auf `/up`, mit dem Host aus `SWAYY_HEALTH_HOST`.

## [1.109.1] – 2026-08-08

### Doku zu den Änderungen aus dem Audit
Reine Dokumentation, am Verhalten ändert sich nichts.

- **Handbuch, Salon:** neues Kapitel „Termin am Telefon annehmen" (Leistungen +
  Mitarbeiterin direkt in der Maske) und die nachträgliche Zuweisung aus dem
  Terminplan heraus beschrieben.
- **Handbuch, Rückerstattungen:** Eventtickets und Eventabsagen laufen durch
  denselben Weg wie Reservierungen – ergänzt.
- **Datenschutzerklärung:** Beim Anonymisieren werden auch im Versandprotokoll
  Empfänger und Betreff entfernt (Art. 5 Abs. 2 DSGVO).
- **README/.env.example:** `SWAYY_FPM_MAX_CHILDREN` dokumentiert – jede offene
  Live-Board-Ansicht belegt dauerhaft einen PHP-Prozess.

## [1.109.0] – 2026-08-08

### 16 weitere Auditbefunde behoben
Die zweite Haelfte des Audits: 18 offene Verdachtsfaelle wurden einzeln
gegengeprueft, 16 hielten stand, 2 fielen durch (der Webhook-Zaehler und der
abgebrochene Bezahlvorgang – beide harmloser als gemeldet).

**Onboarding war fuer neue Betriebe kaputt.** Der Schritt „Buchungsregeln"
schickte `auto_confirm`, die Route verlangt aber `booking_confirmation_mode` –
und drei Pflichtfelder fehlten ganz. Jeder neue Betrieb lief dort in eine
Fehlermeldung. Nebenbei schaltete derselbe Schritt Warteliste, Walk-ins,
Erinnerungen und Feedback still aus, weil er leere Werte sendete; jetzt stehen
dort die Vorgaben.

**Geld**
- Eine Rueckerstattung blieb bei einer Ausnahme des Zahlungsanbieters fuer immer
  in „in Arbeit" haengen und wurde von keinem Lauf mehr angefasst. Jetzt landet
  sie mit Fehlertext auf „fehlgeschlagen" und kann erneut versucht werden.
- **Eventbuchungen kannten gar keine Erstattung.** Wer ein bezahltes Ticket
  stornierte, bekam nichts zurueck; bei einer Eventabsage musste der Betrieb
  jede Rueckzahlung von Hand beim Anbieter ausloesen. Eventstornierungen laufen
  jetzt durch dieselbe Logik wie Reservierungen (Modus, Prozentsatz, Freigabe).

**Buchungen**
- Umbuchen prueft jetzt dieselben Zeitgrenzen wie das Anlegen: Vorlauf,
  Vorausbuchungsgrenze und Vergangenheit. Ein Gast konnte seinen Termin sonst
  per Aenderungslink in die Vergangenheit schieben. Reine Personenzahl-
  Aenderungen bleiben ausgenommen.
- Umbuchen nutzt jetzt dieselbe Pruefung wie die Neuanlage statt eines Nachbaus.
  Damit gilt auch beim Verschieben das Platzlimit – und im Kapazitaetsmodus
  „Plaetze" (dort gibt es keine Tische) funktioniert Umbuchen ueberhaupt erst.
- Ein korrigierter No-Show nimmt den Zaehler am Gastprofil wieder zurueck.

**Salon**
- **Termine lassen sich intern mit Mitarbeiterin anlegen** (Leistung + Person in
  der Maske) **und nachtraeglich zuweisen**. Telefonisch angelegte Termine
  landeten bisher ohne Zuordnung und tauchten im Terminplan nur in der Restliste
  auf.

**Datenschutz**
- Das Versandprotokoll fuehrte die Empfaengeradresse im Klartext weiter, auch
  nach dem Anonymisieren eines Gastes. Wird jetzt mitgeloescht.

**Last und Betrieb**
- Der oeffentliche Slot-Endpunkt rechnete bei ausgebuchtem Zeitraum bis zu 90
  Tage durch – ohne Anmeldung ausloesbar. Die Vorwaertssuche hat jetzt ein
  Budget von sieben **geoeffneten** Tagen; Ruhetage und Betriebsferien kosten
  nichts, werden also weiterhin uebersprungen.
- Der Erinnerungs-Job lud alle 15 Minuten saemtliche kuenftigen Reservierungen
  aller Betriebe in den Speicher, obwohl weiter als sieben Tage nie erinnert
  werden kann. Jetzt mit Obergrenze und seitenweise.
- Der Feedback-Job hatte keine untere Zeitgrenze: Wer die Funktion einmal
  ausgeschaltet hatte, verschickte beim Wiedereinschalten an den gesamten
  Altbestand. Jetzt nur noch Besuche der letzten drei Wochen, hoechstens 1000
  je Lauf.
- Zwei Indizes auf `reservations` (Mitarbeiter und Gast, je mit Startzeit) –
  PostgreSQL legt fuer Fremdschluessel keine an.

**Sicherheit**
- `X-Forwarded-For` wurde jedem Aufrufer geglaubt: Damit war die Client-IP frei
  waehlbar und **saemtliche Rate Limits waren mit einem Header umgehbar**.
  Vertraut wird jetzt nur noch Loopback und den privaten Netzen; externe Proxys
  gehoeren in `TRUSTED_PROXIES` (siehe README).
- Check-in und Storno einzelner Eventbuchungen pruefen jetzt den Standort.
- `install.sh` setzt die `.env` auf 0600, bevor Schluessel und Datenbank-
  passwort hineingeschrieben werden.

**Anzahlungsregeln** lassen sich jetzt auf **Wochentage** und einen **Raum**
begrenzen – beides war im Handbuch beschrieben, in der Oberflaeche aber nicht
einstellbar.

## [1.108.0] – 2026-08-07

### Sicherheit: zwei Seiten waren für jeden offen
Beim Audit kam heraus, dass **`/admin/billing-requests` gar keine
Rechteprüfung hatte**. Jeder angemeldete Benutzer – auch mit der Rolle
„Nur lesen", auch aus einem fremden Betrieb – konnte damit

- die Firmendaten **aller** Kunden der Installation einsehen (Anschrift,
  USt-IdNr., Telefon, gewünschter Tarif) und
- **jeden Betrieb auf einen bezahlten Tarif freischalten**, den eigenen
  eingeschlossen.

Beide Seiten verlangen jetzt eine Plattform-Rolle (Inhaber oder Abrechnung).

### Sicherheit: Einladungslink meldete in fremde Konten an
Existierte zur eingeladenen Adresse bereits ein Konto, hat der Einladungslink
das eingegebene Passwort **ignoriert** und die Person trotzdem angemeldet. Da
der Link dem Einladenden im Klartext angezeigt wird, war das ein Weg in ein
fremdes Konto. Jetzt wird nur noch die Mitgliedschaft angelegt; angemeldet wird
sich regulär mit dem eigenen Passwort.

### Sicherheit: Passwort-Reset-Link ließ sich umleiten
`X-Forwarded-Host` wurde jedem Aufrufer geglaubt. Damit ließ sich der Link in
der Passwort-Reset-Mail auf eine fremde Domain zeigen lassen – echte Mail,
gültiger Token, falsches Ziel. Der Header wird nicht mehr ausgewertet; in
Produktion ist der Hostname zusätzlich an `APP_URL` gebunden.

### Sicherheit: Inhaberrolle nicht mehr frei vergebbar
Wer Benutzer einladen darf (etwa die Betriebsleitung), konnte bisher die
**Inhaberrolle** vergeben – inklusive Abrechnung und „Betrieb löschen". Diese
Rolle kann jetzt nur noch vergeben, wer sie selbst hat.

Dazu: `SESSION_SECURE_COOKIE=true` steht jetzt in der Beispielkonfiguration.

### Betrieb: Das Live-Board konnte die Installation blockieren
Der Board-Datenstrom belegt je offenem Bildschirm dauerhaft einen
Arbeitsprozess. Das Abbild lief mit der Voreinstellung von **fünf** – fünf
offene Boards legten damit alles lahm, auch die öffentlichen Buchungsseiten.
Das Abbild bringt jetzt ein eigenes Profil mit (30 Prozesse, über
`SWAYY_FPM_MAX_CHILDREN` anpassbar).

### Buchungen: drei Fehler in der Kernlogik
- **Verlängerte Dauer wurde bei der Tischsuche ignoriert.** Wer intern eine
  Reservierung mit abweichender Dauer anlegte, bekam einen Tisch zugeteilt, der
  nur für die Standarddauer geprüft war – der hintere Teil konnte längst
  vergeben sein. Betraf ausgerechnet lange Gesellschaften.
- **Zeiten nach Mitternacht waren nicht buchbar.** Bei Öffnungszeiten wie
  18:00–02:00 wurden Slots nach Mitternacht angeboten, aber mit „wir haben
  geschlossen" abgewiesen. Die Rasterprüfung sieht jetzt auch das Fenster, das
  am Vortag beginnt.
- **Die Sperre gegen Doppelbuchungen griff nur bei sekundengleichem Start.**
  Zwei überlappende Buchungen um 19:00 und 19:30 liefen ungebremst nebeneinander
  und konnten denselben Tisch bekommen. Die Sperre gilt jetzt je Betriebstag –
  und auch im Salon, der sie bisher komplett übersprungen hat.

### Salon: Sperrzeiten und Vorlaufzeit gelten wieder
Der Salon-Pfad übersprang die Zeitprüfung des Standorts vollständig. Termine
ließen sich an geschlossenen Feiertagen, in Sperrzeiten und beliebig
kurzfristig buchen. Wird jetzt geprüft – Salons ohne hinterlegte
Öffnungszeiten (dort geben die Arbeitszeiten den Rahmen) bleiben unberührt.

## [1.107.0] – 2026-08-07

### Code-Review: 19 Fehler gefunden und behoben
Ein systematisches Review der zuletzt gelieferten Funktionen – jeder Fund
anschließend von einer zweiten Prüfung auf Stichhaltigkeit abgeklopft. Fünf
Verdachtsfälle haben sich dabei als unbegründet erwiesen und wurden nicht
„repariert". Was übrig blieb:

### Sicherheit
- **API: fremde Webhooks löschbar.** `DELETE /api/v1/webhooks/{id}` prüfte nur
  den Zugriffsschlüssel, nicht den Besitzer. Ursache: Die Zuordnung des Betriebs
  passiert im Ablauf *nach* dem Laden des Datensatzes, der automatische
  Mandantenfilter greift zu diesem Zeitpunkt also noch nicht. Ein Betrieb konnte
  damit die Webhooks aller anderen löschen. Dieselbe Lücke bestand beim Abruf
  eines Gastprofils über die API. Beide Stellen prüfen jetzt ausdrücklich.
- **Gastname im Bestätigungsdialog.** Der Name im „Zusammenführen?"-Dialog lief
  ungeschützt in JavaScript – ein Gast, der sich mit passend gebautem Namen
  bucht, hätte darüber Code im Verwaltungsbereich ausführen können. Betraf auch
  die Benutzerliste im Plattform-Admin. Beide Stellen liefern den Namen jetzt
  als sicheres Literal.
- **Anhänge über Standortgrenzen.** Ein nur für einen Standort freigeschalteter
  Benutzer konnte Dateien von Reservierungen anderer Standorte herunterladen und
  löschen. Die Reservierungsseite prüfte das korrekt, die Anhang-Routen nicht.
- **Auskunftsexport umging die Notiz-Sichtbarkeit.** Der DSGVO-Export eines
  Gastes enthält die internen Notizen; er verlangt jetzt zusätzlich das Recht,
  Notizen zu sehen. **Achtung:** Die Rolle Marketing kann diesen Export damit
  nicht mehr auslösen.

### Umzug und Datensicherung
- **Anzahlungsregeln zerlegten den Import.** Beim Einspielen behielten Regeln
  die Raum-, Event- und Leistungs-IDs der *Quell*installation. Je nach Datenlage
  brach dadurch der komplette Import ab oder die Regel hing still an einem
  fremden Raum und verlangte nie wieder eine Anzahlung. Der Import ordnet jetzt
  alle Verweise neu zu.
- **Reihenfolge des Imports korrigiert.** Reservierungen wurden vor Events und
  Anzahlungsregeln eingespielt – deren Verknüpfungen waren danach leer.
  Eventbuchungen verloren Gast und Reservierung, Wartelisteneinträge ihre
  Reservierung. Der Import folgt jetzt den tatsächlichen Abhängigkeiten.
- **Tischsperren und Marketing-Kampagnen fehlten im Export.** Beim Umzug waren
  sie ersatzlos weg. Jetzt wandern sie mit – inklusive Versandhistorie, sonst
  bekäme jeder Gast seine Geburtstagsmail nach dem Umzug ein zweites Mal.

### Gäste und Datenschutz
- **Zusammenführen holte Abgemeldete zurück in den Verteiler.** Bisher gewann
  beim Marketing-Häkchen immer das „ja". Ein gestern widerrufener Gast war nach
  dem Zusammenführen mit einem zwei Jahre alten Profil wieder eingewilligt.
  Jetzt gewinnt die **jüngere Entscheidung**.
- **Zusammenführen löschte die Versandsperre** der Kampagnen und den Nachweis
  früherer Zusammenführungen. Beides wandert jetzt mit.
- **Anonymisieren ließ Klartext stehen:** Eventbuchungen und Wartelisteneinträge
  führen eigene Namens- und Kontaktspalten. Nach der „unwiderruflichen" Löschung
  stand der Gast weiterhin mit vollem Namen in der Teilnehmerliste. Wird jetzt
  mitgelöscht; die Auskunft nennt beide Bereiche zusätzlich.
- **Betrieb löschen ließ Dateien liegen.** Anhänge, Eventbilder, Raumpläne und
  Logos blieben auf der Platte, ohne dass eine Datenbankzeile sie noch
  auffindbar gemacht hätte. Werden jetzt vorher entfernt.

### Buchungen und Zahlungen
- **Falsche Anzahlungsregel in der Produktion.** Bei zwei zutreffenden Regeln
  entschied die Sortierung – und die verhält sich in PostgreSQL genau umgekehrt
  wie in der Testdatenbank. Wer eine allgemeine Regel *und* eine für große
  Gruppen hatte, bekam auf dem Server die allgemeine: zu wenig Anzahlung, ohne
  dass ein Test angeschlagen hätte. Die Sortierung ist jetzt eindeutig.
- **Bearbeiten löste die Leistungsbindung.** Wurde eine Leistung deaktiviert,
  verschwand beim nächsten Speichern der Regel die Bindung – aus „nur Balayage"
  wurde stillschweigend „alle Termine".
- **Umbuchung im Salon ignorierte Arbeitszeit, Urlaub und Pufferzeit.** Über den
  Änderungslink ließ sich ein Termin mitten in den Urlaub der Stylistin
  schieben. Die Umbuchung prüft jetzt dasselbe wie die Neuanlage.
- **Marketing schrieb Gäste an, die nie da waren.** Eine stornierte oder erst
  bevorstehende Buchung zählte als Besuch. Jetzt zählt nur, wer wirklich da war.

### Kleineres
- Antworten von Webhook-Zielen wurden byteweise abgeschnitten; mitten in einem
  Umlaut führte das auf PostgreSQL dazu, dass eine **erfolgreiche** Zustellung
  als Fehler galt, wiederholt wurde und den Endpunkt am Ende abschaltete.
- Die API akzeptierte beliebige Ereignisnamen – ein Tippfehler ergab einen
  Webhook, der gesund aussah und nie etwas zustellte.
- Der Terminplan schnitt Abwesenheiten nicht auf den Tag zu: Eine Krankmeldung
  bis Dienstagmittag färbte den ganzen Dienstag grau, ein zweiwöchiger Urlaub
  erzeugte einen 22.000 Pixel hohen Balken.
- Das Notizfeld am Gastprofil wurde auch Rollen gezeigt, die nicht speichern
  dürfen – Klick auf Speichern endete garantiert im Fehler.
- Zeitstempel von Notizen, Anhängen und Verlauf standen in UTC statt in der
  Zeit des Standorts (über Mitternacht am falschen Tag).

## [1.106.2] – 2026-08-06

### Behoben: Der Abbild-Bau scheiterte am Hochladen, nicht am Bauen
Beim Handbuch-Release lief der Bau des Docker-Abbilds durch, das **Hochladen zur
Registry** brach dann mit `failed to fetch oauth token: denied` ab. Derselbe
Stand ging beim zweiten Anlauf ohne jede Änderung durch – ein Aussetzer auf
Seiten von ghcr.io, kein Fehler am Abbild.

Damit so ein Aussetzer keinen Release mehr kostet, versucht der Bauschritt es
jetzt **automatisch ein zweites Mal**. Dank Zwischenspeicher dauert das rund eine
Minute; erst wenn auch der zweite Versuch scheitert, wird der Lauf rot.

*(Kontrolle im Nachgang: Alle Abbilder von 1.96.0 bis 1.106.1 liegen vollständig
in der Registry, `latest` zeigt auf 1.106.1.)*

## [1.106.1] – 2026-08-06

### Anwenderhandbuch
Neu unter `docs/handbuch/`: ein Handbuch für die Menschen, die täglich damit
arbeiten – Inhaber, Leitung, Empfang, Service. 26 Seiten in einfachem Deutsch,
ohne technische Voraussetzungen, gegliedert in acht Kapitel von den ersten
Schritten bis zur Fehlersuche.

Es erklärt nicht nur einzelne Knöpfe, sondern die **Zusammenhänge**: warum ohne
Auschecken die Statistik leer bleibt, warum ein Event zusätzlich eine Sperrzeit
braucht, in welcher Reihenfolge Öffnungszeiten, Regeln und Sperren
ineinandergreifen.

Für alles, was Geld kostet, stehen **Rechenbeispiele** darin: SMS-Erinnerungen
(Preis je Nachricht, drei Betriebsgrößen), Anzahlungen (Gebühren je Zahlung, pro
Monat, und was ein vermiedener No-Show wert ist) sowie die Tarife von Swayy
selbst. Preise Dritter sind ausdrücklich als Beispielwerte mit Datum
gekennzeichnet, damit niemand veraltete Zahlen für verbindlich hält.

Aufbau und Dateinamen sind auf den Import in **BookStack** ausgelegt: ein Ordner
= ein Kapitel, eine Datei = eine Seite, Reihenfolge über die Nummern.

## [1.106.0] – 2026-08-06

### Marketing-Automation: Gäste von selbst zurückholen
Die Daten lagen längst da – Geburtstag, letzter Besuch, Anzahl der Besuche,
Werbe-Einwilligung. Genutzt hat sie nie jemand. Neu in der Seitenleiste:
**Marketing** (Recht `marketing.manage`, also Inhaber, Verwaltung, Betriebs-
und Standortleitung sowie Marketing).

Drei Kampagnenarten, täglich automatisch:

- **Geburtstagsgruß** – X Tage vor dem Geburtstag, einmal im Jahr.
- **Erinnerung nach dem Besuch** – genau X Tage nach dem letzten Besuch, einmal
  pro Besuch. Für Salons der eigentliche Umsatzhebel: Nach sechs Wochen fragt
  das System, ob es wieder Zeit ist.
- **Lange nicht gesehen** – wer seit X Tagen nicht da war, bekommt eine
  Einladung; höchstens einmal im Jahr.

Für jede Kampagne gibt es Betreff, Text mit Platzhaltern
(`{first_name}`, `{location_name}`, `{booking_link}`, `{unsubscribe_link}`),
eine Vorlage zum Loslegen, eine **Testmail an dich selbst** und die Anzeige,
**wie viele Gäste heute an der Reihe wären** – bevor überhaupt etwas läuft.

### Was das System *nicht* tut
Der aufwendigere Teil war das Nicht-Senden:

- **Ohne Werbe-Einwilligung geht nichts raus.** Punkt.
- **Nur an Gäste, die bei diesem Standort waren** – sonst würde ein zweiter
  Standort dieselbe Person ein zweites Mal anschreiben.
- **Jede Nachricht nur einmal.** Der Job läuft täglich; ein Protokolleintrag je
  Gast, Kampagne und Anlass wird *vor* dem Versand gesetzt, damit auch ein
  Absturz mittendrin keine zweite Mail erzeugt.
- **Neue Kampagnen sind pausiert**, bis du sie ausdrücklich aktivierst.
- **Höchstens 500 Mails pro Kampagne und Lauf** als Notbremse.
- **Mindestbesuche einstellbar**, damit Laufkundschaft nicht angeschrieben wird.

### Abmeldung und Datenschutz
Jede Nachricht enthält einen **Abmeldelink** – fehlt er im Text, wird er
automatisch angehängt. Der Link ist signiert (kein Login, nicht manipulierbar);
ein Klick widerruft die Einwilligung und schreibt den Widerruf in die
Einwilligungshistorie, weil ein Widerruf genauso nachweisbar sein muss wie die
Einwilligung selbst (Art. 7 Abs. 3 DSGVO). Terminbestätigungen und
Erinnerungen laufen davon unberührt weiter – die gehören zur Buchung.
Die Datenschutzerklärung (Abschnitt 10) beschreibt das Verfahren jetzt
ausdrücklich.

## [1.105.0] – 2026-08-06

### Notizen zu einer Reservierung – jetzt auch schreibbar
Auf der Reservierung gab es seit der ersten Version eine Karte „Notizen". Sie
war immer leer, und das blieb sie auch: Angezeigt wurden die Einträge, anlegen
konnte sie niemand – weder über die Oberfläche noch sonst irgendwo. Nur der
Account-Import konnte welche mitbringen.

Jetzt steht ein Eingabefeld darüber. Notizen sind kurze Vermerke zu **dieser
einen Buchung** („kommt später", „ruft nochmal an wegen Kinderstuhl") und nur
fürs Team sichtbar – dauerhafte Vorlieben gehören weiter ins Gastprofil. Wer
Reservierungen bearbeiten darf, kann schreiben; alle anderen sehen die Karte
weiterhin, aber ohne Feld.

## [1.104.0] – 2026-08-06

### OpenAPI-Beschreibung der Schnittstelle
Die API war bisher nur im README beschrieben – gut zum Lesen, nutzlos für
Werkzeuge. Neu: **`GET /api/v1/openapi.yaml`**, öffentlich und ohne Token, weil
ein Dienstleister die Beschreibung braucht, *bevor* er einen Zugang hat.

Enthalten sind alle Endpunkte (Verfügbarkeit, Reservierungen, Gäste, Webhooks)
mit Parametern, Antwortformaten, Fehlercodes, Scopes, Rate Limit und der
vollständigen Liste der Webhook-Ereignisse. Postman, Insomnia, Swagger UI oder
ein Client-Generator lesen die Datei direkt ein.

Damit die Beschreibung nicht still veraltet, prüfen zwei Tests sie gegen die
Wirklichkeit: Jede registrierte `api/v1`-Route muss dokumentiert sein, und jeder
Reservierungsstatus aus dem Enum muss vorkommen. Wer einen Endpunkt hinzufügt
und die Datei vergisst, bekommt einen roten Build statt einer stillen Lücke.

## [1.103.0] – 2026-08-05

### Salon: Anzahlung pro Leistung
Anzahlungsregeln kannten bisher Personenzahl, Uhrzeit, Raum und Event – aber
nicht die Leistung. Für einen Salon ist das aber genau der Hebel: Für die
Balayage über drei Stunden ist eine Anzahlung angemessen, fürs Pony-Schneiden
nicht.

Jede Regel lässt sich jetzt auf **eine Leistung** binden (Feld „Nur für
Leistung" bei den Anzahlungsregeln, erscheint nur im Salon-Betrieb). Sie greift,
sobald diese Leistung im Termin steckt – auch als Teil einer Kombination.

Trifft eine allgemeine und eine leistungsbezogene Regel zu, gewinnt die
**leistungsbezogene**: Sie ist die genauere Aussage. Regeln ohne Leistung gelten
unverändert für alles.

## [1.102.0] – 2026-08-05

### Salon: Terminplan als Tagesansicht
Wer im Salon wissen wollte, wie der Tag aussieht, hatte bisher nur die
Terminliste – eine Zeile nach der anderen, ohne Gefühl dafür, wo Luft ist und
wo es eng wird. Neu in der Seitenleiste: **Terminplan**.

- Eine **Spalte je Mitarbeiter**, Termine als Blöcke auf der Zeitachse.
- Weiß hinterlegt ist die Arbeitszeit dieser Person (wer keinen eigenen
  Dienstplan hat, bekommt die Öffnungszeiten – dieselbe Regel wie bei der
  Buchung), grau der Rest. **Abwesenheiten** stehen als graue Balken drin,
  mit Grund.
- Farben nach Status: bestätigt, angefragt, im Haus. ⭐ markiert Stammgäste.
- Klick auf einen Termin öffnet die Buchung.
- Blättern über ← / Heute / → oder direkt per Datumsfeld.
- Termine **ohne Mitarbeiter** stehen unter dem Plan in einer eigenen Liste –
  sonst wären sie unsichtbar.

Der Plan ist bewusst nur zum Ansehen: gebucht, verschoben und storniert wird
weiter dort, wo es die Prüfungen dafür gibt. Recht: `reservations.view` – auch
das Personal soll ihn öffnen können, nicht nur die Verwaltung.

### Behoben
Ein Test aus 1.99.0 konnte zufällig fehlschlagen: Er prüfte, dass ein
unbeteiligter Gast **nicht** als Dublette vorgeschlagen wird – der Testname kam
aber aus demselben deutschen Namenspool, aus dem auch der Standortname in der
Seitenleiste gebaut wird. Traf beides zusammen, schlug die Prüfung an der
falschen Stelle an.

## [1.101.0] – 2026-08-05

### Dateien an einer Reservierung
Die abgestimmte Menüfolge, eine Tischskizze, die unterschriebene Vereinbarung
fürs Event – bisher landete so etwas im Mailpostfach von irgendwem. Auf der
Reservierung gibt es jetzt die Karte **Anhänge**: PDF oder Bild bis 8 MB
hochladen, herunterladen, löschen.

Die Dateien liegen auf dem **privaten** Speicher und werden nur über eine
angemeldete Route ausgeliefert – nie über `public/`. Hochladen und löschen darf,
wer Reservierungen bearbeiten darf; ansehen, wer sie sehen darf. SVG ist
bewusst nicht erlaubt (kann Skripte enthalten), der Dateiname wird nie als Pfad
verwendet.

### Datenschutz
- Beim **Anonymisieren** eines Gastes (Art. 17) werden die Dateien seiner
  Reservierungen mitgelöscht – eine Menüvereinbarung trägt denselben Namen, der
  gerade gelöscht wird. Das gilt damit auch für den automatischen
  Aufbewahrungs-Job. **Wichtig für den Betrieb:** Wer Dokumente länger
  aufbewahren muss (z. B. steuerlich relevante Vereinbarungen), sollte sie in
  der Buchhaltung ablegen, nicht nur hier.
- Der Datenauskunft (Art. 15) liegen jetzt die Dateinamen bei.
- Datenschutzerklärung Abschnitt 3 ergänzt.

## [1.100.0] – 2026-08-05

### Drei Rechte, die es nur auf dem Papier gab
In der Rechtematrix standen `guest_notes.view`, `consents.view` und
`reservations.delete` – geprüft wurde keines davon.

- **Gastnotizen** sieht jetzt nur noch, wer `guest_notes.view` hat. Für die
  Nur-Lesen-Rolle heißt das: Profil und Historie ja, interne Notizen nein.
  Wer keine Notizen sehen darf, kann auch keine schreiben.
- **Einwilligungshistorie** braucht jetzt `consents.view`. Damit sie dort
  sichtbar bleibt, wo sie gebraucht wird, haben Betriebs- und Standortleitung
  das Recht neu bekommen (Marketing hatte es schon). Empfang und Service sehen
  sie nicht mehr – es geht um Nachweise, nicht um den Tagesbetrieb.
- **`reservations.delete`** ist ersatzlos entfallen. Reservierungen werden
  storniert, nicht gelöscht; das Recht hat nie etwas freigeschaltet.

### Technisch
- `.github/dependabot.yml` ergänzt: wöchentliche Abhängigkeits-Updates für
  Composer und npm, monatlich für die Actions. CodeQL lief schon, für bekannte
  Sicherheitslücken in Paketen gab es bisher nichts.

## [1.99.0] – 2026-08-05

### Doppelte Gastprofile zusammenführen
Swayy erkennt Dubletten bisher nur im Moment der Anlage – über E-Mail oder
Telefonnummer. Wer einmal online und einmal telefonisch bucht, steht deshalb
trotzdem zweimal in der Kundenliste, mit geteilter Historie: hier die Besuche,
dort die Notizen.

Auf dem Gastprofil steht jetzt die Karte **„Mögliche Dublette"**. Sie zeigt
Profile mit derselben E-Mail-Adresse, derselben Telefonnummer oder demselben
Namen. Ein Klick führt sie zusammen:

- Reservierungen, Termine, Wartelisteneinträge, Eventbuchungen, Notizen,
  Einwilligungsnachweise und Kundenkonto-Zugänge wandern in das behaltene
  Profil.
- Besuche, No-Shows und Stornierungen werden addiert, die durchschnittliche
  Gruppengröße gewichtet neu berechnet, der letzte Besuch ist der spätere von
  beiden, ⭐ Stammgast gewinnt.
- Leere Felder werden aus der Dublette aufgefüllt – was im behaltenen Profil
  schon steht, bleibt unangetastet.
- Tags werden vereinigt.

Das doppelte Profil wird anschließend **endgültig gelöscht** – ein
halbtotes Profil würde sonst die E-Mail-Adresse blockieren und in Exporten als
Geist auftauchen. Damit der Schritt nachvollziehbar bleibt, wird eine Kopie in
`guest_merge_logs` abgelegt und der Vorgang im Auditlog vermerkt.

Rechte: das neue `guests.merge` (Inhaber, Verwaltung, Betriebs- und
Standortleitung). Service und Empfang können es nicht.

### Datenschutz
- Die Kopie des gelöschten Profils enthält Klardaten. Beim **Anonymisieren**
  (Art. 17) des behaltenen Profils wird sie deshalb mitgelöscht – sonst bliebe
  nach der Löschung eine lesbare Abschrift übrig. Über den Aufbewahrungs-Job
  gilt dasselbe automatisch.
- Die Datenschutzerklärung (Abschnitt 6) beschreibt Zusammenführung und
  Protokoll jetzt ausdrücklich.

## [1.98.0] – 2026-08-05

### Webhooks endlich ohne Umweg über die API
Webhooks gab es von Anfang an – man kam nur nicht an sie heran: Endpunkte
ließen sich ausschließlich über die REST-API anlegen, wofür man einen
API-Token braucht, wofür der Tarif die API enthalten muss. Wer Swayy an seine
Website oder ein Kassensystem hängen wollte, brauchte also erst einen
Umweg.

Neu: **Webhooks** in der Seitenleiste (Recht `webhooks.manage`).

- **Anlegen** mit Adresse und Auswahl der Ereignisse (oder „alle Ereignisse",
  dann sind auch künftige automatisch dabei).
- **Testereignis senden** – geht denselben Weg wie ein echtes Ereignis, samt
  Signatur und Wiederholungen. Ob es angekommen ist, steht im Protokoll.
- **Secret neu erzeugen**, falls es irgendwo aufgetaucht ist. Es wird wie
  bisher genau einmal angezeigt.
- **Pausieren und wieder aktivieren.** Wichtig für den Fall, dass sich ein
  Endpunkt nach 20 Fehlversuchen selbst abgeschaltet hat: Beim Aktivieren wird
  der Fehlerzähler zurückgesetzt, sonst wäre er beim nächsten Versuch sofort
  wieder am Limit.
- **Zustellprotokoll** der letzten 25 Versuche mit Ereignis, Ziel, Versuch und
  HTTP-Status.

Interne oder private Adressen werden weiterhin abgelehnt (auch beim Zustellen
erneut geprüft), und ohne das Tarif-Feature `webhooks_enabled` lässt sich kein
Endpunkt anlegen.

### Nebenbei
Die Ereignisliste im README stand nur halb drin – `event.booking_created` und
`payment.succeeded` fehlten, obwohl sie verschickt werden. Jetzt vollständig.

## [1.97.0] – 2026-08-05

### Einzelne Tische sperren
Ein Tisch wackelt, wird lackiert oder wird für etwas anderes gebraucht – bisher
ließ er sich nur komplett löschen oder gar nicht aus dem Verkehr ziehen. Jetzt
gibt es unter **Einstellungen → Zeiten → „Tisch sperren"** einen Zeitraum je
Tisch, mit Grund.

Ein gesperrter Tisch wird in diesem Zeitraum

- nicht mehr automatisch vergeben,
- auch von Hand nicht mehr belegt (weder intern noch über den Gast-Tischplan),
- im Tischplan und auf dem Live-Board als **gesperrt** angezeigt.

Sperrzeiten schließen weiterhin den ganzen Standort oder einen Raum – das hier
ist das Gegenstück für einzelne Tische.

**Liegt im Zeitraum noch eine Reservierung auf dem Tisch, wird die Sperre
abgelehnt.** Eine Sperre storniert nichts; ohne diese Bremse sähe der Tisch
gesperrt aus, während die Gäste trotzdem kämen. Erst umbelegen, dann sperren.

### Technisch
Die Lese-Seite gab es seit dem ersten Tag: `TableAssignmentService`,
Reservierungs-Anlage, Tischplan und Board haben `table_blocks` immer schon
ausgewertet – nur anlegen konnte sie niemand. Ergänzt wurden die beiden Routen,
die UI-Karte und 7 Tests über den gesamten Weg (inklusive Gegenprobe: nach dem
Aufheben ist der Tisch sofort wieder buchbar). Rechte: `blackouts.manage`,
also dieselbe Rolle wie für Sperrzeiten. Beides landet im Auditlog.

## [1.96.0] – 2026-07-29

### Behoben: Sperrzeiten galten beim Umbuchen nicht
Beim **Verschieben** einer Reservierung wurde nur geprüft, ob ein Tisch frei
ist – nicht, ob der Betrieb zu der Zeit überhaupt geöffnet hat. Ein Gast konnte
seine Buchung damit über den Ändern-Link mitten in eine Sperrzeit legen oder auf
eine Uhrzeit außerhalb der Öffnungszeiten. Ein freier Tisch sagt eben nichts
darüber aus, ob jemand da ist.

Das Umbuchen prüft jetzt dasselbe wie das Anlegen: Öffnungszeiten,
Sonderöffnungszeiten, Schließtage sowie standort- und raumbezogene Sperrzeiten.
Wird abgelehnt, bleibt die ursprüngliche Buchung unverändert stehen.

*(Das Anlegen neuer Reservierungen war bereits abgesichert – über die
Buchungsseite ebenso wie intern.)*

### Live-Board: Aktualisieren-Knopf und Zeitstempel
- Neben der Statusanzeige steht jetzt, **wann das letzte Lebenszeichen vom
  Server kam** – sekundengenau, statt nur „aktualisiert".
- Bleibt es länger als **5 Minuten** still, erscheint ein auffälliger Knopf
  **„⟳ Jetzt aktualisieren"**, der den Stand sofort neu lädt. Die Anzeige nennt
  dann auch, wie lange nichts mehr kam („kein Signal seit 20:10:17 (7 Min.)").
- Sobald wieder Daten ankommen, verschwindet der Knopf von selbst.

## [1.95.0] – 2026-07-29

### Live-Board: Eskalation vor der Ankunft
Statt einer einzigen Vorwarnstufe zeigt der Tischplan jetzt zwei:

- **Gelb ab einer Stunde** vor der Buchung.
- **Orange in der letzten halben Stunde** – der Tisch sollte jetzt bereit sein.

Die Kennzahlen oben zeigen beides getrennt („Ankunft < 1 Std." und
„Ankunft < 30 Min."), wobei die dringende Stufe hervorgehoben wird. Legende und
Tisch-Detailfenster benennen die Stufen ausdrücklich, damit niemand raten muss,
was Gelb gegenüber Orange bedeutet.

### Verlässliche Zustellung
Bisher konnte das Board unbemerkt einfrieren: Hielt eine Zwischenstation im Netz
die Verbindung offen, lieferte aber nichts mehr, sah das für die Seite genauso
aus wie ein ruhiger Abend – das Personal hätte weiter auf einen veralteten Stand
geschaut, ohne es zu merken.

- Der Server sendet jetzt mindestens alle 20 Sekunden ein echtes Lebenszeichen
  (bisher nur einen technischen Kommentar, den der Browser der Seite gar nicht
  weitergibt).
- Das Board überwacht das: Bleibt es länger als eine Minute still, wird das
  deutlich angezeigt **und** sofort direkt beim Server nachgefragt – lieber
  einmal zu viel gemeldet als stillschweigend veraltete Daten zeigen.

## [1.94.0] – 2026-07-29

### Live-Board: ruhigere Verbindung, einheitliches Zeitfenster
Das Board wird typischerweise den ganzen Tag offen gelassen – dabei fielen zwei
Dinge auf.

- **Keine falschen „offline"-Meldungen mehr.** Die Verbindung wird alle paar
  Minuten planmäßig neu aufgebaut, damit sie von Zwischenstationen im Netz nicht
  gekappt wird. Das wurde bisher als Störung gewertet: Die Anzeige sprang kurz
  auf „offline – versuche erneut", obwohl alles lief – über einen Arbeitstag
  rund 300-mal. Jetzt wird erst nach 15 Sekunden ohne Verbindung gewarnt.
- **Keine doppelte Abfrage im Hintergrund.** Beim Neuaufbau sprang zusätzlich
  die Ersatz-Abfrage alle 20 Sekunden an und lief danach dauerhaft neben der
  Live-Verbindung weiter – rund 3 überflüssige Anfragen je Minute und offenem
  Board. Sie wird jetzt beendet, sobald die Live-Verbindung wieder steht.
- **„Ankunft bald" meint überall dasselbe.** Die Tischfarbe wechselte 45 Minuten
  vor der Buchung auf Gelb, die Kennzahl oben zählte aber schon ab 60 Minuten.
  Ein Tisch konnte also grün aussehen und trotzdem mitgezählt werden. Beides
  läuft jetzt auf 45 Minuten; die Kennzahl heißt entsprechend „Ankunft bald".

## [1.93.1] – 2026-07-29

### Behoben: Im Tischplan fehlte die komplette Navigation
Auf der Tischplan-Seite war die linke Menüleiste verschwunden – die Seite sah
aus wie eine Vollbildansicht, und man kam nur über den Zurück-Knopf des Browsers
wieder heraus.

Ursache war eine Hilfsregel aus v1.59.2: Um das Ein- und Ausblenden im
Bearbeiten-Modus zuverlässig zu machen, wurde dort „versteckt“ generell für die
ganze Seite erzwungen. Die Menüleiste blendet sich aber nach demselben Muster
je nach Bildschirmbreite ein – gegen die erzwungene Regel konnte sie nie
gewinnen und blieb auf jedem Gerät unsichtbar.

Die Regel gilt jetzt nur noch für die Elemente des Tischplans selbst. Das
Bearbeiten-Umschalten und die Dialoge funktionieren unverändert, die Navigation
ist zurück. Ein Test hält den Fall künftig fest.

## [1.93.0] – 2026-07-29

### Erklär-Tooltips in der ganzen Verwaltung
Bisher gab es die kleinen Fragezeichen nur in den Einstellungen. Jetzt sind sie
app-weit verfügbar und erklären in normaler Sprache, **was ein Feld bewirkt** –
nicht nur, wie es heißt.

- Neu erklärt: Reservierungsbuch (Filter, Zeitraum, Status, Sammelaktionen),
  Reservierung anlegen (Dauer, Tischwahl, Überbuchung, interne Notiz), Gäste
  und Gästeprofil, Warteliste, Walk-ins, Events, Leistungen, Mitarbeiter,
  Standorte, Benutzer & Rollen, API-Zugriff, E-Mail-Vorlagen, Berichte,
  Änderungsprotokoll, Rückerstattungen, Tischplan und Konto.
- Die Texte nennen jeweils die Folge, nicht die Technik – etwa beim
  Anonymisieren: „Die Buchungen bleiben anonym erhalten, damit eure Statistiken
  stimmen. Rückgängig machen geht nicht.“
- **In Tabellen** steht die Erklärung an der Spaltenüberschrift statt an jeder
  einzelnen Zeile – ein Fragezeichen pro Zeile wäre unlesbar geworden.
- **Im Live-Board** bewusst keine Fragezeichen: Das ist der Bildschirm fürs
  laufende Geschäft. Dort wurden stattdessen die Hover-Texte der Schaltflächen
  aussagekräftig gemacht.
- Die Tooltip-Gestaltung liegt jetzt in der gemeinsamen Stildatei statt inline
  in einer einzelnen Seite. Per Tastatur erreichbar; am Bildschirmrand kippt der
  Kasten nach innen, damit er nicht abgeschnitten wird.

Insgesamt 156 Erklärungen.

## [1.92.0] – 2026-07-29

### Fünf halbfertige Funktionen zu Ende gebaut
Ein systematischer Durchlauf hat Felder gefunden, die es in der Datenbank (und
teils in der Logik) längst gab, an die man aber nicht herankam. Alle fünf sind
jetzt vollständig verdrahtet:

- **Anzahlung mit Grundbetrag:** Die Berechnung konnte immer schon
  „Grundbetrag + Betrag pro Person", es gab nur kein Eingabefeld – der
  Grundbetrag war damit stets 0. Jetzt einstellbar, z. B. 20 € Grundbetrag plus
  5 € pro Person = 40 € bei vier Gästen.
- **Auto-Storno pro Regel abwählbar:** Das Häkchen „Unbezahlte Buchungen nach
  Fristablauf automatisch stornieren" gab es im Datenmodell, der Scheduler hat
  es aber **nie gelesen** und immer storniert. Wer lieber selbst nachfasst, kann
  das jetzt pro Anzahlungsregel abschalten.
- **Event-Anzahlung:** Statt des vollen Preises lässt sich ein Teilbetrag
  festlegen, der online eingezogen wird – der Rest wird beim Event bezahlt.
  Buchungsseite und Button weisen beides getrennt aus.
- **Event-Bild:** Upload im Admin, Anzeige auf der öffentlichen Event-Seite.
- **„Kinderstuhl möglich" am Tisch:** Das Flag existierte, fehlte aber im
  Tisch-Bearbeiten-Dialog – jetzt neben Außenbereich und Barrierefrei.

### Technisch
- Reservierungen merken sich die Anzahlungsregel (`deposit_rule_id`), sonst
  könnte der Scheduler das Auto-Storno-Häkchen gar nicht auswerten. Die Abfrage
  umgeht bewusst den Tenant-Scope – im Scheduler gibt es keinen Mandanten-
  Kontext, sonst hätte sie nichts mehr gefunden.
- Event-Bilder werden über eine Route ausgeliefert statt über `public/storage`;
  im Container gibt es diesen Symlink nicht.
- Der Account-Import mappt die neue Regel-Verknüpfung mit um.
- 11 Tests über alle fünf Punkte, jeweils inklusive Gegenprobe.

## [1.91.0] – 2026-07-29

### Neu: Tischzeit je Gruppengröße einstellbar
Ein Paar sitzt selten so lange wie eine Zehnergruppe. Unter **Einstellungen →
Buchungsregeln** lässt sich jetzt pro Gruppengröße festlegen, wie lange ein
Tisch belegt wird – z. B. 1–2 Personen 75 Min., 3–5 Personen 105 Min.,
6–20 Personen 150 Min. Für alle Gruppengrößen ohne eigene Regel gilt weiterhin
die Standarddauer.

- Die Regeln wirken überall, wo Zeiten berechnet werden: öffentliche
  Buchungsseite, interne Reservierung, Walk-ins und Wartelisten-Angebote.
- Neue Zeilen schließen automatisch an die größte bisherige Gruppe an.
- **Überschneidungen werden abgewiesen** („Die Gruppengrößen überschneiden
  sich: 1–2 und 2–5"). Sonst hätte eine Regel weiter unten stillschweigend nie
  gegriffen – die Auswertung nimmt den ersten Treffer.
- Die Reihenfolge wird beim Speichern nach Gruppengröße sortiert, damit das
  Ergebnis nicht von der Eingabereihenfolge abhängt.
- 7 Tests (Speichern und Wirkung auf die Dauer, Sortierung, Überschneidung,
  vertauschte Grenzen, halb ausgefüllte Zeile, Leeren, UI sichtbar).

Damit ist der letzte offene Punkt aus der Settings-Tiefenprüfung erledigt: die
Auswertung (`durationFor()`) gab es schon lange, nur einstellen ließ sie sich
bisher nicht.

## [1.90.0] – 2026-07-29

### Account-Import: Zahlungen und Historie ziehen jetzt mit um
Der Export enthielt acht Bereiche, die der Import in v1.89.0 noch übersprungen
hat. Ein Umzug hat damit zwar die Reservierungen mitgenommen, aber nicht das,
was daran hängt. Ergänzt wurden:

- **Zahlungen und Erstattungen** (Anzahlungen, Event-Vorauszahlungen) – korrekt
  an die neu angelegten Reservierungen und Event-Buchungen gehängt.
- **Reservierungs-Notizen und Statusverlauf** – wer wann wie gebucht,
  bestätigt, umgebucht oder storniert hat, bleibt nachvollziehbar.
- **Gast-Notizen und Einwilligungsnachweise** (Art. 7 Abs. 1 DSGVO).
- **Feedback-Anfragen und -Antworten** samt Bewertungen.

**Offene Erstattungen werden dabei bewusst nicht mitgenommen, sondern
abgeschlossen** („Beim Umzug übernommen – im alten System abschließen"). Sonst
hätte der Erstattungs-Scheduler im Zielsystem eine Auszahlung gegen ein
Anbieterkonto versucht, das die ursprüngliche Zahlung nie gesehen hat.

### Klarheit beim Einspielen
- Der Hinweis im Import-Formular sagt jetzt konkret, was mitkommt, dass
  **bereits versendete Bestätigungs- und Stornolinks danach nicht mehr
  funktionieren** (Gäste kommen über die Anmeldung per E-Mail-Link an ihre
  Buchung, spätestens die nächste Erinnerung bringt einen neuen Link), und dass
  Stripe/PayPal neu verbunden werden müssen.
- Datenschutzerklärung um Abschnitt **14a „Umzug des Betriebs zu einem anderen
  System"** ergänzt.

## [1.89.0] – 2026-07-29

### Neu: Export wieder einspielen (Account-Import)
- Unter **Mein Konto → Daten einspielen** lädt der Inhaber eine zuvor
  exportierte Datei hoch und übernimmt damit den kompletten Betrieb in die
  aktuelle Installation – der zweite Teil des Umzugs.
- Übernommen werden Standorte samt Einstellungen, Räume, Tische,
  Tischkombinationen und Zonen, Öffnungs-, Sonder- und Sperrzeiten, Tags,
  Anzahlungsregeln, E-Mail-Vorlagen, Leistungen, Mitarbeiter mit Arbeitszeiten
  und Abwesenheiten, Gäste, Reservierungen, Events samt Buchungen und die
  Warteliste. Danach erscheint eine Zusammenfassung im Klartext
  („2 Standorte, 28 Tische, 5 Reservierungen …").
- **Additiv:** Nichts Bestehendes wird gelöscht oder überschrieben. Hat der
  Zielbetrieb bereits gleichnamige Tags oder E-Mail-Vorlagen, werden diese
  wiederverwendet statt doppelt angelegt.
- Der Import läuft in **einer Transaktion**: Eine fehlerhafte Datei bricht
  vollständig ab und lässt den Betrieb unverändert. Interne Nummern aus dem
  Quellsystem werden nie übernommen – alle Verknüpfungen (Tisch, Gast, Tag,
  Standort) werden neu aufgebaut, Buchungscodes und Gäste-Links neu erzeugt.
- Nur für Inhaber, streng auf den eigenen Betrieb begrenzt, im
  Änderungsprotokoll festgehalten. Zugangsdaten für Zahlungsanbieter sind im
  Export nicht enthalten und müssen neu hinterlegt werden.
- 8 Tests (Round-Trip mit intakten Verknüpfungen, neue Codes/Token, keine
  Wiederverwendung fremder IDs, Wiederverwendung bestehender Tags, defekte
  Datei ändert nichts, Vorschau, nur Inhaber, Protokolleintrag).

## [1.88.0] – 2026-07-07

### Neu: Kompletten Account exportieren (Umzug & Datensicherung)
- Unter **Mein Konto → Alle Daten exportieren** lädt der Inhaber den gesamten
  Betrieb als eine Datei herunter: Standorte und Einstellungen, Räume, Tische,
  Tischkombinationen und Zonen, Öffnungs-, Sonder- und Sperrzeiten, alle
  Reservierungen samt Verlauf und Notizen, Gäste mit Einwilligungen, Events und
  Event-Buchungen, Warteliste, Mitarbeiter mit Arbeitszeiten und Abwesenheiten,
  Leistungen, Tags, Anzahlungsregeln, E-Mail-Vorlagen, Feedback sowie Zahlungen
  und Erstattungen.
- Tischzuordnungen und Tags werden **zusätzlich im Klartext** gespeichert
  (Tischnamen statt nur interner Nummern), damit die Daten auch in einem
  anderen System zuordenbar bleiben.
- **Sicherheit:** Zugangsdaten, Integrations-Schlüssel (z. B. Stripe/PayPal),
  Webhook-Geheimnisse und Zugriffs-Token sind bewusst **nicht** enthalten.
  Der Export ist ausschließlich dem Inhaber möglich, streng auf den eigenen
  Betrieb begrenzt und wird im Änderungsprotokoll festgehalten.
- 5 Tests (Inhalt, keine Secrets, keine fremden Daten, nur Inhaber, Protokoll).

## [1.87.0] – 2026-07-07

### Neu: No-Show-Schutz – Anzahlung wird einbehalten
- Wird eine Reservierung als **No-Show** markiert, bleibt eine bereits bezahlte
  Anzahlung (z. B. über PayPal) jetzt beim Betrieb, statt in der Schwebe zu
  hängen. Vorher passierte mit dem Geld schlicht nichts.
- Eine noch offene oder freigegebene **Erstattung wird dabei automatisch
  gestoppt**, damit das Geld nicht doch noch zurückgeht (z. B. wenn der Gast
  vorher storniert hatte).
- Der Vorgang wird im Änderungsprotokoll festgehalten
  (`Zahlung einbehalten`, mit Betrag). Die Reservierung zeigt den Zustand
  klar an: „Anzahlung einbehalten (No-Show)" mit Hinweistext.
- Gilt auch für die **Sammelaktion** „No-Show" im Reservierungsbuch. Ohne
  bezahlte Anzahlung ändert sich nichts. 4 Tests.

## [1.86.0] – 2026-07-07

### Neu: Automatisches Zusammenstellen von Tischen für größere Gruppen
- Passt eine Gruppe auf keinen Einzeltisch und ist auch **keine passende
  Tischkombination angelegt**, stellt Swayy jetzt selbst eine Kombination aus
  freien, kombinierbaren Tischen desselben Raums zusammen – statt die Buchung
  abzulehnen.
- Beispiel: 16 Personen, größter Tisch fasst 8 → es werden automatisch die
  wenigsten nötigen Tische belegt (größte zuerst).
- Vorrang bleibt: **einzelner passender Tisch** → **vordefinierte Kombination**
  → erst dann die automatische Zusammenstellung. Es werden nur als
  „kombinierbar" markierte Tische genutzt; online zusätzlich nur
  online-buchbare. Reicht die Platzsumme im Raum nicht, bleibt es bei einer
  Absage. 5 Tests.

## [1.85.0] – 2026-07-07

### Neu: Stühle im Tischplan – auch für Gäste – und Stirnseiten pro Tisch abschaltbar
- **Gäste sehen jetzt die Stühle**: Auf der öffentlichen Buchungsseite werden im
  Tischplan die Sitzplätze rund um jeden Tisch dargestellt (drehen korrekt mit
  dem Tisch mit). Das macht auf einen Blick klar, wie ein Tisch belegt ist.
- **Stirnseiten pro Tisch abschaltbar**: Neue Option „Stühle an den Stirnseiten"
  im Tisch-Editor des Tischplans – praktisch, wenn an den Kopfenden eine Wand
  oder ein Durchgang ist. Die Plätze verteilen sich dann auf die Längsseiten,
  die Kapazität bleibt unverändert.
- Die Einstellung wirkt in **beiden** Tischplänen (Gast + Admin). Bestehende
  Tische behalten ihre Stirnseiten-Stühle (Standard: an). 4 Tests.

## [1.84.0] – 2026-07-07

### Neu: Optionale Benachrichtigung an den Betrieb bei neuer Reservierung
- In den Buchungsregeln aktivierbar: Sobald eine neue Reservierung eingeht,
  geht sofort eine E-Mail an den Betrieb – mit **allen relevanten Details**:
  Code, Datum, Uhrzeit, Personenzahl, Status, Tisch, Gast mit E-Mail und
  Telefon, Quelle sowie Anlass, Allergien und Gastnotiz (sofern vorhanden).
- Betreff ist auf einen Blick lesbar: „Neue Reservierung – 08.07. 19:00 ·
  Erika Musterfrau (4 P.)".
- Eigene Empfängeradresse konfigurierbar; ohne Angabe geht die Mail an die
  Kontakt-E-Mail des Standorts. Standardmäßig deaktiviert. 3 Tests.

## [1.83.0] – 2026-07-06

### Behoben: Sperrzeiten, Sonderzeiten & Öffnungszeiten wirkten nicht bei manuell gewähltem Tisch
- **Ursache:** Beim Anlegen einer Reservierung wurde die Verfügbarkeit nur bei
  automatischer Tischzuweisung geprüft. Sobald ein Tisch **manuell gewählt**
  wurde (öffentlicher Tischplan oder interner Reservierungs-Picker), lief nur
  ein „Tisch belegt?"-Check – Sperrzeiten, geschlossene Sonderzeit-Tage und
  Öffnungszeiten wurden komplett übersprungen.
- Jetzt gilt: **jede** Reservierung – auch mit manuell gewähltem Tisch – muss
  innerhalb der Öffnungs-/Sonderzeiten liegen und darf nicht in eine Sperrzeit
  fallen (standortweit **und** raumspezifisch für die gewählten Tische).
  Bewusstes Überbuchen bleibt über die Überbuchungs-Berechtigung möglich.
- 4 neue Regressionstests (Sperrzeit, geschlossener Sondertag, außerhalb der
  Öffnungszeiten, gültige Zeit).

## [1.82.1] – 2026-07-06

### Geändert: Reservierungsbuch zeigt standardmäßig alle Buchungen
- Der Standard-Zeitraum im Reservierungsbuch ist jetzt **„Alle"** statt „Heute".
  Beim Öffnen sieht das Personal sofort das komplette Buch (Vergangenheit,
  heute und Zukunft), ohne dass ein versehentlicher „Heute"-Filter Einträge
  ausblendet. Die anderen Zeitraum-Presets bleiben unverändert wählbar; „Alle"
  gilt nun als Standard und erscheint nicht mehr als aktiver Filter.

## [1.82.0] – 2026-07-06

### Neu: Umbuchungsfrist einstellbar + kritische Mails garantiert zugestellt
- **Umbuchungsfrist (Min.)** ist jetzt in den Buchungsregeln editierbar. Sie
  steuert, bis wie viele Minuten vor dem Termin ein Gast online umbuchen darf –
  war bisher fest auf 120 Minuten, obwohl die Logik das Feld längst nutzte.
- **Magic-Link- und Billing-Mails gehen synchron raus** (nicht mehr über die
  Queue): Anmelde-/Bestätigungslinks fürs Kundenkonto sowie SEPA-Bestätigungen
  und Zahlungs-/Mandats-Benachrichtigungen werden sofort zugestellt, auch wenn
  der Queue-Worker oder Redis gerade steht. (`->send()` bzw. `->sendNow()`).
- Settings-Tiefe geprüft: alle übrigen Buchungs-Einstellungen sind bereits
  einstellbar. 4 neue Tests.

## [1.81.0] – 2026-07-06

### Neu: Aufräum-Job für alte Feedback-Anfragen
- Nie beantwortete Feedback-Anfragen älter als 6 Monate werden täglich (03:45)
  automatisch entfernt, damit die Tabelle nicht unbegrenzt wächst.
  Beantwortete Anfragen bleiben unangetastet — ihre Bewertung/Kommentar wird
  für Berichte gebraucht. `FeedbackRequest::pruneUnanswered()`, 1 Test.

### Intern: CI-Deprecation behoben (Node 20 → 24)
- `actions/checkout` und `actions/setup-node` von v4 auf **v5** gehoben. Die
  GitHub-Runner laufen inzwischen auf Node 24; die v4-Actions lösten eine
  Node-20-Deprecation-Warnung aus. Läufe sind jetzt warnungsfrei.

## [1.80.1] – 2026-07-06

### Intern: Admin-Routen-Smoke-Test
- Neuer Test hittet automatisch **jede** parameterfreie `admin.*`-GET-Route mit
  einem Voll-Rechte-Owner und stellt sicher, dass keine einen Serverfehler
  (500) wirft. Neue Routen werden automatisch mitgeprüft. Fängt Render-/
  Controller-Regressionen (wie den Tag-Delete-500) sofort. SSE-Stream und
  externe SEPA-Redirects sind ausgenommen.

## [1.80.0] – 2026-07-06

### Verbessert: Änderungsprotokoll in Klartext (für Gastro-Teams statt Techniker)
- Aus „Auditlog" wird das **Änderungsprotokoll** mit klarer Struktur: pro
  Eintrag eine Karte „**Aktion · Wer · Wann**" und darunter eine kleine Tabelle
  **Feld · Vorher → Nachher**.
- **Technische Codes sind weg**: `reservation.status_changed` → „Reservierung:
  Status geändert", `table.deleted` → „Tisch gelöscht" usw. Feldnamen sprechend
  (`party_size` → „Personenzahl", `last_name` → „Nachname").
- **Werte werden übersetzt**: Status `confirmed`→„Bestätigt", `seated`→„Am Tisch";
  Ja/Nein statt true/false; Beträge als „25,00 €"; Datumswerte als „TT.MM.JJJJ
  HH:MM"; Anrede „Du/Sie". Leere Vorher-Werte als „leer", gelöschte Felder klar
  markiert.
- Immer deutsche Werte-Übersetzung (unabhängig von APP_LOCALE). 3 Tests.

## [1.79.0] – 2026-07-06

### Neu: Timeline-Ansicht im Reservierungsbuch (Tische × Uhrzeit)
- Umschalter **Liste | Timeline** oben im Reservierungsbuch. Die Timeline zeigt
  ein Tagesraster: Tische (nach Raum gruppiert) auf der Y-Achse, die
  Öffnungszeiten des Tages auf der X-Achse, jede Reservierung als farbigen
  Balken (Position/Breite = Start/Dauer).
- Farbcodierung nach Status (Anfrage/bestätigt/sitzt/abgeschlossen), Klick öffnet
  die Reservierung, „Jetzt"-Linie markiert die aktuelle Uhrzeit, Stundengitter
  und Legende. Reservierungen ohne feste Tischzuweisung stehen in einer eigenen
  Zeile.
- Der gewählte Datumsbereich bestimmt den Tag (erster Tag der Range). 2 Tests.

## [1.78.0] – 2026-07-06

### Neu: Sammelaktionen im Reservierungsbuch
- Checkbox-Spalte mit „Alle auswählen"; bei Auswahl erscheint eine Aktionsleiste:
  **Bestätigen · No-Show · Auschecken · Stornieren (Restaurant)** für alle
  markierten Reservierungen auf einmal (mit Bestätigungsdialog).
- Nicht erlaubte Statuswechsel werden übersprungen und in der Erfolgsmeldung
  ausgewiesen („3 geändert, 1 übersprungen"). Stornos stoßen wie gewohnt die
  Anzahlungs-Erstattung an; Berechtigungen gelten je Aktion.
- Check-in bleibt bewusst Einzelaktion (Check-in-Zeit-Dialog). 3 Tests.

## [1.77.0] – 2026-07-06

### Verbessert: Audit-Log zeigt lesbare Änderungen (wer · wann · was · von · auf)
- Die Spalte „Änderungen" zeigt statt Roh-JSON jetzt aufgelöste Diff-Zeilen
  pro Feld: alter Wert durchgestrichen → neuer Wert fett; neu gesetzte Werte
  grün, entfernte rot markiert. Unveränderte Felder werden ausgeblendet,
  Booleans als ja/nein formatiert, lange Werte gekürzt.
- Bei mehr als 3 Änderungen klappt „+ n weitere" die Restliste auf.
- Neue Helper-Methode `AuditLog::fieldChanges()`; 2 Tests.

## [1.76.0] – 2026-07-06

### Neu: Visueller Tischplan beim internen „Reservierung anlegen"
- Das Personal sieht jetzt denselben grafischen Tischplan wie der Gast online:
  Raum-Tabs, Tische mit Live-Status (frei / belegt / Größe passt nicht /
  Raum gesperrt) für das gewählte Zeitfenster — statt des bisherigen
  Multi-Select-Dropdowns.
- **Mehrfachauswahl** per Klick (Gruppen über mehrere Tische), Auswahl wird
  unten als Text angezeigt; leer lassen = automatische Zuweisung wie bisher.
- Belegte Tische sind erst wählbar, wenn die Überbuchungs-Checkbox aktiv ist
  (mit Hinweis). Datum/Uhrzeit/Personen/Dauer ändern lädt den Plan neu.
- Neuer Endpoint `reservations/floorplan-availability`
  (permission `reservations.create`), berücksichtigt Puffer, Blackouts und
  bestehende Reservierungen. 3 neue Tests.

## [1.75.0] – 2026-07-06

### Verbessert: Startseiten-Polish — Premium-Feinschliff auf allen Ebenen
- **Film-Grain-Textur** über der ganzen Seite (subtiles SVG-Rauschen) für den
  hochwertigen, taktilen Look.
- **Cursor-Spotlight** auf allen Karten (Branchen, Preise): ein sanfter
  Marken-Glow folgt der Maus (nur auf Pointer-Geräten).
- **Shine-Sweep** auf den Primär-Buttons (Hero, CTA, Demo-Abschluss) beim Hover.
- **Schimmer-Animation** auf dem Akzentwort „Gastgeber" im Hero
  (Verlaufstext, mit sauberem Fallback).
- **Blur-in-Reveal**: Sektionen erscheinen mit weichem Tiefenschärfe-Effekt.
- **Beliebtester Tarif** bekommt einen langsam rotierenden Conic-Farbring.
- **Preis-Count-Up**: Preise zählen beim Einscrollen hoch.
- **Geneigtes Marquee-Band** (editorialer −1,1°-Tilt mit Schattenwurf).
- **Aurora-Animation** im CTA-Block (lebendige Farbnebel), Halo-Ringe an den
  Schritt-Nummern, Marken-Akzent auf geöffneten FAQ-Einträgen, veredelte
  Feature-Chips mit Icon-Kacheln.
- **Scroll-Progress-Bar** in Markenfarbe am oberen Rand.
- Alles abhängigkeitsfrei und `prefers-reduced-motion`-konform.

## [1.74.0] – 2026-07-06

### Neu: Logo als echtes SVG (Vektorgrafik aus den Fraunces-Konturen)
- Das Logo ist jetzt eine **echte Vektorgrafik**: Die Glyphen-Konturen werden
  direkt aus der Fraunces-Variable-Font extrahiert (S in Gewicht 600, Wortmarke
  in 500) — gestochen scharf in jeder Größe, nur 1,7 KB (Mark) bzw. 7,8 KB
  (Volllogo mit Schriftzug).
- Dateien: `logo-mark.svg` (Kachel, ersetzt das PNG in Header/Footer/Auth/Trial),
  `logo.svg` (Kachel + „Swayy"-Wortmarke, z. B. für externe Verwendung) und
  `favicon.svg` (modernes SVG-Favicon, von Browsern bevorzugt; PNG/ICO bleiben
  als Fallback).
- Reproduzierbar über `node scripts/generate-logo-svg.mjs` (fontkit + wawoff2
  als Dev-Dependencies).

## [1.73.0] – 2026-07-06

### Neu: Favicon-Kachel ist jetzt das offizielle Logo
- Die aus dem Favicon bekannte Teal-Kachel mit dem Fraunces-„S" ist jetzt als
  Grafik (`/logo-mark.png`) das Logo überall dort, wo bisher die CSS-gebaute
  Kachel saß: Marketing-Header und -Footer sowie die Trial-abgelaufen-Seite.
  Logo und Favicon sind damit pixelidentisch.
- Auch die Auth-Seiten (Login, Registrierung, Passwort vergessen/zurücksetzen,
  Abmelden) zeigen statt des reinen Schriftzugs jetzt Marke + Fraunces-Wortmarke.

## [1.72.0] – 2026-07-06

### Neu: Favicon aus dem Logo-Symbol
- Vollständiges Favicon-Set aus der Logo-Kachel: Teal-Verlauf
  (wie das Markenzeichen) mit dem **„S" in Fraunces** — gerendert mit der
  echten Schrift des Schriftzugs.
- Formate: `favicon.ico` (16+32 als echtes ICO), PNG in 16/32/192/512 px,
  `apple-touch-icon.png` (180 px) sowie `theme-color` (#0f766e) für
  Mobile-Browserleisten.
- Eingebunden über ein zentrales Partial (`partials/favicons`) in allen
  Layouts (Marketing, Public, Admin, SaaS) und Auth-Seiten.

## [1.71.2] – 2026-07-06

### Behoben: Deployments brauchten manuelles `view:clear` auf dem Server
- **Ursache:** `storage/` wird per Bind-Mount dauerhaft in den Container
  eingehängt (siehe `docker-compose.yml`) – der kompilierte Blade-View-Cache
  darin überlebt jeden Image-Update. Beim Start eines neuen Images verglich
  Laravel nur Zeitstempel, um zu entscheiden, ob eine View neu kompiliert
  werden muss; das ist über Image-Rebuilds hinweg nicht zuverlässig, sodass
  gelegentlich der alte kompilierte Stand weiter ausgeliefert wurde – obwohl
  Version und Code längst aktuell waren.
- `docker/entrypoint.sh` räumt jetzt bei **jedem** Containerstart automatisch
  `view:clear`, `config:clear` und `route:clear` auf, bevor Config/Routes neu
  gecacht werden. Damit ist ein Deploy künftig ohne manuelles Eingreifen auf
  dem Server sofort sichtbar.

## [1.71.1] – 2026-07-06

### Neu: Konfetti bei der Bestätigung der Startseiten-Demo
- Beim erfolgreichen Abschluss der spielbaren Demo-Buchung platzt ein
  kleiner, markenfarbener Konfetti-Schwall über der Karte (leichtgewichtig,
  ohne Abhängigkeit, räumt sich nach ~2s selbst auf). Respektiert
  `prefers-reduced-motion`. „Nochmal ausprobieren" setzt auch das
  Konfetti-Layer zurück.

## [1.71.0] – 2026-07-06

### Neu: Tischwahl in der Startseiten-Demo
- Nach der Uhrzeitwahl erscheint — wie auf der echten Buchungsseite — ein
  Mini-Tischplan „Tisch wählen (optional)" mit frei/belegt-Legende.
- **1–2 Tische sind pro gewähltem Slot immer belegt** (wechseln je nach
  Uhrzeit); Tische, die für die Personenzahl zu klein sind, sind ebenfalls
  nicht wählbar (mit erklärendem Tooltip).
- Gewählter Tisch färbt sich in der Markenfarbe, erneutes Tippen wählt ab.
  Der Tisch erscheint in der Bestätigung („… · Tisch T6") und in der live
  reagierenden „Neue Buchung"-Karte. Slot- oder Datumswechsel setzt die
  Tischwahl zurück. Weiterhin rein clientseitig.

## [1.70.2] – 2026-07-06

### Geändert: Schwebende „Anzahlung erhalten"-Karte im Hero entfernt
- Die Karte überlagerte die spielbare Demo und störte dort; entfernt.
  Die „Neue Buchung"-Karte (reagiert live auf die Demo) bleibt, ebenso die
  Anzahlungs-Illustration im Zahlungen-Abschnitt.

## [1.70.1] – 2026-07-06

### Verbessert: Startseiten-Demo spiegelt jetzt die echte Buchungsseite
- Die spielbare Demo im Hero ist nun eine **originalgetreue Mini-Replik** der
  echten Buchungsseite: Marken-Hero mit Restaurantname („Trattoria Sonnenhof"),
  nummeriertes Akkordeon mit gesperrten/erledigten Schritten („Wie viele
  Personen?" mit großen Zahl-Buttons → „Wann?" mit Datumsfeld + Slots →
  „Deine Angaben"), „Ändern"-Links, Datenschutz-Häkchen und „Jetzt reservieren"
  — exakt der Flow, den Gäste auf swayy.de/book/… erleben.
- Ausgewählte Slots füllen sich in der Markenfarbe (wie echt), Datumswechsel
  setzt die Slot-Auswahl zurück, spätere Schritte sperren sich beim Ändern.
- Bestätigungsansicht wie die echte Confirmation-Seite (Häkchen, Danke-Zeile,
  Zusammenfassung, Demo-Code) — inklusive des Buttons „Das will ich für meinen
  Betrieb". Weiterhin rein clientseitig: nichts wird gespeichert.

## [1.70.0] – 2026-07-06

### Neu: Startseite mit spielbarer Buchungs-Demo & wärmerer Tonalität
- **Interaktive Demo im Hero**: Die statische Buchungs-Attrappe ist jetzt eine
  echte, durchspielbare Mini-Buchung (Datum → Personen → Uhrzeit → Name →
  Bestätigung mit Demo-Code) — komplett im Browser, es wird nichts gespeichert.
  Die schwebende „Neue Buchung"-Karte reagiert live auf die Demo-Eingaben,
  Datumsangaben sind dynamisch (nächste 4 Tage). Angelehnt an den echten
  Buchungsflow inkl. „sitzt seit"-Status im Live-Board-Mock.
- **Neue Tonalität**: Komplette Marketing-Copy auf warmes, direktes Du mit
  Alltagsszenen („Freitagabend, volles Haus — und das Telefon? Bleibt still.",
  „Es ist 19:40, die Küche ruft…", „Der Sechser-Tisch, der samstags nicht
  auftaucht") statt Feature-Prosa. Hero: „Deine Gäste buchen. Du bist einfach
  Gastgeber."
- Zweiter Hero-CTA „Erst mal ausprobieren" springt zur Demo und lässt sie kurz
  aufleuchten. Feature-Grid um „Du oder Sie — deine Gäste, dein Ton" ergänzt.
- Typografie unverändert: Fraunces Variable bleibt Logo- und Akzentschrift.

## [1.69.1] – 2026-07-06

### Behoben: Tag löschen warf einen Serverfehler (500)
- Beim Löschen eines Reservierungs-Tags brach die Aktion mit einem 500er ab:
  Der Audit-Log-Aufruf übergab das Tag-Modell im Feld für „alte Werte"
  (Array erwartet). Das Tag wurde dadurch nicht gelöscht.
- Korrigiert; Löschen protokolliert jetzt sauber Name + Farbe. Neuer
  CRUD-Regressionstest (inkl. Schutz von System-Tags) deckt den Fall ab.
- Gefunden bei einem vollständigen Klick-/CRUD-Durchlauf der Anwendung; alle
  übrigen Admin-Seiten und CRUD-Flows (Reservierung anlegen→Check-in→Checkout,
  Tisch/Raum/Waitlist, öffentliche Buchung) liefen fehlerfrei.

## [1.69.0] – 2026-07-02

### Verbessert: UI/UX-Feinschliff nach Best Practice (A11y, Formulare, Feedback)
Gezielte, app-weite Verbesserungen ohne funktionale Änderung.

- **Doppel-Absenden verhindert**: Jedes klassisch abgeschickte Formular sperrt
  seine Buttons nach dem Submit und zeigt einen dezenten Ladespinner – kein
  versehentliches doppeltes Absenden mehr (z. B. bei Zahlungen/Mails). Setzt
  sich nach Rückkehr per Back-/Forward-Cache automatisch zurück.
- **Barrierefreiheit**: „Zum Inhalt springen"-Link (Tastatur), `aria-current`
  auf dem aktiven Navigationspunkt, `aria-expanded`/`aria-controls` +
  Fokus-Management am mobilen Menü, Fokusführung im Bestätigungs-Dialog,
  `role="status"`/`role="alert"` auf Erfolgs-/Fehlermeldungen.
- **`prefers-reduced-motion`** wird respektiert (Animationen/Transitions aus).
- **Formular-UX**: `inputmode` (E-Mail/Telefon) für passende Touch-Tastaturen,
  `autocomplete` konsequent gesetzt, alle Event-Felder korrekt mit Labels
  verknüpft (`for`/`id`) inkl. Inline-Fehlermeldungen.
- **Flash-Meldungen**: schließbar (✕) und mit sanftem Auto-Ausblenden bei
  Erfolg; Fehlermeldungen bleiben stehen.
- **Zeigefinger-Cursor** auf allen Bedienelementen (Tailwind-v4-Preflight
  korrigiert), einheitlicher Fokusring bereits vorhanden.

## [1.68.1] – 2026-07-02

### Behoben: Audit-Fixes (Security & Datenintegrität)
Vollständiges Audit (Security, Funktion, CRUD, Edge-Cases) über den seit v1.53
neu hinzugekommenen Funktionsumfang; alle bestätigten Befunde behoben.

- **Tisch-Löschung ohne Prüfung**: Ein Tisch mit noch bevorstehenden aktiven
  Reservierungen ließ sich löschen, sodass die Reservierung unbemerkt
  tischlos wurde. Löschen ist jetzt blockiert, solange künftige aktive
  Reservierungen an diesem Tisch hängen (analog zum bestehenden Schutz bei
  Räumen).
- **SaaS-Impersonation zu weit gefasst**: `readonly_admin`/`billing_admin`
  konnten sich in fremde Betriebe einloggen und dort im vollen Admin-Kontext
  agieren. Erfordert jetzt dieselbe Schreibrechte-Stufe wie andere
  Tenant-Änderungen (nur super_admin/support_admin).
- **GoCardless-Webhook ohne Replay-Schutz**: Ein erneut zugestelltes,
  gültig signiertes Event konnte doppelt verarbeitet werden (doppelte Mails,
  überschriebener Mandatsstatus). Verarbeitete Event-IDs werden jetzt
  dedupliziert.
- **SMS-Fehler unsichtbar**: Fehlgeschlagene Erinnerungs-SMS wurden nur in der
  NotificationLog-Tabelle vermerkt, nicht geloggt. Jetzt zusätzlich per
  `Log::warning` sichtbar für den Betrieb.
- **Defense-in-Depth Gästeverwaltung**: Route-gebundene Gast-Aktionen prüfen
  jetzt zusätzlich zum globalen Tenant-Scope explizit die Tenant-Zugehörigkeit
  (konsistent zu Reservierung/Standort/Event).
- **Check-in nach Mitternacht**: Eine gewählte Check-in-Zeit landete bei
  Check-ins kurz nach Mitternacht für eine Reservierung vom Vorabend ~24h in
  der Zukunft. Liegt die gewählte Zeit implausibel weit voraus, wird jetzt der
  Vortag angenommen.
- **Token-Routen ohne Rate-Limit**: Reservierungs-, Event-Buchungs-,
  Warteliste- und Feedback-Token-Routen haben jetzt ein moderates Throttle.
- 8 zusätzliche Tests. Vollständiger Audit-Bericht: `AUDIT-2026-07-02.md`.

## [1.68.0] – 2026-06-30

### Neu: Du/Sie-Anrede auf allen öffentlichen Gastseiten (Teil 2)
- Nach den E-Mails/SMS (v1.67.0) respektieren jetzt auch **alle öffentlichen
  Gastseiten** die Anrede-Einstellung: Buchungsseite, Bestätigung, Verwalten,
  Umbuchen, Storno, Warteliste, Feedback, Kundenportal und Event-Seiten.
- Damit ist die pro-Standort-Einstellung **Anrede (Sie/du)** durchgängig
  wirksam (Web + E-Mail + SMS). Standard bleibt **Sie**; das Personal-/Admin-
  Backend bleibt formell.
- 2 zusätzliche Tests (Buchungsseite Du/Sie).

## [1.67.0] – 2026-06-30

### Neu: Du/Sie-Anrede in allen Gast-E-Mails & SMS (Teil 1)
- Die vorhandene Einstellung **Anrede (Sie/du)** pro Standort wirkt jetzt auch in
  der Gast-Kommunikation. Bisher wurde sie nur auf der Bestätigungsseite beachtet.
- **Gast-E-Mails**: Standardtexte (Bestätigung, Anfrage, Storno, Ablehnung,
  Erinnerung, Feedback, Warteliste) gibt es nun in einer Du- und einer
  Sie-Variante; ausgewählt nach Standort-Einstellung. Eigene Vorlagen
  überschreiben weiterhin.
- Auch Magic-Link-/E-Mail-Bestätigung, Gegenvorschlag (Tischänderung),
  Warteliste-Angebot und Event-Buchungsbestätigung respektieren die Anrede.
- **SMS-Erinnerung** nutzt ebenfalls Du bzw. Sie.
- Standard bleibt **Sie**. Zentrale Hilfsmethode `LocationSettings::du()`.
- 4 Tests.

## [1.66.1] – 2026-06-30

### Behoben: Tischplan im Live-Board wurde bei „Einpassen" immer kleiner
- Jeder Klick auf **„Einpassen"** verkleinerte den Plan schrittweise. Zwei
  Ursachen:
  1. **Doppelte Skalierung** – die Canvas-Box wurde *und* per `transform`
     skaliert. Jetzt trennt ein innerer Wrapper (`.canvas-inner`) die Skalierung
     von der Box-Größe; die Box entspricht exakt der sichtbaren Größe.
  2. **Stage ohne feste Höhe** – der Plan-Bereich schrumpfte auf die (kleinere)
     skalierte Canvas, sodass das nächste „Einpassen" eine kleinere Fläche maß
     (Rückkopplung). Der Bereich hat jetzt eine feste Höhe.
- Ergebnis: „Einpassen" ist stabil und zeigt den Plan **so groß wie möglich**.

## [1.66.0] – 2026-06-30

### Neu: Checkout-Bestätigung + Walk-in-Dialog schließt automatisch
- **Walk-in platzieren schließt den Tisch-Dialog.** Nach dem Setzen einer
  Walk-in-/Tisch-teilen-Gruppe wird das Detail-Panel im Live-Board automatisch
  geschlossen.
- **Auschecken fragt jetzt nach.** Überall, wo Gäste ausgecheckt werden (Live-
  Board, Reservierungsbuch, Reservierungs-Detail), erscheint zuerst ein
  Bestätigungsdialog. Der **„✓ Auschecken"-Button ist hervorgehoben** (grün) und
  mit großen, touch-tauglichen Schaltflächen versehen.
- Auch No-Show/Storno auf der Detailseite bestätigen jetzt über denselben Dialog.
- Neue wiederverwendbare `data-confirm`-Mechanik im Admin-Layout + eigener
  Bestätigungsdialog im Live-Board.

## [1.65.0] – 2026-06-30

### Geändert: Belegte Tische zeigen „seit wann" + Live-Verweildauer
- Im Live-Board zeigt ein **besetzter (eingetroffener) Tisch** jetzt **„seit
  HH:MM"** (Check-in-Zeit) statt „bis HH:MM" – plus eine **live mitlaufende
  Verweildauer** („⏱ 1 Std 15 Min"), die sich alle 30 Sekunden aktualisiert,
  ohne Neuladen.
- Gilt für Tischplan-Kacheln, das Tisch-Detail-Panel und die Timeline-Karten.
  Wartende/kommende Tische zeigen weiterhin „bis"/„ab".
- Backend liefert `seated_ts` (Unix-Zeitstempel) je belegtem Tisch; der Client
  rechnet die Dauer live hoch.
- 2 Tests; Board live verifiziert.

## [1.64.0] – 2026-06-30

### Neu: Datumsbereich im Reservierungsbuch + app-weiter Filter-Hinweis
- **Zeitbereich-Filter wie in Kimai.** Das Reservierungsbuch filtert jetzt über
  einen Datumsbereich mit Schnellauswahl: Heute, Gestern, Diese Woche, Letzte
  Woche, Dieser Monat, Letzter Monat, Letzte 7 Tage, Letzte 30 Tage, Alle – plus
  frei wählbarer Von/Bis-Bereich. (Bisher nur ein einzelner Tag.)
- **„Filter aktiv"-Hinweis app-weit.** Ist ein Filter gesetzt, erscheint ein gut
  sichtbarer Banner mit den aktiven Filtern und einem **„Filter löschen"**-Button
  – im Reservierungsbuch, in der Gästedatenbank und im Auditlog (wiederverwendbare
  `<x-active-filters>`-Komponente).
- 4 Tests.

## [1.63.0] – 2026-06-30

### Neu: Check-in-Zeit erfassen & anpassen
- **„sitzt seit" zeigt die echte Check-in-Zeit** (Klick auf „Eingetroffen"),
  nicht mehr die geplante Reservierungszeit. Im Board-Timeline-Eintrag wurde
  bisher fälschlich die Planzeit angezeigt (`r.time` statt der tatsächlichen
  `seated_at`).
- **Check-in-Dialog:** Klick auf „Eingetroffen" öffnet ein touch-freundliches
  Modal mit der aktuellen Uhrzeit. Sehr einfach anpassbar – große ▲▼-Buttons
  für Stunde/Minute, Schnell-Chips (−15/−5/Jetzt/+5/+15) und direkte
  Uhrzeiteingabe. Die gewählte Zeit wird als `seated_at` gespeichert.
- Backend: `transition()` akzeptiert optionale Check-in-Zeit (in der Zeitzone
  der Reservierung, korrekt nach UTC konvertiert); `BoardController::present()`
  liefert `seated_since`.
- 3 Tests; Modal-UI live verifiziert.

## [1.62.0] – 2026-06-29

### Neu: Bearbeiten direkt im Tischplan (Teil 2)
- **Tisch bearbeiten, wo man ihn sieht.** Im Tischplan-Editor hat jeder Tisch
  jetzt einen ✎-Button: Name, Min/Max-Plätze und Eigenschaften (online buchbar,
  kombinierbar, Außenbereich, barrierefrei) ändern – ohne den Umweg über
  Einstellungen → Räume & Tags. `FloorPlanController::updateTable`
  (permission:floorplan.update), Änderung erscheint sofort live im Plan.
- **Tischkombinationen bearbeiten.** Bestehende Kombinationen (Tische, Name,
  Min/Max) lassen sich jetzt über ✎ ändern statt löschen+neu.
  `updateCombination`.
- 4 Tests; Tisch-Edit live im Browser verifiziert.

## [1.61.0] – 2026-06-29

### Neu: Bearbeiten statt löschen+neu (Teil 1)
- **Anzahlungsregeln bearbeiten.** Bisher nur anlegen/löschen – jetzt aufklappbar
  pro Regel mit vorausgefülltem Formular (Name, Personenzahl, Betrag, Uhrzeit,
  Zahlungsfrist). `updateDepositRule` (permission:payments.manage).
- **Reservierungs-Tags umbenennen.** „✎" am Tag in Einstellungen → Räume & Tags;
  `tags.update` (System-Tags bleiben geschützt).
- 4 Tests.

## [1.60.0] – 2026-06-29

### Neu
- **Stammdaten in Einstellungen → Allgemein.** Bisher waren Betriebsname und
  Standort-Kontaktdaten (Adresse/Telefon/E-Mail/Zeitzone) nur auf der separaten
  Seite „Standorte" editierbar – für Ein-Standort-Betriebe an unerwarteter
  Stelle. Jetzt direkt im Allgemein-Tab: Betriebsname, Standortname, Telefon,
  E-Mail, Adresse, Zeitzone und Begrüßungstext der Buchungsseite. Slug bleibt
  beim Umbenennen stabil; bei mehreren Standorten Link zur Standortverwaltung.
- 3 Tests.

## [1.59.2] – 2026-06-29

### Behoben
- **Tischplan zeigte dauerhaft „Bearbeiten aktiv" + „Speichern".** Die
  Inline-`.fp-*`-Styles (`display:flex/inline-flex`) überschrieben Tailwinds
  `.hidden` (gleiche Spezifität, spätere Quellreihenfolge) – dadurch waren
  Bearbeiten-Hinweis, Speichern-Button und Raum-Edit-Steuerung **immer
  sichtbar**, und der Ansicht/Bearbeiten-Umschalter hatte keine optische Wirkung.
  `.hidden` gewinnt jetzt (`!important`); der Tischplan startet sauber im
  Lese-/Betriebsmodus.

## [1.59.1] – 2026-06-29

### Behoben
- **Onboarding-Banner blieb dauerhaft hängen.** Das Dashboard zeigte
  „Einrichtung nicht abgeschlossen – Öffnungszeiten und mindestens ein Tisch
  fehlen noch" allein anhand des `onboarding_completed_at`-Zeitstempels – auch
  wenn Öffnungszeiten und Tische längst existierten (z. B. bei manueller
  Einrichtung ohne Wizard). Jetzt prüft das Dashboard den **echten Datenstand**
  (Öffnungszeiten + Tische bzw. Salon: Mitarbeiter + Leistungen); ist alles da,
  wird das Onboarding automatisch als erledigt markiert und das Banner
  verschwindet.

## [1.59.0] – 2026-06-29

### Behoben/Neu: Gast-Tischwahl sichtbar gemacht
- **Gewählter Tisch war „unsichtbar".** Der vom Gast gewählte Tisch wurde zwar
  korrekt angehängt **und** sperrte den Slot (auch bei Anfragen) – aber er wurde
  dem Gast **nirgends angezeigt**, daher der Eindruck „kein Effekt". Jetzt steht
  er auf der **Bestätigungsseite** („Ihr Wunschtisch: …") und im Admin-
  Reservierungsdetail mit Badge **„Wunschtisch vom Gast"**.
- Neues Flag `table_chosen_by_guest` (Migration) – trennt aktive Gast-Wahl von
  automatischer Zuweisung.
- **Gegenvorschlag:** Ändert das Personal einen vom Gast gewählten Tisch, erhält
  der Gast automatisch eine Info-Mail über den neuen Tisch; das „Wunsch"-Flag
  wird dabei entfernt.
- 3 Tests.

## [1.58.0] – 2026-06-29

### Geändert: bessere Mail-Zustellbarkeit (weniger Spam)
- **Absendername** zeigt jetzt den Betrieb statt des generischen globalen Namens.
  Die `TemplatedMail`-Envelope ignorierte den `fromName`-Parameter komplett –
  alle Mails gingen mit `MAIL_FROM_NAME` (Default „Laravel/Swayy") raus. Jetzt:
  authentifizierte `MAIL_FROM_ADDRESS` (für SPF/DKIM-Alignment) + Anzeigename =
  Betriebsname; Reply-To = Betriebs-E-Mail.
- **Multipart-Mails (Text + HTML)** statt nur Text – ein schlichter, gebrandeter
  HTML-Teil (Platzhalter ersetzt, Links klickbar, Inhalt escaped) verbessert die
  Inbox-Platzierung; reine Text-/HTML-lose Mails werden von Consumer-Filtern
  schlechter bewertet.
- 3 Tests. **Hinweis:** Der Hauptgrund für Spam ist DNS-Authentifizierung
  (SPF/DKIM/DMARC) der Absenderdomain – das ist Server-/DNS-Konfig, kein Code.

## [1.57.0] – 2026-06-29

### Geliefert: angekündigte Features, die keine UI hatten
- **E-Mail-Vorlagen-Editor** (`/admin/templates`, Recht `templates.manage`) – das
  Recht und die `NotificationTemplate`-Override-Logik existierten, aber es gab
  **keine Oberfläche**, um Vorlagen anzupassen (README versprach es). Jetzt:
  Betreff/Text aller 7 automatischen Mails bearbeiten, Platzhalter-Referenz,
  „angepasst/Standard"-Badge, Zurücksetzen auf Standard. Der Renderer nutzt den
  Mandanten-Override automatisch.
- **Feedback-Booster konfigurierbar** – die Logik (positives Feedback → externes
  Bewertungsportal) war verdrahtet, aber die Einstellungen (`feedback_enabled`,
  `feedback_external_url`, `feedback_redirect_min_score`, `feedback_hours_after`)
  waren **nicht im Admin editierbar** → Portal-URL war nie setzbar, die
  Weiterleitung triggerte nie. Jetzt im Tab „Buchungsregeln → Feedback nach dem
  Besuch" einstellbar.
- 7 neue Tests.

## [1.56.0] – 2026-06-29

### Neu / Behoben
- **Warteliste auf der Buchungsseite tatsächlich eintragbar** – bisher erwähnte
  die Seite bei ausgebuchtem Tag die Warteliste nur als **toten Text** (kein
  Link/Formular); der Backend-Endpoint existierte, war aber über die UI nicht
  erreichbar. Jetzt: „Auf die Warteliste setzen →" öffnet ein Formular
  (Name/E-Mail/Telefon + Datenschutz, Honeypot), das per fetch an
  `booking.waitlist` sendet, mit Inline-Erfolg/-Fehlermeldung. Datum/Personen
  werden aus der Buchungsmaske übernommen.
- Versand-Handler folgt **keinem Redirect** (`redirect: 'manual'`): nur echtes
  HTTP 200 gilt als Erfolg, damit ein Validierungs-Redirect nicht fälschlich als
  Erfolg gewertet wird.
- 3 Feature-Tests (Eintrag, Datenschutz-Pflicht, Honeypot).

## [1.55.1] – 2026-06-29

### Behoben (CI / Build)
- **Frontend-Build (und damit der Release-Image-Build) schlug fehl** – `vite build`
  lud über `laravel-vite-plugin` zur **Build-Zeit eine Remote-Font** (`bunny('Instrument
  Sans')`) aus dem Netz; in der CI/offline führte das zu `fetch failed` / `ECONNRESET`.
  Die Font war zudem **ungenutzt** (die CSS hostet Inter/Fraunces bereits selbst via
  `@fontsource-variable/*`). Remote-Font-Config aus `vite.config.js` entfernt → der
  Build hat **keine Netzabhängigkeit** mehr und läuft zuverlässig.

## [1.55.0] – 2026-06-26

### Neu
- **README: vollständige Artisan-Befehlsreferenz** – neuer Abschnitt
  „CLI-Befehle (Artisan)" mit Tabellen (Plattform-Verwaltung, Diagnose & Betrieb,
  Lizenz) inkl. der **kompletten Befehle samt Beispiel-Optionen**, nicht nur der
  Parameter.
- **`php artisan swayy:queue-health`** – zeigt Queue-Verbindung, wartende und
  fehlgeschlagene Jobs (inkl. der letzten 5 Fehler) auf einen Blick; ergänzt
  `swayy:test-mail` für die Mail-/Queue-Diagnose.

## [1.54.0] – 2026-06-26

### Neu / Diagnose
- **`php artisan swayy:test-mail {email}`** – sendet eine Testmail **synchron
  (ohne Queue)** und zeigt Mailer/Host/From an. Trennt eindeutig ein
  SMTP-/Mail-Config-Problem von einem Queue-Worker-Problem.
- README-Abschnitt „Queue & Scheduler" um eine Troubleshooting-Checkliste
  ergänzt (`swayy:test-mail`, `queue:failed`, Container-Logs).

### Hinweis (kein Code-Bug)
- Die Queue-/Worker-/Redis-Konfiguration in `docker-compose.yml` ist korrekt
  (eigener `queue`-Container mit `queue:work`, frische Env – kein Build-Time
  `config:cache` –, Redis-Read-only-Lockup via `--stop-writes-on-bgsave-error
  no` entschärft). Fehlende Mails liegen daher i. d. R. an der **SMTP-Config**
  (`MAIL_*`) oder einem nicht laufenden `queue`-Container, nicht am App-Code.

## [1.53.2] – 2026-06-26

### Geändert
- **GoCardless-Flow vollständig verifiziert** (SEPA-Abrechnung aus v1.52.0):
  Einrichten → Mandat → Subscription → Mails an beide, Kündigen, Webhook-Events
  (Zahlung bestätigt/fehlgeschlagen, Mandat beendet) – alle 6 Feature-Tests grün.
  Webhook gibt bei ungültiger Signatur jetzt **401** zurück (statt des
  nicht-standardisierten 498).

## [1.53.1] – 2026-06-26

### Behoben
- **Passwort-Reset-Mail kam nicht an** – die Mail wurde per `queue()` versendet
  und hing damit an einem laufenden Queue-Worker/Redis (steht der oder ist Redis
  im Read-only-Lockup, geht die Mail still verloren – unabhängig von der Rolle).
  Der Passwort-Reset wird jetzt **synchron** verschickt (unabhängig von der
  Queue); Versandfehler werden geloggt statt verschluckt, die enumeration-sichere
  Erfolgsmeldung bleibt. Regressionstests ergänzt (Super-Admin + normaler Nutzer).

## [1.53.0] – 2026-06-26

### Neu / Geändert
- **SaaS-Admin überarbeitet** – aus der einzelnen scrollbaren Tabelle wurde ein
  echtes Verwaltungs-Interface mit eigenem Layout (Sidebar):
  - **Dashboard** (`/saas`) mit KPI-Karten (Mandanten, Testphasen, Benutzer,
    Reservierungen/Monat), Status-Aufschlüsselung, Tarif-Übersicht und zuletzt
    angelegten Mandanten.
  - **Mandanten** als responsive Karten statt Mini-Tabelle, mit Suche, Inline-
    Bearbeitung (Tarif/Status/Trial), Supportzugriff und einklappbarem Anlegen.
  - **Benutzerverwaltung** (`/saas/users`): Plattform-Benutzer anlegen, Plattform-
    Rolle ändern und löschen (Super-Admin); Schutz vor Selbstlöschung und vor dem
    Entfernen des letzten Super-Admins.
- **Standort-Umschalter ausgeblendet bei nur einem Standort** – statt eines
  sinnlosen Dropdowns wird der Standortname schlicht angezeigt.

## [1.52.1] – 2026-06-26

### Behoben
- **Öffentlicher Tischplan wurde nie angezeigt** – obwohl aktiviert. Die
  Tischplan-Sektion lag im `.sp-body` von Schritt 2 („Wann?"); sobald ein
  Zeit-Slot gewählt wurde, markierte das JS den Schritt als „done", was den
  `.sp-body` per CSS auf `display:none` setzt – und damit den gerade
  eingeblendeten Tischplan gleich wieder versteckte. Der Tischplan ist jetzt ein
  eigener Block zwischen Schritt 2 und 3 und bleibt sichtbar. Regressionstest
  ergänzt (Sektion liegt außerhalb des einklappenden Schritts).

## [1.52.0] – 2026-06-26

### Neu
- **SEPA-Lastschrift fürs Software-Abo (GoCardless)** – Betreiber können ihr
  Abonnement **jederzeit** per Lastschrift einrichten und **direkt im Konto wieder
  kündigen** (neuer Bereich „Abrechnung", Recht `billing.manage`):
  - Mandatserteilung über die GoCardless-Redirect-Seite, danach automatische
    monatliche Subscription in Höhe des Tarifpreises; Tenant wird auf „aktiv"
    gesetzt.
  - **E-Mail an Kunde UND Plattformbetreiber** bei Einrichtung, Kündigung sowie
    asynchronen Ereignissen (Zahlung eingegangen/fehlgeschlagen, Mandat beendet)
    via signiertem GoCardless-Webhook (`/webhooks/gocardless`).
  - Mandats-Einrichtung als „genau-einmal"-Flow per `lockForUpdate` abgesichert
    (kein Doppel-Abo bei doppeltem Rücksprung).
  - Konfiguration über `GOCARDLESS_ACCESS_TOKEN` / `_ENVIRONMENT` /
    `_WEBHOOK_SECRET`; Plattform-Mail-Empfänger `SWAYY_OWNER_EMAIL`.
  - Datenschutzerklärung um GoCardless als Zahlungsdienstleister ergänzt.

## [1.51.1] – 2026-06-26

### Behoben (Tiefen-Audit, 3. Runde)
- **Warteliste: Doppel-Annahme verhindert** – `WaitlistService::acceptOffer`
  prüfte den Angebotsstatus vor der Transaktion und ohne Sperre. Ein
  Gast-Doppelklick auf den Annehmen-Link konnte zwei Reservierungen aus einem
  einzigen Angebot erzeugen (Doppelbuchung, zwei Tische belegt). Das Angebot
  wird jetzt innerhalb der Transaktion per `lockForUpdate` gesperrt und erneut
  geprüft; nur die erste Annahme erstellt eine Reservierung.

## [1.51.0] – 2026-06-26

### Sicherheit / Behoben (Tiefen-Audit)
- **SSRF in ausgehenden Webhooks geschlossen** – Endpoint-URLs wurden nur als
  `https` geprüft. Ein Tenant-Admin konnte interne Adressen hinterlegen
  (`169.254.169.254`, `localhost`, private IPs); der Zustell-Job rief sie auf
  und speicherte die Antwort (reflektiertes SSRF). Neuer `OutboundUrlGuard`
  lehnt URLs ab, die auf private/loopback/link-local/reservierte IPs auflösen
  (sowie URLs mit eingebetteten Zugangsdaten) – geprüft **beim Anlegen und bei
  der Zustellung** (gegen DNS-Rebinding); der HTTP-Client folgt keinen Redirects
  mehr.
- **Doppel-Erstattung verhindert** – `RefundService::process()` war nur durch
  einen Status-Check geschützt und ließ sich für eine bereits laufende Erstattung
  erneut ausführen. Bei gleichzeitigem Lauf (Sofort-Verarbeitung + geplanter
  Batch, oder Wiederholen-Button + Batch) konnte der Anbieter zweimal erstatten.
  Jetzt sichert ein atomarer `approved→processing`-Compare-and-Swap, dass nur ein
  Aufruf die Anbieter-Erstattung ausführt.

## [1.50.0] – 2026-06-26

### Neu / Geschlossene Flow-Lücken
Aus dem Vollständigkeits-Audit – Funktionen, die im Datenmodell/Recht vorhanden,
aber nie über die Oberfläche bedienbar waren:

- **Sperrzeiten (Blackouts) verwalten** (`blackouts.manage`) – Die Logik war
  längst in der Verfügbarkeitsprüfung verdrahtet (Voll-Sperre + Cover-Reduktion),
  aber es gab keine UI. Jetzt: Sperrzeiten pro Standort **oder** Raum anlegen
  (voll gesperrt oder max. Gästezahl) und löschen, im Tab „Öffnungszeiten".
- **Events bearbeiten** – Bisher nur Status änderbar; jetzt vollständiges Edit
  (Titel, Beschreibung, Datum/Zeit, Kapazität, Preis, öffentlich) auf der
  Event-Detailseite. Kapazität kann nicht unter bereits verkaufte Tickets fallen;
  der Slug bleibt stabil (öffentliche Links bleiben gültig).
- **Räume umbenennen & löschen** – bisher nur anlegbar. Löschen ist gesperrt,
  solange noch Tische im Raum sind (kein versehentlicher Tisch-/Historienverlust).
- **Tische bearbeiten** – Name, Min/Max-Kapazität und Eigenschaften (online
  buchbar, kombinierbar, barrierefrei) änderbar (Tab „Räume & Tags"); Anlegen
  und Positionieren weiterhin im Tischplan.
- **Sonderöffnungszeiten löschen** – bisher nur hinzufügbar.

## [1.49.0] – 2026-06-26

### Neu
- **Standort-Verwaltung im Admin** (`/admin/locations`, Recht `locations.manage`) –
  bisher konnte ein weiterer Standort nur per SaaS-Admin oder DB angelegt werden,
  obwohl Tarif-Limit, Standort-Umschalter und pro-Standort-Einstellungen längst
  existierten (Flow-Sackgasse). Jetzt können Inhaber/Admins Standorte **anlegen,
  umbenennen/bearbeiten und aktivieren/deaktivieren**:
  - Tarif-Limit-Prüfung über `PlanLimitService` (Starter/Professional 1,
    Multi-Location 5, Enterprise unbegrenzt) inkl. Hinweis bei erreichtem Limit.
  - Beim Anlegen wird automatisch der `LocationSettings`-Datensatz erzeugt; der
    Slug ist pro Mandant eindeutig und bleibt beim Umbenennen stabil
    (Buchungslinks bleiben gültig).
  - Der letzte aktive Standort kann nicht deaktiviert werden (kein Lockout).
  - Neuer Navigationspunkt „Standorte".

## [1.48.0] – 2026-06-26

### Geändert
- **Betrieb löschen entfernt jetzt wirklich alles** – Die Inhaber-Löschung in
  „Mein Konto → Betrieb löschen" nutzte bisher Soft-Delete, wodurch abhängige
  Daten erhalten blieben. Jetzt `forceDelete`: Mandant samt Standorten,
  Reservierungen, Gästen, Personal, Einstellungen und Audit-Logs wird endgültig
  entfernt (DB-Kaskade), der Slug wird wieder frei.

### Behoben
- **Sicherheits-/Bug-Audit** (Branch `audit/bug-security-fixes`):
  - **Event-Überbuchung** bei gleichzeitigen Buchungen verhindert –
    `EventBookingService::book` serialisiert den Kapazitäts-Recheck nun per
    `pg_advisory_xact_lock` (wie der Reservierungspfad). Vorher konnten zwei
    parallele Buchungen denselben Restplatz belegen.
  - **Ungültiger Reservierungsstatus** führte zu HTTP 500 (ValueError aus
    `ReservationStatus::from`). Wird jetzt per `Rule::enum` sauber abgewiesen.
- Regressionstests ergänzt (Status-Validierung, Betrieb-Hard-Delete inkl.
  Kaskade). Gesamt 207 Tests grün.

## [1.39.0] – 2026-06-26

### Neu
- **Weitere CLI-Auflistungen** für den Plattformbetrieb:
  - `php artisan swayy:reservations` – Reservierungen über alle Mandanten
    (Filter: `--tenant`, `--date`, `--upcoming`, `--status`, `--limit`).
  - `php artisan swayy:billing-requests` – eingegangene Billing-Anfragen
    (Option `--pending` = bestätigt, aber noch nicht freigeschaltet).
  - `php artisan swayy:plans` – Tarife inkl. Mandantenzahl (`--all` für inaktive).
  - `php artisan swayy:stats` – Plattform-Überblick (Mandanten nach Status,
    Nutzer, Gäste, Reservierungen, offene Billing-Anfragen).
- **SaaS-Admin: Trial verlängern** – In der Mandantenübersicht (`/saas/tenants`)
  gibt es jetzt eine Trial-Spalte mit Ablaufdatum und einem „+ Tage"-Feld, das den
  Testzeitraum verlängert und das Konto sofort wieder aktiviert. Trial-Status
  (abgelaufen / Billing ausstehend) wird in der Status-Spalte korrekt angezeigt.

## [1.38.0] – 2026-06-26

### Neu
- **CLI: Nutzerliste** – Neuer Befehl `php artisan swayy:users` listet alle Nutzer
  über alle Mandanten hinweg: ID, Name, E-Mail, Plattform-Rolle (saas_role),
  Mandanten-Mitgliedschaften samt Rolle, angelegt. Optionen: `--tenant=ID|slug`,
  `--saas` (nur Plattform-Admins), `--search=`. Auf dem Server via
  `docker compose exec app php artisan swayy:users`.

## [1.37.0] – 2026-06-26

### Neu
- **CLI: Mandantenliste** – Neuer Befehl `php artisan swayy:tenants` zeigt deine
  Kunden (Betriebe) im Terminal: ID, Name, Slug, Typ, Status, Tarif, Trial-Ende,
  Nutzerzahl, Owner-E-Mail, angelegt. Optionen: `--status=` (z. B. active,
  trial_expired), `--search=` (Name/Slug), `--with-trashed`. Auf dem Server via
  `docker compose exec app php artisan swayy:tenants`.

## [1.36.0] – 2026-06-26

### Neu
- **CLI: Kundenliste** – Neuer Befehl `php artisan swayy:guests` zeigt angelegte
  Kunden im Terminal (Name, E-Mail, Telefon, Besuche, letzter Besuch, angelegt).
  Optionen: `--tenant=ID|slug` (nach Mandant filtern), `--search=` (Name/E-Mail/
  Telefon), `--limit=` (Standard 50, `0` = alle), `--with-anonymized`. Anonymisierte
  (gelöschte) Kunden sind standardmäßig ausgeblendet. Auf dem Server via
  `docker compose exec app php artisan swayy:guests`.

## [1.35.1] – 2026-06-26

### Behoben
- **Falsche Uhrzeiten im Auditlog:** Zeitstempel werden in UTC gespeichert, aber
  unkonvertiert angezeigt – dadurch erschienen die Zeiten 2 Stunden zu früh
  (Sommerzeit). Das Auditlog zeigt die Zeit jetzt in der Zeitzone des Standorts
  (Standard Europe/Berlin).

## [1.35.0] – 2026-06-26

### Neu
- **Tischplan skaliert mit der Raumgröße:** Das Zeichen-Canvas passt sich jetzt
  dynamisch der verfügbaren Breite und der hinterlegten Raumgröße an (1 Einheit =
  1 cm). Unter Einstellungen → Räume eingetragene Meter (Breite × Tiefe) bestimmen
  direkt die Größe und Proportion der Zeichenfläche – große Räume bekommen eine
  große Fläche, alle Tische/Zonen skalieren proportional mit.
- **Realistische, dynamische Tischmaße:** Tischgrößen folgen jetzt gastronomischen
  Standardmaßen (~60 cm pro Gedeck, Tiefe 80–90 cm; runde Tische nach Umfang) und
  wachsen unbegrenzt mit der Personenzahl. Dadurch überlappen die Stühle bei keiner
  Platzzahl mehr – vom 2er-Tisch bis zur Banketttafel. Bestehende Tische werden per
  Migration auf die neuen Maße umgerechnet.

### Behoben
- **Zonen ließen sich nicht anlegen/bearbeiten:** Das Anlegen, Ändern und Löschen
  von Flächenzonen warf serverseitig einen Fehler (falscher Audit-Log-Aufruf) und
  brach mit „Fehler 500" ab. Zonen sind jetzt voll bearbeitbar (anlegen, umbenennen,
  Farbe/Transparenz, Eckpunkte verschieben, löschen); abgesichert durch Tests.

## [1.34.3] – 2026-06-26

### Behoben
- **Betriebstyp-Umschaltung (Restaurant ↔ Friseursalon/Dienstleister) ohne
  sichtbare Wirkung:** Das Settings-Formular wird per AJAX abgeschickt und lädt
  die Seite nur neu, wenn die Antwort ein `reload`-Flag enthält. Beim Typwechsel
  fehlte dieses Flag — der Typ wurde zwar gespeichert, aber Navigation, Auswahl
  und Buchungsseite spiegelten den neuen Typ erst nach manuellem Reload wider.
  `updateTenantType` gibt jetzt `reload: true` zurück; abgedeckt durch zwei neue
  Tests.

## [1.34.2] – 2026-06-25

### Behoben
- **Redis nahm keine Schreibzugriffe mehr an / App nicht erreichbar:** Schlug ein
  RDB-Snapshot fehl (Rechte auf dem Bind-Mount `docker/data/redis`), ging Redis
  per Default in den Read-Only-Modus (`stop-writes-on-bgsave-error yes`). Da
  Cache, Session und Queue alle auf Redis laufen, fiel damit die komplette App
  aus. Redis startet jetzt mit `--dir /data --stop-writes-on-bgsave-error no`
  und einem `redis-cli ping`-Healthcheck; die App wartet via
  `condition: service_healthy` auf ein wirklich antwortendes Redis.

## [1.34.1] – 2026-06-25

### Behoben
- **Container-Restart-Schleife nach Update:** Die Trial-Migration legte Tabelle
  und Spalte in einem Schritt an. Da MySQL-DDL nicht transaktional ist, blieb
  bei einem Abbruch die Tabelle `billing_requests` bestehen, ohne dass die
  Migration als erledigt markiert wurde — der nächste Boot scheiterte an
  „table already exists" und der Container kam nicht mehr hoch. Die Migration
  ist jetzt idempotent (`hasTable`/`hasColumn`-Guards) und re-run-sicher.

## [1.34.0] – 2026-06-25

### Neu
- **Trial-Ablauf (30 Tage):** Nach Ablauf des Testzeitraums werden alle Admin-Bereiche
  gesperrt und Nutzer auf ein Upgrade-Formular weitergeleitet. Das Formular erfasst
  Kontaktdaten, Rechnungsanschrift und gewünschten Tarif — Billing erfolgt manuell
  außerhalb der Anwendung.
- **E-Mail-Bestätigungsflow:** Nach dem Absenden des Formulars erhält der Kunde eine
  Bestätigungs-E-Mail. Erst nach Klick auf den Link (72 h gültig) wird die Anfrage an den
  Plattform-Owner weitergeleitet. Der Tenant-Status wechselt auf `pending_billing`.
- **Owner-Benachrichtigung:** Erst nach E-Mail-Bestätigung durch den Kunden geht eine
  vollständige Mail an `SWAYY_OWNER_EMAIL` mit allen Rechnungsdaten und einem
  Direktlink zur Aktivierung.
- **Billing-Anfragen-Übersicht (Admin):** Neue Seite `/admin/billing-requests` listet alle
  Anfragen mit Status, Tarif, Kontaktdaten und einem „Konto freischalten"-Button.
- **5-Tage-Vorwarnung:** Der tägliche Scheduler sendet 5 Tage vor Trial-Ablauf eine
  Erinnerungs-E-Mail an alle Tenant-Owner-Nutzer sowie an den Plattform-Owner.
  Erneuter Versand wird durch `trial_warning_sent_at` verhindert.
- **Neue Umgebungsvariable:** `SWAYY_OWNER_EMAIL` steuert, an welche Adresse
  Owner-Benachrichtigungen gesendet werden.

## [1.33.0] – 2026-06-19

### Neu
- **Flächenzonen im Tischplan:** Admins können jetzt farbige Polygon-Zonen über den Tischplan
  legen – z. B. „VIP-Bereich", „Außenterrasse" oder „Standardbereich". Das Zeichentool wird
  über den neuen „Zonen"-Button in der Tischplan-Toolbar aktiviert; ein Doppelklick oder Klick
  auf den ersten Vertex schließt das Polygon. Name, Farbe und Transparenz sind frei wählbar.
- **2-stufige Gast-Buchungsansicht:** Wenn Zonen definiert sind, sehen Gäste auf der
  öffentlichen Buchungsseite zuerst eine Übersicht der Bereiche als anklickbare Karten.
  Nach der Wahl werden im Tischplan nur die Tische der gewählten Zone aktiv dargestellt;
  „Alle Bereiche" zeigt den ungefilterter Gesamtplan.
- **Raumgröße in Metern:** Pro Raum können optional reale Abmessungen (Breite/Tiefe in m)
  hinterlegt werden. Ist ein Wert gesetzt, erscheint unterhalb des Canvas ein Maßstab-Ruler.
- **Zonen-Legende:** Oberhalb der Räume wird automatisch eine Farblegende aller definierten
  Zonen eingeblendet.

## [1.32.0] – 2026-06-16

### Neu
- **Website-Widgets:** Gastronomen können die Buchungsfunktion jetzt direkt auf ihrer eigenen
  Website einbinden – in drei Varianten:
  - **Popup-Button** (`/widget/{tenant}/{location}/popup.js`) – Ein Button öffnet das
    Buchungsformular als modales Overlay. Konfigurierbar per `data-label`, `data-color` und
    `data-float` (floating-Button unten rechts). Keyboard-zugänglich (Escape schließt),
    responsiv (Bottom-Sheet auf Mobile, zentriertes Modal ab 640 px).
  - **Eingebettet (iFrame)** – Bekanntes Embed-Script als `<div id="swayy-widget"></div>`
    mit automatischer Höhenanpassung via `postMessage`.
  - **Direktlink** – Styled `<a>`-Button ohne JavaScript für maximale Kompatibilität.
- **Widget-Einstellungen im Admin:** Neue Sektion „Website-Widget" in den Einstellungen mit
  Tab-Auswahl, Live-Vorschau der Snippets und Kopier-Button. Button-Text, Farbe und
  Floating-Modus sind live konfigurierbar und generieren automatisch den passenden Code.

## [1.31.3] – 2026-06-16

### Verbessert
- **Stornierungsseite:** Sachlicherer Text ohne übertriebenes Bedauern – Überschrift zeigt
  direkt „Reservierung storniert" (bzw. „Termin storniert"), Bestätigungs-Emoji ✓ statt 👋,
  und ein ehrlicher Abschiedssatz anstelle der formelhaften Floskel.

## [1.31.2] – 2026-06-16

### Verbessert
- **Tischkombinationen als Modal:** Panel ist jetzt ein zentriertes Modal mit Backdrop
  (statt Slide-Over von rechts), konsistent mit den anderen Elementen im Tischplan.
- **Stirnseiten-Kapazität korrigiert:** Algorithmus war falsch – Tische mit zwei
  Stirnsitzen wurden ans äußere Ende der Reihe gesetzt statt in die Mitte, was zu einer
  zu optimistischen Kapazitätszahl führte. Neue Formel berechnet korrekt:
  `sub = h2×2 + h1 − max(0, h2 − mittlereSlots)` wobei h2/h1 = Anzahl Tische mit 2/1
  Stirnsitzen; Tische in Mittelpositionen können beide Enden an Verbindungsstellen abgeben.

## [1.31.1] – 2026-06-16

### Neu
- **Passwort zurücksetzen:** „Passwort vergessen?"-Link auf der Login-Seite führt zu
  `/passwort-vergessen`. Nach Eingabe der E-Mail wird ein Token-gesicherter Reset-Link
  versendet (60 min gültig). Auf der Reset-Seite wird ein neues Passwort mit
  Stärkevalidierung vergeben. User-Enumeration wird verhindert (immer gleiche Meldung).

## [1.31.0] – 2026-06-15

### Neu
- **Dashboard live KPIs:** Kacheln aktualisieren sich alle 30 Sekunden ohne Seiten-Reload.
  Bei neuen Buchungen oder Anfragen erscheint ein Toast und die betroffenen Kacheln blinken kurz auf.
  Alle Kacheln sind jetzt anklickbar und führen direkt zum jeweiligen Bereich.
- **Reservierungs-Tags:** Farbige Tags (VIP, Allergiker, Geburtstag, …) können in den
  Einstellungen angelegt und auf der Reservierungs-Detailseite zugewiesen werden.
  Tags erscheinen als farbige Punkte auf den Tischen im Tischplan und als Badges im Popup.
- **Tisch wechseln im Tischplan:** Klick auf einen belegten Tisch → „🔄 Tisch wechseln"
  im Popup aktiviert einen Reassign-Modus. Ein Banner erscheint oben; ein Klick auf den
  Zieltisch setzt die Reservierung um.
- **Export mit Datumsbereich:** Der CSV-Export im Reservierungsbuch hat jetzt ein
  Datumsbereich-Dropdown (Von / Bis), anstatt nur den aktuellen Tag zu exportieren.

## [1.30.0] – 2026-06-15

### Neu
- **Tischkombinationen im Tischplan:** Kombinationen werden jetzt direkt im Tischplan
  verwaltet (Schiebepanel über „🔗 Kombinationen"). Neue Kombinationen können per
  Checkbox-Auswahl angelegt werden; bestehende werden einzeln gelöscht.
- **Intelligente Kapazitätsberechnung:** Beim Erstellen einer Kombination wird die
  Gesamtkapazität automatisch vorgeschlagen. Bei eckigen Tischen mit Stirnsitzplätzen
  (ungerade oder ≥ 8 Plätze) werden je nach Anordnung 1–2 Plätze pro Verbindungsstelle
  abgezogen; runde Tische verlieren keinen Platz.
- **AJAX-Einstellungsseite:** Alle Speichern-Formulare übermitteln jetzt per fetch –
  kein Seiten-Reload mehr, kein Scrollen nach oben. Erfolgs- und Fehlermeldungen
  erscheinen als dezenter Toast unten rechts. Formulare, die Listen-Einträge anlegen
  (Anzahlungsregeln, Sonderöffnungszeiten), laden die Seite nach dem Speichern neu
  und kehren zur gleichen Scroll-Position zurück.

### Verbessert
- **Einstellungsseite:** Tisch-Anlegen-Bereich entfernt (Tische werden im Tischplan
  angelegt). Abschnitt „Räume & Tische" heißt jetzt schlicht „Räume" mit direktem
  Link zum Tischplan.
- **Tischkombinationen:** Aus den Einstellungen entfernt; ausschließlich über den
  Tischplan verwaltbar.

Alle nennenswerten Änderungen an Swayy. Das Projekt folgt
[Semantic Versioning](https://semver.org). Die aktuelle Version steht in
`config/version.php` und wird dezent in allen Admin-Oberflächen angezeigt.

## [1.29.1] – 2026-06-15

### Verbessert
- **Freundlichere Fehlermeldungen für Gäste:** Availability-Reason-Codes (`lead_time`,
  `too_far_ahead`, `blackout`, `covers_full`, `no_table`) werden jetzt in verständliche,
  warme Hinweistexte übersetzt statt als technisches Kürzel angezeigt.
- **Umbuchungsseite:** Fehler- und Fristablauf-Nachrichten mit Telefonnummer-Link;
  mehrere Fehler werden als Liste statt Einzelzeile angezeigt.
- **Buchungsseite:** Slot-Nicht-verfügbar-Nachrichten weicher formuliert; Wartelisten-
  Hinweis, Großgruppen-Nachricht und Netzwerkfehler-Text überarbeitet.
- **Stornierungsseite:** Wärmerer Ton, optionale Telefonnummer-Anzeige für Rückfragen.
- **Warteliste-Bestätigung:** Erklärung des Bestätigungslinks hinzugefügt.
- **Reservierung verwalten:** Stornierungsfrist lesbarer formatiert; abgelaufene Frist
  mit Telefonnummer-Link statt technischem Hinweis.

## [1.29.0] – 2026-06-15

### Neu
- **Personenanzahl beim Umbuchen änderbar:** Auf der Umbuchungsseite können Gäste
  jetzt neben Datum und Uhrzeit auch die Personenanzahl anpassen. Die Slot-Auswahl
  lädt automatisch neu wenn eine andere Personenzahl gewählt wird. Bei Salons bleibt
  die Personenanzahl unverändert auf 1. Die neue Personenzahl wird in der Reservierung
  gespeichert und im Audit-Log protokolliert.

## [1.28.6] – 2026-06-15

### Behoben
- **Bestätigungsseite 500-Error:** `@php($isSalon = $location->tenant?->isSalon())` –
  der nullsafe-Operator `?->` im einzeiligen `@php()`-Direktiv brachte Blades
  Regex-Parser durcheinander; `@section` wurde als PHP-Token gewertet → ParseError.
  Fix: auf `@php … @endphp`-Block umgestellt.

## [1.28.5] – 2026-06-15

### Behoben
- **Buchungs-URL bleibt kurz bei Einzelstandort:** `/book/{tenant}` zeigt die Buchungsseite
  direkt (kein Redirect, kein doppelter Slug in der URL). Ein eigener POST-Endpunkt
  `POST /book/{tenant}` leitet den Formular-Submit korrekt weiter; die Standort-Auflösung
  erfolgt automatisch. Mehrere Standorte zeigen weiterhin die Auswahlliste, danach
  `/book/{tenant}/{location}`.

## [1.28.0] – 2026-06-15

### Verbessert
- **Buchungsseite – progressiver Akkordeon-Checkout (Amazon/Shopify-Stil):**
  - Nur der aktive Schritt ist aufgeklappt; abgeschlossene Schritte klappen zu
    einer kompakten Zusammenfassung mit „Ändern"-Button zusammen
  - Restaurant: 3 Schritte – „Wie viele Personen?" → „Wann?" → „Ihre Angaben"
  - Salon: 3 Schritte – „Leistungen wählen" → „Wann & bei wem?" → „Ihre Angaben"
  - Automatisches Vorblättern: Party-Button-Klick öffnet Schritt 2, Slot-Klick
    öffnet Schritt 3 – kein manueller „Weiter"-Button nötig
  - Gesperrte Schritte (opacity 0.38) signalisieren den verbleibenden Weg
  - Bei Formularfehler werden alte Werte (party_size, time) automatisch
    wiederhergestellt und der korrekte Schritt geöffnet

## [1.27.0] – 2026-06-15

### Neu
- **Konfetti-Animation nach Buchung:** Auf der Bestätigungsseite feuert eine dreistufige
  Konfetti-Explosion (canvas-confetti) in der Brand-Farbe – abschaltbar pro Standort
  unter Einstellungen → Buchungsbestätigung.
- **Warme Willkommensnachricht:** Statt generischem Einleitungstext sieht der Gast nach
  einer erfolgreichen Buchung eine persönliche Begrüßung mit Datum, Uhrzeit und
  Begleitungsanzahl – party-size-aware (1 Person: keine Begleitung, 2 Personen: „deine/Ihre
  Begleitung", 3+: „deine/Ihre N-1 Begleitungen"). Du/Sie-Anrede wählbar pro Standort.
- **Setting `guest_address`** (`du` / `Sie`, Standard: `Sie`) und **`confetti_on_booking`**
  (boolean, Standard: `true`) in der Standort-Einstellungs-UI unter „Buchungsbestätigung".

## [1.26.0] – 2026-06-15

### Verbessert
- **Buchungsseite – visuelles Redesign (v2):**
  - Gradient-Hero-Header mit Brand-Farbe ersetzt die flache 6px-Linie; Logo in
    Glasmorphismus-Rahmen, Standortname in weißer Bold-Schrift
  - Zeitslots gruppiert nach Tageszeit (Vormittag / Mittag / Nachmittag / Abend)
    mit beschrifteten Kategorien – sofort erkennbar statt endlose identische Liste
  - Booking-Summary-Strip erscheint sobald Personenzahl + Datum + Uhrzeit gewählt:
    zeigt kompakte Auswahl vor dem Kontaktformular ("2 Personen · Mi 18.06 · 19:30 Uhr")
  - Reveal-Animation (fade + slide-up) wenn Schritte sichtbar werden
  - Pfeil-Icon im Submit-Button
  - Party-Buttons mit `hover:shadow-md hover:shadow-brand/10` und `active:scale-95`

## [1.25.0] – 2026-06-15

### Verbessert
- **Buchungsseite (großes UI-Polish):** Komplette visuelle Überarbeitung des öffentlichen Buchungsflows.
  - Nummerierte Schritt-Badges (①②③④) neben jeder Sektion – Nutzer sehen auf einen Blick, wo sie sind.
  - Personenzahl-Buttons (Restaurant) jetzt größer mit `Pers.`-Label und Press-Animation.
  - Alle Formularfelder mit Brand-farbenen Fokus-Ringen (`.public-input`-Klasse, definiert im Layout).
  - Datenschutz-Checkboxen mit `accent-[var(--brand)]` – Brand-Farbe statt Standard-Blau.
  - Lade-Zustände der Zeitslots animiert (Pulse-Animation statt statischem Text).
  - Fehlermeldungen server-seitig: roter Banner oben + inline `@error`-Nachrichten pro Feld.
  - Kontaktkarte unten mit Icon-Boxes statt reinen Text-Emojis.
  - Salon-Service-Pills: korrekte Textfarbe beim de-selektieren.
- **Manage-Seite (komplettes Redesign):** Selbes Card-Design wie Buchung/Bestätigung (rounded-3xl, shadow-xl, Marken-Streifen). Status-Badge mit kontextabhängiger Farbe (grün/amber/blau/rot). Details-Liste mit Trennlinien. Stornierungsbereich mit poliertem Input-Field.
- **Bestätigungsseite (Polish):** Details-Tabelle mit `divide-y`-Trennlinien. Dynamisches Status-Icon passend zum Reservierungsstatus. `font-mono tracking-wide` für Reservierungsnummer. Salon-spezifische Texte.

## [1.24.0] – 2026-06-15

### Neu
- **Self-hosted Lizenzmodell:** Swayy kann selbst gehostet werden, erfordert aber
  eine gültige Lizenz. Aktivierung per `SWAYY_SELF_HOSTED=true` in der `.env`.
  - Lizenzdatei `storage/license.json` — JSON mit Ed25519-Signatur (canonical,
    sorted-key encoding).
  - Signaturverifizierung via `sodium_crypto_sign_verify_detached` mit im Source
    eingebettetem Public Key (kein runtime-swapping möglich).
  - **14-Tage Kulanzfrist** nach Ablauf: Admin weiterhin erreichbar, aber roter
    Banner mit Erneuerungshinweis.
  - **Widerruf (Revocation):** optionaler HTTP-Check gegen `license.swayy.de/v1/revoked/{id}`,
    gecacht 7 Tage; Netzwerkfehler ungüldet die Lizenz *nicht*.
  - Bei hartem Lock (abgelaufen + Grace überschritten oder widerrufen): Admin
    gibt HTTP 402 zurück, öffentliche Buchungsseite bleibt erreichbar.
  - Admin-Banner 30 Tage vor Ablauf (gelb), während Grace-Period (rot).
  - Artisan-Commands: `license:validate [--fresh]`, `license:keygen`,
    `license:sign` (für internen Lizenzserver).
  - Hosted-SaaS-Betrieb (swayy.de selbst) ist komplett unberührt — ohne
    `SWAYY_SELF_HOSTED` bleibt alles so wie bisher.
- **8 neue Tests** für Lizenzvalidierung, Middleware-Verhalten, Grace Period,
  Booking-Seite bleibt bei Lock erreichbar.

## [1.23.2] – 2026-06-15

### Sicherheit (Audit)
- **SVG-Logos nicht mehr erlaubt:** Ein SVG von der eigenen Domain könnte
  eingebettetes JavaScript ausführen (Stored-XSS). Logo-Upload akzeptiert jetzt
  nur noch PNG/JPG/WebP; abgesichert per Test.
- **Härtere Auslieferung von Medien:** Logo- und Hintergrund-Endpoints senden
  `X-Content-Type-Options: nosniff` (Logo zusätzlich eine restriktive CSP/Sandbox).
- Vollständiges Audit dokumentiert: Mandanten-Isolation (Global Scope +
  explizite Ownership-Checks), SaaS-Bereich (`isSaasAdmin`-Pflicht je Aktion),
  Token-Flows (`hash_equals`), Stripe-Webhook (Signaturprüfung), keine
  unsicheren Roh-SQL/Mass-Assignment-Stellen, kein ungeschütztes Ausgeben von
  Gästedaten. Keine weiteren offenen Befunde im Code.

## [1.23.1] – 2026-06-15

### Geändert
- **Edles, stylisches Design der öffentlichen Seiten:** Buchungsseite,
  Standortauswahl und Bestätigung mit hochwertigem Look – sanfter, marken­farbiger
  Hintergrund-Verlauf, größere abgerundete Karten mit weichem Schatten,
  feinere Typografie, Markenakzent. Ausgewählte Datums-/Uhrzeit-/Personen-Buttons
  werden jetzt in der Markenfarbe gefüllt (statt nur umrandet).

## [1.23.0] – 2026-06-15

### Sicherheit
- **Kein Debug-Modus mehr in Produktion:** `.env.example` und `install.sh`
  setzen jetzt `APP_ENV=production` und `APP_DEBUG=false` als Standard.
  Zuvor konnte ein frischer Install im Debug-Modus laufen und im Fehlerfall
  Stacktraces inkl. Datenbank-Bindings (potenziell Gästedaten) anzeigen.
- **Regressionstest gegen Datenlecks:** Der öffentliche Tischplan und der
  Slots-Endpoint geben nachweislich **keine Gästedaten** (Name/E-Mail/Telefon)
  aus – per Test abgesichert.
- Audit der öffentlichen Token-Flows (Reservierung, Event, Warteliste, Zahlung,
  Gästekonto): alle nutzen konstantzeitige Token-Prüfung (`hash_equals`) und
  sind mandanten-/sitzungsgebunden.

### Geändert
- **Mehr Polish:** Hochwertigere Brand-Buttons (sanfter Verlauf, weicher
  Schatten, dezentes Anheben/Drücken) – wirkt auf Buchungs-CTA und im Backend.

## [1.22.0] – 2026-06-15

### Neu
- **Stammgast-Erkennung:** Gäste gelten automatisch als Stammgast (manuelles
  VIP-Flag **oder** ab X gezählten Besuchen, konfigurierbar via
  `SWAYY_REGULAR_AFTER_VISITS`, Standard 5). Ein ⭐-Badge erscheint im
  Live-Board (Karten + Tisch-Detail), in der Gästeliste und in der
  Reservierungs-Detailansicht.
- **Tisch teilen (zwei Gruppen an einem Tisch):** Ist ein Tisch belegt, aber es
  sind noch Plätze frei, lässt sich im Board eine **weitere, separate Gruppe**
  setzen („Tisch teilen"). Begrenzt auf die freien Plätze; darüber kommt ein
  klarer Hinweis.
- **Mindestbelegung pro Tisch:** Beim Anlegen eines Tisches lässt sich jetzt
  zusätzlich zur Platzzahl (max.) eine **Mindestpersonenzahl** wählen.

### Geändert
- **Mobile-Feinschliff im Backend:** Datentabellen scrollen auf schmalen
  Displays sauber horizontal (Mindestbreite + Scrollcontainer) statt zu
  quetschen; Tische-Tabelle in den Einstellungen ebenfalls.

### Behoben
- Walk-in ohne Namen führte zu einem Fehler – jetzt wird sauber „Walk-in"
  eingesetzt.

## [1.21.2] – 2026-06-14

### Geändert
- **Tabellen-Politur (durchgehend):** Einheitliche Spaltenköpfe (kräftigere,
  gesperrte Versalien) und dezenter **Zeilen-Hover** in allen Admin-Tabellen
  (Reservierungen, Gäste, Nutzer, Events, Refunds, Auditlog, Tische). Auch die
  Tabellen-Karten ohne Innenabstand haben jetzt den einheitlichen Rahmen.

## [1.21.1] – 2026-06-14

### Geändert
- **Backend-Politur (durchgehender Pass):** Alle Karten in allen Admin-Bereichen
  (Dashboard, Reservierungen, Gäste, Reports, Warteliste, Walk-ins, Services,
  Mitarbeiter, Nutzer, Events, Refunds, Auditlog, API-Tokens, Einstellungen)
  erhalten einen dezenten Rahmen (Ring) für ein ruhigeres, einheitlicheres Bild.

## [1.21.0] – 2026-06-14

### Neu
- **Logo pro Standort:** In den Einstellungen lässt sich je Standort ein Logo
  hochladen (PNG/JPG/WebP/SVG, max. 3 MB) und wieder entfernen; es erscheint
  oben auf der Buchungsseite. Logos werden tenant-sicher über die App
  ausgeliefert (eigener `/brand/...`-Endpoint, kein Public-Symlink nötig –
  behebt auch die zuvor nicht angezeigten Logos via `asset('storage/…')`).
- **Kontakt & Anfahrt auf der Buchungsseite:** Adresse, Telefon (Tel-Link) und
  E-Mail (Mail-Link) des Standorts werden unter dem Buchungsformular angezeigt.

### Geändert
- **Politur der Buchungsseite:** Markenakzent, größeres Logo, klarere Typografie,
  Kontaktkarte.
- **Politur im Backend (erster Durchgang):** Dashboard mit Icon-Kacheln, Hover
  und ruhigeren Karten (Ring statt nur Schatten); Logo-Bereich in den
  Einstellungen.

## [1.20.0] – 2026-06-14

### Neu / Geändert
- **Kürzere Buchungs-URL `/book/{laden}`:**
  - Bei **nur einem Standort** öffnet diese URL direkt die Buchungsseite – der
    Ladenname steht also nur **einmal** in der Adresse (kein doppelter Slug mehr).
  - Bei **mehreren Standorten** erscheint eine **Auswahlseite**; nach der Wahl
    wird der **Standortname an die URL angehängt** (`/book/{laden}/{standort}`).
  - Die Einstellungen zeigen automatisch die passende (kurze) öffentliche URL.
  - Die bisherige URL `/book/{laden}/{standort}` funktioniert weiterhin.

## [1.19.1] – 2026-06-14

### Geändert
- **Tisch-Detail im Live-Board jetzt als Modal:** Das seitlich einfahrende Panel
  (Sidebar) ist jetzt ein zentriertes Dialogfenster – gleiches Layout/Design,
  inkl. Dark-Mode. Klick auf den Hintergrund schließt es.
- **Walk-in: Personenzahl per Button:** Im Tisch-Modal wird die Personenzahl
  über Buttons (1 bis zur Tischkapazität = „mögliche Plätze") gewählt statt über
  ein Zahlenfeld.
- **„Auschecken" statt „Fertig":** Die Abschluss-Aktion eines belegten Tisches
  heißt im Board jetzt einheitlich „Auschecken" (wie im Tischplan).

## [1.19.0] – 2026-06-14

### Neu
- **Nächste freie Termine bei ausgebuchtem Tag:** Ist am gewählten Tag für die
  gewünschte Personenzahl kein Tisch frei, zeigt die Buchungsseite jetzt die
  **nächsten freien Termine (Datum + Uhrzeit) für genau diese Personenzahl** –
  direkt als Buttons. Ein Klick übernimmt Datum & Uhrzeit, lädt die Slots des
  Tages und wählt die Zeit aus (inkl. Tischplan, falls aktiv). Die Warteliste
  wird – falls aktiv – weiterhin als Alternative angeboten.
  (slots-Endpoint liefert `next_slots`; `ReservationAvailabilityService::nextSlots`.)

## [1.18.0] – 2026-06-14

### Geändert
- **Tisch anlegen jetzt als Modal:** In den Einstellungen öffnet „＋ Tisch
  anlegen" ein Dialogfenster statt der Inline-Formularzeile. Die **Platzzahl
  wird per Button gewählt** (1–10, plus „Andere Anzahl…"); der Tisch wird
  passend zur Sitzanzahl dimensioniert.

### Neu
- **Auschecken am Tisch:** Im Tischplan-Popup eines belegten Tisches gibt es
  jetzt „✓ Auschecken (Gäste gegangen)", das die Reservierung abschließt und
  den Tisch sofort freigibt. (Im Live-Board erledigt das weiterhin „Fertig".)

## [1.17.0] – 2026-06-14

### Neu
- **Gäste am Tisch dazubuchen:** Wenn z. B. ein 2er-Walk-in an einem 4er-Tisch
  sitzt und weitere Gäste dazukommen, lässt sich die Personenzahl direkt am
  Tisch erhöhen (＋/− Stepper) – im **Tischplan** (Tisch antippen) und im
  **Live-Board** (Tisch-Detail). Die Belegung/Stuhlanzeige aktualisiert sich
  sofort. Begrenzt auf die Tischkapazität (inkl. Zusatzplätze); darüber kommt
  ein klarer Hinweis, einen größeren oder zusätzlichen Tisch zu wählen.
  (Endpoint `POST /admin/reservations/{id}/party`, Recht `reservations.update`,
  Auditlog.)

## [1.16.3] – 2026-06-14

### Geändert
- **Realistische Sitzverteilung:** Stühle werden jetzt so platziert, wie Gäste
  tatsächlich sitzen – runde Tische rundherum, lange Tische an den beiden
  Längsseiten (mit je einem Kopfplatz an den Enden bei größeren Tischen),
  nahezu quadratische Tische gleichmäßig auf allen Seiten, Paartische
  gegenüber. Keine Stühle mehr an den kurzen Enden langer Tafeln.
- **Tischgröße passt zur Platzzahl:** Tische werden anhand ihrer Sitzanzahl
  dimensioniert (runde wachsen als Kreis, lange Tische werden länger). Neue
  Tische (Editor & Einstellungen) bekommen die passende Größe automatisch.

### Migration
- **Bestehende Tische** werden einmalig auf die zur Platzzahl passende Größe
  gebracht (`resize_tables_to_capacity`).

## [1.16.2] – 2026-06-14

### Geändert
- **Tischplan-Editor optisch überarbeitet (Polish):**
  - Tische mit edler Oberfläche (Verlauf, Innenglanz, Schlagschatten),
    statusfarbigem Rand + Statuspunkt; Hover hebt den Tisch hervor.
  - Stühle als echte Stuhl-Form mit Lehne nach außen, gleichmäßig um den Tisch;
    belegte Plätze gefüllt, freie hell.
  - Aufgeräumte Toolbar (Datum/Zeit-Gruppe, Live-Indikator), Hinweis­banner im
    Bearbeiten-Modus, dezent leuchtendes Raster beim Bearbeiten.
  - Raumkopf mit Tisch-/Platz­zähler; Auswahl & Drehgriff erscheinen am Tisch.
  - **Raster-Snap** beim Verschieben für aufgeräumte Layouts.
  - Schöneres Tisch-Popup (Statusfarbe + Belegungsbalken) und Anlegen-Dialog
    (Form als Umschalter, Blur-Hintergrund).

## [1.16.1] – 2026-06-14

### Behoben
- **Tisch anlegen erzeugte einen unsichtbaren Tisch:** Beim Anlegen über den
  Editor war die zurückgegebene Tischgröße leer (DB-Defaults greifen nicht im
  Speicher) → der Tisch wurde mit 0/NaN-Größe gezeichnet. Größe wird jetzt
  explizit gesetzt – abhängig von der Platzzahl, damit Tische nicht winzig sind.
- **Tischnummer bleibt beim Drehen aufrecht:** Beschriftung wird gegen die
  Drehung des Tisches ausgeglichen; nur Tisch und Stühle drehen sich.

### Geändert
- **Größere Darstellung:** Plan-Maßstab erhöht (0,6 → 0,8), Tische und Stühle
  sind besser erkennbar.
- **Stühle gleichmäßig verteilt:** Bei eckigen Tischen werden die Plätze nun
  gleichmäßig um den gesamten Umfang (alle vier Seiten) verteilt statt nur
  oben/unten.

## [1.16.0] – 2026-06-14

### Behoben
- **Tischplan-Editor: Tische lassen sich wieder platzieren.** Das Verschieben
  per Drag & Drop wurde auf Pointer-Events (Maus + Touch, mit Pointer-Capture)
  umgestellt und der Maßstab vereinheitlicht – das bisherige Hängenbleiben beim
  Ziehen ist behoben.

### Neu
- **Tisch direkt im Editor anlegen:** „＋ Tisch" öffnet ein Formular (Name,
  Plätze min./max., eckig/rund) und platziert den Tisch sofort auf dem Plan.
- **Hintergrundbild pro Raum:** Grundriss/Foto hochladen (JPG/PNG/WebP, max.
  6 MB) und als Plan-Hintergrund anzeigen; jederzeit wieder entfernbar. Bilder
  werden tenant-geschützt über die App ausgeliefert (kein Public-Symlink nötig).
- **Sitzplätze sichtbar:** Um jeden Tisch werden die Stühle entsprechend der
  Kapazität dargestellt (eckig: oben/unten, rund: im Kreis).
- **Belegung der Plätze farblich:** Belegte Stühle werden gefüllt, freie hell
  dargestellt – man sieht die Anzahl belegter Plätze (z. B. 3/4), ohne dass ein
  konkreter Sitz zugeordnet wird.
- **Drehen** einzelner Tische im Editor (⟳-Knopf, in 45°-Schritten).

## [1.15.0] – 2026-06-14

### Behoben
- **Login-Falle bei alter Session:** Wer durch ein noch gültiges Session-Cookie
  bereits angemeldet war, wurde von `/login` auf die öffentliche Startseite
  („Hauptdomain") umgeleitet und kam scheinbar nicht mehr rein. Eingeloggte
  Besucher landen jetzt direkt im Backend (`/admin`, bzw. SaaS-Adminübersicht)
  statt auf der Marketing-Seite.

### Neu
- **Abmelde-Seite per URL:** `/abmelden` ist jederzeit direkt aufrufbar und
  zeigt einen Abmelden-Button (plus „Zum Dashboard"). So lässt sich eine alte
  Session beenden, ohne Cookies manuell löschen zu müssen. Gäste werden von dort
  zur Anmeldung geleitet.

## [1.14.1] – 2026-06-14

### Behoben
- **Login-Fehlermeldung verständlich:** Bei falschen Zugangsdaten wurde der rohe
  Schlüssel `auth.failed` angezeigt, weil die Sprachdatei fehlte. Jetzt
  erscheint „E-Mail oder Passwort ist nicht korrekt – oder das Konto ist
  deaktiviert." (neue `lang/de/auth.php` + `lang/en/auth.php`, deckt auch
  `password`/`throttle` ab). Der Hinweis auf deaktivierte Konten hilft, weil der
  Login zusätzlich ein aktives Konto (`is_active`) voraussetzt.

## [1.14.0] – 2026-06-14

### Neu
- **Tisch antippen → Detail-Panel:** Klick/Tipp auf einen Tisch im Live-Board
  öffnet eine Übersicht – Status (farblich passend), Kapazität, alle heutigen
  Buchungen mit Zeit (von–bis), Personenzahl, Gast, Telefon (Tel-Link),
  Notiz/Allergien, No-Show-Risiko und „belegt/sitzt seit". Aktualisiert sich
  live mit dem Board.
- **Aktionen direkt am Tisch:** Statuswechsel (z. B. Eingetroffen, Fertig,
  No-Show, Bestätigen) lassen sich direkt aus dem Panel auslösen.
- **Walk-in vom Plan platzieren:** Freie Tische bieten ein Schnellformular
  (Personen, optional Name/Telefon) zum sofortigen Platzieren – sichtbar nur,
  wenn Walk-ins aktiviert sind und die Berechtigung vorliegt.
- **Reservierung für einen Tisch anlegen:** Direktlink ins Buchungsformular mit
  vorausgewähltem Tisch.

## [1.13.0] – 2026-06-14

### Neu
- **Tischplan auf dem Live-Board:** Das Live-Board hat eine neue Ansicht
  „Tischplan" (umschaltbar neben „Liste"), die die Tische **genau so anzeigt,
  wie sie im Betreiber-Admin angelegt wurden** (Position, Größe, Form, Drehung)
  – farblich nach Live-Status: frei, Ankunft bald, erwartet, belegt, gesperrt.
  Belegte Tische zeigen Gast, Personenzahl und Zeit.
- **Mehrere Räume:** Räume werden als Tabs dargestellt; der Plan lässt sich in
  der Größe anpassen (Zoom −/+ sowie „Einpassen", passt den Plan automatisch in
  den verfügbaren Platz ein).
- **Touch-Bedienung:** Auf Touchdisplays kann per Wisch nach links/rechts
  zwischen den Räumen gewechselt werden.
- **Raumname** wird deutlich, aber dezent als Wasserzeichen auf dem Plan
  eingeblendet.
- Die Ansicht ist nur für tischbasierte Betriebe sichtbar; Salons sehen sie
  nicht.

## [1.12.2] – 2026-06-13

### Behoben
- **Sinnvolle Meldung bei zu großer Gruppe:** Wenn keine Tisch-/Platzkapazität
  die gewünschte Personenzahl je aufnehmen kann, wird kein Warteliste-Tipp mehr
  angezeigt, sondern ein klarer Hinweis „Für N Personen ist online keine
  Reservierung möglich – bitte direkt kontaktieren" inkl. Telefon-Link.
  Die Warteliste wird weiterhin angeboten, wenn nur der gewählte Zeitpunkt
  ausgebucht ist.

## [1.12.1] – 2026-06-13

### Geändert
- **Eingabefelder: eckiger & mehr Platz.** Radien für Bedienelemente
  (`rounded`/`-sm`/`-md`/`-lg`) global verkleinert (Karten bleiben weich),
  einheitlicher Innenabstand für Felder – keine gequetschten Inhalte mehr.
- **Öffnungszeiten:** „+ Zeitfenster hinzufügen" wählt den nächsten Wochentag
  in Reihenfolge vor (1. Zeile Mo, 2. Di, …).

## [1.12.0] – 2026-06-13

### Geändert
- **UI-Politur (Backend & Frontend)** über zentrale Stile in `app.css`:
  einheitliche, moderne Formularfelder mit Brand-Fokusring; klare Focus-States
  für Tastaturbedienung; sanfte Button-/Link-Übergänge; dezente Scrollbars;
  feinere Typografie; wiederverwendbare `.card`/`.card-hover`-Flächen und
  `.btn-brand`. Hebt das gesamte (formularlastige) Backend auf einmal.
- Admin-Erfolgs-/Fehlermeldungen mit Rahmen + Symbol vereinheitlicht.
- Landingpage: Feature-/Pricing-Karten mit dezentem Hover-Lift; gepflegte
  Rechtstext-Typografie (Markdown-Blockquote als Hinweis-Box).

## [1.11.0] – 2026-06-13

### Hinzugefügt
- **Mobiles Menü im Betreiberbereich**: Hamburger öffnet einen Drawer mit der
  vollständigen Navigation (inkl. Standortwechsel, SaaS-Admin, Abmelden) –
  vorher gab es mobil nur vier Icon-Links.
- **Verständliche Fehlermeldungen auf Deutsch**: vollständige
  `lang/de/validation.php` mit Klartext-Meldungen, sprechenden Feldnamen
  (z. B. „Personenzahl", „E-Mail-Adresse") und Hinweisen/Lösungen für die
  wichtigsten Felder. App-Locale standardmäßig `de`. Schluss mit Meldungen wie
  „maximum numeric violation".

## [1.10.0] – 2026-06-13

### Geändert
- **Preismodell: Feature-Parität.** Alle Tarife enthalten den **vollen
  Funktionsumfang** (unbegrenzte Benutzer, API/Webhooks, Zahlungen, Warteliste,
  Berichte, eigenes Branding). Tarife unterscheiden sich **nur** in den
  umsatzrelevanten Limits: **Standorte** und **Tische/Ressourcen**.
  - Starter 19 € (1 Standort, bis 15 Tische), Professional 39 € (1, bis 50),
    Multi-Location 59 € (bis 5 Standorte, bis 200), Enterprise auf Anfrage (∞).
- Landingpage-Preissektion zeigt Standorte/Tische als Differenzierer +
  „Alle Funktionen inklusive".

## [1.9.0] – 2026-06-13

### Geändert
- **Rebrand: GastroBook → Swayy.** Marke überall umbenannt (UI, Mails, Titel,
  Footer, Landingpage, Rechtstext-Vorlagen, Doku). Wordmark ohne Branchen-Emoji.
- Interne Bezeichner umbenannt: Artisan-Kommandos `swayy:create-admin` /
  `swayy:install-legal`, Config-Namespace `config/swayy.php` (`config('swayy.*')`),
  Env-Variablen `SWAYY_*` (vormals `GASTROBOOK_*`), Embed-Widget `swayy-widget` /
  `swayyHeight`.

> **Migration bestehender Installationen:** In der `.env` `GASTROBOOK_*` →
> `SWAYY_*` umbenennen (z. B. `SWAYY_ADMIN_EMAIL`, `SWAYY_BOARD_SSE`,
> `SWAYY_PORT`). GitHub-Repo und GHCR-Image heißen vorerst weiter
> `brightcolor/gastrobook` (separater Repo-Rename).

## [1.8.1] – 2026-06-13

### Geändert
- **Preisstaffel** angepasst: Top-Tarif **59 €** (Multi-Location), darunter
  Professional **39 €** und Starter **19 €**; Enterprise weiterhin auf Anfrage.
  (PlanSeeder, idempotent – greift beim nächsten Deploy/Container-Start.)

## [1.8.0] – 2026-06-13

### Geändert
- **Landingpage komplett überarbeitet** (SaaS-tauglich, professionell):
  Dual-Vertical-Hero (Restaurant **und** Salon) mit Produkt-Vorschau,
  Trust-Strip, Branchen-Sektion, **Hauptfunktionen** prominent (Online-Buchung,
  Live-Board, Zahlungen/No-Show), Sekundär-Feature-Grid, kompakte Liste „Und
  vieles mehr", aktualisierte Schritte/Preise/FAQ und stärkerer CTA.
- Marketing-Layout: Titel/Meta/Nav/Footer auf „Restaurants & Salons" angepasst.

## [1.7.1] – 2026-06-13

### Geändert
- **Vollständige Datenschutzerklärung als Vorlage** (`resources/legal/datenschutz.md`),
  abgestimmt auf die tatsächliche Verarbeitung der Anwendung: Reservierung/Termin,
  Allergien (Art. 9), Einwilligungsnachweis (gehashte IP), Gästeprofil/No-Show-Hinweis,
  Magic-Link-Konto & E-Mail-Bestätigung, Zahlungen (Stripe/PayPal, keine Kartendaten),
  E-Mail/SMS (seven.io), Newsletter, Warteliste/Events/Feedback, Cookies/Logs/Audit,
  Empfänger/Auftragsverarbeiter, Drittland, Speicherdauer, Betroffenenrechte.

### Hinweis
- Bestehende Installationen mit eigener `storage/app/legal/datenschutz.md` bleiben
  unverändert; zum Übernehmen der neuen Vorlage Datei löschen und
  `php artisan swayy:install-legal` ausführen (oder `--force`).

## [1.7.0] – 2026-06-13

### Geändert
- **Impressum, Datenschutz, AGB jetzt als Markdown-Dateien** unter
  `storage/app/legal/*.md` (bind-gemountet, auf dem Host editierbar) statt
  fester Blade-Platzhalter.
- Der Container legt fehlende Dateien beim Start an
  (`php artisan swayy:install-legal`, aus Vorlagen in `resources/legal`).
- Inhalte werden pro Request frisch gelesen → **Änderungen sofort wirksam,
  ohne Stack-Neustart**.

## [1.6.1] – 2026-06-13

### Behoben / Verbessert
- **Reverse-Proxy-Support**: App vertraut jetzt `X-Forwarded-*` (Trusted Proxies in
  `bootstrap/app.php`) → korrekte `https`-URLs in Mails, Magic-Links und Zahlungs-
  Rücksprüngen hinter Traefik/nginx/Caddy. README-Abschnitt „Hinter einem Reverse
  Proxy" (APP_URL, SSE-Pufferung, Port nur lokal binden).

## [1.6.0] – 2026-06-13

### Hinzugefügt
- **Online-Umbuchung**: Gast verschiebt seinen Termin selbst (über Verwalten-Link
  oder Kundenkonto), innerhalb der Umbuchungsfrist; Verfügbarkeit wird neu geprüft
  (Tisch beim Restaurant, Mitarbeiter beim Salon).
- **Kundenkonto per Magic-Link** (passwortlos, pro Mandant): Anmeldelink per
  E-Mail → Übersicht aller Termine mit Umbuchen/Verwalten.
- **E-Mail-Bestätigung** (opt-in pro Standort): unbestätigte Gäste bestätigen ihre
  Adresse beim ersten Buchen; die Buchung wird bis dahin als Anfrage gehalten und
  nach Bestätigung automatisch bestätigt. Einmal verifiziert = künftig kein Schritt mehr.

### Behoben
- Zeitabhängiger (flaky) Test `min_lead_time` deterministisch gemacht.

## [1.5.0] – 2026-06-13

### Hinzugefügt
- **Anzahlungs-Rückerstattung bei fristgerechtem Storno** – voll konfigurierbar
  pro Standort:
  - Modus: **aus / manuell (Freigabe durch Personal) / automatisch**
  - Ausführung: **sofort** oder **nach Zeitplan** (Sammellauf via Cron)
  - variabler **Erstattungssatz in %** (z. B. Bearbeitungsgebühr einbehalten)
- Provider-Refunds für Stripe (`/v1/refunds`) und PayPal (Capture-Refund);
  Zahlungsreferenz wird bei der Zahlung gespeichert.
- Admin-Bereich **Rückerstattungen** (Freigeben/Ablehnen/erneut versuchen);
  Hook bei Gast- und Personal-Storno; Status-Hinweis auf der Storno-Seite.
- Geplanter Job `ProcessScheduledRefunds` (alle 15 Min).

### Hinweise
- Nach Ablauf der Stornofrist und bei No-Show erfolgt **keine** Erstattung.

## [1.4.0] – 2026-06-13

### Hinzugefügt
- **PayPal als Zahlungsanbieter** (Orders v2, REST, Capture-on-Return) – jeder
  Mandant hinterlegt eigene Client-ID/Secret (verschlüsselt), Sandbox/Live-Modus.
- **Mehrere Zahlungsanbieter gleichzeitig**: Sind Stripe *und* PayPal aktiv,
  wählt der Gast an der Kasse die Zahlungsart; bei nur einem geht es direkt weiter.
- `PaymentProviderManager::available()` / `provider($key)`; Settings-UI-Karte für PayPal.

### Behoben
- Stripe-Webhook verwendet jetzt gezielt den Stripe-Provider zur Signaturprüfung
  (statt „erster verfügbarer"), wichtig wenn auch PayPal verbunden ist.

## [1.3.0] – 2026-06-13

### Hinzugefügt
- **Live-Board fürs Personal** (`/admin/board`): neue & offene Buchungen sowie
  der heutige Ablauf in zwei Spalten, mit Inline-Aktionen (Bestätigen,
  Eingetroffen, Fertig, No-Show, Storno) über den bestehenden Status-Endpoint.
- **Dark Mode** (umschaltbar, gemerkt) und **Vollbild** für den Wand-/Tresen-Einsatz.
- **Echtzeit via Server-Sent Events** (`/admin/board/stream`) mit automatischem
  Fallback auf Polling; abschaltbar via `SWAYY_BOARD_SSE=false` (z. B. auf
  dem Single-Worker-Dev-Server).
- KPIs (heute, Gäste, anwesend, Ankünfte <1h, offen, Warteliste); No-Show-Risiko-
  und Allergie-Hinweise; funktioniert für Restaurant- und Salon-Modus.

### Behoben
- Mehrdeutige Spalte `sort_order` beim Laden der Reservierungs-Leistungen
  (`orderByPivot`).

## [1.2.0] – 2026-06-13

### Hinzugefügt
- Öffentlicher **Tischplan auf der Buchungsseite** (opt-in pro Standort,
  `public_floorplan_enabled`): Gäste sehen zum gewählten Datum/Zeit/Personen-
  zahl die Verfügbarkeit aller Tische, gruppiert nach Räumen/Etagen (Tabs),
  positioniert wie im Admin-Plan – ohne Gästedaten preiszugeben.
- **Optionale Tischwahl**: Gast kann einen freien, passenden Tisch direkt
  wählen; sonst automatische Zuteilung wie bisher.
- Endpoint `GET /book/{tenant}/{location}/floorplan`.

## [1.1.1] – 2026-06-13

### Behoben
- Arbeitszeiten: Ende-vor-Beginn wird jetzt zuverlässig abgewiesen (statt
  unzuverlässigem Wildcard-`after` in der Validierung).
- Abwesenheiten: invertierte Zeiträume (Ende ≤ Beginn) werden abgewiesen –
  vorher entstand ein wirkungsloser Eintrag.

### Geändert
- Salon-Slot-Berechnung lädt die Tagesbuchungen einmal und prüft Überschneidungen
  im Speicher (vorher eine DB-Abfrage pro Slot) – deutlich weniger Queries.
- Totes Farbfeld in der Leistungs-Bearbeitung entfernt.

## [1.1.0] – 2026-06-13

### Hinzugefügt
- Artisan-Kommando `php artisan swayy:create-admin` legt einen Plattform-
  Oberadmin an (interaktiv, per Optionen oder per `SWAYY_ADMIN_*`-Env beim
  ersten Start). `--if-missing` (Boot), `--force` (bestehendes Konto hochstufen).
- Container-Start ruft das Kommando automatisch mit `--if-missing` auf – der
  erste Start kann so einen Oberadmin erzeugen, ohne den Demo-Seeder zu nutzen.
- `config/gastrobook.php` für die Bootstrap-Admin-Daten.

## [1.0.1] – 2026-06-13

### Geändert
- Mailpit aus dem Docker-Stack entfernt; E-Mail-Versand läuft jetzt über einen
  echten, in `.env` konfigurierbaren SMTP-Provider (`MAIL_*`-Gerüst in
  `.env.example`, Doku im README-Abschnitt „E-Mail").
- `install.sh` und `docker-compose.yml` ohne Mailpit/`MAILPIT_PORT`.

## [1.0.0] – 2026-06-13

Erste versionierte Veröffentlichung. Enthält den gesamten bisherigen
Funktionsumfang.

### Plattform
- Multi-Tenant-SaaS (Laravel 13), Tenant-Isolation via globalem Scope + TenantContext
- Rollen/Rechte-Matrix, Auditlog, DSGVO-Werkzeuge (Export, Anonymisierung, Retention)
- REST-API v1 (Sanctum), Webhooks (HMAC), SaaS-Website + Self-Service-Registrierung
- Docker-Image via CI nach GHCR, Quick-Install-Skript mit Autoport

### Restaurant-Modus
- Reservierungsbuch, grafischer Tischplan, Walk-ins, Warteliste
- Verfügbarkeits-Engine (Öffnungszeiten, Kapazität, Tische/Kombinationen)
- Events & Tickets, Stripe-Anzahlungen, Gäste-CRM, Berichte

### Salon-/Dienstleister-Modus
- Umschaltbarer Betriebstyp (Restaurant ⇄ Friseur/Dienstleister) pro Mandant
- Leistungen (Dauer/Preis) und Mitarbeiter (m:n), Termin-Buchung pro Mitarbeiter
- Individuelle Mitarbeiter-Arbeitszeiten und Abwesenheiten (Urlaub/Krank)
- Puffer zwischen Terminen in der Slot-Berechnung
- Kombi-Leistungen: frei per Pills kombinierbar, Dauer/Preis summiert, ein Termin
- Lückenoptimierer: packt „Beliebig"-Termine eng, reduziert Leerlauf (opt-in)

### Integrationen
- SMS-Erinnerungen via seven.io (deutscher Anbieter, DSGVO, verschlüsselte Credentials)
- MailWizz-Newsletter-Sync

[1.23.2]: https://github.com/brightcolor/gastrobook/releases/tag/v1.23.2
[1.23.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.23.1
[1.23.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.23.0
[1.22.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.22.0
[1.21.2]: https://github.com/brightcolor/gastrobook/releases/tag/v1.21.2
[1.21.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.21.1
[1.21.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.21.0
[1.20.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.20.0
[1.19.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.19.1
[1.19.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.19.0
[1.18.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.18.0
[1.17.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.17.0
[1.16.3]: https://github.com/brightcolor/gastrobook/releases/tag/v1.16.3
[1.16.2]: https://github.com/brightcolor/gastrobook/releases/tag/v1.16.2
[1.16.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.16.1
[1.16.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.16.0
[1.15.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.15.0
[1.14.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.14.1
[1.14.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.14.0
[1.13.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.13.0
[1.12.2]: https://github.com/brightcolor/gastrobook/releases/tag/v1.12.2
[1.12.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.12.1
[1.12.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.12.0
[1.11.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.11.0
[1.10.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.10.0
[1.9.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.9.0
[1.8.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.8.1
[1.8.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.8.0
[1.7.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.7.1
[1.7.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.7.0
[1.6.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.6.1
[1.6.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.6.0
[1.5.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.5.0
[1.4.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.4.0
[1.3.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.3.0
[1.2.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.2.0
[1.1.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.1.1
[1.1.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.1.0
[1.0.1]: https://github.com/brightcolor/gastrobook/releases/tag/v1.0.1
[1.0.0]: https://github.com/brightcolor/gastrobook/releases/tag/v1.0.0
