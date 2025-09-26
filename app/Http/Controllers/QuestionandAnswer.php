<?php

namespace App\Http\Controllers;

use App\Models\question;
use Illuminate\Http\Request;

class QuestionandAnswer extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $allquestions=question::all();
     return view('question.allquestions',compact('allquestions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('question.addquestions');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'question'=>'required',
       ]);
       $answer= new question();
       $answer->question=$request->input('question');

    //    dd($request->all());
       $answer->save();
       return redirect('/questions')->with('success', 'Question Added  successfully!');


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
        $question=question::find($id);
        return view('question.editquestions',compact('question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'question'=>'required',
       ]);
       $answer= question::find($id);
       $answer->question=$request->input('question');

    //    dd($request->all());
       $answer->save();
       return redirect('/questions')->with('success', 'Question Update successfully!');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $question=question::find($id);
        $question->delete();
        return redirect('/questions')->with('error', 'Question Deleted!');

    }
}
