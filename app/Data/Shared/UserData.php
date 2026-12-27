<?php

namespace App\Data\Shared;

use App\Models\User;
use Spatie\LaravelData\Data;

class UserData extends Data
{
    public function __construct(
        public string $name,
        public bool $is_admin,
        public bool $is_banned,
        public ?string $banned_reason,
        public ?string $banned_until,
    ) {}

    public static function fromModel(User $user): self
    {
        $banned = $user->is_banned;

        return new self(
            $user->name,
            (bool) $user->is_admin,
            $banned,
            $banned ? $user->banned_reason : null,
            $banned ? $user->banned_until?->toIso8601String() : null,
        );
    }
}
