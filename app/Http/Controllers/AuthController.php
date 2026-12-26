<?php

namespace App\Http\Controllers;

use GuzzleHttp\Promise\RejectedPromise;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    
        public function register(Request $request){
         $request->validate([
                'name'=>'required|string',
                'email' => 'required|email|max:255|string|unique:users,email',
                'password' =>'required|min:8|max:100|confirmed',
                'phone' =>'required|string|min:7|unique:users,phone',
                
            ]);
            $users=DB::transaction(function()use($request){
           $users= User::create([
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>Hash::make($request->password) ,
                'phone'=>$request->phone,
                'is_admin'=>false,
            ]);
            Wallet::create([
                'user_id'=>$users->id,
                'wallet'=>50.0,
            ]);
            return $users;
            });
            $token=$users->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message'=>'created successfully',
       'user' => $users->load('wallet'),
       'token'=>$token,
    ], 201);
        }



        public function login(Request $request){
            $request->validate([
                'phone' =>  'required|string|min:7',
                'password'=>'required|string',
            ]);
          $user=  User::where('phone',$request->phone)->first();//للوصول الى الايميل في الداتا 
          /////////اذا كانت كلمة السر غير متطابقة المشفرة او المستخدم غير موجود
          if(!$user || ! Hash::check($request->password,$user->password)){

return response()->json([
    'message'=>'Invalid password or Phone Number '
],401);
          }
          $token= $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'message'=>'login successfully',
                'user'=>$user,
                'token'=>$token
            ],200);

        }

        public function logout(Request $request){
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'message'=>'Logged Out Successfully',
            ],200);
        }


    }
