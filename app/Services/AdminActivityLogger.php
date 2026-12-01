<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;

class AdminActivityLogger
{
    public function record(User $actor, string $action, string $subject): void
    {
        ActivityLog::create([
            'user_id' => $actor->id,
            'description' => mb_substr("{$action}: {$subject}", 0, 255),
            'created_at' => now(),
        ]);
    }
}
