<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AppointmentModel;
use App\Models\UserModel;
use App\Models\ContactModel;
use App\Models\ServiceModel;
use App\Models\BlogModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $am = new AppointmentModel();
        $data = [
            'title' => 'Admin Dashboard',
            'stats' => [
                'appointments' => $am->countAll(),
                'pending' => $am->where('status','pending')->countAllResults(),
                'confirmed' => $am->where('status','confirmed')->countAllResults(),
                'completed' => $am->where('status','completed')->countAllResults(),
                'users' => (new UserModel())->where('role','patient')->countAllResults(),
                'contacts' => (new ContactModel())->where('is_read',0)->countAllResults(),
                'services' => (new ServiceModel())->countAll(),
                'blogs' => (new BlogModel())->countAll(),
            ],
            'recent' => $am->orderBy('id','DESC')->findAll(10),
        ];
        return view('admin/dashboard', $data);
    }
}
