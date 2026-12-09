<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    
        public function register(Request $request){
        $validated= $request->validate([
                'name'=>'required|String',
                'email' => 'required|email|String',
                'password' => 'Required|min:8|max:100',
                'phone' =>'required|String|min:7',
                'is_admin'=>'false',
            ]);
            $isCreated=false;
            User::create([
                
                'name'=>$validated['name'],
                'email'=>$validated['email'],
                'password'=>$validated['password'],
                'phone'=>$validated['phone'],
            ]);
            $isCreated=true;
            
    
    return Response()->json([
        'isCreated'=>$isCreated,
        'message'=>'created successfully',
       'email' => $validated['email'],
    ], 200);
        }

        public function login(Request $request){
            $validation=$request->validate([
                'email'=>'required|email',
                'password'=>'required|string|min:8',
            ]);
          $user=  User::where('email',$validation['email'])->first();//للوصول الى الايميل في الداتا 
          /////////اذا كانت كلمة السر غير متطابقة المشفرة او المستخدم غير موجود
          if(!$user || ! Hash::check($request->password,$user->password)){

return response()->json([
    'message'=>'you have an error in password or email '
],401);
          }
            return response()->json([
                'message'=>'login successfully'
            ],200);
          
            

        }


    }
