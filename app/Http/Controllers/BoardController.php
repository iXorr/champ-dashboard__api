<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Board;
use App\Models\BoardUser;
use App\Events\BoardShapesUpdated;

class BoardController extends Controller
{
    public function show(Request $request, Board $board)
    {
        return response()->json([
            'board' => $board
            // в будущем, со всеми shapes
        ], 200);
    }

    public function update(Request $request, Board $board)
    {
        $data = $request->validate([
            'shapes' => 'nullable|array',
        ]);

        $board->update([
            'shapes' => $data['shapes'] ?? [],
        ]);

        event(new BoardShapesUpdated(
            $board->id,
            $board->shapes ?? []
        ));

        return response()->json([
            'message' => 'all right',
            'shapes' => $board->shapes ?? [],
        ]);
    }

    public function getAllowed(Request $request)
    {
        $user = $request->user();

        $boards = Board::whereIn(
            'id',
            BoardUser::where('user_id', $user->id)->pluck('board_id')
        )->get();

        return response()->json([
            'message' => 'all right',
            'boards' => $boards
        ], 200); 
    }
    
    public function allowBoard(Request $request)
    {
        $data = $request->validate([
            'user_email' => 'required|email',
            'board_id' => 'required|exists:boards,id'
        ]);

        $user = User::where('email', $data['user_email'])->first();

        if (!$user)
            return response()->json([
                'message' => 'no user'
            ], 422);

        BoardUser::create([
            'user_id' => $user->id,
            'board_id' => $data['board_id']
        ]);

        return response()->json([
            'message' => 'success!'
        ], 200);
    }

    public function getPrivate(Request $request)
    {
        $user = $request->user();
        $boards = $user->boards;

        return response()->json([
            'boards' => $boards->toArray()
        ]);
    }

    public function getPublic(Request $request)
    {
        $user = $request->user();
        $userId = $request->user()?->id;

        $boards = Board::with('user')
            ->withCount('likedBy')
            ->when($userId, function ($q) use ($userId) {
                $q->withCount([
                    'likedBy as liked_by_me' => fn($q) =>
                        $q->where('boards_likes.user_id', $userId),
                ]);
            }, function ($q) {
                $q->selectRaw('0 as liked_by_me');
            })
            ->whereNotNull('public_hash')
            ->get();

        return response()->json([
            'boards' => $boards->toArray(),
        ]);
    }

    public function getByHash(Request $request, $hash)
    {
        $user = $request->user();
        $userId = $user?->id;

        $board = Board::with('user')
            ->withCount('likedBy')
            ->when($userId, function ($q) use ($userId) {
                $q->withCount([
                    'likedBy as liked_by_me' => fn($q) =>
                        $q->where('boards_likes.user_id', $userId),
                ]);
            }, function ($q) {
                $q->selectRaw('0 as liked_by_me');
            })
            ->where('public_hash', $hash)
            ->firstOrFail();

        return response()->json([
            'isOk' => true,
            'board' => $board
        ], 200);
    }

    public function publishBoard(Request $request, Board $board)
    {
        $board->update(['public_hash' => 'hash-for-' . $board->id]);
        
        return response()->json([
            'message' => 'Board published'
        ], 200);
    }
    
    public function likeBoard(Request $request, Board $board)
    {   
        $user = $request->user();

        $board->likedBy()->syncWithoutDetaching([$user->id]);

        return response()->json([
            'message' => 'Board liked'
        ], 201);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|min:3'
        ]);

        $board = Board::create([
            'user_id' => $request->user()->id,
            'title' => $data['title']
        ]);

        return response()->json([
            'message' => 'success',
            'board' => $board
        ], 201);
    }

    public function delete(Request $request, Board $board)
    {
        if ($board->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Forbidden'
            ], 403);
        }

        $board->delete();
        
        return response()->json([
            'message' => 'deleted'
        ], 201);
    }
}
