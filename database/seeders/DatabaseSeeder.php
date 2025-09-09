<?php

namespace Database\Seeders;

use App\Models\Todolist;
use App\Models\TodolistCategories;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user01 = User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin'),
            'role' => 'admin',
        ]);

        $user02 = User::create([
            'name' => 'Member',
            'email' => 'member@member.com',
            'password' => Hash::make('member'),
            'role' => 'member',
        ]);

        // Todolist Categories
        $category01 = TodolistCategories::create([
            'name' => 'Category 1',
        ]);

        $category02 = TodolistCategories::create([
            'name' => 'Category 2',
        ]);

        // Todolist
        $todolist01 = Todolist::create([
            'name' => 'Todolist 1',
            'desc' => 'Todolist 1 Description',
            'status' => 'todo',
            'category_id' => $category01->id,
            'user_id' => $user01->id,
        ]);
    }
}
