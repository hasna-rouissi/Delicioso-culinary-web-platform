<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Recipe;
class Details1Controller extends Controller
{
    public function index()
    {
        return view('details1');
    }
    public function show()
    {
        $recipe = Recipe::all();
        return view('details1', ['recipe' => $recipe]);
    }

}
