<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Recipe;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ViewErrorBag;
class AuthController extends Controller
{
    public function index()
    {

        return view('auth.login');
    }
    public function index1()
    {

        return view('home'); // Assuming you have a 'home.blade.php' file in the 'resources/views' directory
    }
    public function login(Request $request){
        //validate data
        $request->validate([
            'email'=> 'required',
            'password' => 'required'
        ]);
        if( Auth::attempt($request->only('email','password'))){
            return redirect('home1');
        }
    }

    public function register_view()
    {
        return view('auth.register');
    }

    public function register(Request $request){
        //validate data
        $request->validate([
            'name'=> 'required',
            'email'=> 'required|unique:users,email',
            'password' => 'required|confirmed'
        ]);
        //save in users table
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password' => Hash::make($request->password)
        ]);

        //login user here
        if( Auth::attempt($request->only('email','password'))){
            return redirect('home1');
        }
        return redirect('register')->withError('Error');
    }
    public function home1(){

        return view('home1');
    }
    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('home');
    }
    public function home11()
    {

        $totalRecipes = Recipe::count();
        $totalUsers = User::count();
        $totalEvents=Event::count();
        $chartData = [
            'Users' => User::count(),
            'Recipes' => Recipe::count(),
            'Events' => Event::count(),
        ];

        return view('home1', compact('totalRecipes', 'totalUsers','totalEvents','chartData'));
    }

/*
public function showChart()
{
    // Fetch your data from the database or any other source
    $data = [10, 20, 30, 40, 50];

    return view('home1', compact('data'));
}
*/



}
