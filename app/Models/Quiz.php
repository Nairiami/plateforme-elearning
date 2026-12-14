<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = ['course_id', 'title', 'duration'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Corrige les réponses d'un étudiant et retourne la note sur 20.
     * $answers = [question_id => choice_id]
     */
    public function grade(array $answers): float
    {
        $questions = $this->questions()->with('choices')->get();
        $total = $questions->sum('points');
        if ($total == 0) {
            return 0;
        }
        $earned = 0;
        foreach ($questions as $question) {
            $correct = $question->choices->firstWhere('is_correct', true);
            if ($correct && isset($answers[$question->id]) && (int) $answers[$question->id] === $correct->id) {
                $earned += $question->points;
            }
        }

        return round($earned * 20 / $total, 2);
    }
}
