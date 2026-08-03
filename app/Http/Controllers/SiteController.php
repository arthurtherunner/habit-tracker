<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $name = 'Arthur';
        $habits = ['Ler', 'Correr', 'Estudar', 'Viajar', 'Jogar bola'];
        return view('home',['name' => $name, 'habits' => $habits]);
    }
}