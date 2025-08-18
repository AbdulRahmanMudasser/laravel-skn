<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TreeController extends Controller
{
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
private function buildTree($user)
{
    if (!$user) return null;

    $children = User::where('sponsor_id', $user->id)->get();

    $tree = [
        'id' => $user->id,
        'name' => $user->name,
        'joinDate' => $user->created_at->format('Y-m-d'),
        'level' => 0, // you can adjust this if needed
        'referrals' => $children->count(),
        'position' => $user->position ?? 'root',
        'children' => [],
    ];

    foreach ($children as $child) {
        $tree['children'][] = $this->buildTree($child);
    }

    return $tree;
}

  public function showTree($id)
{
    $user = User::findOrFail($id); // no need to eager load leftChild/rightChild anymore
    $treeData = $this->buildTree($user); // build full tree

    return view('user.tree.index', compact('treeData'));
}

}
