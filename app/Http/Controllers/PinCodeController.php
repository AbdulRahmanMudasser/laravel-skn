<?php

namespace App\Http\Controllers;

use App\Models\PinRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;


class PinCodeController extends Controller
{
    public function index()
    {
        return view('user.buy-pin-code');
    }


public function store(Request $request): RedirectResponse
{
    $request->validate([
        'account-number' => ['required', 'string'],
        'trx-id' => ['required', 'string'],
        'amount' => ['required', 'numeric'],
        'file-upload' => ['required', 'image', 'mimes:jpg,jpeg,png,gif', 'max:10240'], // 10MB
    ]);

    // Collect input data
    $data = [
        'user_id' => Auth::id(), // Associate with the logged-in user
        'account_number' => $request->input('account-number'),
        'trx_id' => $request->input('trx-id'),
        'amount' => $request->input('amount'),
    ];

    // Handle file upload
    if ($request->hasFile('file-upload')) {
        $image = $request->file('file-upload');
        $fileName = 'PIN_' . Auth::id() . '_' . time() . '.' . $image->getClientOriginalExtension();

        $destination = public_path('images/pincode');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $image->move($destination, $fileName);

        $data['screenshot'] = 'images/pincode/' . $fileName; // store relative path
    }


    PinRequest::create($data);

    return redirect()->back()->with('success', 'PIN request submitted successfully.');
}


}
