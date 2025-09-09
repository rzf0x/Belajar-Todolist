<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TodolistCategories extends Model
{
    use HasFactory;
    protected $table = 'todolists_categories';

    protected $fillable = [
        'name',
    ];

    // Relation
    public function todolists()
    {
        return $this->hasMany(Todolist::class);
    }
}
