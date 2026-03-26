<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


   
class Student extends Model
{ 
    use HasFactory;
    //
    protected $fillable = [
        'firstname',
        'lastname',
        'age',
        'school_id',
        'sector_id',
        'created_at',
        'path'
    ];
    public function school(){
        return $this->belongsTo(School::class);
    }
    public function sector(){
        return $this->belongsTo(Sector::class);
    }
}
