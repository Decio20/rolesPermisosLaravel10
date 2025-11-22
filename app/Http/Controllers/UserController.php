<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        return view('user', ['user' => Auth::user()]);
    }

    public function entrarPrueba02(){

        return view('items/prueba02');
    }
}
