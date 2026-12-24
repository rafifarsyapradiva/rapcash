<?php

namespace App\Listeners;

use App\Actions\Auth\SeedDefaultUserData;
use App\Models\User;
use Illuminate\Auth\Events\Registered;

class ProvisionNewUserDefaults
{
    public function __construct(
        private readonly SeedDefaultUserData $seedDefaultUserData,
    ) {}

    /**
     * Handle the user registered event.
     */
    public function handle(Registered $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->seedDefaultUserData->handle($event->user);
    }
}
