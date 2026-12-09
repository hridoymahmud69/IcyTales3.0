<?php

namespace App\Policies;

class CategoryPolicy extends AdminPolicy
{
    protected string $permission = 'manage catalogue';
}
