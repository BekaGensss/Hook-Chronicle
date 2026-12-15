<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $fillable = [
        'role',
        'can_create_project',
        'can_replay',
        'can_stress_test',
        'can_delete_events',
        'can_use_live_shooter',
    ];

    protected function casts(): array
    {
        return [
            'can_create_project' => 'boolean',
            'can_replay' => 'boolean',
            'can_stress_test' => 'boolean',
            'can_delete_events' => 'boolean',
            'can_use_live_shooter' => 'boolean',
        ];
    }

    public static function forUser(?User $user): array
    {
        if ($user && $user->isAdmin()) {
            return [
                'can_create_project' => true,
                'can_replay' => true,
                'can_stress_test' => true,
                'can_delete_events' => true,
                'can_use_live_shooter' => true,
            ];
        }

        $row = static::where('role', 'user')->first();

        return [
            'can_create_project' => $row?->can_create_project ?? true,
            'can_replay' => $row?->can_replay ?? true,
            'can_stress_test' => $row?->can_stress_test ?? true,
            'can_delete_events' => $row?->can_delete_events ?? true,
            'can_use_live_shooter' => $row?->can_use_live_shooter ?? true,
        ];
    }
}
