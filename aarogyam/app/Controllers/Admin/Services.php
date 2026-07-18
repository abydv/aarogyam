<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;

class Services extends BaseController
{
    protected function slugify(string $s): string {
        $s = trim($s); $s = strtolower(preg_replace('/[^a-zA-Z0-9]+/','-',$s));
        return trim($s,'-') ?: uniqid('svc');
    }

    public function index()
    {
        return view('admin/services/index', ['title'=>'Services', 'items'=>(new ServiceModel())->orderBy('id')->findAll()]);
    }

    public function create()
    {
        return view('admin/services/form', ['title'=>'New Service','item'=>null]);
    }

    public function store()
    {
        $data = $this->request->getPost();
        $data['slug'] = $data['slug'] ?? $this->slugify($data['title_en']);
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        (new ServiceModel())->insert($data);
        return redirect()->to('/admin/services')->with('success','Service created');
    }

    public function edit(int $id)
    {
        $item = (new ServiceModel())->find($id);
        return view('admin/services/form', ['title'=>'Edit Service','item'=>$item]);
    }

    public function update(int $id)
    {
        $data = $this->request->getPost();
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        (new ServiceModel())->update($id, $data);
        return redirect()->to('/admin/services')->with('success','Service updated');
    }

    public function delete(int $id)
    {
        (new ServiceModel())->delete($id);
        return redirect()->to('/admin/services')->with('success','Service deleted');
    }
}
