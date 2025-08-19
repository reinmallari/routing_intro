<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('pages/add');
    }

    public function add() {
        return view('pages/add');
    }

    public function subtract() {
        return view('pages/subtract');
    }

    public function multiply() {
        return view('pages/multiply');
    }
    
    public function division() {
        return view('pages/division');
    }


    // public function sample_form_submit(Request $request){

    //     $fname = $request->input('first_name');
    //     $lname = $request->input('last_name');

    //     return response()->json([
    //         'message' => "Hello $fname $lname, your form was submitted successfully!"
    //     ]);
    // }
}