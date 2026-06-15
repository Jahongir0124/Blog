<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class AuthController extends Controller
{
    


    public function login(Request $request)
    {
    
        $user = User::where('email', $request->email)->first();
        
        if (!$user || !Hash::check($request->password, $user->password))
            {
                return response()->json([
                    "msg" => "Creditianls incorrect"
                ]);
            }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token
        ]);
    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            "msg" => "Logged out"
        ]);
    }
    
}
