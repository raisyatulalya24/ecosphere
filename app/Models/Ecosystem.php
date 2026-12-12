<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ecosystem extends Model
{
    protected $fillable = ['name', 'slug', 'image_path', 'location', 'climate', 'temperature_range', 'description', 'characteristics',
        'flora', 'fauna', 'environment_conditions', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive($q) { return $q->where('is_active', true); }

    public function materials() { return $this->hasMany(Material::class); }

    public function simulations() { return $this->hasMany(Simulation::class)->orderBy('sort_order')->orderBy('id'); }
}
