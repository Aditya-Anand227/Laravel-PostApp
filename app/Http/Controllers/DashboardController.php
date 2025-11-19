<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

       
        $posts = $user->posts;

        return view('dashboard', compact('user', 'posts'));
    }
}
