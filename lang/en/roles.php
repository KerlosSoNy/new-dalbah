<?php

return [
    // Form translations
    'form' => [
        'title' => 'Role Information',
        'description' => 'Define the role details and assign permissions to control user access and capabilities.',
        'permissions_title' => 'Permissions Management',
        'permissions_description' => 'Select specific permissions to grant to this role. Users assigned to this role will inherit these permissions.',
        'summary_title' => 'Role Summary',
        'summary_description' => 'Review the role configuration before saving.',

        'sections' => [
            'basic_info' => 'Basic Information',
            'permissions' => 'Permissions',
            'summary' => 'Summary',
        ],

        'fields' => [
            'guard_name' => [
                'label' => 'Guard Type',
                'placeholder' => 'Select guard type',
                'helper_text' => 'Choose the guard type for this role. Cannot be changed after users are assigned.',
                'options' => [
                    'web' => 'Web',
                    'api' => 'API',
                ],
            ],
            'name' => [
                'label' => 'Role Name',
                'placeholder' => 'Enter role name (e.g., admin, editor)',
                'helper_text' => 'Use only lowercase letters, numbers, and underscores.',
                'required' => 'Role name is required',
                'unique' => 'This role name is already in use',
            ],
            'description' => [
                'label' => 'Description',
                'placeholder' => 'Enter a brief description for this role...',
                'helper_text' => 'Optional description to explain the purpose of this role.',
            ],
            'users' => [
                'label' => 'Assigned Users',
                'placeholder' => 'Search and select users to assign to this role',
                'helper_text' => 'Users assigned to this role will inherit all selected permissions.',
                'search_placeholder' => 'Search users by name or email...',
            ],
            'permissions' => [
                'label' => 'Permissions',
                'search_placeholder' => 'Search permissions...',
                'no_results' => 'No permissions found matching your search.',
                'helper_text' => 'Select permissions that users with this role should have.',
                'select_all' => 'Select All Permissions',
                'deselect_all' => 'Deselect All Permissions',
            ],
        ],

        'summary' => [
            'unnamed_role' => 'Unnamed Role',
            'no_guard' => 'No Guard Selected',
            'content' => 'Role ":name" (:guard) has :users assigned users and :permissions granted permissions.',
        ],

        'messages' => [
            'created' => 'Role created successfully',
            'updated' => 'Role updated successfully',
            'deleted' => 'Role deleted successfully',
        ],
    ],

    // Table translations
    'table' => [
        'columns' => [
            'name' => 'Name',
            'type' => 'Type',
            'permissions' => 'Permissions',
            'assigned_users' => 'Assigned Users',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
        ],

        'descriptions' => [
            'no_description' => 'No description',
            'system_created' => 'System Created',
        ],

        'tooltips' => [
            'permissions' => 'This role has :count permission(s)',
            'users' => 'This role is assigned to :count user(s)',
        ],

        'badges' => [
            'guard_types' => [
                'web' => 'Web',
                'api' => 'API',
            ],
        ],

        'actions' => [
            'edit' => 'Edit Role',
            'delete' => 'Delete Role',
            'view' => 'View Role',
            'duplicate' => 'Duplicate Role',
            'bulk_delete' => 'Delete Selected Roles',
        ],

        'confirmations' => [
            'delete' => [
                'title' => 'Delete Role',
                'message' => 'Are you sure you want to delete this role?',
                'warning' => 'This action cannot be undone. Users assigned to this role will lose these permissions.',
            ],
            'bulk_delete' => [
                'title' => 'Delete Selected Roles',
                'message' => 'Are you sure you want to delete the selected roles?',
                'warning' => 'This will affect all users currently assigned to these roles.',
            ],
        ],

        'empty_state' => [
            'heading' => 'No roles found',
            'description' => 'Create your first role to start managing user permissions.',
            'create_button' => 'Create Role',
        ],

        'filters' => [
            'guard_type' => 'Guard Type',
            'has_users' => 'Has Assigned Users',
            'has_permissions' => 'Has Permissions',
            'created_date' => 'Created Date',
        ],
    ],

    // Navigation
    'navigation' => [
        'label' => 'Roles',
        'group' => 'User Management',
        'model' => 'Role',
        'plural-model' => 'Roles',
    ],

    // Breadcrumbs
    'breadcrumbs' => [
        'index' => 'Roles',
        'create' => 'Create Role',
        'edit' => 'Edit Role',
        'view' => 'View Role',
    ],

    // Status and general
    'status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'system' => 'System Role',
        'custom' => 'Custom Role',
    ],

    'notifications' => [
        'created' => 'Role created successfully!',
        'updated' => 'Role updated successfully!',
        'deleted' => 'Role deleted successfully!',
        'bulk_deleted' => 'Selected roles deleted.',
        'users_assigned' => 'Users assigned to this role.',
        'permissions_updated' => 'Role permissions updated.',
        'error' => 'An error occurred. Please try again.',
    ],

    // Validation
    'validation' => [
        'name_required' => 'Role name is required.',
        'name_unique' => 'This role name is already in use.',
        'name_format' => 'Role name must contain only letters, numbers, and underscores.',
        'guard_required' => 'Please select a guard type.',
        'description_max' => 'Description cannot exceed 500 characters.',
        'users_exists' => 'Some selected users do not exist.',
        'permissions_exists' => 'Some selected permissions do not exist.',
    ],

    // Legacy field translations (for backward compatibility)
    'fields' => [
        'guard_name' => 'Guard Name',
        'name' => 'Role Name',
        'description' => 'Description',
        'users' => 'Users',
        'permissions' => 'Permissions',
    ],
];
