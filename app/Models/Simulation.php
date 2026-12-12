<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Simulation extends Model
{
    protected $fillable = ['name', 'slug', 'ecosystem_id', 'kind', 'config', 'sort_order', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'config' => 'array'];
    }

    public function scopeActive($q) { return $q->where('simulations.is_active', true); }

    /** Aktif dan (tanpa ekosistem atau ekosistemnya aktif) — BR-06. */
    public function scopeVisible($q)
    {
        return $q->where('simulations.is_active', true)->where(function ($w) {
            $w->whereNull('simulations.ecosystem_id')
                ->orWhereHas('ecosystem', fn ($e) => $e->where('is_active', true));
        });
    }

    public function ecosystem() { return $this->belongsTo(Ecosystem::class); }

    public function parameters() { return $this->hasMany(SimulationParameter::class)->orderBy('id'); }

    public function materials() { return $this->hasMany(Material::class); }

    public function kindLabel(): string
    {
        return match ($this->kind) {
            'logistic' => 'Pertumbuhan populasi', 'predprey' => 'Pemangsa & mangsa',
            'stock' => 'Stok & aliran', 'recovery' => 'Tekanan & pemulihan',
            'cycle' => 'Siklus musiman', 'balance' => 'Skor keseimbangan',
            default => 'Model khusus',
        };
    }
}
