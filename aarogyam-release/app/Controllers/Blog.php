<?php
namespace App\Controllers;

use App\Models\BlogModel;

class Blog extends BaseController
{
    public function index()
    {
        $blogs = (new BlogModel())->where('published',1)->orderBy('id','DESC')->paginate(6, 'blogs');
        return view('blog/index', [
            'seo_title' => 'Journal · Ayurveda articles · '.setting('site.name'),
            'seo_desc'  => 'Ayurvedic wellness articles, seasonal detox tips, and Panchkarma insights from the Kesav Aarogyam journal.',
            'blogs' => $blogs, 'pager' => (new BlogModel())->pager,
        ]);
    }

    public function show(string $slug)
    {
        $post = (new BlogModel())->where('slug', $slug)->first();
        if (! $post) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $more = (new BlogModel())->where('id !=', $post['id'])->where('published',1)->orderBy('id','DESC')->findAll(3);
        $schema = [
            '@context'=>'https://schema.org','@type'=>'Article',
            'headline'=>tr_field($post,'title'),
            'author'=>['@type'=>'Person','name'=>$post['author']],
            'datePublished'=>date('c', strtotime($post['created_at'])),
            'dateModified'=>date('c', strtotime($post['updated_at'])),
            'description'=>strip_tags(tr_field($post,'excerpt')),
            'publisher'=>['@type'=>'Organization','name'=>setting('site.name')],
        ];
        return view('blog/show', [
            'seo_title' => tr_field($post,'title').' · '.setting('site.name'),
            'seo_desc'  => strip_tags(tr_field($post,'excerpt')),
            'seo_type'  => 'article',
            'seo_schema'=> $schema,
            'post' => $post, 'more' => $more,
        ]);
    }
}
