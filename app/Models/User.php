<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'sponsor_id',
    'account_number',
    'account_title',
    'position',
    'current_income',
    'reward_income',
    'total_income',
    'pair_count',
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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // app/Models/User.php

public function leftChild()
{
    return $this->hasOne(User::class, 'sponsor_id')->where('position', 'left');
}

public function rightChild()
{
    return $this->hasOne(User::class, 'sponsor_id')->where('position', 'right');
}

public function checkAndRewardUpline()
{
    if (!$this->sponsor_id) {
        return; // No upline
    }

    $upline = User::find($this->sponsor_id);

    if (!$upline) {
        return;
    }

    // Fetch left and right children of upline
    $leftChild = User::where('sponsor_id', $upline->id)->where('position', 'left')->first();
    $rightChild = User::where('sponsor_id', $upline->id)->where('position', 'right')->first();

    // Make sure both children exist and have at least 1 pair
    if ($leftChild && $rightChild && $leftChild->pair_count > 0 && $rightChild->pair_count > 0) {
        if ($upline->pair_count == 0) {
            $reward = 400;
        } elseif ($upline->pair_count < 99) {
            $reward = 200;
        } else {
            $reward = 100;
        }

        $upline->pair_count += 1;
        $upline->current_income += $reward;
        $upline->total_income += $reward;
        $upline->save();

        // Recursive: go one level higher
        $upline->checkAndRewardUpline();
    }
}


}
