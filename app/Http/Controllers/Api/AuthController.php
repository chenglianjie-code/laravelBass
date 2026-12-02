<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function register(Request $request){
        // 验证注册字段
        $validated = $request->validate([
            'name' => ['required', 'string', 'between:3,25','unique:users,name'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ],[
            'name.between' => '用户名必须介于 3 - 25 个字符之间',
             'name.unique' => '用户名已被占用，请重新填写。',
            'email.unique' => '邮箱已被注册，请更换邮箱。',
            'password.min' => '密码至少需要 8 个字符',
            'password.confirmed' => '两次输入的密码不一致',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // 生成token
        $token = $user->createToken('nova-admin')->plainTextToken;
        return response()->json([
            'token'=>$token,
            'user'=>$user
        ],201);
    }
}
