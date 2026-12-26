<?php

namespace App\Http\Controllers;
use App\Models\WalletTransaction;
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
    'user_id'=>$user->id,
    'new Balance'=>$updatedBalance,
   ],200);
}
////////////عرض سجل حركات المستخدم المالية و رصيده
public function showUser(Request $request){
    $user=$request->user();
    $currentBalance=$user->wallet?->wallet ?? '0.00';
    $transaction=$user->walletTransaction()->latest()->get();

    return response()->json([
        'balance'=>$currentBalance,
        'transaction'=>$transaction,
    ]);
}
}