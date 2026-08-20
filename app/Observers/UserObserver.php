<?php

namespace App\Observers;

use App\Models\User;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $this->logAction('create_user', $user, null, $user->toArray());
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        $oldValues = [];
        $newValues = [];
        
        foreach ($user->getDirty() as $key => $value) {
            $oldValues[$key] = $user->getOriginal($key);
            $newValues[$key] = $value;
        }

        if (!empty($newValues)) {
            $this->logAction('update_user', $user, $oldValues, $newValues);
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        $this->logAction('delete_user', $user, $user->toArray(), null);
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        $this->logAction('restore_user', $user, null, $user->toArray());
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        $this->logAction('force_delete_user', $user, $user->toArray(), null);
    }

    private function logAction(string $action, User $user, ?array $oldValues, ?array $newValues): void
    {
        \App\Models\AuditLog::create([
            'user_id' => auth()->check() ? auth()->id() : $user->id,
            'action' => $action,
            'model_type' => get_class($user),
            'model_id' => $user->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
