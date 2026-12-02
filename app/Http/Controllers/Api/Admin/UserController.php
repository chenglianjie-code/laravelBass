<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;


class UserController extends Controller
{  
    // 1. 用户列表（支持用户名/邮箱搜索、角色筛选、排序、分页）
    public function index(Request $request)
    {
        Log::info('用户列表查询参数', ['request' => $request]);

        // 白名单排序
        $sortBy = in_array($request->query('sort_by'), ['id', 'email', 'created_at'], true)
            ? $request->query('sort_by')
            : 'id';
        $sortOrder = $request->query('sort_order') === 'asc' ? 'asc' : 'desc';
              $perPage = min(max((int) $request->query('per_page', 10), 1), 100);

        $users = User::query()
            ->when($request->filled('name'), function ($q) use ($request) {
                $name = trim($request->query('name'));
                $q->where('name', 'like', "%{$name}%");
            })
            ->when($request->filled('email'), function ($q) use ($request) {
                $email = trim($request->query('email'));
                $q->where('email', 'like', "%{$email}%");
            }) 
            ->when($request->filled('role'), function ($q) use ($request) {
                $q->where('role', $request->query('role'));
            })
            ->orderBy($sortBy, $sortOrder)
            ->paginate($perPage);

        return response()->json($users);
    }

    // 2.创建用户
    public function store(Request $request){
       $validated = $request->validate([
          'name' => ['required', 'string', 'between:3,25', 'unique:users,name'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['nullable', Rule::in(['user', 'admin', 'super_admin'])],
            'introduction' => ['nullable', 'string', 'max:200'],
       ]);
       $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? 'user',
            'introduction' => $validated['introduction'] ?? null,
        ]);
        return response()->json($user, 201);
    }

    // 编辑用户
    public function update(Request $request, User $user){
               $validated = $request->validate([
            'name' => ['required', 'string', 'between:3,25', Rule::unique('users', 'name')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['nullable', Rule::in(['user', 'admin', 'super_admin'])],
            'introduction' => ['nullable', 'string', 'max:200'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'] ?? $user->role,
            'introduction' => $validated['introduction'] ?? null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return response()->json($user);
    }

       // 4. 删除单个用户
    public function destroy(User $user)
    {
        if ($user->role === 'super_admin') {
            return response()->json(['message' => '超级管理员不可删除'], 403);
        }

        $user->delete();

        return response()->json(['message' => '删除成功']);
    }

     // 5. 批量删除用户
    public function batchDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        User::whereIn('id', $validated['ids'])
            ->where('role', '!=', 'super_admin')
            ->delete();

        return response()->json(['message' => '批量删除成功']);
    }

}
