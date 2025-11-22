<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IntermedioController extends Controller
{
    public function index() {
        
        return view('intermedio');
    }

     public function entrarPrueba01(){

        return view('items/prueba01');
    }
}
