<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Formation;

class FormationSeeder extends Seeder
{
    public function run()
    {
        $formations = [
            [
                'title' => 'Ingénierie Informatique',
                'slug' => 'ingenierie-informatique',
                'description' => 'Un cursus complet couvrant le développement logiciel, les réseaux, la cybersécurité et le cloud computing. Cette formation prépare les étudiants aux métiers de l\'ingénierie informatique avec une approche pratique et théorique.',
                'duration' => '3 ou 5 ans',
                'level' => 'Licence / Master',
                'status' => true,
            ],
            [
                'title' => 'Marketing & Communication Digital',
                'slug' => 'marketing-communication-digital',
                'description' => 'Apprenez à concevoir des stratégies marketing innovantes et à maîtriser les outils de communication moderne. Cette formation allie créativité et compétences techniques pour former les professionnels du marketing digital.',
                'duration' => '3 ou 5 ans',
                'level' => 'Licence / Master',
                'status' => true,
            ],
            [
                'title' => 'Finance & Comptabilité',
                'slug' => 'finance-comptabilite',
                'description' => 'Une formation rigoureuse pour devenir expert en gestion financière, audit et comptabilité des entreprises. Acquérez les compétences nécessaires pour une carrière réussie dans le secteur financier.',
                'duration' => '3 ou 5 ans',
                'level' => 'Licence / Master',
                'status' => true,
            ],
            [
                'title' => 'Génie Civil',
                'slug' => 'genie-civil',
                'description' => 'Formation d\'excellence en génie civil couvrant la conception, la construction et la gestion d\'infrastructures. Préparez-vous à construire le monde de demain.',
                'duration' => '5 ans',
                'level' => 'Master',
                'status' => true,
            ],
            [
                'title' => 'Management International',
                'slug' => 'management-international',
                'description' => 'Développez vos compétences en management avec une perspective internationale. Formation axée sur la stratégie d\'entreprise et le leadership global.',
                'duration' => '3 ou 5 ans',
                'level' => 'Licence / Master',
                'status' => true,
            ],
        ];

        foreach ($formations as $formation) {
            Formation::updateOrCreate(['slug' => $formation['slug']], $formation);
        }
    }
}
