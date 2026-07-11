<?php

namespace App\Policies;

class ContactMessagePolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'contact_message';
}
