<?php

namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class SectorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $sectors=Sector::all();
        return view("sectors.index" ,["sectors"=>$sectors]) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("sectors.create");

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = $request->validate([
        'name'=>'required|min: 3|max:20',
        ]);
        Sector::create($request->all());
        return redirect("/sectors")->with('success','sector created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sector $sector)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sector $sector)
    {
        //
        return view('sectors.edit', ['sector'=>$sector]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sector $sector)
    {
        //
        $sector->name=$request->name;
        $sector->update();
        return redirect("/sectors");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sector $sector)
    {
        //
        DB::beginTransaction();

        try {
            $sector->students()->delete();
            $sector->delete();
            DB::commit();
            return redirect()->route('sectors.index')->with('success', 'sector and students deleted!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('sectors.index')->with('error', 'Something went wrong!');
        }
    }
    }

