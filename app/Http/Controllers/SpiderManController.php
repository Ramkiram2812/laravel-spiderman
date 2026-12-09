<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SpiderManController extends Controller
{
    public function index()
    {
        return view('spiderman');
    }
}
