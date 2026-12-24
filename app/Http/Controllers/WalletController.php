<?php

namespace App\Http\Controllers;
use App\Models\Wallet;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
   public function deposit(Request $request, User $user){
    $data=$request->validate([
        'amount'=>['required','numeric','gt:0','max:10000'],
        'description'=>['nullable','string','max:255'],
    ]);
    $updatedBalance=DB::transaction(function() use ($user , $data){
        $lockedUser=User::whereKey($user->id)->lockForUpdate()->firstOrFail();
        $lockedUser->increment('balance',$data['amount']);
    
    Wallet::create([
        'user_id'=>$lockedUser->id,
        'type'=>'deposit',
        'amount'=>$data['amount'],
        'description'=>$data['description']?? 'deposit the balance from admin to user successfully',
    ]);
    return $lockedUser->fresh()->balance;
   });
   return response()-> json([
    'message'=>'the deposit is success',
    'new Balance'=>$updatedBalance,
   ],200);
}

public function showUser(Request $request){
    $user=$request->user();

    return response()->json([
        'balance'=>$user->balance,
        'transaction'=>$user->Wallet()->latest()->get(),
    ]);
}
}