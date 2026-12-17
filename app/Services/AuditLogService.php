<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    public function record(
        string $action,
        ?Model $subject = null,
        ?string $description = null,
        array $oldValues = [],
        array $newValues = [],
        ?User $actor = null
    ): AuditLog {

        if (!$actor) {
            $authenticatedUser = Auth::user();

            if ($authenticatedUser instanceof User) {
                $actor = $authenticatedUser;
            }
        }

        $request = app()->bound('request')
            ? request()
            : null;

        return AuditLog::create([
            'actor_user_id' => $actor?->getAuthIdentifier(),

            'actor_role' => $actor?->getAttribute('role'),

            'action' => $action,

            'subject_type' => $subject
                ? $subject->getMorphClass()
                : null,

            'subject_id' => $subject?->getKey(),

            'description' => $description,

            'old_values' => $oldValues ?: null,

            'new_values' => $newValues ?: null,

            'ip_address' => $request?->ip(),

            'user_agent' => $request?->userAgent(),
        ]);
    }
}
