<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WelcomeController extends Controller
{
    public function index()
    {
//        $users = [
//            ['id' => 1, 'email' => 'info@sobuj.net'],
//            ['id' => 2, 'email' => 'info2@sobuj.net'],
//            ['id' => 3, 'email' => 'info3@sobuj.net'],
//            ['id' => 4, 'email' => 'info4@sobuj.net']
//        ];

        $users = User::select('id','name','email')->get();
        return Inertia::render('WelcomePage',[
            'name' => 'Sobuj',
            'message' => 'Welcome to the Inertia.js application! from controller',
            'users' => $users
        ]);
    }
}
