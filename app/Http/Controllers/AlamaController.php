<?php

namespace App\Http\Controllers;

use App\Models\alama;
use Illuminate\Http\Request;

class AlamaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $alama = alama::all();

        return view('alama.allalama',compact('alama'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('alama.addalama');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'description'=>'required',
       ]);
       $alama= new alama();
       $alama->description=$request->input('description');
    //    dd($request->all());
       $alama->save();
       return redirect('/alama')->with('success', 'alama added successfully!!!');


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
        //
        $alama=alama::find($id);
        return view('alama.editalama',compact('alama'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
           $request->validate([
            'description'=>'required',
       ]);
       $alama= alama::find($id);
       $alama->description=$request->input('description');
    //    dd($request->all());
       $alama->save();
       return redirect('/alama')->with('success', 'alama updated successfully');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $alama=alama::find($id);
        $alama->delete();
        return redirect('/alama')->with('error', 'Alama Deleted');
    }
}
