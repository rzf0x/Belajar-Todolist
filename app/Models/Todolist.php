<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todolist extends Model
{
    protected $fillable = [
        'name',
        'desc',
        'status',
        'category_id',
        'user_id',
    ];

    // Relation
    public function category()
    {
        return $this->belongsTo(TodolistCategories::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
