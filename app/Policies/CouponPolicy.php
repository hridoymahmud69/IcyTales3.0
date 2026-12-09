<?php

namespace App\Policies;

class CouponPolicy extends AdminPolicy
{
    protected string $permission = 'manage catalogue';
}
