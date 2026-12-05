<?php

return [

    'actions' => [
        'view'    => 'عرض',
        'create'  => 'إضافة',
        'update'  => 'تعديل',
        'delete'  => 'حذف',
        'print'   => 'طباعة',
        'export'  => 'تصدير',
    ],

    'groups' => [
        'المراسلات'       => 'fa-envelope-open-text',
        'الموارد البشرية' => 'fa-users',
        'التواصل'         => 'fa-comments',
        'المخازن'         => 'fa-warehouse',
        'التقارير'        => 'fa-chart-bar',
        'النظام'          => 'fa-gear',
    ],

    'group_aliases' => [
        'الموارد البشرية' => 'الموارد البشرية',
        'المخازن'         => 'المخازن',
        'التقارير'        => 'التقارير',
    ],

    'contextual' => [
        'إضافة' => 'create',
        'تعديل' => 'update',
        'حذف'   => 'delete',
        'طباعة' => 'print',
    ],

    'owner_user_id' => 1,
    'owner_only' => [],
    'either' => [],
    'owner_routes' => [],
    'specials' => [],

    'public' => [
        'dashboard', 'home', 'logout', 'login',
        'password.*', 'verification.*', 'password.confirm', 'uri:confirm-password',
        'profile.edit', 'profile.update', 'profile.destroy',
        'appearance.index',
        'notifications.unread.count',
        'reminders.*',
        'pwa.*', 'push.*',
        'impersonation.*',
        'files.media', 'files.signed', 'attachment.download', 'attachments.open',
        'uri:manifest.webmanifest', 'uri:sw.js',
    ],

    'modules' => [

        'correspondence' => [
            'label' => 'المراسلات (وارد / صادر / CC)',
            'group' => 'المراسلات',
            'actions' => ['view', 'create', 'update', 'print'],
            'controllers' => ['DocumentController', 'ReplyController'],
            'routes' => [
                'documents.inbox', 'documents.sent', 'documents.cc', 'documents.archive',
                'documents.show', 'documents.show.*', 'documents.print', 'documents.reply',
                'attachment.download', 'documents.create',
            ],
            'overrides' => [
                'documents.create' => 'view',
                'documents.reply' => 'update',
                '@store' => 'update',
            ],
            'legacy' => [],
            'convert_from' => [],
        ],

        'memos' => [
            'label' => 'المذكرة الداخلية',
            'group' => 'المراسلات',
            'actions' => ['create', 'print'],
            'controllers' => ['Documents\\MemoController'],
            'routes' => ['documents.memo.*', 'documents.show.memo'],
            'legacy' => [],
        ],

        'hr' => [
            'label' => 'وثائق الموارد البشرية',
            'group' => 'الموارد البشرية',
            'actions' => ['create', 'print'],
            'routes' => ['hr.*'],
            'overrides' => [
                'hr.*' => 'create',
            ],
            'legacy' => [
                'الموارد' => ['view', 'create'],
            ],
            'convert_from' => ['الموارد'],
        ],

        'chat' => [
            'label' => 'غرف المحادثة',
            'group' => 'التواصل',
            'actions' => ['create', 'update', 'delete'],
            'controllers' => ['ChatRoomController'],
            'routes' => ['chat.rooms.*'],
            'overrides' => [
                'chat.rooms.store' => 'create',
                'chat.rooms.create' => 'create',
                'chat.rooms.send' => 'update',
                'chat.rooms.members' => 'update',
                'chat.rooms.extend' => 'update',
                'chat.rooms.close' => 'delete',
            ],
            'legacy' => [],
        ],

        'books' => [
            'label' => 'الدفاتر والسيريال',
            'group' => 'المخازن',
            'actions' => ['create', 'update', 'delete', 'print', 'export'],
            'controllers' => ['BookTypeController', 'BookTransactionController', 'BookReturnController'],
            'routes' => ['book-types.*', 'book-transactions.*', 'book-returns.*'],
            'legacy' => [
                'المخازن' => ['view', 'create', 'update', 'delete', 'print'],
            ],
            'convert_from' => ['المخازن', 'المدير'],
        ],

        'reports' => [
            'label' => 'التقارير',
            'group' => 'التقارير',
            'actions' => ['print', 'export'],
            'controllers' => ['ReportsController'],
            'routes' => ['reports.*'],
            'legacy' => [
                'التقارير' => 'view',
            ],
            'convert_from' => ['التقارير', 'المدير'],
        ],

        'users' => [
            'label' => 'المستخدمون',
            'group' => 'النظام',
            'actions' => ['create', 'update'],
            'controllers' => ['UserController', 'Auth\\RegisteredUserController'],
            'routes' => ['users.*', 'register'],
            'overrides' => [
                'register' => 'create',
                'uri:register' => 'create',
            ],
            'legacy' => [
                'المدير' => ['view', 'update'],
                'منظومة' => ['view', 'create'],
            ],
            'convert_from' => ['المدير', 'منظومة'],
        ],

        'profiles' => [
            'label' => 'الملفات الرسمية للموظفين',
            'group' => 'النظام',
            'actions' => ['update'],
            'controllers' => ['UserProfileController'],
            'routes' => ['profiles.*'],
            'legacy' => [
                'المدير' => ['view', 'update'],
            ],
            'convert_from' => ['المدير'],
        ],

        'permissions' => [
            'label' => 'إدارة الصلاحيات',
            'group' => 'النظام',
            'actions' => ['update'],
            'controllers' => ['PermissionController'],
            'routes' => ['permissions.*'],
            'legacy' => [
                'منظومة' => ['view', 'update'],
            ],
            'convert_from' => ['منظومة'],
        ],

        'overview' => [
            'label' => 'نظرة الإدارة على الوثائق',
            'group' => 'النظام',
            'actions' => [],
            'controllers' => ['Admin\\DocumentOverviewController'],
            'routes' => ['admin.documents.*'],
            'legacy' => [
                'المدير' => 'view',
            ],
            'convert_from' => ['المدير'],
        ],
    ],
];
