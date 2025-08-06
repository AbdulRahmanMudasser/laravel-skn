<?php

namespace App\Http\Controllers\Admin;

use App\Models\PinCode;
use App\Models\PinRequest;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminPinCodeController extends Controller
{


public function index()
{
    $pinRequests = PinRequest::with('user')->get();

    // Total number of pin requests
    $totalRequests = PinRequest::count();

    // Total number of pending requests
    $pendingRequests = PinRequest::where('status', 'pending')->count();

    // Approved today
    $approvedToday = PinRequest::where('status', 'approved')
        ->whereDate('updated_at', Carbon::today())
        ->count();

    return view('admin.pin-request.index', compact(
        'pinRequests',
        'totalRequests',
        'pendingRequests',
        'approvedToday'
    ));
}


public function approve($id)
{
    $pinCode = PinRequest::findOrFail($id);

    $uniquePin = $this->generateUniqueNumericPin();

    $pinCode->status = 'approved';
    $pinCode->pincode = $uniquePin;
    $pinCode->save();

    return redirect()->back()->with('success', 'Pin code approved and assigned successfully.');
}

private function generateUniqueNumericPin()
{
    do {
        $pin = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT); // 6-digit numeric pin
    } while (DB::table('pin_requests')->where('pincode', $pin)->exists());

    return $pin;
}


public function reject(Request $request)
{
    $pinRequest = PinRequest::findOrFail($request->request_id);
    $pinRequest->status = 'rejected';
    $pinRequest->rejection_reason = $request->input('reason'); // Optional
    $pinRequest->save();

    return redirect()->back()->with('success', 'Pin request rejected.');
}


}
