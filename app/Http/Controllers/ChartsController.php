<?php

namespace App\Http\Controllers;
/*
use App\Models\Recipe;
use ConsoleTVs\Charts\Facades\Charts;
use ConsoleTVs\Charts\ChartsServiceProvider;
class ChartsController extends Controller
{
    public function recipesPerDay()
    {
        $recipes = Recipe::all(); // Fetch recipes from the database

        $chart = Charts::database($recipes, 'bar', 'highcharts')
            ->title('Recipes Added Per Day')
            ->elementLabel('Recipes Added')
            ->dimensions(1000, 500)
            ->groupByDay();

        return view('charts.recipes_per_day', compact('chart'));
    }

public function showChart()
{
    $chart = Charts::create('bar', 'highcharts')
        ->setTitle('My First Chart')
        ->setLabels(['One', 'Two', 'Three'])
        ->setValues([1, 2, 3]);

    return view('chart', compact('chart'));
}
}
*/
