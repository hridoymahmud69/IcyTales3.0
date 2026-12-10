<?php

namespace App\Policies;

class TeamMemberPolicy extends AdminPolicy
{
    protected string $permission = 'manage content';
}
