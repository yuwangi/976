<?php
namespace app\controller;

use app\BaseController;
use app\model\Article;
use think\facade\View;

class Index extends BaseController
{
    public function index()
    {
        // 获取文章列表（分页）
        $articles = Article::order('created_at', 'desc')
            ->paginate([
                'list_rows' => 6,
                'query' => request()->param(),
            ]);

        // 动态变量输出
        View::assign([
            'title' => '多端适配响应式官网',
            'articles' => $articles,
            'year' => date('Y')
        ]);

        return View::fetch();
    }

    public function read($id)
    {
        $article = Article::find($id);
        if (!$article) {
            return redirect('/');
        }

        View::assign([
            'title' => $article->title . ' - 官网文章',
            'article' => $article,
            'year' => date('Y')
        ]);

        return View::fetch();
    }

    public function hello($name = 'ThinkPHP')
    {
        return 'hello,' . $name;
    }
}
