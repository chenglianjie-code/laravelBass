<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //  app()：Laravel 内置的全局助手函数，用来获取“服务容器”（可以理解为存放各种工具类实例的大管家）
        // 来自你刚装的 spatie/laravel-permission 扩展包。因为 Spatie 为了查询快，会把权限表缓存在内存/文件里，往表里灌新权限前必须先调这个方法清空旧缓存。
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        // config()：Laravel 内置的全局助手函数，用来读取 config/ 目录下的配置文件。
        // 传 'admin_permissions' 就会自动读取你刚创建的 config/admin_permissions.php 里 return 出来的数组；第二个参数 [] 是兜底默认值。
        foreach (config('admin_permissions', []) as $item) {
            // 因为配置文件嵌套了 3 层（模块 → 子分组 → 权限点），所以用 3 层 foreach 一层层剥开，拿到最里面的每一条 $perm。
            foreach ($item['children'] as $child) {
                foreach ($child['permissions'] as $permission) {
                    // ermission：来自 spatie/laravel-permission 的模型类，对应数据库的 permissions 表。
                    // firstOrCreate()：来自 Laravel Eloquent Model 基类的方法，意思是 “先按条件查一下有没有这条记录：有就直接跳过，没有就自动 INSERT 插入一条”——这样你以后重复执行 db:seed 也不会报重复数据错误。
                    Permission::firstOrCreate([
                        'name' => $permission['name'],
                        'guard_name' => 'web',
                    ]);
                }
            }

        }

    }
}
