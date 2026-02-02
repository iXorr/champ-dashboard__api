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
    $isOwner = Board::where('id', $boardId)
        ->where('user_id', $user->id)
        ->exists();

    if ($isOwner) {
        return true;
    }

    return BoardUser::where('board_id', $boardId)
        ->where('user_id', $user->id)
        ->exists();
});
