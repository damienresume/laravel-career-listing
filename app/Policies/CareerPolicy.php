<?php

namespace App\Policies;

use App\Models\Career;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CareerPolicy
{
    public function edit(User $user, Career $career): bool
    {
        return $career->employer->user->is($user);
    }
}
