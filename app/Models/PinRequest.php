<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Ensure User model is imported

class PinRequest extends Model
{
    protected $fillable = [
        'user_id',
        'account_number',
        'trx_id',
        'amount',
        'currency',
        'screenshot',
    ]; // <-- this semicolon was missing

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
