<?php

namespace App\Helpers;

use App\Models\User;

class RoleHierarchy
{
    /**
     * Role hierarchy — lower number = higher rank.
     * Each role can only see/manage roles at their level or below.
     */
    private const LEVELS = [
        'developer'  => 0,
        'superadmin' => 1,
        'admin'      => 2,
        'user'       => 3,
    ];

    /**
     * Get the user's highest role level (lowest number = highest rank).
     */
    public static function getUserLevel(User $user): int
    {
        return collect($user->getRoleNames())
            ->map(fn($role) => self::LEVELS[$role] ?? 99)
            ->min() ?? 99;
    }

    /**
     * Get role names visible to a user (same level or below).
     */
    public static function getVisibleRoles(User $user): array
    {
        $userLevel = self::getUserLevel($user);

        return collect(self::LEVELS)
            ->filter(fn($level) => $level >= $userLevel)
            ->keys()
            ->toArray();
    }

    /**
     * Check if the actor can assign a given role.
     * Can only assign roles at same level or below.
     */
    public static function canAssignRole(User $actor, string $roleName): bool
    {
        $actorLevel = self::getUserLevel($actor);
        $targetLevel = self::LEVELS[$roleName] ?? 99;

        return $targetLevel >= $actorLevel;
    }
}
