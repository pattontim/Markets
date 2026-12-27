<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class BanController
{
    public function store(Request $request, User $user)
    {
        $data = $request->validate([
            'banned_reason' => ['nullable', 'string', 'max:1000'],
            'duration_minutes' => ['present', 'nullable', 'integer', 'between:1,5256000'],
        ]);

        $start = now();
        $user->update([
            'is_banned' => true,
            'banned_at' => $start,
            'banned_reason' => $data['banned_reason'] ?? null,
            'banned_until' => $data['duration_minutes'] === null
                ? null
                : $start->copy()->addMinutes((int) $data['duration_minutes']),
        ]);

        return back()->success("{$user->name} has been banned");
    }

    public function destroy(User $user)
    {
        $user->update([
            'is_banned' => false,
            'banned_at' => null,
            'banned_reason' => null,
            'banned_until' => null,
        ]);

        return back()->success("{$user->name} has been unbanned");
    }
}
