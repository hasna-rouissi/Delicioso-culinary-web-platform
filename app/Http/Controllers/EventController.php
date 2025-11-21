<?php

namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // app\Http\Controllers\EventController.php

public function index()
{

    $events = Event::all(); // Assuming Event is your model for the events table
    return view('events', ['events' => $events]);

}

public function create()
{
    return view('events');
}

public function store(Request $request)
{
    // Validate and store the event
}

}
