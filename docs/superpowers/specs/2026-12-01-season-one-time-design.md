# Einmalige Saison mit Jahreszahl

Stand: 2026-12-01 · Status: freigegeben von Mathias · Ergänzt
`2026-10-07-buchbare-saison-design.md`

## Anlass und Ziel

Sternenwald hat nur bis einschließlich 10.01.2027 geöffnet. Die Saison
„Weihnachtsmarkt“ (23.11.–10.01.) gilt jedes Jahr, deshalb werden die Tage ab
dem 23.11.2027 buchbar, sobald sie in der Vorausbuchung liegen. Eine Saison soll
sich einmalig mit Jahreszahl anlegen lassen.

## Wege

1. **Saison mit Jahreszahl (gewählt):** ein Konzept für alle buchbaren
   Zeiträume. Braucht zwei Spalten und ein Häkchen im Formular.
2. Eigenes Feld „Letzter buchbarer Tag“: zweite Stelle, die Buchungstage
   begrenzt, neben der Saison.
3. Ausnahme „Geschlossen“ für die nächste Saison: sperrt nur diese eine Saison.

## Verhalten

- Häkchen „Jedes Jahr wiederholen“, vorbelegt an. Bestehende Saisons und
  Anfragen ohne das Feld bleiben wiederkehrend.
- Ohne Häkchen verlangt das Formular für Beginn und Ende ein Jahr.
- Eine abgelaufene einmalige Saison bleibt gespeichert und beschränkt weiter:
  Außerhalb aller Saisons ist nichts buchbar. Die Liste kennzeichnet sie als
  abgelaufen.
- Gibt es ab heute keinen buchbaren Tag mehr, sagt die Buchungsseite, dass
  zurzeit online keine Buchungen angenommen werden.
- Die öffentliche Warteliste nimmt Tage außerhalb der Saison nicht an.
- Die Ablehnung „außerhalb der Saison“ bekommt eine eigene Meldung für Gäste
  und Team.
- Wer von der Saison betroffen ist (Gäste, Team), bleibt wie bisher.

## Prüfregeln

- Das Ende liegt am oder nach dem Beginn.
- Das Ende liegt nicht in der Vergangenheit (Standortzeit).
- Jahre reichen vom Vorjahr bis zur einstellbaren Zahl von Jahren im Voraus
  (`SWAYY_OPENING_HOURS_SEASON_YEARS_AHEAD`, Vorgabe 5).
- Der Tag muss im Monat des Jahres existieren (29. Februar nur im Schaltjahr).

## Nicht im Umfang

- Saisons bearbeiten (weiterhin anlegen und löschen).
- Die Terminliste im Salon; sie wertet die Saison bisher nicht aus.
