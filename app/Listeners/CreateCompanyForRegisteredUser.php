<?php

namespace App\Listeners;

use App\Models\Company;
use Illuminate\Auth\Events\Registered;

class CreateCompanyForRegisteredUser
{
    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        $user = $event->user;

        $company = Company::create([
            'name' => $user->name,
            'document' => 'TEMP-' . uniqid(),
            'email' => $user->email,
            'is_active' => true,
        ]);

        $user->update([
            'company_id' => $company->id,
        ]);

        $user->assignRole('Admin');
    }
}