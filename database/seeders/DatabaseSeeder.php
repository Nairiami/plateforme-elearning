<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Category;
use App\Models\Course;
use App\Models\Discussion;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Données de démonstration de la plateforme e-learning.
 * Mot de passe de tous les comptes : password
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ---------- Utilisateurs ----------
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@elearning.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $prof1 = User::create([
            'name' => 'Karim Benali',
            'email' => 'enseignant@elearning.test',
            'password' => 'password',
            'role' => 'enseignant',
        ]);

        $prof2 = User::create([
            'name' => 'Sara Haddad',
            'email' => 'enseignant2@elearning.test',
            'password' => 'password',
            'role' => 'enseignant',
        ]);

        $etudiant1 = User::create([
            'name' => 'Yacine Amrani',
            'email' => 'etudiant@elearning.test',
            'password' => 'password',
            'role' => 'etudiant',
        ]);

        $etudiant2 = User::create([
            'name' => 'Lina Mansouri',
            'email' => 'etudiant2@elearning.test',
            'password' => 'password',
            'role' => 'etudiant',
        ]);

        // ---------- Catégories ----------
        $prog = Category::create(['name' => 'Programmation', 'description' => 'Langages et algorithmique']);
        $bdd = Category::create(['name' => 'Bases de données', 'description' => 'SQL et modélisation']);
        Category::create(['name' => 'Développement web', 'description' => 'HTML, CSS, PHP, frameworks']);

        // ---------- Cours 1 : PHP ----------
        $php = Course::create([
            'teacher_id' => $prof1->id,
            'category_id' => $prog->id,
            'title' => 'Introduction à PHP',
            'description' => 'Les bases du langage PHP : variables, conditions, boucles et fonctions.',
            'is_published' => true,
        ]);

        $php->lessons()->createMany([
            ['title' => 'Chapitre 1 : Variables et types', 'content' => 'Une variable PHP commence par le signe $...', 'position' => 1],
            ['title' => 'Chapitre 2 : Conditions et boucles', 'content' => 'Les structures if, else, for, while...', 'position' => 2],
            ['title' => 'Chapitre 3 : Fonctions', 'content' => 'Déclarer une fonction avec le mot-clé function...', 'position' => 3],
        ]);

        $php->lessons()->first()->resources()->create([
            'title' => 'Documentation officielle PHP',
            'type' => 'lien',
            'path' => 'https://www.php.net/manual/fr/',
        ]);

        $quiz = $php->quizzes()->create(['title' => 'Quiz : les bases de PHP', 'duration' => 10]);

        $q1 = $quiz->questions()->create(['statement' => 'Par quel symbole commence une variable en PHP ?', 'points' => 1]);
        $q1->choices()->createMany([
            ['text' => '$', 'is_correct' => true],
            ['text' => '#', 'is_correct' => false],
            ['text' => '@', 'is_correct' => false],
        ]);

        $q2 = $quiz->questions()->create(['statement' => 'Quelle fonction affiche du texte ?', 'points' => 1]);
        $q2->choices()->createMany([
            ['text' => 'print_text()', 'is_correct' => false],
            ['text' => 'echo', 'is_correct' => true],
            ['text' => 'console.log()', 'is_correct' => false],
        ]);

        Assignment::create([
            'course_id' => $php->id,
            'title' => 'TP 1 : Calculatrice en PHP',
            'instructions' => 'Réaliser une calculatrice simple (addition, soustraction, multiplication, division) et déposer le fichier .php ou .zip.',
            'due_date' => now()->addDays(7),
            'max_score' => 20,
        ]);

        Announcement::create([
            'course_id' => $php->id,
            'title' => 'Bienvenue dans le cours',
            'content' => 'Commencez par le chapitre 1 puis faites le quiz.',
        ]);

        // ---------- Cours 2 : SQL ----------
        $sql = Course::create([
            'teacher_id' => $prof2->id,
            'category_id' => $bdd->id,
            'title' => 'Bases de données avec MySQL',
            'description' => 'Modéliser une base de données et écrire des requêtes SQL.',
            'is_published' => true,
        ]);

        $sql->lessons()->createMany([
            ['title' => 'Chapitre 1 : Le modèle relationnel', 'content' => 'Tables, clés primaires et clés étrangères...', 'position' => 1],
            ['title' => 'Chapitre 2 : Requêtes SELECT', 'content' => 'SELECT, WHERE, ORDER BY...', 'position' => 2],
        ]);

        // ---------- Inscriptions et forum ----------
        $etudiant1->enrolledCourses()->attach([$php->id, $sql->id]);
        $etudiant2->enrolledCourses()->attach([$php->id]);

        $discussion = Discussion::create([
            'course_id' => $php->id,
            'user_id' => $etudiant1->id,
            'title' => 'Différence entre echo et print ?',
            'body' => 'Bonjour, quelle est la différence entre echo et print ?',
        ]);
        $discussion->replies()->create([
            'user_id' => $prof1->id,
            'body' => 'echo peut afficher plusieurs valeurs et ne retourne rien ; print retourne 1.',
        ]);
    }
}
