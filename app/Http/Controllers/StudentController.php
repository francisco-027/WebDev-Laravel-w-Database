<?php

namespace App\Http\Controllers;

use App\Models\StudentModel;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
        $students = StudentModel::all();
        return view('students', ['students'=>$students]);
    }

    public function byID($id) {
        $students = StudentModel::find($id);
        return view('stdbyID', ['students'=>$students]);
    }
}

    
