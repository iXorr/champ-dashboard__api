<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Board;
use App\Models\BoardUser;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('boards.{boardId}', function ($user, $boardId) {
    $board = Board::find($boardId);
    
    if (!$board) {
        return false;
    }

    // Allow access to public boards (even without authentication)
    if ($board->public_hash) {
        return true;
    }

    // If user is not authenticated, deny access to private boards
    if (!$user) {
        return false;
    }

    // Check if user is the owner
    $isOwner = $board->user_id === $user->id;
    if ($isOwner) {
        return true;
    }

    // Check if user has been granted access to this board
    return BoardUser::where('board_id', $boardId)
        ->where('user_id', $user->id)
        ->exists();
});
