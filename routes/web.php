<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
/*
Route::get('/', function () {
    return view('welcome');
});*/

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/', function () {
    return view('home');
});


use App\Http\Controllers\RecipeController;

Route::get('/recipe', [RecipeController::class, 'index'])->name('recipe.index');
Route::get('/recipes', [RecipeController::class, 'index']);



use App\Http\Controllers\DetailsController;
Route::get('/recipes', [DetailsController::class, 'index']);

Route::get('details', [DetailsController::class, 'index'])->name('detail');


use App\Http\Controllers\Details1Controller;
Route::get('details1', [Details1Controller::class, 'index'])->name('detail1');

use App\Http\Controllers\Details2Controller;
Route::get('details2', [Details2Controller::class, 'index'])->name('detail1');

use App\Http\Controllers\Details3Controller;
Route::get('details3', [Details3Controller::class, 'index'])->name('detail1');

use App\Http\Controllers\ShowController;
Route::get('/recipes', [ShowController::class, 'index']);
Route::get('/recipes/{id}', [ShowController::class, 'show'])->name('recipe.show');
Route::get('/recipes/{id}', 'ShowController@show')->name('recipe.show');

use App\Http\Controllers\AuthController;
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('register', [AuthController::class, 'register_view'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register');

Route::get('home1', [AuthController::class, 'home1'])->name('home1');

Route::get('home', [AuthController::class, 'index1'])->name('home');




/*
Route::get('/home1', [AuthController::class, 'showChart']);
*/

use App\Http\Controllers\Admin_RecipeController;

Route::get('admin_recipe', [Admin_RecipeController::class, 'show'])->name('Admin_recipe');
Route::post('admin_recipe', [Admin_RecipeController::class, 'addRecipe'])->name('add.recipe');

Route::get('/admin-recipe', [Admin_RecipeController::class, 'index'])->name('Admin_recipe');

Route::get('admin_recipe', [Admin_RecipeController::class, 'index'])->name('admin_recipe');
Route::post('add-recipe', [Admin_RecipeController::class, 'addRecipe'])->name('add.recipe');
Route::get('/delete-recipe/{id}', [Admin_RecipeController::class, 'deleteRecipe'])->name('delete.recipe');
Route::get('/edit-recipe/{id}', [Admin_RecipeController::class, 'editRecipe'])->name('edit.recipe');
Route::post('/update-recipe/{id}', [Admin_RecipeController::class, 'updateRecipe'])->name('update.recipe');

use App\Http\Controllers\Admin_UserController;
Route::get('/admin_user', [Admin_UserController::class, 'index'])->name('admin_user');
Route::post('add-user', [Admin_UserController::class, 'addUser'])->name('add.user');
Route::get('/delete-user/{id}', [Admin_UserController::class, 'deleteUser'])->name('delete.user');
Route::get('/edit-user/{id}', [Admin_UserController::class, 'editUser'])->name('edit.user');
Route::post('/update-user/{id}', [Admin_UserController::class, 'updateUser'])->name('update.user');


Route::post('/search-recipes', [Admin_RecipeController::class, 'search'])->name('search.recipe');
Route::post('/search-users', [Admin_UserController::class, 'search'])->name('search.user');

Route::get('/admin_recipe/{query?}', [Admin_RecipeController::class, 'reset'])->name('admin_recipe');
Route::get('/admin_user/{query?}', [Admin_UserController::class, 'reset'])->name('admin_user');


Route::get('/home1', [AuthController::class, 'home11'])->name('home1');



use App\Http\Controllers\TipsAndToolsController;
Route::get('/tips-and-tools', [TipsAndToolsController::class, 'index'])->name('tips-and-tools');

use App\Http\Controllers\HealthController;

Route::get('/health', [HealthController::class, 'index'])->name('health.index');

// routes\web.php
use App\Http\Controllers\EventController;
Route::get('/events', [EventController::class, 'index'])->name('events');

use App\Http\Controllers\AdminAboutController;

Route::get('/admin_about', [AdminAboutController::class, 'index'])->name('about');
