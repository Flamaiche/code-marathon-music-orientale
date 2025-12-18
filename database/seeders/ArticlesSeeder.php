<?php

namespace Database\Seeders;

use App\Models\Article;

use Faker\Factory;
use Illuminate\Database\Seeder;

class ArticlesSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $faker = Factory::create('fr_FR');

        $titre = "Au clair de la lune";

        $texte = "Ah, Au clair de la lune, cette ballade intemporelle où l’on découvre que la première urgence, au XVIIIᵉ siècle, n’était ni la faim, ni la guerre, ni même la météo… mais un manque de bougie. Le héros, manifestement équipé d’une mémoire de poisson rouge, se retrouve plongé dans l’obscurité totale et décide d’aller sonner chez son voisin Pierrot, spécialiste incontesté de la gestion d’inventaire… enfin, c’est ce qu’il espère. Pierrot, bien sûr, dort. Car personne ne dort jamais dans une chanson, sauf quand on a besoin d’une bougie.<br />

Après quoi, la quête du luminaire devient soudain une tragicomédie du quotidien : on gratte, on cherche, on soupire… et on réalise que toute l'intrigue repose sur un objet disparu qui aurait pu être remplacé par absolument n’importe quoi. Une torche ? Une lanterne ? Une luciole motivée ? Non. Il faut une bougie. Et tant pis si l’on réveille tout le voisinage au passage.<br />

Cette chanson, finalement, est une sorte de tutoriel poétique sur le thème : “Comment créer du drame avec un accessoire à deux sous.” Et ça fonctionne encore aujourd’hui, car rien n’est plus universel que de chercher quelque chose dans le noir, de ne pas le trouver, et d’accuser un ami innocent au passage.<br />

