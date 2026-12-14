<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\GradeController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Controllers\Teacher\AnnouncementController;
use App\Http\Controllers\Teacher\AssignmentController as TeacherAssignmentController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\LessonController;
use App\Http\Controllers\Teacher\QuizController as TeacherQuizController;
use App\Http\Controllers\Teacher\ResourceController;
use Illuminate\Support\Facades\Route;

// ---------- Pages publiques (Visiteur) ----------
Route::get('/', fn () => redirect()->route('catalog.index'));
Route::get('/catalogue', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalogue/{course}', [CatalogController::class, 'show'])->name('catalog.show');

// ---------- Tout utilisateur connecté (et actif) ----------
Route::middleware(['auth', 'role:admin,enseignant,etudiant'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

    // Forum d'un cours
    Route::get('/cours/{course}/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::get('/cours/{course}/forum/nouveau', [ForumController::class, 'create'])->name('forum.create');
    Route::post('/cours/{course}/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::get('/forum/{discussion}', [ForumController::class, 'show'])->name('forum.show');
    Route::post('/forum/{discussion}/reponses', [ForumController::class, 'reply'])->name('forum.reply');
    Route::patch('/forum/{discussion}/moderer', [ForumController::class, 'toggleDiscussion'])->name('forum.toggle');
    Route::patch('/reponses/{reply}/moderer', [ForumController::class, 'toggleReply'])->name('forum.reply.toggle');

    // ---------- Espace administrateur ----------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', AdminUserController::class)->except('show');

        Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('courses', [AdminCourseController::class, 'index'])->name('courses.index');
        Route::patch('courses/{course}/moderer', [AdminCourseController::class, 'toggle'])->name('courses.toggle');
    });

    // ---------- Espace enseignant ----------
    Route::middleware('role:enseignant')->prefix('enseignant')->name('teacher.')->group(function () {
        Route::resource('courses', TeacherCourseController::class);

        // Chapitres et ressources
        Route::get('courses/{course}/lessons/create', [LessonController::class, 'create'])->name('lessons.create');
        Route::post('courses/{course}/lessons', [LessonController::class, 'store'])->name('lessons.store');
        Route::get('lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('lessons.edit');
        Route::put('lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
        Route::delete('lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');
        Route::post('lessons/{lesson}/resources', [ResourceController::class, 'store'])->name('resources.store');
        Route::delete('resources/{resource}', [ResourceController::class, 'destroy'])->name('resources.destroy');

        // Quiz
        Route::get('courses/{course}/quizzes/create', [TeacherQuizController::class, 'create'])->name('quizzes.create');
        Route::post('courses/{course}/quizzes', [TeacherQuizController::class, 'store'])->name('quizzes.store');
        Route::get('quizzes/{quiz}', [TeacherQuizController::class, 'show'])->name('quizzes.show');
        Route::delete('quizzes/{quiz}', [TeacherQuizController::class, 'destroy'])->name('quizzes.destroy');
        Route::post('quizzes/{quiz}/questions', [TeacherQuizController::class, 'storeQuestion'])->name('questions.store');
        Route::delete('questions/{question}', [TeacherQuizController::class, 'destroyQuestion'])->name('questions.destroy');

        // Devoirs
        Route::get('courses/{course}/assignments/create', [TeacherAssignmentController::class, 'create'])->name('assignments.create');
        Route::post('courses/{course}/assignments', [TeacherAssignmentController::class, 'store'])->name('assignments.store');
        Route::get('assignments/{assignment}', [TeacherAssignmentController::class, 'show'])->name('assignments.show');
        Route::delete('assignments/{assignment}', [TeacherAssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::put('submissions/{submission}', [TeacherAssignmentController::class, 'grade'])->name('submissions.grade');

        // Annonces
        Route::post('courses/{course}/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });

    // ---------- Espace étudiant ----------
    Route::middleware('role:etudiant')->name('student.')->group(function () {
        Route::post('/catalogue/{course}/inscription', [StudentCourseController::class, 'enroll'])->name('enroll');
        Route::get('/mes-cours', [StudentCourseController::class, 'index'])->name('courses.index');
        Route::get('/mes-cours/{course}', [StudentCourseController::class, 'show'])->name('courses.show');
        Route::get('/mes-cours/{course}/chapitres/{lesson}', [StudentCourseController::class, 'lesson'])->name('lessons.show');
        Route::post('/mes-cours/{course}/chapitres/{lesson}/terminer', [StudentCourseController::class, 'complete'])->name('lessons.complete');

        Route::get('/mes-cours/{course}/quiz/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
        Route::post('/mes-cours/{course}/quiz/{quiz}', [StudentQuizController::class, 'submit'])->name('quizzes.submit');

        Route::get('/mes-cours/{course}/devoirs/{assignment}', [StudentAssignmentController::class, 'show'])->name('assignments.show');
        Route::post('/mes-cours/{course}/devoirs/{assignment}', [StudentAssignmentController::class, 'submit'])->name('assignments.submit');

        Route::get('/mes-notes', [GradeController::class, 'index'])->name('grades.index');
    });
});

require __DIR__.'/auth.php';
