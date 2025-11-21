<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Http\Controllers\Controller; // Make sure to include this line

class RecipeController extends Controller
{


    public function index()
{
        return view('recipe');

}
public function addRecipe(Request $request)
    {
        // Validate the form data
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
        ]);

        // Create a new recipe in the database
        $recipe = new Recipe();
        $recipe->title = $request->input('title');
        $recipe->description = $request->input('description');
        $recipe->ingredients = $request->input('ingredients');
        $recipe->instructions = $request->input('instructions');
        $recipe->save();

        // Redirect back to the admin panel or wherever you want
        return redirect()->route('admin_recipe')->with('success', 'Recipe added successfully');
    }

}
