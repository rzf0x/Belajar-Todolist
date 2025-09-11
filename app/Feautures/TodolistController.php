<?php

namespace App\Feautures;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TodolistController extends Controller
{
    public function index()
    {
        return view('app.features.todolist.todolist');
    }
}
