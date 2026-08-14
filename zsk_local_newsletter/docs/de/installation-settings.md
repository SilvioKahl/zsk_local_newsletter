# Installation und Einstellungen – Klickanleitung

Schritt-für-Schritt-Anleitung für Site-Administratoren zum Einrichten des Plugins **ZSK Newsletter** (`local_zsk_local_newsletter`).

| | |
|---|---|
| **Version** | 1.1.0 (`version.php`) |
| **Moodle** | 4.1 oder neuer (4.4+ empfohlen) |
| **Oberflächensprachen** | Deutsch, Englisch, Spanisch, Russisch, Portugiesisch, Französisch, Italienisch |

Weitere Dokumentation:

- [Administrator-Anleitung (Referenz)](help.php?doc=admin) – ausführliche Beschreibung aller Funktionen
- [Anleitung für Empfänger](help.php?doc=user) – Opt-Out und Hinweise für Nutzer

---

## Teil 1: Plugin installieren

### Schritt 1 – Dateien hochladen

1. Ordner **`zsk_local_newsletter`** nach `moodle/local/zsk_local_newsletter/` kopieren.
2. Der Ordnername muss exakt **`zsk_local_newsletter`** heißen (nicht `local_newsletter` oder `newsletter`).

### Schritt 2 – Upgrade ausführen

1. Als **Administrator** anmelden.
2. **Website-Administration** (Zahnrad oben rechts) öffnen.
3. **Mitteilungen** anklicken – Moodle erkennt das neue Plugin.
4. Auf **Upgrade bestätigen** / **Weiter** klicken, bis die Installation abgeschlossen ist.

### Schritt 3 – Cache leeren

1. **Website-Administration → Entwicklung → Caches leeren**.
2. **Alle Caches leeren** bestätigen.

### Schritt 4 – Voraussetzungen prüfen

| Prüfpunkt | Wo |
|-----------|-----|
| **Cron läuft** | Server: `php admin/cli/cron.php` regelmäßig (mindestens alle 5–15 Min.) |
| **SMTP konfiguriert** | **Website-Administration → Server → E-Mail → Ausgehende E-Mail-Konfiguration** |
| **Kein Testmodus** | `$CFG->noemailever` darf nicht aktiv sein |

### Schritt 5 – Plugin sichtbar machen

Nach erfolgreicher Installation erscheint unter **Website-Administration** die Kategorie **ZSK Newsletter** mit:

- Übersicht
- Newsletter verfassen
- E-Mail-Footer verwalten
- Newsletter-Zugriff verwalten
- Einstellungen

Zusätzlich erscheint für berechtigte Nutzer oben in der **Navigationsleiste** der Eintrag **Newsletter**.

---

## Teil 2: Ersteinrichtung (empfohlene Reihenfolge)

### Schritt 1 – E-Mail-Versand aktivieren oder sperren

1. **Website-Administration → ZSK Newsletter → Einstellungen**  
   Direkt-URL: `/admin/settings.php?section=local_zsk_local_newsletter`
2. Abschnitt **E-Mail-Versand**:
3. **E-Mail-Versand aktivieren**:
   - **Ja** auf Produktivsystemen
   - **Nein** auf Testsystemen mit echten Nutzerdaten (verhindert Massenversand)
4. Unten **Änderungen speichern** klicken.

### Schritt 2 – Navigation und Zugriff

Im selben Einstellungsformular, Abschnitt **Navigation und Zugriff**:

| Einstellung | Empfehlung |
|-------------|------------|
| **Eintrag in der Navigation anzeigen** | Ja |
| **Navigation: Zugriffssteuerung** | Nur Freigabeliste (empfohlen) |
| **Versand: Zugriffssteuerung** | Nur Freigabeliste (empfohlen) |

Speichern.

### Schritt 3 – Berechtigte Nutzer festlegen

1. Oben **Newsletter** in der Navigationsleiste anklicken **oder**  
   **Website-Administration → ZSK Newsletter → Newsletter-Zugriff verwalten**
2. URL: `/local/zsk_local_newsletter/manageaccess.php`
3. Zwei Listen pflegen:

