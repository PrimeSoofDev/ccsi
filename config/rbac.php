<?php
/**
 * RBAC (Role-Based Access Control) Configuration
 */

return [
    'roles' => [
        'admin' => [
            'name' => 'Administrator',
            'permissions' => [
                'user:*',
                'role:*',
                'permission:*',
                'donation:*',
                'child:*',
                'volunteer:*',
                'program:*',
                'event:*',
                'report:*',
                'settings:*',
            ],
        ],
        'staff' => [
            'name' => 'Staff Member',
            'permissions' => [
                'child:create',
                'child:read',
                'child:update',
                'volunteer:read',
                'volunteer:update',
                'program:read',
                'event:create',
                'event:read',
                'event:update',
                'report:read',
            ],
        ],
        'donor' => [
            'name' => 'Donor',
            'permissions' => [
                'donation:create',
                'donation:read_own',
                'event:read',
                'program:read',
                'report:read',
            ],
        ],
        'volunteer' => [
            'name' => 'Volunteer',
            'permissions' => [
                'event:read',
                'event:register',
                'program:read',
                'volunteer:read_own',
                'volunteer:update_own',
                'volunteer:log_hours',
            ],
        ],
    ],

    'permissions' => [
        // Users
        'user:create' => 'Create user',
        'user:read' => 'Read users',
        'user:update' => 'Update user',
        'user:delete' => 'Delete user',
        
        // Donations
        'donation:create' => 'Create donation',
        'donation:read' => 'Read donations',
        'donation:read_own' => 'Read own donations',
        'donation:update' => 'Update donation',
        'donation:delete' => 'Delete donation',
        'donation:export' => 'Export donations',
        
        // Children
        'child:create' => 'Create child',
        'child:read' => 'Read children',
        'child:update' => 'Update child',
        'child:delete' => 'Delete child',
        
        // Volunteers
        'volunteer:create' => 'Register volunteer',
        'volunteer:read' => 'Read volunteers',
        'volunteer:read_own' => 'Read own profile',
        'volunteer:update' => 'Update volunteer',
        'volunteer:update_own' => 'Update own profile',
        'volunteer:log_hours' => 'Log hours',
        'volunteer:delete' => 'Delete volunteer',
        
        // Programs
        'program:create' => 'Create program',
        'program:read' => 'Read programs',
        'program:update' => 'Update program',
        'program:delete' => 'Delete program',
        
        // Events
        'event:create' => 'Create event',
        'event:read' => 'Read events',
        'event:update' => 'Update event',
        'event:delete' => 'Delete event',
        'event:register' => 'Register for event',
        
        // Reports
        'report:create' => 'Create report',
        'report:read' => 'Read reports',
        'report:export' => 'Export reports',
        
        // Settings
        'settings:manage' => 'Manage settings',
    ],
];
