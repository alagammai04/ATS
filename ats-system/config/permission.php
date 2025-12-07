<?php

return [
    'models' => [
        /*
         * When using the "HasRoles" trait from this package, we need to
         * also use a User model that has the roles and permissions
         * relationship defined.
         */
        'permission' => Spatie\Permission\Models\Permission::class,
        'role' => Spatie\Permission\Models\Role::class,

    ],

    'table_names' => [
        'roles' => 'ats_cfg_roles',

        'permissions' => 'ats_cfg_permissions',

        'model_has_roles' => 'user_role',

        'role_has_permissions' => 'role_permission',
    ],

    'column_names' => [
        'role_pivot_key' => null,
        'permission_pivot_key' => null,
        'model_morph_key' => 'user_id',
        'permission_morph_key' => 'permission_id',
    ],

    'middleware' => [
        'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
    ],
];
