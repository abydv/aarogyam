<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BannerModel;

class Banners extends BaseController
{
    public function index() { return view('admin/banners/index',['title'=>'Homepage Banners','items'=>(new BannerModel())->orderBy('sort_order')->findAll()]); }
    public function create() { return view('admin/banners/form',['title'=>'New Banner','item'=>null]); }
    public function store() {
        $data = $this->request->getPost();
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        (new BannerModel())->insert($data);
        return redirect()->to('/admin/banners')->with('success','Banner created');
    }
    public function edit(int $id) { return view('admin/banners/form',['title'=>'Edit Banner','item'=>(new BannerModel())->find($id)]); }
    public function update(int $id) {
        $data = $this->request->getPost();
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        (new BannerModel())->update($id, $data);
        return redirect()->to('/admin/banners')->with('success','Banner updated');
    }
    public function delete(int $id) { (new BannerModel())->delete($id); return redirect()->to('/admin/banners')->with('success','Deleted'); }
}
