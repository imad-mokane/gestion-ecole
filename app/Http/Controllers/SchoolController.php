<?php

namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $schools=School::all();
        return view("schools.index" ,["schools"=>$schools]) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("schools.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = $request->validate([
        'name'=>'required|min: 3|max:20',
        'max'=>'required|integer|between:770,10000',
        ]);
        School::create($request->all());
        return redirect("/schools")->with('success','school created');
    }

    /**
     * Display the specified resource.
     */
    public function show(School $school)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(School $school)
    {
        //
    return view('schools.edit', ['school'=>$school]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, School $school)
    {
        //
        $school->name=$request->name;
        $school->max=$request->max;
        $school->update();
        return redirect("/schools");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(School $school)
    {
        DB::beginTransaction();

        try {
            $school->students()->delete();
            $school->delete();
            DB::commit();
            return redirect()->route('schools.index')->with('success', 'School and students deleted!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('schools.index')->with('error', 'Something went wrong!');
        }
    }
}
