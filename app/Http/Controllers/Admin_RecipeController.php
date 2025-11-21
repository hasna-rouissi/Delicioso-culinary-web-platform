<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Http\Controllers\Controller; // Make sure to include this line

class Admin_RecipeController extends Controller
{


    public function index()
{
    $recipe = Recipe::latest()->paginate(5);
    return view('admin_recipe', compact('recipe'));
}

public function show()
    {
        $recipe = Recipe::all();
        return view('admin_recipe', ['recipe' => $recipe]);
    }
/*
public function create(){
    return view('admin_recipe.create');
}
public function store(Request $request){
    $request->validate([
        'title'=>'required',
        'description'=>'required',
        'ingredients'=>'required',
        'instructions'=>'required',
    ]);
    Recipe::create($request->all());
    return redirect()->route('admin_recipe.index')->with('success','Students created successfuly.');

}
public function show1(Recipe $recipe)
{
    return view('admin_recipe.show1',compact('recipe'));
}
public function edit(Recipe $recipe){
    return view('admin_recipe.edit',compact('recipe'));

}

public function update(Request $request,Recipe $recipe){
    $request->validate()([

    ]);

    $recipe->update($request->all());
    return redirect()->route('admin_recipe.index')->with('success','Recipe update successfuly');
}

public function destroy(Recipe $recipe){
    $recipe->delete();
    return redirect()->route('admin_recipe,.index')->with('success','Recipe deleted successfully');
}
*/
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

    public function deleteRecipe($id)
{
    $recipe = Recipe::find($id);

    if (!$recipe) {
        return redirect()->route('admin_recipe')->with('error', 'Recipe not found');
    }

    $recipe->delete();

    return redirect()->route('admin_recipe')->with('success', 'Recipe deleted successfully');
}
public function editRecipe($id)
{
    $recipe = Recipe::find($id);

    if (!$recipe) {
        return redirect()->route('admin_recipe')->with('error', 'Recipe not found');
    }

    return view('edit_recipe', compact('recipe'));
}
public function updateRecipe(Request $request, $id)
{
    $recipe = Recipe::find($id);

    if (!$recipe) {
        return redirect()->route('admin_recipe')->with('error', 'Recipe not found');
    }

    // Validate the form data
    $request->validate([
        'title' => 'required|string',
        'description' => 'required|string',
        'ingredients' => 'required|string',
        'instructions' => 'required|string',
    ]);

    // Update the recipe in the database
    $recipe->title = $request->input('title');
    $recipe->description = $request->input('description');
    $recipe->ingredients = $request->input('ingredients');
    $recipe->instructions = $request->input('instructions');
    $recipe->save();

    return redirect()->route('admin_recipe')->with('success', 'Recipe updated successfully');
}
public function search(Request $request)
{
    $query = $request->input('query');

    // Perform the search query on your recipes table
    $recipes = Recipe::where('title', 'like', '%' . $query . '%')->get();

    return view('admin_recipe', ['recipe' => $recipes]);
}
public function reset(Request $request)
{
    // Check if there is a search query
    if ($request->has('query')) {
        $query = $request->input('query');

        // Perform the search query on your recipes table
        $recipes = Recipe::where('title', 'like', '%' . $query . '%')->get();

        return view('admin_recipe', ['recipe' => $recipes, 'query' => $query]);
    }

    // If no search query, show all data
    $recipes = Recipe::latest()->paginate(5);
    return view('admin_recipe', ['recipe' => $recipes]);
}


}



