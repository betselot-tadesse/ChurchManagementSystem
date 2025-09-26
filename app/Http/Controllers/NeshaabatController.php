<?php

namespace App\Http\Controllers;

use App\Models\nesha_abat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NeshaabatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $allnesha=nesha_abat::all();

        return view('nesha.allnesha',compact('allnesha'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('nesha.addnesha');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
       ]);

       // dd($request->all());
       $nesha = new nesha_abat();
       $nesha->name=$request->input('name');

       if($request->hasFile('image')){
           //get file name with ext
           $fileNameWithExt=$request->file('image')->getClientOriginalName();
           //get just file name
           $fileName=pathinfo($fileNameWithExt,PATHINFO_FILENAME);
           //get just file extenstion
           $extension=$request->file('image')->getClientOriginalExtension();
           //file name to store
           $fileNameToStore=$fileName.'_'.time().'.'.$extension;
           //upload image
           $path=$request->file('image')->storeAs('public/nesha',$fileNameToStore);

           $nesha->image=$fileNameToStore;
          }

       $nesha->save();

       return redirect('/nesha')->with('success', 'Nesaha Abat Added  successfully!');;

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
        $allnesha=nesha_abat::find($id);

        return view('nesha.editnesha',compact('allnesha'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name'=>'required',
       ]);

       // dd($request->all());
       $nesha = nesha_abat::find($id);
       $nesha->name=$request->input('name');
       if($request->hasFile('image')){
           Storage::disk('public')->delete('nesha/'.$nesha->image);
           //get file name with ext
           $fileNameWithExt=$request->file('image')->getClientOriginalName();
           //get just file name
           $fileName=pathinfo($fileNameWithExt,PATHINFO_FILENAME);
           //get just file extenstion
           $extension=$request->file('image')->getClientOriginalExtension();
           //file name to store
           $fileNameToStore=$fileName.'_'.time().'.'.$extension;
           //upload image
           $path=$request->file('image')->storeAs('public/nesha',$fileNameToStore);

           $nesha->image=$fileNameToStore;
          }

       $nesha->save();

       return redirect('/nesha')->with('success', 'Nesaha abat Updated!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $nesha = nesha_abat::find($id);
        Storage::disk('public')->delete('nesha/'.$nesha->image);
        Storage::disk('public')->delete('nesha/'.$nesha->video);
        $nesha->delete();

        return redirect()->route('nesha.index')->with('error', 'Nesaha abat deleted successfully.');

    }
}
