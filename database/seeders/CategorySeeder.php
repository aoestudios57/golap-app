<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // Betriebstechnik
            ['name' => 'Arbeitsplatzgestaltung', 'beruf' => 'betriebstechnik', 'description' => 'Ergonomie und Sicherheit am Arbeitsplatz'],
            ['name' => 'Arbeitssicherheit', 'beruf' => 'betriebstechnik', 'description' => 'Schutzmaßnahmen und Vorschriften'],
            ['name' => 'Technische Dokumentation', 'beruf' => 'betriebstechnik', 'description' => 'Handbücher und technische Unterlagen'],
            ['name' => 'Datenschutz', 'beruf' => 'betriebstechnik', 'description' => 'DSGVO und Datenschutzgesetze'],
            ['name' => 'IT-Security', 'beruf' => 'betriebstechnik', 'description' => 'Sicherheit von IT-Systemen'],
            ['name' => 'Hardware', 'beruf' => 'betriebstechnik', 'description' => 'Computer und Peripheriegeräte'],
            ['name' => 'Betriebssysteme', 'beruf' => 'betriebstechnik', 'description' => 'Windows, Linux, macOS'],
            ['name' => 'Netzwerke', 'beruf' => 'betriebstechnik', 'description' => 'Netzwerktechnik und -dienste'],
            ['name' => 'Server', 'beruf' => 'betriebstechnik', 'description' => 'Server-Systeme und -Verwaltung'],
            ['name' => 'Projektmanagement', 'beruf' => 'betriebstechnik', 'description' => 'IT-Projekte und Qualitätssicherung'],

            // Applikationsentwicklung
            ['name' => 'Grundlagen Programmierung', 'beruf' => 'applikationsentwicklung', 'description' => 'Programmiergrundlagen und Konzepte'],
            ['name' => 'Programmiersprachen', 'beruf' => 'applikationsentwicklung', 'description' => 'Verschiedene Programmiersprachen'],
            ['name' => 'Datenbanken', 'beruf' => 'applikationsentwicklung', 'description' => 'Datenmodelle und SQL'],
            ['name' => 'Webentwicklung', 'beruf' => 'applikationsentwicklung', 'description' => 'Frontend und Backend Entwicklung'],
            ['name' => 'APIs', 'beruf' => 'applikationsentwicklung', 'description' => 'Schnittstellen und Web Services'],
            ['name' => 'Version Control', 'beruf' => 'applikationsentwicklung', 'description' => 'Git und Versionsverwaltung'],
            ['name' => 'Testing', 'beruf' => 'applikationsentwicklung', 'description' => 'Unit- und Integrationstests'],
            ['name' => 'Algorithmen', 'beruf' => 'applikationsentwicklung', 'description' => 'Datenstrukturen und Algorithmen'],
            ['name' => 'Mobile Entwicklung', 'beruf' => 'applikationsentwicklung', 'description' => 'iOS und Android Apps'],
            ['name' => 'Agile Methoden', 'beruf' => 'applikationsentwicklung', 'description' => 'Scrum, Kanban und Co.'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
