<?php
namespace App\Controllers;

use App\Models\DoctorModel;

class Doctors extends BaseController
{
    public function index()
    {
        return view('doctors/index', [
            'title' => lang('App.section.doctors'),
            'doctors' => (new DoctorModel())->where('is_active',1)->findAll(),
        ]);
    }

    public function show(string $slug)
    {
        $d = (new DoctorModel())->where('slug', $slug)->first();
        if (! $d) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('doctors/show', ['title' => $d['name'], 'doctor' => $d]);
    }
}
