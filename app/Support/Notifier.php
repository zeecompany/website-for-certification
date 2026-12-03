<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Notifier
{
    /**
     * Push an in-app notification (rendered by the dashboard bell).
     * Rows live in the standard Laravel `notifications` table; the `data`
     * JSON carries title/message/url so any client can render them.
     */
    public static function push(User|int $user, string $type, string $title, string $message, ?string $url = null): void
    {
        $userId = $user instanceof User ? $user->getKey() : $user;

        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => $type,
            'notifiable_type' => User::class,
            'notifiable_id' => $userId,
            'data' => json_encode([
                'title' => $title,
                'message' => $message,
                'url' => $url,
            ]),
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}