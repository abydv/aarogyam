<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogModel;

class Blogs extends BaseController
{
    protected function slugify(string $s): string {
        $s = trim($s); $s = strtolower(preg_replace('/[^a-zA-Z0-9]+/','-',$s));
        return trim($s,'-') ?: uniqid('post');
    }

    public function index()
    {
        return view('admin/blogs/index', ['title'=>'Blog Posts','items'=>(new BlogModel())->orderBy('id','DESC')->findAll()]);
    }
    public function create() { return view('admin/blogs/form',['title'=>'New Post','item'=>null]); }
    public function store()
    {
        $data = $this->request->getPost();
        $data['slug'] = $data['slug'] ?: $this->slugify($data['title_en']);
        $data['published'] = isset($data['published']) ? 1 : 0;
        (new BlogModel())->insert($data);
        return redirect()->to('/admin/blogs')->with('success','Post created');
    }
    public function edit(int $id) { return view('admin/blogs/form',['title'=>'Edit Post','item'=>(new BlogModel())->find($id)]); }
    public function update(int $id)
    {
        $data = $this->request->getPost();
        $data['published'] = isset($data['published']) ? 1 : 0;
        (new BlogModel())->update($id, $data);
        return redirect()->to('/admin/blogs')->with('success','Post updated');
    }
    public function delete(int $id) { (new BlogModel())->delete($id); return redirect()->to('/admin/blogs')->with('success','Deleted'); }
}
