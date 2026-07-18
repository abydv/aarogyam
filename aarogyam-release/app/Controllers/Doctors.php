<?php
namespace App\Controllers;

use App\Models\DoctorModel;

class Doctors extends BaseController
{
    public function index()
    {
        return view('doctors/index', [
            'seo_title' => 'Our Vaidyas · '.setting('site.name'),
            'seo_desc'  => 'Meet the qualified BAMS Ayurveda doctors at Kesav Aarogyam Naturopathy & Panchkarma Center.',
            'doctors' => (new DoctorModel())->where('is_active',1)->findAll(),
        ]);
    }

    public function show(string $slug)
    {
        $d = (new DoctorModel())->where('slug', $slug)->first();
        if (! $d) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => 'Physician',
            'name'     => $d['name'],
            'medicalSpecialty' => $d['specialty'],
            'description' => strip_tags(tr_field($d,'bio')),
            'worksFor' => ['@type'=>'MedicalOrganization','name'=>setting('site.name')],
        ];
        return view('doctors/show', [
            'seo_title' => $d['name'].' · '.setting('site.name'),
            'seo_desc'  => strip_tags(tr_field($d,'bio')),
            'seo_schema'=> $schema, 'doctor' => $d,
        ]);
    }
}
