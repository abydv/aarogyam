<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DoctorModel;

class Doctors extends BaseController
{
    protected function slugify(string $s): string {
        $s = strtolower(preg_replace('/[^a-zA-Z0-9]+/','-',trim($s)));
        return trim($s,'-') ?: uniqid('doc');
    }
    public function index() { return view('admin/doctors/index',['title'=>'Doctors','items'=>(new DoctorModel())->findAll()]); }
    public function create() { return view('admin/doctors/form',['title'=>'New Doctor','item'=>null]); }
    public function store()
    {
        $data = $this->request->getPost();
        $data['slug'] = $data['slug'] ?: $this->slugify($data['name']);
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        (new DoctorModel())->insert($data);
        return redirect()->to('/admin/doctors')->with('success','Doctor added');
    }
    public function edit(int $id) { return view('admin/doctors/form',['title'=>'Edit Doctor','item'=>(new DoctorModel())->find($id)]); }
    public function update(int $id)
    {
        $data = $this->request->getPost();
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        (new DoctorModel())->update($id, $data);
        return redirect()->to('/admin/doctors')->with('success','Doctor updated');
    }
    public function delete(int $id) { (new DoctorModel())->delete($id); return redirect()->to('/admin/doctors')->with('success','Deleted'); }
}
