<?php

return [
    [
        'key' => 'forum_content',
        'label' => '论坛内容（Web 端）',
        'children' => [
            [
                'key' => 'topics',
                'label' => '话题权限',
                'permissions' => [
                    ['name' => 'topics.view', 'label' => '查看话题'],
                    ['name' => 'topics.create', 'label' => '创建话题'],
                    ['name' => 'topics.update', 'label' => '更新话题'],
                    ['name' => 'topics.delete', 'label' => '删除话题'],
                ],
            ],
            [
                'key' => 'replies',
                'label' => '回复权限',
                'permissions' => [
                    ['name' => 'replies.create', 'label' => '回复话题'],
                    ['name' => 'replies.delete', 'label' => '删除回复'],
                ],
            ],
        ],
    ],
    [
        'key' => 'admin_system',
        'label' => '后台管理',
        'children' => [
            [
                'key' => 'users',
                'label' => '用户与角色',
                'permissions' => [
                    ['name' => 'users.view',   'label' => '查看用户'],
                    ['name' => 'users.create', 'label' => '创建用户'],
                    ['name' => 'users.edit',   'label' => '编辑用户'],
                    ['name' => 'users.delete', 'label' => '删除用户'],
                    ['name' => 'roles.manage', 'label' => '角色与授权管理'],
                ],
            ],
        ],
    ],
];
