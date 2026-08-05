<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
// function showForm(request $request){
//     return $request->all();
// }
    function formSubmit(Request $request){
     $skills = implode(', ', $request->skills);

\App\Models\FormUser::create([
    'name' => $request->name,
    'email' => $request->email,
    'skills' => $skills,
    'experience' => $request->experience,
]);

return "Data Saved!";
}   
}