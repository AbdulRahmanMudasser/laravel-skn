<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TreeController extends Controller
{
    // Returns tree as JSON (for D3.js)
    public function getTree($id)
    {
        $user = User::findOrFail($id);

        $left = User::where('sponsor_id', $user->id)->where('position', 'left')->first();
        $right = User::where('sponsor_id', $user->id)->where('position', 'right')->first();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'children' => array_filter([
                $left ? [
                    'id' => $left->id,
                    'name' => $left->name,
                    'position' => 'left'
                ] : null,
                $right ? [
                    'id' => $right->id,
                    'name' => $right->name,
                    'position' => 'right'
                ] : null
            ])
        ]);
    }

    // Returns HTML page to show the tree visually
    public function showTree($id)
    {
        $user = User::with([
            'leftChild' => function ($q) {
                $q->select('id', 'name', 'sponsor_id', 'position');
            },
            'rightChild' => function ($q) {
                $q->select('id', 'name', 'sponsor_id', 'position');
            }
        ])->findOrFail($id);

        return view('user.tree.index', compact('user'));
    }
}
