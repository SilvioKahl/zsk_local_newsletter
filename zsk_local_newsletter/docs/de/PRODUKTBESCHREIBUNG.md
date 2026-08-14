# ZSK Newsletter – Produktbeschreibung für Moodle-Betreiber

**ZSK Newsletter** (`local_zsk_local_newsletter`) erweitert Ihre Moodle-Installation um ein zentrales Werkzeug für **manuelle Rundmails** und einen optionalen **wöchentlichen Digest** mit neuen Inhalten auf der Plattform. Das Plugin richtet sich an Organisationen, die ihre Nutzer direkt aus Moodle heraus informieren möchten – ohne externes Newsletter-System und ohne Umweg über Kurse oder Foren.

| | |
|---|---|
| **Plugin** | `local_zsk_local_newsletter` |
| **Moodle** | 4.1 oder neuer (4.4+ empfohlen) |
| **Abhängigkeiten** | Keine weiteren Plugins erforderlich |
| **Sprachen** | Deutsch und Englisch (Oberfläche und Dokumentation) |

---

## Welche Probleme löst das Plugin?

Moodle bringt von Haus aus **kein site-weites Newsletter-System** mit. Betreiber stoßen deshalb häufig auf dieselben Hürden:

### Keine einfache Massenkommunikation aus Moodle

Wichtige Mitteilungen – Wartungsfenster, neue Kurse, Hinweise zur Nutzung, rechtliche Informationen – lassen sich in Moodle nicht komfortabel an **alle oder definierte Nutzergruppen** versenden. Oft bleibt nur der Umweg über externe Mail-Tools, Excel-Exporte oder manuelle Einzelnachrichten.

### Fehlende Empfängersteuerung ohne Zusatzsoftware

Nicht jede Nachricht soll an wirklich jeden Nutzer gehen. Organisationen mit gemischten Zielgruppen (z. B. interne Domains, Partner, Testaccounts) brauchen eine Möglichkeit, Empfänger **nach E-Mail-Mustern** ein- oder auszuschließen – direkt beim Verfassen, ohne separates CRM.

### Rechtliche und organisatorische Anforderungen an Abmeldungen

Rundmails müssen **abbestellbar** sein. Selbst gebaute Lösungen oder reine Massenmails ohne persönlichen Opt-out-Link bergen datenschutzrechtliche Risiken und erzeugen Support-Aufwand. Moodle selbst bietet hierfür keine fertige Newsletter-Lösung.

### Nutzer verpassen neue Inhalte auf der Plattform

Neue Kurse, Foren und Beiträge gehen in aktiven Moodle-Instanzen leicht unter. Ohne regelmäßige manuelle Zusammenstellung fehlt ein **automatisierter Überblick** über das, was seit der letzten Woche neu sichtbar wurde.

### Zu viele Rechte für zu wenige Aufgaben

Nicht jeder, der Newsletter versenden soll, soll **voller Site-Administrator** sein. Gleichzeitig sollen andere Mitarbeiter die Übersicht sehen, aber nicht versenden dürfen. Standard-Moodle-Rechte decken diese feine Aufteilung nicht ab.

### Risiko bei großen Versänden und auf Testsystemen

Ein synchroner Massenversand kann Server und SMTP belasten oder Zeitlimits auslösen. Auf **Kopien der Live-Instanz** besteht zudem die Gefahr, dass Testläufe echte Nutzeradressen erreichen – ein häufiges Problem bei Moodle-Spiegelungen.

### Uneinheitliches Erscheinungsbild der Mails

Impressum, Logo, Kontakt und rechtliche Pflichtangaben sollen in jeder Mail gleich aussehen. Ohne wiederverwendbare Vorlagen muss der Footer bei jedem Versand neu eingefügt werden – fehleranfällig und zeitaufwendig.

---

## Vorteile des Plugins

### Direkt in Moodle integriert

Verfassen, Filtern, Versenden und Verwalten erfolgen **innerhalb der gewohnten Moodle-Oberfläche**. Es ist kein externes Newsletter-Tool, kein API-Export und keine separate Benutzerverwaltung nötig. Empfänger sind die in Moodle hinterlegten, aktiven Nutzer mit gültiger E-Mail-Adresse.

### Manuelle Newsletter mit voller Kontrolle

- **HTML-Editor** für ansprechend formatierte Inhalte
- **Empfänger-Filter** per Einschluss- und Ausschluss-Muster (ein Text pro Zeile, OR-Logik)
- **Empfänger zählen** vor dem Versand – Sie sehen die Zahl, bevor etwas rausgeht
- **Test an mich senden** – eine sofortige Probe-Mail nur an den eingeloggten Nutzer, unabhängig von den Filtern
- **Asynchroner Versand** in Batches à 50 Empfänger über Moodle-Cron – auch große Verteiler belasten die Oberfläche nicht

### Wiederverwendbare E-Mail-Footer

