<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = ['material_id', 'title', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive($q) { return $q->where('quizzes.is_active', true); }

    /** BR-06 + BR-12: kuis aktif, materinya tampil, dan punya minimal 1 pertanyaan. */
    public function scopeVisible($q)
    {
        return $q->where('quizzes.is_active', true)
            ->whereHas('material', fn ($m) => $m->visible())
            ->has('questions');
    }

    /** BR-12: terkunci bila sudah ada percobaan Student. */
    public function isLocked(): bool
    {
        return $this->attempts()->exists();
    }

    public function material() { return $this->belongsTo(Material::class); }

    public function questions() { return $this->hasMany(QuizQuestion::class)->orderBy('sort_order')->orderBy('id'); }

    public function attempts() { return $this->hasMany(QuizAttempt::class); }
}