Bref : une aventure nocturne minimaliste, un suspense à hauteur d’enfant, et une morale simple — mieux vaut vérifier sa réserve de bougies avant l’heure du coucher.<br />";

        $resume = "Un homme cherche désespérément une bougie dans la nuit et finit par réveiller tout son entourage pour résoudre un minuscule problème d’éclairage.";

        Article::create([
            'titre' => $titre,
            'resume' => $resume,
            'texte' => $texte,
            'image' => '/images/au-clair-de-la-lune.jpg',
            'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
            "en_ligne" => 1,
            "nb_vues" => 50,
            "user_id" => 1,
            "rythme_id" => 1,
            "accessibilite_id" => 3,
            "conclusion_id" => 1,
          
        ]);

        for($i = 1; $i <= 50; $i++)
            Article::create([
                'titre' => $faker->text(20),
                'resume' => $faker->realTextBetween(30, 100,  2),
                'texte' => $faker->realTextBetween(160, 500,  2),
                'image' => "images/article$i.png",
                'media' => 'https://comptines.tv/musiques/au_clair_de_la_lune.mp3',
                "user_id" =>  $faker->numberBetween(1, 50),
                "rythme_id" => $faker->numberBetween(1, 5),
                "accessibilite_id" => $faker->numberBetween(1, 5),
                "conclusion_id" => $faker->numberBetween(1, 5),
                "en_ligne" => $faker->numberBetween(0,1),
                "nb_vues" => $faker->numberBetween(0, 20),
            ]);

        Article::create([
            'titre' => "Au-delà des clichés : la musique orientale",
            'resume' => "Lorsqu’on parle de musique orientale, on pense souvent aux éléments suivants : les instruments traditionnels aux sonorités particulières, la culture des pays de l’Orient tels que le Maroc et l’Algérie, ou encore la danse orientale...",
            'texte' => "Lorsqu’on parle de musique orientale, on pense souvent aux éléments suivants : les instruments traditionnels aux sonorités particulières, la culture des pays de l’Orient tels que le Maroc et l’Algérie, ou encore la danse orientale, plus connue sous le nom de danse du ventre.

De base souvent associée à la religion musulmane, la musique orientale a beaucoup évolué au fil des années : l’arrivée du rap, les influences occidentales,.. de nombreux artistes ont su s’adapter aux nouveautés pour moderniser ce genre. 

Pour le côté traditionnel, nous pouvons par exemple citer Oum Kalthoum (chanteuse égyptienne du 20e siècle) très populaire pour avoir révolutionné la façon d’exprimer l’amour dans la musique : elle a neutralisé l’être aimé, abandonnant le masculin et le féminin, et mis l’accent sur les doutes et ses propres sentiments. 

Dans les années 1960, une jeune chanteuse égyptienne d’origine italienne est repérée par l’animateur radio Lucien Morisse : Iolanda Cristina Gigliotti, plus connue sous le nom de Dalida. En 1977, sa chanson Salma Ya Salama rencontre un franc succès en atteignant la troisième place du hit parade et la quatrième place des ventes en France, conquérant le cœur de ces derniers. 
Connu depuis les années 1970 dans son pays (l’Algérie), le chanteur Khaled s’installe en France en 1986 et continue sa carrière musicale, s’adaptant à la culture française sans abandonner sa propre identité. Connu comme l’ambassadeur du Raï dans le monde occidental, Khaled sort deux titres ancrés dans la tête de tous : Aïcha (1996) et C’est la vie (2012) qui a même été repris par le chanteur américano-portoricain Marc Anthony (Vivir Mi Vida). 

Il y a encore beaucoup d’artistes ayant participé à l’évolution de ce genre musical : aujourd’hui, on y retrouve du rap (par exemple dans Maghreb Gang) et de nombreux artistes populaires dans le monde (comme DJ Snake) participent à mettre en lumière ce dernier. 
Peu importe votre origine ou votre style musical préféré, vous trouverez forcément une chanson à votre goût !",
            'image' => '/images/oum_kalthoum.jpg',
            'media' => '',
            "en_ligne" => 1,
            "nb_vues" => 31,
            "user_id" => 1,
            "rythme_id" => 4,
            "accessibilite_id" => 4,
            "conclusion_id" => 4,
        ]);

        Article::create([
            'titre' => "Entre traditions figées et modernité kitsch : l'impasse du son oriental",
            'resume' => "Souvent, la musique orientale, malgré ses nombreux aspects et ses particularités, peut rebuter les gens. 
Contrairement...",
            'texte' => "Souvent, la musique orientale, malgré ses nombreux aspects et ses particularités, peut rebuter les gens. 

Contrairement aux musiques occidentales qui privilégient une grande diversité instrumentale et des changements rythmiques plutôt fréquents, les sonorités orientales peuvent sembler très similaires d’une chanson à l’autre de par le manque de diversité des instruments (bien que très riches en eux-mêmes). La prédominance de mélodies répétitives donnent à ces musiques un aspect monotone aux yeux des non-connaisseurs, rendant l’écoute plus compliquée.

La différence de culture est également un obstacle majeur : le fossé culturel entre l’Orient et l’Occident est tel que les auditeurs ont tendance à manquer certaines références qui permettent de comprendre la musique dans son entièreté. La barrière de la langue, empêchant la compréhension des paroles, renforce ce sentiment de “blocage”.

Vous voulez des musiques entraînantes ? Méfiez-vous ! Ces musiques sont souvent mélancoliques, basées sur la douleur et la nostalgie (en prenant par exemple les chansons d’Oum Kalthoum). Sinon, à l’extrême, ces musiques font très “mariage” (des classiques considérés comme l’équivalent de notre Madison) et ce n’est pas au goût de tout le monde.
Se moderniser, c’est bien ; mais il faut savoir le faire sans manquer d’originalité : maintenant, les artistes ont tendance à se répéter, copiant les codes de la pop occidentale tout en y intégrant des clichés traditionnels. Cette méthode entraîne souvent la création de musiques considérées comme “kitsch” ou “datées”. Plutôt que de créer un mélange authentique entre modernité et tradition, ces œuvres semblent souvent “vides” et dénaturent l’héritage musical sans vraiment apporter d’éléments qualitatifs de la pop occidentale : ce système renforce donc généralement les stéréotypes ainsi que les jugements que les artistes eux-mêmes cherchent, en théorie, à dépasser. 
",
            'image' => '/images/instruments.jpg',
            'media' => '',
            "en_ligne" => 1,
            "nb_vues" => 13,
            "user_id" => 1,
            "rythme_id" => 1,
            "accessibilite_id" => 1,
            "conclusion_id" => 1,
        ]);
    }
}
