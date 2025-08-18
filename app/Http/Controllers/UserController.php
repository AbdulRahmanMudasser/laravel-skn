<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PinRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{


public function dashboard()
{
    $user = Auth::user();

    // Count unused pins for this user
    $availablePins = PinRequest::where('user_id', $user->id)
        ->where('checked', 0)
        ->count();

    return view('user.dashboard', [
        'availablePins' => $availablePins,
    ]);
}


public function create()
{
    $currentUser = Auth::user();

    // Get all users excluding admins and the current user (for filtering)
    $otherUsers = User::where('role', '!=', 'admin')
        ->where('id', '!=', $currentUser->id)
        ->get()
        ->filter(function ($user) {
            // Only include if either left or right position is available
            return is_null($user->left_user_id) || is_null($user->right_user_id);
        });

    // Add the current user at the top of the list
    $users = collect([$currentUser])->merge($otherUsers);

    return view('user.user.create', compact('users'));
}

public function registerUser(Request $request)
{
    $request->validate([
        'pin-token' => 'required',
        'username' => 'required|string|max:255',
        'gmail' => 'required|email|unique:users,email',
        'account-number' => 'required|string|max:255',
        'account-title' => 'required|string|max:255',
        'position' => 'required|in:left,right',
    ]);

    // Check for unused pin
    $pin = PinRequest::where('user_id', auth()->id())
        ->where('checked', 0)
        ->where('pincode', $request->input('pin-token'))
        ->first();

    if (!$pin) {
        return redirect()->back()->with('error', 'Invalid or already used pin.');
    }

    // Get the sponsor from form input
    $sponsor = User::findOrFail($request->input('sponsor_id'));

    // Fetch children under this sponsor
    $children = User::where('sponsor_id', $sponsor->id)->get();

    // Check if sponsor already has 2 children
    if ($children->count() >= 2) {
        return redirect()->back()->with('error', 'This sponsor already has 2 downlines.');
    }

    // Check if requested position is already taken
    if ($children->contains('position', $request->input('position'))) {
        return redirect()->back()->with('error', ucfirst($request->input('position')) . ' position is already filled under this sponsor.');
    }

    // Create the new user
    $newUser = User::create([
        'name' => $request->input('username'),
        'email' => $request->input('gmail'),
        'password' => Hash::make('default_password'),
        'sponsor_id' => $sponsor->id,
        'position' => $request->input('position'),
        'account_number' => $request->input('account-number'),
        'account_title' => $request->input('account-title'),
        'reward_income' => 0,
        'current_income' => 0,
        'total_income' => 0,
        'pair_count' => 0,
    ]);

    // Mark pin as used
    $pin->checked = 1;
    $pin->save();

    // 💡 NEW: Loop through sponsor and all uplines to give rewards
    $currentSponsor = $sponsor;

    while ($currentSponsor) {
        // Check if both left and right are filled
        $hasLeft = User::where('sponsor_id', $currentSponsor->id)
            ->where('position', 'left')
            ->exists();

        $hasRight = User::where('sponsor_id', $currentSponsor->id)
            ->where('position', 'right')
            ->exists();

        if ($hasLeft && $hasRight) {
            // Determine reward
            if ($currentSponsor->pair_count == 0) {
                $reward = 400;
            } elseif ($currentSponsor->pair_count >= 1 && $currentSponsor->pair_count < 99) {
                $reward = 200;
            } else {
                $reward = 100;
            }

            // Update income & pairs
            $currentSponsor->pair_count += 1;
            $currentSponsor->current_income += $reward;
            $currentSponsor->total_income += $reward;
            $currentSponsor->save();
        }

        // Move to next upline
        if ($currentSponsor->sponsor_id) {
            $currentSponsor = User::find($currentSponsor->sponsor_id);
        } else {
            $currentSponsor = null;
        }
    }

    return redirect()->back()->with('success', 'User registered successfully.');
}


public function WDH(){
    return view('user.withDH');
}

public function rewardList()
{
return view('user.reward-list');
}
public function productlist()
{
return view('user.Product-List');
}
public function productrequest()
{
return view('user.Product-request');
}
public function courses()
{
return view('user.Courses');
}



}
