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
        return view('services/index', [
            'title' => lang('App.section.services'),
            'services' => $q->orderBy('id')->findAll(),
            'category' => $category,
        ]);
    }

    public function show(string $slug)
    {
        $service = (new ServiceModel())->where('slug', $slug)->first();
        if (! $service) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $related = (new ServiceModel())->where('category', $service['category'])
            ->where('id !=', $service['id'])->where('is_active',1)->findAll(4);
        return view('services/show', [
            'title' => tr_field($service,'title'),
            'service' => $service, 'related' => $related,
        ]);
    }
}
