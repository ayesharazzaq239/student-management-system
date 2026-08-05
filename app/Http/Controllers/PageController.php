<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // function About(){
    //     return view('home');
    // }
    public function showStudents(){
        $students=['Ayesha','Ali','Zainab','Ahmed'];
        return view('home',compact('students'));
    }
}
