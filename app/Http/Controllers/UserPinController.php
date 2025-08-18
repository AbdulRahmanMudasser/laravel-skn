<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\PinRequest;

class UserPinController extends Controller
{
    public function myPins()
    {
        $user = Auth::user();

        $approvedPins = PinRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where('checked', 0)
            ->paginate(5);

        return view('user.pins.index', compact('approvedPins'));
    }
}
