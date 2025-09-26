<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $events=Event::all();
        return view('events.allevent',compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('events.addevent');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'start_date'=>'required',
            'start_time'=>'required',
            'end_date'=>'required',
            'end_time'=>'required'
       ]);
    //    dd($request->all());

       $event = new Event();
       $event->title=$request->input('title');
       $event->description=$request->input('description');
       $event->start_date=$request->input('start_date');
       $event->start_time=$request->input('start_time');
       $event->end_date=$request->input('end_date');
       $event->end_time=$request->input('end_time');
       $event->save();

      return redirect('events')->with('success', 'Event added successfully !!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event=Event::find($id);
        return view('events.editevent',compact('event'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'start_date'=>'required',
            'start_time'=>'required',
            'end_date'=>'required',
            'end_time'=>'required'
       ]);
    //    dd($request->all());

       $event = Event::find($id);
       $event->title=$request->input('title');
       $event->description=$request->input('description');
       $event->start_date=$request->input('start_date');
       $event->start_time=$request->input('start_time');
       $event->end_date=$request->input('end_date');
       $event->end_time=$request->input('end_time');
       $event->save();

      return redirect('events')->with('success', 'Event Updated successfully !!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $event=Event::find($id);
        $event->delete();
        return redirect('events')->with('error', 'Event Deleted successfully !!');

    }
}
