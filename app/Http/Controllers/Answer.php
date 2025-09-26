<?php

namespace App\Http\Controllers;

use App\Models\answerquestion;
use App\Models\question;
use Illuminate\Http\Request;

class Answer extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $allanswers=answerquestion::all();

        return view('answer.allanswer',compact('allanswers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
     $allquestion=question::all();

     return view('answer.addanswer',compact('allquestion'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'question'=>'required',
            'answer'=>'required',
       ]);
       $answer= new answerquestion();
       $answer->questions=$request->input('question');
       $answer->answers=$request->input('answer');

    //    dd($request->all());
       $answer->save();
       return redirect('/answer')->with('success', 'Answer Added successfully!');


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
        $answer=answerquestion::find($id);
        $allquestion=question::all();

        return view('answer.editanswer',compact('answer','allquestion'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'question'=>'required',
            'answer'=>'required',
       ]);
       $answer= answerquestion::find($id);
       $answer->questions=$request->input('question');
       $answer->answers=$request->input('answer');

    //    dd($request->all());
       $answer->save();
       return redirect('/answer')->with('success', 'Answer Updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $answer=answerquestion::find($id);
        $answer->delete();
        return redirect()->route('answer.index')->with('error', 'Answer deleted successfully.');

    }

    public function display(){

        $allanswer=answerquestion::all();
        return view('answer',compact('allanswer'));
    }
}
