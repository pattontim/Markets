<?php

namespace App\Data\User;

use DateTime;
use Spatie\LaravelData\Data;

class AdminUserData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public string $discordId,
        public DateTime $createdAt,
        public bool $isAdmin,
        public bool $isBanned,
        public ?DateTime $bannedAt,
        public ?DateTime $bannedUntil,
        public ?string $bannedReason,
        /** @var string[] */
        public array $usernames = []
    ) {}

    public static function fromModel(\App\Models\User $user): self
    {
        $banned = $user->is_banned;

        return new self(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            discordId: $user->discord_id,
            createdAt: $user->created_at,
            isAdmin: $user->is_admin,
            isBanned: $banned,
            bannedAt: $banned ? $user->banned_at : null,
            bannedUntil: $banned ? $user->banned_until : null,
            bannedReason: $banned ? $user->banned_reason : null,
            usernames: $user->usernames->pluck('username')->toArray()
        );
    }
}
