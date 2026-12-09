<?php

namespace App\Policies;

class ContactMessagePolicy extends AdminPolicy
{
    protected string $permission = 'manage customers';
}
