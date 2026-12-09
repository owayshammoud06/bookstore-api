<?php

namespace App\Http\Controllers;

use GuzzleHttp\Promise\RejectedPromise;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    
        public function register(Request $request){
         $request->validate([
                'name'=>'required|String',
                'email' => 'required|email|String|unique:users,email',
                'password' => 'required|min:8|max:100|confirmed',
                'phone' =>'required|String|min:7',
                
            ]);
           $users= User::create([
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>Hash::make($request->password) ,
                'phone'=>$request->phone,
                'is_admin'=>'false',
            ]);
            $token=$users->createToken('auth_token')->plainTextToken;

    return Response()->json([
        'message'=>'created successfully',
       'User' => $users,
    ], 201);
        }



        public function login(Request $request){
            $request->validate([
                'email'=>'required|email',
                'password'=>'required|string',
            ]);
          $user=  User::where('email',$request->email)->first();//للوصول الى الايميل في الداتا 
          /////////اذا كانت كلمة السر غير متطابقة المشفرة او المستخدم غير موجود
          if(!$user || ! Hash::check($request->password,$user->password)){

return response()->json([
    'message'=>'Invalid password or Email '
],401);
          }
          $token= $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'message'=>'login successfully',
                'User'=>$user,
                'Token'=>$token
            ],200);

        }

        public function logout(Request $request){
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'message'=>'Logged Out Successfully',
            ],200);
        }


    }
