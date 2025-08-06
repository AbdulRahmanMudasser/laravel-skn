<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PinRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create()
{
    return view('user.user.create');
}

public function registerUser(Request $request)
{
    $request->validate([
        'pin-token' => 'required',
        'username' => 'required|string|max:255',
        'gmail' => 'required|email|unique:users,email',
        'account-number' => 'required|string|max:255',
        'account-title' => 'required|string|max:255',
        'under-user-id' => 'required|exists:users,id',
        'position' => 'required|in:left,right',
        'terms' => 'accepted',
    ]);

    // Check if the logged-in user owns an unused pin
    $pin = PinRequest::where('user_id', auth()->id())
                     ->where('checked', 0)
                     ->where('pincode', $request->input('pin-token'))
                     ->first();

    if (!$pin) {
        return redirect()->back()->with('success', 'pin not found');
    }

    // Register new user
    $newUser = User::create([
        'name' => $request->input('username'),
        'email' => $request->input('gmail'),
        'password' => Hash::make('default_password'), // set a default or generate
        'sponsor_id' => auth()->id(), // if you use sponsor relationship
        'position' => $request->input('position'),
        'account_number' => $request->input('account-number'),
        'account_title' => $request->input('account-title'),
        'under_user_id' => $request->input('under-user-id'),
    ]);

    // Mark the pin as used
    $pin->checked = 1;
    $pin->save();



    return redirect()->back()->with('success', 'User registered successfully.');
}

public function WDH(){
    return view('user.withDH');
}

}
