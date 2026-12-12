<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['category_id', 'ecosystem_id', 'simulation_id', 'title', 'slug',
        'content', 'image_path', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive($q) { return $q->where('materials.is_active', true); }

    /** BR-06: tampil bila aktif dan (tanpa ekosistem atau ekosistemnya aktif). */
    public function scopeVisible($q)
    {
        return $q->where('materials.is_active', true)->where(function ($w) {
            $w->whereNull('materials.ecosystem_id')
                ->orWhereHas('ecosystem', fn ($e) => $e->where('is_active', true));
        });
    }

    public function category() { return $this->belongsTo(Category::class); }

    public function ecosystem() { return $this->belongsTo(Ecosystem::class); }

    public function simulation() { return $this->belongsTo(Simulation::class); }

    public function quiz() { return $this->hasOne(Quiz::class); }
}
