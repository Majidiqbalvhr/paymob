<?php

use App\Models\Role;

function UserRoles()
{
    $roles = Role::where('name', '!=', 'superAdmin')->get();
    return $roles;
}