Beliebig viele Footer mit HTML und optionalem Klartext, Platzhalter für `{sitename}` und `{siteurl}`. Einheitliches Erscheinungsbild, Impressum und Abmeldehinweis in jeder Mail – per Dropdown beim Verfassen auswählbar.

### DSGVO-freundlicher Opt-out

Jede Newsletter-E-Mail enthält einen **individuell signierten Abmelde-Link**. Nutzer können sich ohne Login abmelden; abgemeldete Adressen werden bei künftigen manuellen Versänden und beim Digest ausgeschlossen. Abmeldungen werden in Moodle gespeichert und sind über die Privacy-API exportierbar.

### Feingranulare Zugriffssteuerung

Getrennte Freigaben für:

- **Navigation sichtbar** – Menüeintrag, Übersicht und Hilfe
- **Newsletter versenden** – Verfassen, Footer pflegen, Versand starten

Steuerung über **Freigabelisten** (empfohlen) oder zusätzlich über Moodle-Capabilities. Site-Administratoren behalten immer vollen Zugriff. So können z. B. Kommunikationsreferenten versenden, ohne Administrator zu sein.

### Master-Schalter für den E-Mail-Versand

Auf **Test- und Staging-Systemen** lässt sich der gesamte E-Mail-Versand des Plugins mit einem Klick deaktivieren – inklusive Testversand und Wochen-Digest. Verfassen und Einstellungen bleiben nutzbar, es geht nichts versehentlich an echte Nutzer.

### Automatischer Wochen-Digest „Neue Inhalte“

Optional versendet das Plugin einmal pro Woche eine zusammengestellte Übersicht **site-weit sichtbarer** Neuerungen seit dem letzten Lauf:

- neue Kurse
- neue Foren
- neue Forenbeiträge (Diskussionsstarter)

Wenn in dem Zeitraum nichts Neues gefunden wurde, wird **keine leere Mail** verschickt. Wochentag, Uhrzeit, Betreff, Footer und Empfänger-Filter sind konfigurierbar.

**Optional:** Mit dem Plugin **ZSK Termine** (`local_zsk_termine`) können zusätzlich neue Termine in den Digest aufgenommen werden.

### Betriebssicherheit und Diagnose

- Versand über bewährte Moodle-Ad-hoc-Tasks
- CLI-Tool `digest_debug.php` zur Analyse, warum ein Digest nicht ankam
- Eingebaute **Administrator-Anleitung** direkt in Moodle (Hilfe-Seite)
- Migration vom Vorgänger-Plugin `local_newsletter` mit Datenübernahme

### Kein Vendor-Lock-in

Das Plugin ist ein **Standard-Moodle-local-Plugin** (GPL). Es läuft auf Ihrer eigenen Instanz, nutzt Ihre SMTP-Konfiguration und speichert Daten in Ihrer Moodle-Datenbank.

---

## Funktionsübersicht im Überblick

| Bereich | Was Sie erhalten |
|---------|------------------|
| **Navigation** | Menüeintrag „Newsletter“ in der oberen Leiste für berechtigte Nutzer |
| **Verfassen** | Betreff, HTML-Nachricht, Footer, Einschluss-/Ausschluss-Filter |
| **Versand** | Testmail, Empfängerzählung, Warteschlange, Batch-Versand per Cron |
| **Footer** | Verwaltung wiederverwendbarer HTML-/Text-Footer |
| **Zugriff** | Getrennte Listen für Sichtbarkeit und Versandrecht |
| **Opt-out** | Signierte Abmelde-Links in jeder Mail |
| **Digest** | Automatischer Wochenbericht neuer Kurse, Foren und Beiträge |
| **Einstellungen** | E-Mail-Master-Schalter, Digest-Zeitplan, Filter, Betreff-Vorlage |
| **Hilfe** | Vollständige Administrator-Dokumentation in Moodle |
| **Datenschutz** | Privacy-Provider für Opt-out und Versandprotokolle |

---

## Für wen ist das Plugin geeignet?

- **Hochschulen und Bildungsträger**, die Studenten und Mitarbeiter über Plattform-Neuigkeiten informieren
- **Unternehmen und Schulungsanbieter**, die Kurse, Termine und Ankündigungen zentral kommunizieren
- **Moodle-Partner und IT-Dienstleister**, die ihren Kunden eine professionelle Newsletter-Lösung ohne externe Dienste anbieten möchten

---

## Technische Voraussetzungen (kurz)

- Moodle **4.1+**, PHP **8.1–8.3**
- Funktionierender **E-Mail-Versand** (SMTP) in Moodle
- Laufender **Cron** (`php admin/cli/cron.php`) für Versand und Digest
- Keine weiteren Plugins zwingend erforderlich

Ausführliche Einrichtung und Betrieb: [Administrator-Anleitung](newsletter.md) (in Moodle unter **Newsletter → Administrator-Anleitung**).

---

*Silvio Kuhn – die-schulungsexperten.de*
