<?php

namespace App\Policies;

class SettingPolicy extends AdminPolicy
{
    protected string $permission = 'manage setting';
}
