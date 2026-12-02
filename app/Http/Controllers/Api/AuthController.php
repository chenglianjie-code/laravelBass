<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException; // 引入验证异常类



class AuthController extends Controller
{
     // 注册接口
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
    // 登录接口
    public function login(Request $request){
        $validated  = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);
        Log::info('登录邮箱打印', ['email' => $validated['email']]);
          // 1. 按邮箱查找用户
        $user = User::where('email', $validated['email'])->first();
        Log::info('查出来的用户数据', ['user' => $user]);
        // 2. 校验用户是否存在 & 密码是否匹配
        if(!$user || !Hash::check($validated['password'], $user->password)){
            throw ValidationException::withMessages([
                'email' => '邮箱或密码错误',
            ]);
        }
        // 3. 签发 Sanctum Token
        $token = $user->createToken('nova-admin')->plainTextToken;
        return response()->json([
            'token'=>$token,
            'user'=>$user
        ]);
    }
    // 登出接口
    public function logout(Request $request){
          // 销毁当前请求使用的 Token
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => '已退出登录',
        ]);
    }

    
}
