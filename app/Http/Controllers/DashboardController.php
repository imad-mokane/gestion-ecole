<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard(){
        // Dakchi li ktabti (khallitou kima howa)
        // F DashboardController.php
        $totalStudents = DB::table('students')->count();
        $studentsThisMonth = DB::table('students')->whereMonth('created_at', Carbon::now()->month)->count();
        $studentsToday = DB::table('students')->whereDate('created_at', Carbon::today())->count();
        $numberOfStudent=DB::table('students')->count();
        $numberOfSectors=DB::table('sectors')->count();
        $numberOfSchools=DB::table('schools')->count();
        $recentStudents =DB::table('students')->where("created_at", ">", Carbon::now()->subDays(7))->count();

        $labels=[];
        $numberOfStudentAsArray=[];
        for( $i=0 ; $i<=15 ; $i++ ){
            array_push($labels,'"'.Carbon::now()->subDays($i)->format('j/n').'"');
            array_push($numberOfStudentAsArray, DB::table('students')->
            where("created_at", "<", Carbon::now()->subDays($i)->endOfDay())->
            where("created_at", ">", Carbon::now()->subDays($i)->startOfDay())->
            count());
        };

        // --- L-izafa bach njibu ch7al mn student f kol sector ---
        $sectors = DB::table('sectors')->get();
        $sectorNames = [];
        $studentCountsBySector = [];

        foreach ($sectors as $sector) {
            array_push($sectorNames, $sector->name); // ghadi y-ji smit l-sector
            
            // Kan-7sbu ch7al mn student 3ndu had l-sector_id
            $count = DB::table('students')->where('sector_id', $sector->id)->count();
            array_push($studentCountsBySector, $count);
        }

        return view("dashboard", [
            "numberOfStudent" => $numberOfStudent,
            "numberOfSectors" => $numberOfSectors,
            "numberOfSchools" => $numberOfSchools,
            "recentStudents" => $recentStudents,
            "labels" => $labels,
            "numberOfStudentAsArray" => $numberOfStudentAsArray,
            // Variables l-jdad dyal l-Doughnut Chart
            "sectorNames" => $sectorNames,
            "studentCountsBySector" => $studentCountsBySector
        ]);
    }
    public function getChartData($days) {
    $labels = [];
    $data = [];
    
    for ($i = $days - 1; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i);
        array_push($labels, $date->format('j/n'));
        
        array_push($data, DB::table('students')
            ->whereDate('created_at', $date)
            ->count());
    }

    return response()->json(['labels' => $labels, 'data' => $data]);
}
}