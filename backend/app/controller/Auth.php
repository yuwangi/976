<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\model\User;
use think\Request;
use think\Response;

class Auth extends BaseController
{
    /**
     * 显示登录页面
     */
    public function login()
    {
        return view('auth/login');
    }

    /**
     * 处理登录请求
     */
    public function doLogin(Request $request): Response
    {
        $username = $request->post('username');
        $password = $request->post('password');

        if (empty($username) || empty($password)) {
            return json(['code' => 400, 'msg' => '用户名和密码不能为空']);
        }

        $user = User::where('username', $username)->find();

        if (!$user || !$user->checkPassword($password)) {
            return json(['code' => 401, 'msg' => '用户名或密码错误']);
        }

        // 设置会话
        session('user_id', $user->id);
        session('username', $user->username);

        return json(['code' => 200, 'msg' => '登录成功', 'redirect' => '/admin']);
    }

    /**
     * 显示注册页面
     */
    public function register()
    {
        return view('auth/register');
    }

    /**
     * 处理注册请求
     */
    public function doRegister(Request $request): Response
    {
        $username = $request->post('username');
        $password = $request->post('password');
        $confirmPassword = $request->post('confirm_password');

        if (empty($username) || empty($password)) {
            return json(['code' => 400, 'msg' => '用户名和密码不能为空']);
        }

        if ($password !== $confirmPassword) {
            return json(['code' => 400, 'msg' => '两次密码输入不一致']);
        }

        // 检查用户名是否已存在
        if (User::where('username', $username)->find()) {
            return json(['code' => 400, 'msg' => '用户名已存在']);
        }

        // 创建用户
        $user = User::create([
            'username' => $username,
            'password' => $password,
        ]);

        if ($user) {
            return json(['code' => 200, 'msg' => '注册成功', 'redirect' => '/login']);
        }

        return json(['code' => 500, 'msg' => '注册失败，请稍后重试']);
    }

    /**
     * 退出登录
     */
    public function logout()
    {
        session('user_id', null);
        session('username', null);
        return redirect('/login')->with('success', '已退出登录');
    }
}
