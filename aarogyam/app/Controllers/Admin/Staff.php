<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Staff extends BaseController
{
    public function index()
    {
        return view('admin/staff/index', [
            'title' => 'Staff Users',
            'items' => (new UserModel())->whereIn('role',['admin','editor','receptionist'])->orderBy('id')->findAll(),
        ]);
    }
    public function create() { return view('admin/staff/form',['title'=>'New Staff','item'=>null]); }
    public function store()
    {
        $data = $this->request->getPost();
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        if (!in_array($data['role'] ?? '', ['admin','editor','receptionist'], true)) $data['role'] = 'editor';
        (new UserModel())->insert($data);
        return redirect()->to('/admin/staff')->with('success','Staff user created');
    }
    public function edit(int $id) { return view('admin/staff/form',['title'=>'Edit Staff','item'=>(new UserModel())->find($id)]); }
    public function update(int $id)
    {
        $data = $this->request->getPost();
        if (!empty($data['password'])) $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        else unset($data['password']);
        if (!in_array($data['role'] ?? '', ['admin','editor','receptionist'], true)) $data['role'] = 'editor';
        (new UserModel())->update($id, $data);
        return redirect()->to('/admin/staff')->with('success','Staff updated');
    }
    public function delete(int $id)
    {
        $u = (new UserModel())->find($id);
        if ($u && $u['email'] === 'admin@aarogyamnaturopathy.in') {
            return redirect()->back()->with('error','Cannot delete primary admin');
        }
        (new UserModel())->delete($id);
        return redirect()->to('/admin/staff')->with('success','Deleted');
    }
}
