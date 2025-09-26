<?php

namespace App\Http\Controllers;

use App\Models\isetoch;
use Illuminate\Http\Request;

class Esetoch extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $isetoch=isetoch::all();
        return view('isetoch.allisetoch',compact('isetoch'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('isetoch.addisetoch');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
 //
        $request->validate([
            'title'=>'required',
            'description'=>'required',
        ]);
        $isetoch= new isetoch();
        $isetoch->title=$request->input('title');
        $isetoch->description=$request->input('description');
        //    dd($request->all());
        $isetoch->save();
        return redirect('/isetoch')->with('success', 'Esetoch Added successfully!');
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
        $isetoch=isetoch::find($id);
        return view('isetoch.editisetoch',compact('isetoch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'title'=>'required',
            'description'=>'required',
        ]);
        $isetoch= isetoch::find($id);
        $isetoch->title=$request->input('title');
        $isetoch->description=$request->input('description');
        //    dd($request->all());
        $isetoch->save();
        return redirect('/isetoch')->with('success', 'Esetoch Added  successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $isetoch=isetoch::find($id);
        $isetoch->delete();
        return redirect('/isetoch')->with('success', 'Esetoch Deleted successfully!');

    }
}
