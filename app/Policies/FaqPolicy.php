<?php

namespace App\Policies;

class FaqPolicy extends AdminPolicy
{
    protected string $permission = 'manage content';
}
