<?php

namespace App\Http\Controllers;

use App\Models\nesha_abat;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $allstudent=Student::all();

        return view('student.allstudent',compact('allstudent'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $nesaha=nesha_abat::all();
        return view('student.addstudent',compact('nesaha'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    //     $request->validate([
    //         'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image file
    //         'first_name' => 'required|string|max:255',
    //         'last_name' => 'required|string|max:255',
    //         'middle_name' => 'nullable|string|max:255',
    //         'kirstina' => 'required|string|max:255',
    //         'birth_place' => 'required|string|max:255',
    //         'city' => 'required|string|max:255',
    //         'wereda' => 'required|string|max:255',
    //         'mother_language' => 'required|string|max:255',
    //         'other_language' => 'nullable|string|max:255',
    //         'univeristy' => 'required|string|max:255',
    //         'department' => 'required|string|max:255',
    //         'program' => 'required|string|max:255',
    //         'yetemirt_derega' => 'required|string|max:255',
    //         'tesatfo_alchu' => 'required|string|max:255',
    //         'betignaw_wist_tesatefachu' => 'required|string|max:255',
    //         'yetemark_course' => 'required|string|max:255',
    //         'ye_temarkibet_betekristan_sim' => 'required|string|max:255',
    //         'phone' => 'required|string|max:20',
    //         'facebook' => 'nullable|string|max:255',
    //         'email' => 'required|email|max:255',
    //         'ye_chiger_gize_tetari' => 'nullable|string|max:255',
    //         'ye_chiger_gize_phone' => 'nullable|string|max:20',
    //         'ye_nesaha_abat_ale' => 'nullable|string|max:255',
    //         'ye_nesaha_abat_sim' => 'nullable|string|max:255',
    //         'ye_sefer_new_ahu_yemitnorew' => 'nullable|string|max:255',
    //         'kihenet_alot' => 'nullable|string|max:255',
    //         'sintegna_amat' => 'nullable|string|max:255',
    //    ]);


    //    dd($request->all());

       $student = new Student();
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
        $path=$request->file('image')->storeAs('public/students',$fileNameToStore);

        $student->image=$fileNameToStore;
       }
       $student->first_name = $request->input('first_name');
       $student->last_name = $request->input('last_name');
       $student->middle_name = $request->input('middle_name');
       $student->temerki=$request->input('temeraki');
       $student->gibi=$request->input('gibi');
       $student->gender=$request->input('tsota');
       $student->bach=$request->input('bach');
       $student->kirstina = $request->input('kirstina');
       $student->birth_place = $request->input('birth_place');
       $student->city = $request->input('city');
       $student->wereda = $request->input('wereda');
       $student->mother_language = $request->input('mother_language');
       $student->other_language = $request->input('other_language');
       $student->univeristy = $request->input('univeristy');
       $student->department = $request->input('department');
       $student->program = $request->input('program');
       $student->yetemirt_derega = $request->input('yetemirt_derega');
       $student->tesatfo_alchu = $request->input('tesatfo_alchu');
       $student->betignaw_wist_tesatefachu = $request->input('betignaw_wist_tesatefachu');
       $student->yetemark_course = $request->input('yetemark_course');
       $student->ye_temarkibet_betekristan_sim = $request->input('ye_temarkibet_betekristan_sim');
       $student->phone = $request->input('phone');
       $student->facebook = $request->input('facebook');
       $student->email = $request->input('email');
       $student->ye_chiger_gize_tetari = $request->input('ye_chiger_gize_tetari');
       $student->ye_chiger_gize_phone = $request->input('ye_chiger_gize_phone');
       $student->ye_nesaha_abat_ale = $request->input('ye_nesaha_abat_ale');
       $student->ye_nesaha_abat_sim = $request->input('ye_nesaha_abat_sim');
       $student->ye_sefer_new_ahu_yemitnorew = $request->input('ye_sefer_new_ahu_yemitnorew');
       $student->kihenet_alot = $request->input('kihenet_alot');
       $student->sintegna_amat = $request->input('sintegna_amat');
       $student->save();
       return redirect('/students')->with('success', 'Student Saved successfully!!');


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $student=Student::find($id);
        return view('student.detail',compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $nesaha=nesha_abat::all();
        $student=Student::find($id);
        return view('student.editstudent',compact('student','nesaha'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
            //
    //     $request->validate([
    //         'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image file
    //         'first_name' => 'required|string|max:255',
    //         'last_name' => 'required|string|max:255',
    //         'middle_name' => 'nullable|string|max:255',
    //         'kirstina' => 'required|string|max:255',
    //         'birth_place' => 'required|string|max:255',
    //         'city' => 'required|string|max:255',
    //         'wereda' => 'required|string|max:255',
    //         'mother_language' => 'required|string|max:255',
    //         'other_language' => 'nullable|string|max:255',
    //         'univeristy' => 'required|string|max:255',
    //         'department' => 'required|string|max:255',
    //         'program' => 'required|string|max:255',
    //         'yetemirt_derega' => 'required|string|max:255',
    //         'tesatfo_alchu' => 'required|string|max:255',
    //         'betignaw_wist_tesatefachu' => 'required|string|max:255',
    //         'yetemark_course' => 'required|string|max:255',
    //         'ye_temarkibet_betekristan_sim' => 'required|string|max:255',
    //         'phone' => 'required|string|max:20',
    //         'facebook' => 'nullable|string|max:255',
    //         'email' => 'required|email|max:255',
    //         'ye_chiger_gize_tetari' => 'nullable|string|max:255',
    //         'ye_chiger_gize_phone' => 'nullable|string|max:20',
    //         'ye_nesaha_abat_ale' => 'nullable|string|max:255',
    //         'ye_nesaha_abat_sim' => 'nullable|string|max:255',
    //         'ye_sefer_new_ahu_yemitnorew' => 'nullable|string|max:255',
    //         'kihenet_alot' => 'nullable|string|max:255',
    //         'sintegna_amat' => 'nullable|string|max:255',
    //    ]);


    //    dd($request->all());

       $student = Student::find($id);
       if($request->hasFile('image')){
        Storage::disk('public')->delete('students/'.$student->image);
        //get file name with ext
        $fileNameWithExt=$request->file('image')->getClientOriginalName();
        //get just file name
        $fileName=pathinfo($fileNameWithExt,PATHINFO_FILENAME);
        //get just file extenstion
        $extension=$request->file('image')->getClientOriginalExtension();
        //file name to store
        $fileNameToStore=$fileName.'_'.time().'.'.$extension;
        //upload image
        $path=$request->file('image')->storeAs('public/students',$fileNameToStore);

        $student->image=$fileNameToStore;
       }
       $student->bach=$request->input('bach');
       $student->first_name = $request->input('first_name');
       $student->last_name = $request->input('last_name');
       $student->middle_name = $request->input('middle_name');
       $student->gender=$request->input('tsota');
       $student->kirstina = $request->input('kirstina');
       $student->birth_place = $request->input('birth_place');
       $student->city = $request->input('city');
       $student->wereda = $request->input('wereda');
       $student->mother_language = $request->input('mother_language');
       $student->other_language = $request->input('other_language');
       $student->univeristy = $request->input('univeristy');
       $student->department = $request->input('department');
       $student->program = $request->input('program');
       $student->yetemirt_derega = $request->input('yetemirt_derega');
       $student->tesatfo_alchu = $request->input('tesatfo_alchu');
       $student->betignaw_wist_tesatefachu = $request->input('betignaw_wist_tesatefachu');
       $student->yetemark_course = $request->input('yetemark_course');
       $student->ye_temarkibet_betekristan_sim = $request->input('ye_temarkibet_betekristan_sim');
       $student->phone = $request->input('phone');
       $student->facebook = $request->input('facebook');
       $student->email = $request->input('email');
       $student->ye_chiger_gize_tetari = $request->input('ye_chiger_gize_tetari');
       $student->ye_chiger_gize_phone = $request->input('ye_chiger_gize_phone');
       $student->ye_nesaha_abat_ale = $request->input('ye_nesaha_abat_ale');
       $student->ye_nesaha_abat_sim = $request->input('ye_nesaha_abat_sim');
       $student->ye_sefer_new_ahu_yemitnorew = $request->input('ye_sefer_new_ahu_yemitnorew');
       $student->kihenet_alot = $request->input('kihenet_alot');
       $student->sintegna_amat = $request->input('sintegna_amat');
       $student->save();
       return redirect('/students')->with('success', 'Student Updated successfully!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);
        Storage::disk('public')->delete('students/'.$student->image);
        $student->delete();
        return redirect()->route('students.index')->with('error', 'Students deleted successfully.');
    }
    public function oromic(){
        $allstudent=Student::all()->where('bach','Oromic');

        return view('student.all_oromic_bach_student',compact('allstudent'));
    }
    public function amaharic(){
        $allstudent=Student::all()->where('bach','Amahric');

        return view('student.all_amaharic_bach_student',compact('allstudent'));
    }
}
