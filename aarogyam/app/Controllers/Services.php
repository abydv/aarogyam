<?php
namespace App\Controllers;

use App\Models\ServiceModel;

class Services extends BaseController
{
    public function index()
    {
        $category = $this->request->getGet('cat');
        $q = (new ServiceModel())->where('is_active',1);
        if ($category) $q->where('category', $category);
        $services = $q->orderBy('id')->findAll();

        return view('services/index', [
            'seo_title' => lang('App.section.services').' · '.setting('site.name'),
            'seo_desc'  => 'Explore Panchkarma and Naturopathy therapies at Kesav Aarogyam: Shirodhara, Nasyam, Basti, Raktamokshana, Mud Bath and more.',
            'services' => $services, 'category' => $category,
        ]);
    }

    public function show(string $slug)
    {
        $service = (new ServiceModel())->where('slug', $slug)->first();
        if (! $service) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $related = (new ServiceModel())->where('category', $service['category'])
            ->where('id !=', $service['id'])->where('is_active',1)->findAll(4);

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'MedicalTherapy',
            'name' => tr_field($service,'title'),
            'description' => strip_tags(tr_field($service,'short')),
            'medicineSystem' => 'Ayurvedic',
            'provider' => ['@type'=>'MedicalOrganization','name'=>setting('site.name')],
            'offers' => [
                '@type'=>'Offer','price'=>(float)$service['price'],
                'priceCurrency'=>setting('site.currency','INR'),
            ],
        ];

        return view('services/show', [
            'seo_title' => tr_field($service,'title').' · '.setting('site.name'),
            'seo_desc'  => strip_tags(tr_field($service,'short')),
            'seo_schema'=> $schema,
            'service' => $service, 'related' => $related,
        ]);
    }
}
