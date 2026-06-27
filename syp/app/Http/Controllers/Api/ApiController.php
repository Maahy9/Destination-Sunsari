<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ApiController extends Controller
{
    //
    public function register(Request $request)
    {
        //Validations
        $request->validate([
            "name" => "required|string",
            "email" => "required|string|email|unique:users",
            "password" => "required|confirmed"
        ]);

        //User
        User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => bcrypt($request->password)
        ]);

        return response()->json([
            "status" => true,
            "message" => "User was registered successfully",
            "data" => []
        ]);
    }

    public function login(Request $request)
    {
        //Validations
        $request->validate([
            "email" => "required|email|string",
            "password" => "required"
        ]);

        //
        $user = User::where("email", $request->email)->first();

        if (!empty($user)) {
            //User Exists
            if (Hash::check($request->password, $user->password)) {
                //Condition  password matched
                $token = $user->createToken("thistoken")->plainTextToken;

                return response()->json([
                    "status" => true,
                    "message" => "User Logged In",
                    "token" => $token,
                    "data" => []
                ]);
            } else {
                return response()->json([
                    "status" => false,
                    "message" => "Invalid Password",
                    "data" => []

                ]);
            }
        } else {
            return response()->json([
                "status" => false,
                "message" => "Please pass email and password",
                "data" => []

            ]);
        }
    }

    public function logout(Request $response)
    {
        auth()->user()->tokens()->delete();
        return response()->json([
            "status" => true,
            "message" => "User Logged Out",
            "data" => []

        ]);
    }
}
