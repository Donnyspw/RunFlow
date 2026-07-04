<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function view(User $user, Event $event): bool
    {
        if ($user->isEO()) {
            return true;
        }

        return $user->isClient() && $event->id_client === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isClient();
    }

    public function update(User $user, Event $event): bool
    {
        return $user->isEO();
    }

    public function delete(User $user, Event $event): bool
    {
        return $user->isEO();
    }
}
