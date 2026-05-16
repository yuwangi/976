<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\model\Article;
use think\Request;
use think\Response;

class Admin extends BaseController
{
    /**
     * 后台首页
     */
    public function index()
    {
        $username = session('username');
        return view('admin/index', ['username' => $username]);
    }

    /**
     * 文章列表
     */
    public function articles(Request $request)
    {
        $page = $request->get('page', 1);
        $pageSize = 10;

        $articles = Article::order('created_at', 'desc')
            ->paginate([
                'list_rows' => $pageSize,
                'page' => $page,
            ]);

        return view('admin/articles', ['articles' => $articles]);
    }

    /**
     * 创建文章页面
     */
    public function createArticle()
    {
        return view('admin/create_article');
    }

    /**
     * 保存新文章
     */
    public function storeArticle(Request $request): Response
    {
        $title = $request->post('title');
        $content = $request->post('content');

        if (empty($title) || empty($content)) {
            return json(['code' => 400, 'msg' => '标题和内容不能为空']);
        }

        $article = Article::create([
            'title' => $title,
            'content' => $content,
        ]);

        if ($article) {
            return json(['code' => 200, 'msg' => '文章创建成功', 'redirect' => '/admin/articles']);
        }

        return json(['code' => 500, 'msg' => '创建失败']);
    }

    /**
     * 编辑文章页面
     */
    public function editArticle(int $id)
    {
        $article = Article::find($id);

        if (!$article) {
            return redirect('/admin/articles')->with('error', '文章不存在');
        }

        return view('admin/edit_article', ['article' => $article]);
    }

    /**
     * 更新文章
     */
    public function updateArticle(Request $request, int $id): Response
    {
        $article = Article::find($id);

        if (!$article) {
            return json(['code' => 404, 'msg' => '文章不存在']);
        }

        $title = $request->post('title');
        $content = $request->post('content');

        if (empty($title) || empty($content)) {
            return json(['code' => 400, 'msg' => '标题和内容不能为空']);
        }

        $article->title = $title;
        $article->content = $content;

        if ($article->save()) {
            return json(['code' => 200, 'msg' => '更新成功', 'redirect' => '/admin/articles']);
        }

        return json(['code' => 500, 'msg' => '更新失败']);
    }

    /**
     * 删除文章
     */
    public function deleteArticle(int $id): Response
    {
        $article = Article::find($id);

        if (!$article) {
            return json(['code' => 404, 'msg' => '文章不存在']);
        }

        if ($article->delete()) {
            return json(['code' => 200, 'msg' => '删除成功']);
        }

        return json(['code' => 500, 'msg' => '删除失败']);
    }
}
