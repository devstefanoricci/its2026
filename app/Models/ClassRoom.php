<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassRoom extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nome', 'slug', 'data_inizio', 'data_fine'];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
