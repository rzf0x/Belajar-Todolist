<?php

namespace App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardPage extends Controller
{
    public function index()
    {
        return view('app.dashboard');
    }
}
