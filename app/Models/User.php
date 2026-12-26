<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Http\Controllers\WalletController;
use App\Models\Wallet;
use Database\Factories\UserFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;




class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    use HasApiTokens;

    
     
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_admin',
    ];
    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            //   'password' => 'hashed',
            'balance'=>'decimal:2',
            'is_admin' => 'boolean',
        ];
    }

    public function depositFund(float | string $amount , ?string $description =null){
        return DB::transaction(function() use ($amount, $description){
            $wallet=Wallet::firstOrCreate(
                ['user_id'=>$this->id],
                ['wallet'=>0.00]
                );
                $lockedWallet=Wallet::whereKey($wallet->id)->lockForUpdate()->firstOrFail();
                $lockedWallet->increment('wallet', $amount);
            WalletTransaction::create([
            'user_id'     => $this->id,
            'type'        => 'deposit',
            'amount'      => $amount,
            'description' => $description ?? 'deposit the balance from admin to user successfully',

            ]);
            return (string) $lockedWallet->fresh()->wallet;
        
        });

    }

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

   public function walletTransactions(): HasMany
{
    return $this->hasMany(WalletTransaction::class);
}
public function wallet(): HasOne
{
    return $this->hasOne(Wallet::class);
}
}
