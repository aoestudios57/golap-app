<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            // Arbeitsplatzgestaltung
            ['category_id' => 1, 'frage' => 'Welcher Abstand zum Monitor wird bei Bildschirmarbeit empfohlen?', 'antwort_a' => '10-20 cm', 'antwort_b' => '30-40 cm', 'antwort_c' => '50-70 cm', 'antwort_d' => 'über 100 cm', 'richtige_antwort' => 'C', 'schwierigkeit' => 'einfach'],
            ['category_id' => 1, 'frage' => 'Was ist ein Merkmal eines ergonomischen Bürostuhls?', 'antwort_a' => 'Feste Rückenlehne', 'antwort_b' => 'Höhenverstellbarkeit und Lordosenstütze', 'antwort_c' => 'Fehlende Armlehnen', 'antwort_d' => 'Besonders weiche Polsterung', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 1, 'frage' => 'Welche Lichtstärke (Lux) wird für einen Büroarbeitsplatz empfohlen?', 'antwort_a' => '100 Lux', 'antwort_b' => '300 Lux', 'antwort_c' => '500 Lux', 'antwort_d' => '1000 Lux', 'richtige_antwort' => 'C', 'schwierigkeit' => 'mittel'],

            // Arbeitssicherheit
            ['category_id' => 2, 'frage' => 'Was bedeutet das Symbol \'Blauer Kreis mit weißem Ausrufezeichen\'?', 'antwort_a' => 'Warnung vor Gefahr', 'antwort_b' => 'Verbot', 'antwort_c' => 'Gebot (vorgeschriebenes Verhalten)', 'antwort_d' => 'Brandschutz', 'richtige_antwort' => 'C', 'schwierigkeit' => 'mittel'],
            ['category_id' => 2, 'frage' => 'Wer ist im Betrieb primär für die Unterweisung zur Arbeitssicherheit verantwortlich?', 'antwort_a' => 'Der Lehrling', 'antwort_b' => 'Der Arbeitgeber/Ausbilder', 'antwort_c' => 'Die Berufsgenossenschaft', 'antwort_d' => 'Der Betriebsratsvorsitzende', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 2, 'frage' => 'Was ist die \'Fünf-Sicherheitsregeln\' in der Elektrotechnik?', 'antwort_a' => 'Regeln für Passwörter', 'antwort_b' => 'Regeln zum Arbeiten an elektrischen Anlagen', 'antwort_c' => 'Regeln für Brandschutz', 'antwort_d' => 'Regeln für Erste Hilfe', 'richtige_antwort' => 'B', 'schwierigkeit' => 'schwer'],

            // Technische Dokumentation
            ['category_id' => 3, 'frage' => 'Was versteht man unter einer \'Versionshistorie\' in einer Dokumentation?', 'antwort_a' => 'Eine Liste der Autoren', 'antwort_b' => 'Die Dokumentation von Änderungen über die Zeit', 'antwort_c' => 'Das Inhaltsverzeichnis', 'antwort_d' => 'Die Installationsanleitung', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 3, 'frage' => 'Welches Format ist für den plattformübergreifenden Austausch von Dokumenten am besten geeignet?', 'antwort_a' => 'DOCX', 'antwort_b' => 'TXT', 'antwort_c' => 'PDF', 'antwort_d' => 'XLSX', 'richtige_antwort' => 'C', 'schwierigkeit' => 'einfach'],

            // Datenschutz
            ['category_id' => 4, 'frage' => 'Was besagt das Prinzip der \'Datenminimierung\' laut DSGVO?', 'antwort_a' => 'Daten müssen so klein wie möglich komprimiert werden', 'antwort_b' => 'Es dürfen nur so viele Daten wie nötig erhoben werden', 'antwort_c' => 'Daten müssen nach 24 Stunden gelöscht werden', 'antwort_d' => 'Nur Administratoren dürfen Daten sehen', 'richtige_antwort' => 'B', 'schwierigkeit' => 'schwer'],
            ['category_id' => 4, 'frage' => 'Welches Recht hat eine betroffene Person laut DSGVO?', 'antwort_a' => 'Recht auf kostenlose Hardware', 'antwort_b' => 'Recht auf Löschung (Recht auf Vergessenwerden)', 'antwort_c' => 'Recht auf unbegrenzten Speicherplatz', 'antwort_d' => 'Recht auf Administratorrechte', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 4, 'frage' => 'Wie lange ist die allgemeine Aufbewahrungsfrist für Buchungsbelege?', 'antwort_a' => '2 Jahre', 'antwort_b' => '5 Jahre', 'antwort_c' => '10 Jahre', 'antwort_d' => '30 Jahre', 'richtige_antwort' => 'C', 'schwierigkeit' => 'mittel'],

            // IT-Security
            ['category_id' => 5, 'frage' => 'Was ist \'Phishing\'?', 'antwort_a' => 'Ein Sportspiel für ITler', 'antwort_b' => 'Der Versuch, über gefälschte Webseiten an Zugangsdaten zu gelangen', 'antwort_c' => 'Das Sichern von Daten auf einem Server', 'antwort_d' => 'Eine Methode zur Hardware-Kühlung', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 5, 'frage' => 'Was ist eine \'Zwei-Faktor-Authentifizierung\' (2FA)?', 'antwort_a' => 'Zwei Passwörter hintereinander eingeben', 'antwort_b' => 'Anmeldung mit Passwort und einem zweiten Merkmal (z.B. SMS-Code)', 'antwort_c' => 'Anmeldung von zwei verschiedenen Geräten gleichzeitig', 'antwort_d' => 'Ein Backup-Verfahren', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 5, 'frage' => 'Was ist ein \'Trojaner\'?', 'antwort_a' => 'Ein nützliches Tool', 'antwort_b' => 'Schadsoftware, die sich als nützliches Programm tarnt', 'antwort_c' => 'Ein Hardware-Schutz', 'antwort_d' => 'Ein Netzwerk-Protokoll', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 5, 'frage' => 'Was ist eine \'Firewall\'?', 'antwort_a' => 'Eine Wand aus Feuer', 'antwort_b' => 'Ein Sicherheitssystem, das den Netzwerkverkehr überwacht', 'antwort_c' => 'Ein schneller Server', 'antwort_d' => 'Ein Löschsystem', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 5, 'frage' => 'Was ist \'Ransomware\'?', 'antwort_a' => 'Software zum Musikhören', 'antwort_b' => 'Schadsoftware, die Daten verschlüsselt und Lösegeld fordert', 'antwort_c' => 'Ein Programm für Buchhaltung', 'antwort_d' => 'Ein Tool für Backups', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],

            // Hardware
            ['category_id' => 6, 'frage' => 'Wofür steht die Abkürzung \'SSD\'?', 'antwort_a' => 'Super Speed Disk', 'antwort_b' => 'Solid State Drive', 'antwort_c' => 'Static Storage Device', 'antwort_d' => 'System Smart Drive', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 6, 'frage' => 'Welche Komponente ist das \'Gehirn\' eines Computers?', 'antwort_a' => 'RAM', 'antwort_b' => 'Mainboard', 'antwort_c' => 'CPU', 'antwort_d' => 'GPU', 'richtige_antwort' => 'C', 'schwierigkeit' => 'einfach'],
            ['category_id' => 6, 'frage' => 'Was ist die Aufgabe des BIOS/UEFI?', 'antwort_a' => 'Textverarbeitung', 'antwort_b' => 'Initialisierung der Hardware beim Start', 'antwort_c' => 'Virenschutz', 'antwort_d' => 'Internet-Browsing', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],

            // Betriebssysteme
            ['category_id' => 7, 'frage' => 'Was ist die Hauptaufgabe eines Kernels?', 'antwort_a' => 'Grafische Benutzeroberfläche anzeigen', 'antwort_b' => 'Verwaltung der Hardware-Ressourcen', 'antwort_c' => 'Installation von Apps', 'antwort_d' => 'Virenscan', 'richtige_antwort' => 'B', 'schwierigkeit' => 'schwer'],
            ['category_id' => 7, 'frage' => 'Welches dieser Betriebssysteme basiert auf Unix?', 'antwort_a' => 'Windows 10', 'antwort_b' => 'MS-DOS', 'antwort_c' => 'macOS', 'antwort_d' => 'OS/2', 'richtige_antwort' => 'C', 'schwierigkeit' => 'mittel'],
            ['category_id' => 7, 'frage' => 'Was ist \'Open Source\'?', 'antwort_a' => 'Software, deren Quellcode frei einsehbar und veränderbar ist', 'antwort_b' => 'Software, die immer kostenlos ist', 'antwort_c' => 'Software ohne Lizenz', 'antwort_d' => 'Software nur für Linux', 'richtige_antwort' => 'A', 'schwierigkeit' => 'einfach'],
            ['category_id' => 7, 'frage' => 'Was ist ein \'Multitasking\' Betriebssystem?', 'antwort_a' => 'Kann nur eine Aufgabe gleichzeitig', 'antwort_b' => 'Kann mehrere Aufgaben scheinbar gleichzeitig ausführen', 'antwort_c' => 'Benötigt zwei Monitore', 'antwort_d' => 'Ist besonders teuer', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],

            // Netzwerke
            ['category_id' => 8, 'frage' => 'Was macht ein DHCP-Server?', 'antwort_a' => 'Er übersetzt Domainnamen in IP-Adressen', 'antwort_b' => 'Er weist Geräten im Netzwerk automatisch IP-Adressen zu', 'antwort_c' => 'Er blockiert unerwünschte Webseiten', 'antwort_d' => 'Er speichert E-Mails', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 8, 'frage' => 'Welches Protokoll wird für den gesicherten Abruf von E-Mails verwendet?', 'antwort_a' => 'HTTP', 'antwort_b' => 'IMAPS', 'antwort_c' => 'FTP', 'antwort_d' => 'SNMP', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 8, 'frage' => 'Wofür steht \'DNS\'?', 'antwort_a' => 'Data Network System', 'antwort_b' => 'Domain Name System', 'antwort_c' => 'Digital Node Server', 'antwort_d' => 'Direct Network Service', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 8, 'frage' => 'Wie viele Schichten hat das OSI-Modell?', 'antwort_a' => '4', 'antwort_b' => '5', 'antwort_c' => '7', 'antwort_d' => '9', 'richtige_antwort' => 'C', 'schwierigkeit' => 'einfach'],
            ['category_id' => 8, 'frage' => 'Auf welcher Schicht arbeitet das IP-Protokoll?', 'antwort_a' => 'Schicht 2', 'antwort_b' => 'Schicht 3', 'antwort_c' => 'Schicht 4', 'antwort_d' => 'Schicht 7', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],

            // Server
            ['category_id' => 9, 'frage' => 'Was ist \'Virtualisierung\' im Server-Kontext?', 'antwort_a' => 'Das Reinigen von Server-Hardware', 'antwort_b' => 'Der Betrieb mehrerer virtueller Server auf einer physischen Hardware', 'antwort_c' => 'Das Erstellen von 3D-Modellen des Rechenzentrums', 'antwort_d' => 'Eine spezielle Art der Datensicherung', 'richtige_antwort' => 'B', 'schwierigkeit' => 'schwer'],
            ['category_id' => 9, 'frage' => 'Was bedeutet \'RAID 1\'?', 'antwort_a' => 'Daten werden über 5 Festplatten verteilt', 'antwort_b' => 'Daten werden auf zwei Festplatten gespiegelt', 'antwort_c' => 'Daten werden verschlüsselt', 'antwort_d' => 'Der Server wird wassergekühlt', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],

            // Projektmanagement
            ['category_id' => 10, 'frage' => 'Was ist ein \'Meilenstein\' in einem Projekt?', 'antwort_a' => 'Ein besonders schwerer Fehler', 'antwort_b' => 'Ein wichtiges Zwischenziel', 'antwort_c' => 'Das Ende der Probezeit', 'antwort_d' => 'Ein physischer Stein im Büro', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 10, 'frage' => 'Was beschreibt das \'Magische Dreieck\' des Projektmanagements?', 'antwort_a' => 'Zeit, Kosten, Qualität', 'antwort_b' => 'Chef, Mitarbeiter, Kunde', 'antwort_c' => 'Hardware, Software, Netzwerk', 'antwort_d' => 'Planung, Durchführung, Abschluss', 'richtige_antwort' => 'A', 'schwierigkeit' => 'mittel'],

            // Grundlagen Programmierung
            ['category_id' => 11, 'frage' => 'Was ist ein \'Boolean\'?', 'antwort_a' => 'Ein Datentyp für Text', 'antwort_b' => 'Ein Datentyp für Wahrheitswerte (True/False)', 'antwort_c' => 'Eine Schleifenart', 'antwort_d' => 'Ein mathematischer Operator', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 11, 'frage' => 'Was bewirkt eine \'if-else\' Struktur?', 'antwort_a' => 'Sie wiederholt Code mehrmals', 'antwort_b' => 'Sie führt Code basierend auf einer Bedingung aus', 'antwort_c' => 'Sie beendet das Programm sofort', 'antwort_d' => 'Sie deklariert eine Variable', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 11, 'frage' => 'Was ist ein \'Algorithmus\'?', 'antwort_a' => 'Ein Computer-Bauteil', 'antwort_b' => 'Eine eindeutige Handlungsvorschrift zur Lösung eines Problems', 'antwort_c' => 'Ein Programmierer', 'antwort_d' => 'Ein spezieller Monitor', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 11, 'frage' => 'Was ist \'Objektorientierung\' (OOP)?', 'antwort_a' => 'Programmieren mit Objekten und Klassen', 'antwort_b' => 'Programmieren nur für Windows', 'antwort_c' => 'Ein grafisches Design-Tool', 'antwort_d' => 'Eine Hardware-Architektur', 'richtige_antwort' => 'A', 'schwierigkeit' => 'mittel'],
            ['category_id' => 11, 'frage' => 'Was ist eine \'Klasse\' in der OOP?', 'antwort_a' => 'Eine Schulklasse', 'antwort_b' => 'Ein Bauplan für Objekte', 'antwort_c' => 'Ein Datentyp für Zahlen', 'antwort_d' => 'Ein Kommentar', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 11, 'frage' => 'Was bedeutet \'Vererbung\'?', 'antwort_a' => 'Geld bekommen', 'antwort_b' => 'Übernahme von Eigenschaften einer Basisklasse durch eine abgeleitete Klasse', 'antwort_c' => 'Kopieren von Dateien', 'antwort_d' => 'Löschen von altem Code', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 11, 'frage' => 'Was ist eine \'Endlosschleife\'?', 'antwort_a' => 'Ein sehr langes Programm', 'antwort_b' => 'Eine Schleife, deren Abbruchbedingung nie eintritt', 'antwort_c' => 'Ein kreisförmiges Diagramm', 'antwort_d' => 'Ein Backup-Zyklus', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],

            // Programmiersprachen
            ['category_id' => 12, 'frage' => 'Welche Sprache wird primär für das Styling von Webseiten verwendet?', 'antwort_a' => 'HTML', 'antwort_b' => 'CSS', 'antwort_c' => 'JavaScript', 'antwort_d' => 'PHP', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 12, 'frage' => 'Was ist ein Merkmal von Java?', 'antwort_a' => 'Es ist eine reine Skriptsprache', 'antwort_b' => 'Es läuft in einer Virtual Machine (JVM)', 'antwort_c' => 'Es benötigt keinen Compiler', 'antwort_d' => 'Es hat keine Datentypen', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],

            // Datenbanken
            ['category_id' => 13, 'frage' => 'Wofür steht \'SQL\'?', 'antwort_a' => 'Simple Query Language', 'antwort_b' => 'Structured Query Language', 'antwort_c' => 'System Quality Logic', 'antwort_d' => 'Standard Quick List', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 13, 'frage' => 'Was ist ein \'Primary Key\'?', 'antwort_a' => 'Ein Passwort für die Datenbank', 'antwort_b' => 'Ein eindeutiger Identifikator für einen Datensatz', 'antwort_c' => 'Der Name der Datenbank', 'antwort_d' => 'Die erste Spalte einer Tabelle', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 13, 'frage' => 'Was bewirkt der SQL-Befehl \'DROP TABLE\'?', 'antwort_a' => 'Erstellt eine neue Tabelle', 'antwort_b' => 'Löscht eine Tabelle unwiderruflich', 'antwort_c' => 'Leert eine Tabelle', 'antwort_d' => 'Benennt eine Tabelle um', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 13, 'frage' => 'Was bedeutet \'ACID\' in Bezug auf Datenbanken?', 'antwort_a' => 'Eine Säure', 'antwort_b' => 'Atomarität, Konsistenz, Isolation, Dauerhaftigkeit', 'antwort_c' => 'All Common Interface Data', 'antwort_d' => 'Automated Code Integration Design', 'richtige_antwort' => 'B', 'schwierigkeit' => 'schwer'],
            ['category_id' => 13, 'frage' => 'Was ist eine \'Redundanz\'?', 'antwort_a' => 'Ein Backup', 'antwort_b' => 'Mehrfaches Vorkommen derselben Daten', 'antwort_c' => 'Ein Fehler in der Abfrage', 'antwort_d' => 'Eine schnelle Verbindung', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 13, 'frage' => 'Welcher Befehl löscht alle Daten einer Tabelle, behält aber die Struktur?', 'antwort_a' => 'DELETE', 'antwort_b' => 'TRUNCATE', 'antwort_c' => 'DROP', 'antwort_d' => 'REMOVE', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 13, 'frage' => 'Was ist ein \'Join\' in SQL?', 'antwort_a' => 'Ein Benutzerkonto', 'antwort_b' => 'Das Verknüpfen von Daten aus mehreren Tabellen', 'antwort_c' => 'Das Beenden einer Sitzung', 'antwort_d' => 'Ein Datentyp', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 13, 'frage' => 'Was ist der Standard-Port für MySQL?', 'antwort_a' => '80', 'antwort_b' => '3306', 'antwort_c' => '5432', 'antwort_d' => '1433', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 13, 'frage' => 'Was ist ein \'DBMS\'?', 'antwort_a' => 'Datenbank-Management-System', 'antwort_b' => 'Digital-Business-Management', 'antwort_c' => 'Data-Backup-System', 'antwort_d' => 'Direct-Base-Mode', 'richtige_antwort' => 'A', 'schwierigkeit' => 'einfach'],
            ['category_id' => 13, 'frage' => 'Was ist die Aufgabe eines Index?', 'antwort_a' => 'Daten sortieren', 'antwort_b' => 'Abfragen beschleunigen', 'antwort_c' => 'Daten löschen', 'antwort_d' => 'Benutzer verwalten', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],

            // Webentwicklung
            ['category_id' => 14, 'frage' => 'Was bedeutet \'Responsive Design\'?', 'antwort_a' => 'Die Webseite lädt besonders schnell', 'antwort_b' => 'Die Webseite passt sich verschiedenen Bildschirmgrößen an', 'antwort_c' => 'Die Webseite ist nur für Desktop-PCs optimiert', 'antwort_d' => 'Die Webseite antwortet automatisch auf E-Mails', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 14, 'frage' => 'Welches HTML-Tag wird für einen Hyperlink verwendet?', 'antwort_a' => '<img>', 'antwort_b' => '<link>', 'antwort_c' => '<a>', 'antwort_d' => '<href>', 'richtige_antwort' => 'C', 'schwierigkeit' => 'einfach'],
            ['category_id' => 14, 'frage' => 'Wofür steht \'HTML\'?', 'antwort_a' => 'Hypertext Markup Language', 'antwort_b' => 'High Tech Modern Language', 'antwort_c' => 'Hyperlink Tool Management', 'antwort_d' => 'Home Tool Markup Language', 'richtige_antwort' => 'A', 'schwierigkeit' => 'einfach'],

            // APIs
            ['category_id' => 15, 'frage' => 'Was ist \'JSON\'?', 'antwort_a' => 'Ein Programmierer-Name', 'antwort_b' => 'Ein Datenaustauschformat', 'antwort_c' => 'Ein Webserver-Modul', 'antwort_d' => 'Eine Verschlüsselungsmethode', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 15, 'frage' => 'Welche HTTP-Methode wird meist zum Erstellen eines neuen Datensatzes verwendet?', 'antwort_a' => 'GET', 'antwort_b' => 'POST', 'antwort_c' => 'DELETE', 'antwort_d' => 'UPDATE', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],

            // Version Control
            ['category_id' => 16, 'frage' => 'Was macht der Befehl \'git commit\'?', 'antwort_a' => 'Er lädt Code auf den Server hoch', 'antwort_b' => 'Er speichert Änderungen lokal im Repository', 'antwort_c' => 'Er löscht alle Änderungen', 'antwort_d' => 'Er erstellt einen neuen Branch', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 16, 'frage' => 'Was ist ein \'Merge Conflict\'?', 'antwort_a' => 'Ein Streit zwischen Entwicklern', 'antwort_b' => 'Wenn zwei Änderungen an derselben Stelle nicht automatisch zusammengeführt werden können', 'antwort_c' => 'Ein Fehler beim Herunterfahren des PCs', 'antwort_d' => 'Eine falsche Passwort-Eingabe', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 16, 'frage' => 'Was macht \'git push\'?', 'antwort_a' => 'Code vom Server laden', 'antwort_b' => 'Lokale Commits auf den Server übertragen', 'antwort_c' => 'Code löschen', 'antwort_d' => 'Einen neuen Branch erstellen', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 16, 'frage' => 'Was ist eine \'.gitignore\' Datei?', 'antwort_a' => 'Eine Datei für Passwörter', 'antwort_b' => 'Eine Liste von Dateien, die Git ignorieren soll', 'antwort_c' => 'Ein Backup der Logs', 'antwort_d' => 'Die Hauptkonfigurationsdatei', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 16, 'frage' => 'Was ist ein \'Branch\' in Git?', 'antwort_a' => 'Ein Fehler im Code', 'antwort_b' => 'Ein separater Entwicklungszweig', 'antwort_c' => 'Ein Backup-Server', 'antwort_d' => 'Ein Programmier-Team', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 16, 'frage' => 'Was ist ein \'Fork\'?', 'antwort_a' => 'Ein Besteckteil', 'antwort_b' => 'Eine Kopie eines Repositories', 'antwort_c' => 'Ein Fehler im Code', 'antwort_d' => 'Ein Commit-Kommentar', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 16, 'frage' => 'Was ist ein \'Rebase\'?', 'antwort_a' => 'Das Löschen der Datenbank', 'antwort_b' => 'Das Verschieben einer Folge von Commits auf einen neuen Basis-Commit', 'antwort_c' => 'Ein Neustart von Git', 'antwort_d' => 'Das Umbenennen eines Branches', 'richtige_antwort' => 'B', 'schwierigkeit' => 'schwer'],

            // Testing
            ['category_id' => 17, 'frage' => 'Was ist ein \'Unit Test\'?', 'antwort_a' => 'Ein Test für das gesamte System', 'antwort_b' => 'Ein Test für eine einzelne, kleine Code-Einheit (z.B. Funktion)', 'antwort_c' => 'Ein Test durch den Endbenutzer', 'antwort_d' => 'Ein Test der Hardware-Leistung', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 17, 'frage' => 'Was bedeutet \'Bug\' in der Softwareentwicklung?', 'antwort_a' => 'Ein nützliches Feature', 'antwort_b' => 'Ein Fehler im Programmcode', 'antwort_c' => 'Ein spezielles Hardware-Bauteil', 'antwort_d' => 'Ein schneller Algorithmus', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],

            // Algorithmen
            ['category_id' => 18, 'frage' => 'Was ist ein \'Array\'?', 'antwort_a' => 'Eine einzelne Variable', 'antwort_b' => 'Eine Liste von Elementen desselben Typs', 'antwort_c' => 'Eine mathematische Formel', 'antwort_d' => 'Ein grafisches Element', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],
            ['category_id' => 18, 'frage' => 'Welcher Algorithmus wird zum Sortieren von Daten verwendet?', 'antwort_a' => 'Binary Search', 'antwort_b' => 'Bubble Sort', 'antwort_c' => 'Dijkstra', 'antwort_d' => 'A*', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 18, 'frage' => 'Was ist die Zeitkomplexität von \'O(1)\'?', 'antwort_a' => 'Linear', 'antwort_b' => 'Konstant', 'antwort_c' => 'Quadratisch', 'antwort_d' => 'Logarithmisch', 'richtige_antwort' => 'B', 'schwierigkeit' => 'schwer'],

            // Mobile Entwicklung
            ['category_id' => 19, 'frage' => 'Was ist \'React Native\'?', 'antwort_a' => 'Ein Betriebssystem für Handys', 'antwort_b' => 'Ein Framework zur Entwicklung nativer Apps mit JavaScript', 'antwort_c' => 'Eine Programmiersprache von Apple', 'antwort_d' => 'Ein Tool zum Designen von Logos', 'richtige_antwort' => 'B', 'schwierigkeit' => 'schwer'],
            ['category_id' => 19, 'frage' => 'Wie heißt der offizielle App Store für Android-Geräte?', 'antwort_a' => 'App Store', 'antwort_b' => 'Google Play Store', 'antwort_c' => 'Microsoft Store', 'antwort_d' => 'Amazon Market', 'richtige_antwort' => 'B', 'schwierigkeit' => 'einfach'],

            // Agile Methoden
            ['category_id' => 20, 'frage' => 'Was ist ein \'Sprint\' in Scrum?', 'antwort_a' => 'Ein Wettrennen der Entwickler', 'antwort_b' => 'Ein fester Zeitraum (meist 2-4 Wochen) für die Bearbeitung von Aufgaben', 'antwort_c' => 'Ein tägliches Meeting', 'antwort_d' => 'Die Abschlusspräsentation', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 20, 'frage' => 'Wer moderiert die Meetings in einem Scrum-Team?', 'antwort_a' => 'Der CEO', 'antwort_b' => 'Der Scrum Master', 'antwort_c' => 'Der Product Owner', 'antwort_d' => 'Der Kunde', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 20, 'frage' => 'Was ist ein \'Backlog\'?', 'antwort_a' => 'Ein Fehlerbericht', 'antwort_b' => 'Eine Liste der noch zu erledigenden Aufgaben', 'antwort_c' => 'Ein altes Backup', 'antwort_d' => 'Ein Logfile des Servers', 'richtige_antwort' => 'B', 'schwierigkeit' => 'mittel'],
            ['category_id' => 20, 'frage' => 'Was ist \'Scrum\'?', 'antwort_a' => 'Ein Framework für agiles Projektmanagement', 'antwort_b' => 'Eine Programmiersprache', 'antwort_c' => 'Ein Datenbank-Tool', 'antwort_d' => 'Ein Betriebssystem', 'richtige_antwort' => 'A', 'schwierigkeit' => 'mittel'],
        ];

        foreach ($questions as $question) {
            \App\Models\Question::create($question);
        }
    }
}
