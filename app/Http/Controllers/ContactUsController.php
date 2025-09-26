<?php

namespace App\Http\Controllers;

use App\Models\ContactUs;
use App\Models\question;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    //
    public function about_us(){
        return view('aboutus');
    }
    public function questions(){

        return view('home');
    }

    public function store_question(Request $request){

        // dd($request->all());
        $question=new question();
        $question->question=$request->input('question');
        $question->save();
        return redirect('/question')->with('success', 'Your questions send successfully!');

    }
    public function index(){
        $allcontact=ContactUs::all();
        return view('contact.allcontact',compact('allcontact'));
    }
    public function store(Request $request){

        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'header_text'=>'required',
            'message'=>'required'
       ]);
    //    dd($request->all());

       $contact = new ContactUs();
       $contact->name=$request->input('name');
       $contact->email=$request->input('email');
       $contact->title=$request->input('header_text');
       $contact->message=$request->input('message');
       $contact->save();

      return redirect('/')->with('success', 'successfully sent your message');
    }

    public function destory($id){
        $contact=ContactUs::find($id);
        $contact->delete();
        return redirect('/contact_us')->with('error', 'Contact_Us Deleted!');

    }
}