| Liste | Wer darf … |
|-------|------------|
| **Navigation sichtbar** | Menüeintrag sehen, Übersicht und Hilfe öffnen |
| **Newsletter versenden** | Newsletter verfassen, Footer verwalten, versenden |

4. Nutzer per Autocomplete suchen und hinzufügen.
5. **Speichern** klicken.

> Site-Administratoren haben **immer** beide Rechte – unabhängig von den Listen.

### Schritt 4 – E-Mail-Footer anlegen (optional, empfohlen)

1. **Newsletter → E-Mail-Footer verwalten**  
   URL: `/local/zsk_local_newsletter/footers.php`
2. **Footer hinzufügen / bearbeiten**:
   - **Name** vergeben (interne Bezeichnung)
   - **Footer (HTML)** eingeben
   - Optional **Footer (Klartext)**
   - Platzhalter: `{sitename}`, `{siteurl}`
3. **Speichern**

> Eingebettete Bilder per Copy-Paste werden nicht unterstützt. Logos per `<img src="https://…">` mit öffentlicher URL einbinden.

### Schritt 5 – Testversand

1. **Newsletter → Newsletter verfassen**  
   URL: `/local/zsk_local_newsletter/compose.php`
2. Kurzen **Betreff** und **Nachricht** eingeben.
3. Optional **Footer einfügen** wählen.
4. **Test an mich senden** klicken – Sie erhalten sofort eine E-Mail (Präfix `[Test]`).
5. E-Mail prüfen: Darstellung, Footer, Link **Newsletter abbestellen**.

### Schritt 6 – Wöchentlichen Digest einrichten (optional)

Zurück zu **Website-Administration → ZSK Newsletter → Einstellungen**, Abschnitt **Wöchentlicher Digest „Neue Inhalte“**:

| Einstellung | Beschreibung |
|-------------|--------------|
| **Automatischen Wochen-Digest aktivieren** | Ja/Nein |
| **Wochentag** | z. B. Montag |
| **Uhrzeit** | z. B. 08:00 (Server-Zeitzone!) |
| **Betreff-Vorlage** | z. B. `Neue Inhalte auf {sitename}` |
| **Footer für Digest** | Optional aus Liste wählen |
| **Einschließen / Ausschließen** | Optional, gleiche Logik wie beim manuellen Versand |

**Letzter Digest-Lauf** wird in den Einstellungen angezeigt – zur Kontrolle nach dem ersten Cron-Lauf.

> Der Digest versendet nur, wenn seit dem letzten Lauf **neue Inhalte** gefunden wurden. Optional: Termine aus `local_zsk_termine` (Pro).

Speichern.

---

## Teil 3: Einstellungsseite – Übersicht aller Felder

**Pfad:** Website-Administration → ZSK Newsletter → **Einstellungen**

Die Felder erscheinen in dieser Reihenfolge:

### E-Mail-Versand

- **E-Mail-Versand aktivieren** – Master-Schalter für alle Plugin-E-Mails

### Navigation und Zugriff

- **Eintrag in der Navigation anzeigen**
- **Navigation: Zugriffssteuerung**
- **Versand: Zugriffssteuerung**

### Wöchentlicher Digest

- **Automatischen Wochen-Digest aktivieren**
- **Letzter Digest-Lauf** (nur Anzeige)
- **Wochentag** / **Uhrzeit**
- **Betreff-Vorlage**
- **Footer für Digest**
- **Einschließen** / **Ausschließen** (E-Mail-Filter)

---

## Teil 4: Checkliste „Go-Live“

- [ ] Plugin installiert und Upgrade durchgelaufen
- [ ] Cron aktiv
- [ ] SMTP funktioniert (Test-E-Mail erfolgreich)
- [ ] E-Mail-Versand auf Produktivsystem **aktiviert**
- [ ] Berechtigte Nutzer in Freigabelisten eingetragen
- [ ] Footer angelegt und im Test geprüft
- [ ] Opt-Out-Link in Test-E-Mail getestet
- [ ] Optional: Digest-Zeitpunkt und Filter gesetzt
- [ ] Auf Testsystem: E-Mail-Versand **deaktiviert**

---

*Silvio Kuhn – die-schulungsexperten.de*
