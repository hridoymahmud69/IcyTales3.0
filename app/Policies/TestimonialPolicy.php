<?php

namespace App\Policies;

class TestimonialPolicy extends AdminPolicy
{
    protected string $permission = 'manage content';
}
