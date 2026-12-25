<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Http\Controllers\WalletController;
use Database\Factories\UserFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;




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
            $lockedUser=self::whereKey($this->id)->lockForUpdate()->firstOrFail();
            $lockedUser->increment('balance',$amount);
            Wallet::create([
            'user_id'     => $lockedUser->id,
            'type'        => 'deposit',
            'amount'      => $amount,
            'description' => $description ?? 'deposit the balance from admin to user successfully',

            ]);
            return $lockedUser->fresh()->balance;
        
        });

    }

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    public function wallet(){
        return $this->hasMany(Wallet::class);

    }
}
