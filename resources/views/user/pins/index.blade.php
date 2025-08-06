@extends('layouts.user')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">My Approved Pins</h1>

    @if ($approvedPins->isEmpty())
        <p>You have no approved pins.</p>
    @else
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Pin Code</th>
                    <th class="px-4 py-2 border">Approved At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($approvedPins as $index => $pin)
                <tr>
                    <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                    <td class="px-4 py-2 border font-mono">{{ $pin->pincode }}</td>
                    <td class="px-4 py-2 border">{{ $pin->updated_at->format('d M Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
