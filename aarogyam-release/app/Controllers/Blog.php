<?php
namespace App\Controllers;

use App\Models\BlogModel;

class Blog extends BaseController
{
    public function index()
    {
        $blogs = (new BlogModel())->where('published',1)->orderBy('id','DESC')->paginate(6, 'blogs');
        return view('blog/index', [
            'title' => lang('App.section.blog'),
            'blogs' => $blogs,
            'pager' => (new BlogModel())->pager,
        ]);
    }

    public function show(string $slug)
    {
        $post = (new BlogModel())->where('slug', $slug)->first();
        if (! $post) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $more = (new BlogModel())->where('id !=', $post['id'])->where('published',1)->orderBy('id','DESC')->findAll(3);
        return view('blog/show', ['title' => tr_field($post,'title'), 'post' => $post, 'more' => $more]);
    }
}
