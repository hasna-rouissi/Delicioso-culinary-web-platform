<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Recipe;
class Details3Controller extends Controller
{
    public function index()
    {
        return view('details3');
    }
    public function show()
    {
        $recipe = Recipe::all();
        return view('details3', ['recipe' => $recipe]);
    }

}
