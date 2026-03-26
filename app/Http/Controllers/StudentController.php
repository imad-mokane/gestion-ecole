<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Sector;
use App\Models\School;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * $age=request()->query("age");
     * Display a listing of the resource.
     */
    public function index()
    {
        $firstname = request()->query("firstname");
        $lastname = request()->query("lastname");
        $min_age = request()->query("min_age");
        $max_age = request()->query("max_age");
        $sector_id = request()->query("sector_id");
        $school_id = request()->query("school_id");

        $students = Student::query();

        if ($firstname) {
            $students->where("firstname", "like", "%{$firstname}%");
        }

        if ($lastname) {
            $students->where("lastname", "like", "%{$lastname}%");
        }

        if ($min_age) {
            $students->where("age", ">=", $min_age);
        }

        if ($max_age) {
            $students->where("age", "<=", $max_age);
        }

        if ($sector_id) {
            $students->where("sector_id", $sector_id);
        }

        if ($school_id) {
            $students->where("school_id", $school_id);
        }

        $students = $students->with(['sector', 'school'])->paginate(10)->withQueryString();

        $allSectors = Sector::all();
        $allSchools = School::all();

        return view("students.index", ["students" => $students, "allSectors" => $allSectors, "allSchools" => $allSchools]);

        //return $response()->json();
    }

   
        /**
        * Show the form for creating a new resource.
        */ 
    public function create()
    {
        //
        $allSectors=Sector::all();
        $allSchools=School::all();
        return view("students.create",["allSectors"=>$allSectors,"allSchools"=>$allSchools] );
    }

    /** 
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = $request->validate([
        'firstname'=>'required|min: 3|max:20',
        'lastname'=>'required|min: 3|max:20',
        'age'=>'required|integer|between:20,30',
        'school_id' => 'required|exists:schools,id',
        'sector_id' => 'required|exists:sectors,id',
        'path' => 'required'
        ]);
        $path = $request->file('path')->store('uploads','public');
        $validator['path'] = $path;
        Student::create($validator);
        return redirect("/students")->with('success','student created');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
        return view("students.show" ,["student"=>$student]) ;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
        $allSectors=Sector::all();
        $allSchools=School::all();
        return view("students.edit",["student"=>$student,"allSectors"=>$allSectors,"allSchools"=>$allSchools] );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        //
        $student->firstname=$request->firstname;
        $student->lastname=$request->lastname;
        $student->age=$request->age;
        $student->school_id=$request->school_id;
        $student->sector_id=$request->sector_id;
        $student->update();
        return redirect("/students");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
        $student->delete();
        return redirect('students');
    }
}