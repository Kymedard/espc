<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    public function run()
    {
        $pages = [
            [
                'title' => 'Accueil',
                'slug' => 'home',
                'meta_title' => 'ESPC TOGO - Accueil',
                'meta_description' => 'Bienvenue sur le site officiel de l\'ESPC TOGO.',
                'content' => '<h1>Construisez votre avenir avec l\'ESPC TOGO</h1>
<p>L\'Ecole Supérieur des Ponts et chaussées (ESPC) offre une formation de qualité pour votre réussite professionnelle.</p>
<div class="stats">
    <div class="stat">15+ Années d\'expérience</div>
    <div class="stat">5000+ Diplômés</div>
    <div class="stat">50+ Partenaires</div>
    <div class="stat">95% Taux d\'insertion</div>
</div>',
                'status' => true,
            ],
            [
                'title' => 'À Propos',
                'slug' => 'about',
                'meta_title' => 'À propos - ESPC TOGO',
                'meta_description' => 'Découvrez l\'histoire et les missions de l\'ESPC.',
                'content' => '<h1>À propos de l\'ESPC</h1>
<p>L\'Ecole Supérieur des Ponts et chaussées (ESPC) est une institution d\'excellence dédiée à la formation des futurs leaders de l\'ingénierie et de la gestion.</p>
<h2>Notre Mission</h2>
<p>Fournir une éducation de qualité supérieure qui prépare nos étudiants aux défis du monde professionnel.</p>',
                'status' => true,
            ],
            [
                'title' => 'Formations',
                'slug' => 'formations',
                'meta_title' => 'Nos Formations - ESPC TOGO',
                'meta_description' => 'Nos programmes et filières d\'études.',
                'content' => '<h1>Nos Formations</h1>
<p>Découvrez nos filières en ingénierie, gestion et communication conçues pour répondre aux besoins du marché.</p>',
                'status' => true,
            ],
            [
                'title' => 'Admissions',
                'slug' => 'admissions',
                'meta_title' => 'Admissions - ESPC TOGO',
                'meta_description' => 'Comment rejoindre l\'ESPC TOGO.',
                'content' => '<h1>Admissions</h1>
<p>Processus d\'inscription et critères d\'admission pour rejoindre notre institution.</p>',
                'status' => true,
            ],
            [
                'title' => 'Galerie',
                'slug' => 'galerie',
                'meta_title' => 'Galerie - ESPC TOGO',
                'meta_description' => 'Découvrez l\'ESPC TOGO en images et vidéos.',
                'content' => '<h1>Galerie</h1>
<p>Revivez les meilleurs moments du campus et découvrez nos installations.</p>',
                'status' => true,
            ],
            [
                'title' => 'Contact',
                'slug' => 'contact',
                'meta_title' => 'Contact - ESPC TOGO',
                'meta_description' => 'Contactez-nous pour plus d\'informations.',
                'content' => '<h1>Contactez-nous</h1>
<p>Nous sommes à votre disposition pour répondre à toutes vos questions.</p>',
                'status' => true,
            ],
            [
                'title' => 'Vie Académique',
                'slug' => 'vie-academique',
                'meta_title' => 'Vie Académique - ESPC TOGO',
                'meta_description' => 'Découvrez la vie étudiante à l\'ESPC.',
                'content' => '<h1>Vie Académique</h1>
<p>Une vie étudiante riche et dynamique au sein de notre campus.</p>',
                'status' => true,
            ],
            [
                'title' => 'Partenaires',
                'slug' => 'partenaires',
                'meta_title' => 'Nos Partenaires - ESPC TOGO',
                'meta_description' => 'Découvrez nos partenaires industriels et académiques.',
                'content' => '<h1>Nos Partenaires</h1>
<p>Collaborations stratégiques avec des leaders de l\'industrie et des institutions académiques.</p>',
                'status' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
