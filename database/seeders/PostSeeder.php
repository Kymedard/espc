<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;

class PostSeeder extends Seeder
{
    public function run()
    {
        $category = Category::first();
        if (!$category) return;

        $posts = [
            [
                'title' => 'Cérémonie de remise des diplômes Promotion 2025',
                'slug' => 'ceremonie-remise-diplomes-2025',
                'excerpt' => 'Une journée mémorable célébrant le succès de nos étudiants...',
                'content' => '<h1>Cérémonie de remise des diplômes Promotion 2025</h1>
<p>Nous avons célébré avec fierté la réussite de nos étudiants de la promotion 2025. Cette journée mémorable a marqué le couronnement de plusieurs années d\'efforts et de dévouement.</p>
<p>Les diplômés sont maintenant prêts à relever les défis du monde professionnel avec les compétences et les valeurs acquises à l\'ESPC.</p>',
                'category_id' => $category->id,
                'status' => true,
            ],
            [
                'title' => 'Nouveaux partenariats avec des entreprises tech',
                'slug' => 'nouveaux-partenariats-tech',
                'excerpt' => 'Nous renforçons nos liens avec l\'industrie...',
                'content' => '<h1>Nouveaux partenariats stratégiques</h1>
<p>L\'ESPC est fière d\'annoncer de nouveaux partenariats avec des entreprises leaders dans le secteur technologique. Ces collaborations offriront de nouvelles opportunités de stage et d\'emploi à nos étudiants.</p>',
                'category_id' => $category->id,
                'status' => true,
            ],
            [
                'title' => 'Ouverture du nouveau laboratoire d\'innovation',
                'slug' => 'ouverture-laboratoire-innovation',
                'excerpt' => 'Un nouvel espace dédié à la créativité et à l\'expérimentation...',
                'content' => '<h1>Nouveau laboratoire d\'innovation</h1>
<p>Nous sommes ravis d\'inaugurer notre nouveau laboratoire équipé des dernières technologies pour soutenir les projets innovants de nos étudiants et chercheurs.</p>',
                'category_id' => $category->id,
                'status' => true,
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
