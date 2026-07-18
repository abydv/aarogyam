<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Settings extends BaseController
{
    public function index()
    {
        return view('admin/settings/index', [
            'title' => 'Site Settings',
            'sections' => (new SettingModel())->bySection(),
        ]);
    }

    public function save()
    {
        $m = new SettingModel();
        foreach ((array) $this->request->getPost() as $key => $val) {
            if ($key === '_method' || $key === 'submit') continue;
            $m->put($key, is_array($val) ? implode(',', $val) : $val);
        }
        return redirect()->to('/admin/settings')->with('success','Settings saved.');
    }
}
