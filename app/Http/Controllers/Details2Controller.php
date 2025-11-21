<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Recipe;
class Details2Controller extends Controller
{
    public function index()
    {
        return view('details2');
    }
    public function show()
    {
        $recipe = Recipe::all();
        return view('details2', ['recipe' => $recipe]);
    }

}
