<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BoardShapesUpdated implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public int $boardId;
    public array $shapes;

    public function __construct(int $boardId, array $shapes)
    {
        $this->boardId = $boardId;
        $this->shapes = $shapes;
    }

    public function broadcastOn(): array
    {
        return [new Channel('boards.test')];
        // return [new Channel('boards.' . $this->boardId)];
    }

    public function broadcastAs(): string
    {
        return 'BoardShapesUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'board_id' => $this->boardId,
            'shapes' => $this->shapes,
        ];
    }
}
