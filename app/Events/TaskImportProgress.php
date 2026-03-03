<?php

namespace App\Events;

use App\Models\TaskImport;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskImportProgress implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $import;

    public function __construct(TaskImport $import)
    {
        $this->import = $import;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('imports.' . $this->import->user_id),
        ];
    }
}
