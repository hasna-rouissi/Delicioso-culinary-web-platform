<?php

namespace App\Http\Controllers;
use App\Models\Recipe;
use Illuminate\Http\Request;

class DetailsController extends Controller
{
    public function index()
    {
        return view('details');
    }

}
