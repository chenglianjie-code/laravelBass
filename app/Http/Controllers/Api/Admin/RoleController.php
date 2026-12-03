<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    // 获取分组权限树
    public function permissionTree()
    {
        return response()->json(config('admin_permissions', []));
    }

    // 角色列表
    public function index(Request $request)
    {
        // 前半段查数据库（到 get() 为止），后半段像 JS 一样 map 整理数据结构。
        // Role::query()：准备查询 roles 表。
        $roles = Role::query()
             // 只查 web 守卫下的角色。
            ->where('guard_name', 'web')
            // 顺便把每个角色关联的权限一起查出来（且只取 id 和 name 两列，节省流量）。
            ->with('permissions:id,name')
            // 如果前端搜了角色名，就追加 name LIKE '%xxx%' 条件。
            ->when($request->filled('name'), function ($q) use ($request) {
                $name = trim($request->query('name'));
                $q->where('name', 'like', "%{$name}%");
            })
            // 按 ID 倒序，新建的角色排在最上面。
            ->orderByDesc('id')
            // 真正向 MySQL 发出查询，拿到所有角色列表。
            ->get()
            // 和前端 JS 的 roles.map(role => ({ ... })) 完全一样，把每条数据转成前端需要的干净字段。
            ->map(function (Role $role) {
                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'permissions' => $role->permissions->pluck('name')->values(),
                    'created_at' => $role->created_at,
                ];
            });

        return response()->json($roles);
    }

    // 新增角色
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'between:2,30',
                Rule::unique('roles', 'name')->where('guard_name', 'web'),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);
        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        if (! empty($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return response()->json([
            'id' => $role->id,
            'name' => $role->name,
            'users_count' => 0,
            'permissions' => $role->permissions->pluck('name')->values(),
            'created_at' => $role->created_at,
        ], 201);

    }

    // 新增角色名称或授权
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'between:2,30',
                Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role->id),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);
        $role->update(['name' => $validated['name']]);
        if (array_key_exists('permissions', $validated)) {
            $role->syncPermissions($validated['permissions'] ?? []);
        }
        $role->load('permissions:id,name')->loadCount('users');

        return response()->json([
            'id' => $role->id,
            'name' => $role->name,
            'users_count' => $role->users_count,
            'permissions' => $role->permissions->pluck('name')->values(),
            'created_at' => $role->created_at,
        ]);
    }

    public function destroy(Role $role)
    {
        $role->delete();

        return response()->json(['message' => '删除成功']);
    }

    // 批量授权
    public function batchPermissions(Request $request)
    {
        $validated = $request->validate([
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => ['integer', 'exists:roles,id'],
            'permissions' => ['present', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $roles = Role::whereIn('id', $validated['role_ids'])->get();
        foreach ($roles as $role) {
            $role->syncPermissions($validated['permissions']);
        }

        return response()->json(['message' => '批量授权成功']);
    }
}
