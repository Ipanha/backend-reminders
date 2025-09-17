<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthenticationController extends Controller
{
    public function login(Request $request) {
    // Basic validation
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    // Correct way to check the password
    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Invalid Credentials'
        ], 401); // Use 401 for unauthorized
    }

    // If successful, create token and respond
    $access_token = $user->createToken('authToken')->plainTextToken;

    return response()->json([
        'message' => 'Login successfully',
        'user' => $user,
        'token' => $access_token
    ]);
}

    public function register(Request $request){
       $validator = Validator::make($request->all(),[
        'name' => 'required|string|max:255',
        'email'=> 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed'
       ]);

       if($validator->fails()){
        return response()->json([
            'message'=> 'Validation failed',
            'erroes' => $validator->errors()
        ],422);
       }
       $user = User::create([
        'name'=> $request->name,
        'email'=> $request->email,
        'password'=> $request->password,
       ]);

       $token = $user->createToken('authToken')->plainTextToken;

       return response()->json([
        'message'=>'Register Successfully',
        'user'=> $user,
        'token'=> $token
       ]);
    }
}

