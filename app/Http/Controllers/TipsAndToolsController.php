<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TipsAndToolsController extends Controller
{
    public function index()
    {
        return view('tips-and-tools');
    }
}
