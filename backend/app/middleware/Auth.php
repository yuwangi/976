<?php
declare(strict_types=1);

namespace app\middleware;

use Closure;
use think\Request;
use think\Response;

class Auth
{
    /**
     * 处理请求
     *
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 检查用户是否登录
        if (!session('?user_id')) {
            // 未登录，重定向到登录页
            return redirect('/login')->with('error', '请先登录');
        }

        return $next($request);
    }
}
