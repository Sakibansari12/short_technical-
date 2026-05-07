<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VideoControlEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $roomCode;
    public $action;
    public $currentTime;

    public function __construct($roomCode, $action, $currentTime)
    {
        $this->roomCode = $roomCode;
        $this->action = $action;
        $this->currentTime = $currentTime;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('movie-room.' . $this->roomCode),
        ];
    }

    public function broadcastAs(): string
    {
        return 'video.control';
    }
}