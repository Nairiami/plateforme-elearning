<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    protected $fillable = ['teacher_id', 'category_id', 'title', 'description', 'image', 'is_published', 'is_hidden'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_hidden' => 'boolean',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class)->latest();
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class)->latest();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /** Étudiants inscrits au cours */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')->withTimestamps();
    }

    /** Progression (en %) d'un étudiant dans ce cours */
    public function progressFor(User $user): int
    {
        $total = $this->lessons()->count();
        if ($total === 0) {
            return 0;
        }
        $done = LessonCompletion::where('user_id', $user->id)
            ->whereIn('lesson_id', $this->lessons()->pluck('id'))
            ->count();

        return (int) round($done * 100 / $total);
    }

    // ---------- Droits d'accès ----------

    /** L'utilisateur est-il l'enseignant de ce cours ? */
    public function isTaughtBy(User $user): bool
    {
        return $this->teacher_id === $user->id;
    }

    /** L'utilisateur est-il inscrit à ce cours ? */
    public function hasStudent(User $user): bool
    {
        return $this->students()->where('users.id', $user->id)->exists();
    }

    /** Peut accéder au contenu (forum, etc.) : enseignant du cours, étudiant inscrit ou administrateur */
    public function canBeAccessedBy(User $user): bool
    {
        return $user->isAdmin() || $this->isTaughtBy($user) || $this->hasStudent($user);
    }

    /** Peut modérer le forum : enseignant du cours ou administrateur */
    public function canBeModeratedBy(User $user): bool
    {
        return $user->isAdmin() || $this->isTaughtBy($user);
    }
}
