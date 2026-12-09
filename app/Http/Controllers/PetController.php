<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PetController
{
    public function index()
    {
        return view('welcome');
    }
}