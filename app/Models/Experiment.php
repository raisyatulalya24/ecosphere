<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experiment extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'simulation_id', 'title', 'notes', 'parameters', 'result_summary'];

    protected function casts(): array
    {
        return ['parameters' => 'array', 'result_summary' => 'array'];
    }

    public function simulation() { return $this->belongsTo(Simulation::class); }

    public function user() { return $this->belongsTo(User::class); }

    /** Ringkasan hasil singkat untuk daftar (FR-024). */
    public function getSummaryTextAttribute(): string
    {
        $r = $this->result_summary ?? [];

        return match ($r['model'] ?? '') {
            'food-chain' => (string) ($r['label'] ?? '-'),
            'ecosystem-balance' => 'Skor '.($r['score'] ?? '-').' ('.ucfirst((string) ($r['category'] ?? '-')).')',
            default => (string) ($r['label'] ?? '-'),
        };
    }
}
