<?php

namespace App\Http\Controllers;

use App\Models\alama;
use App\Models\banner;
use App\Models\blog;
use App\Models\Event;
use App\Models\isetoch;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $allstudent=Student::all()->count();
        $allevent=Event::all()->count();
        $alluser=User::all()->count();
        $allblog=blog::all()->count();
        return view('dashboard',compact('allstudent','allevent','alluser','allblog'));
    }


}
