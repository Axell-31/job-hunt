<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function submit(Request $request)
    {
       
        $validatedData = $request->validate([
            'name'  => 'required|string|max:50',
            'email' => 'required|email',
            'age'   => 'required|integer|min:1|max:120',
        ]);

        
        $cleanData = [
            'name'  => strip_tags(trim($validatedData['name'])),  
            'email' => filter_var($validatedData['email'], FILTER_SANITIZE_EMAIL),
            'age'   => (int) $validatedData['age'],  
        ];

       
        return response()->json([
            'message' => 'Form submitted successfully!',
            'data'    => $cleanData
        ]);
    }
}
