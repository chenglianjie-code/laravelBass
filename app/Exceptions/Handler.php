<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        // （上报/记录）：决定这个错要不要写进 laravel.log 日志或发报警。
        $this->reportable(function (Throwable $e) {
            //
        });
        // 全局拦截 403 无权限异常（等价于前端的全局响应错误拦截器）
        $this->renderable(function (AccessDeniedHttpException $e, $request) {
            // 只拦截 /api/* 接口请求，不影响 Web 端页面
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => '权限不足，无法执行此操作',
                ], 403);
            }
        });
    }
}
