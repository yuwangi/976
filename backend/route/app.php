<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
use think\facade\Route;

// 首页路由
Route::get('/', 'index/index');

// 文章详情
Route::get('read/:id', 'index/read');

// 用户认证路由
Route::get('login', 'auth/login');
Route::post('login', 'auth/doLogin');
Route::get('register', 'auth/register');
Route::post('register', 'auth/doRegister');
Route::get('logout', 'auth/logout');

// 后台管理路由组（需要登录）
Route::group('admin', function () {
    Route::get('/', 'admin/index');
    Route::get('articles', 'admin/articles');
    Route::get('article/create', 'admin/createArticle');
    Route::post('article/store', 'admin/storeArticle');
    Route::get('article/edit/:id', 'admin/editArticle');
    Route::post('article/update/:id', 'admin/updateArticle');
    Route::post('article/delete/:id', 'admin/deleteArticle');
})->middleware(\app\middleware\Auth::class);

// 测试路由
Route::get('think', function () {
    return 'hello,ThinkPHP8!';
});

Route::get('hello/:name', 'index/hello');
