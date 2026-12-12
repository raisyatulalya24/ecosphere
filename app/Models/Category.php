<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $timestamps = false;
    public const ECOSYSTEM_SLUG = 'ecosystems-biodiversity';

    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    public function materials() { return $this->hasMany(Material::class); }
}
