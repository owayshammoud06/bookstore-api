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
    $updatedBalance=$user->depositFund(
        amount:$data['amount'],
        description:$data['description']?? null ,
    );
    

   return response()-> json([
    'message'=>'the deposit is success',
    'new Balance'=>$updatedBalance,
   ],200);
}

public function showUser(Request $request){
    $user=$request->user();

    return response()->json([
        'balance'=>$user->balance,
        'transaction'=>$user->wallets()->latest()->get(),
    ]);
}
}