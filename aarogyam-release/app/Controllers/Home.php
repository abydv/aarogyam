<?php
namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\DoctorModel;
use App\Models\BlogModel;
use App\Models\TestimonialModel;
use App\Models\BannerModel;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'banners' => (new BannerModel())->where('is_active',1)->orderBy('sort_order')->findAll(),
            'services' => (new ServiceModel())->where('is_active',1)->orderBy('id')->findAll(8),
            'doctors' => (new DoctorModel())->where('is_active',1)->findAll(3),
            'blogs' => (new BlogModel())->where('published',1)->orderBy('id','DESC')->findAll(3),
            'testimonials' => (new TestimonialModel())->where('is_active',1)->orderBy('id','DESC')->findAll(6),
            'seo_title' => setting('seo.title'),
            'seo_desc'  => setting('seo.description'),
            'seo_keywords' => setting('seo.keywords'),
        ];
        return view('home/index', $data);
    }

    public function about()
    {
        return view('home/about', [
            'seo_title' => setting_lang('about.title') . ' · ' . setting('site.name'),
            'seo_desc'  => setting_lang('about.body'),
        ]);
    }

    public function gallery()
    {
        $images = [
            '2020-08-08_03-56-17_UTC_5.jpg','2020-06-16_16-53-04_UTC_2.jpg','2020-08-16_02-23-25_UTC.jpg',
            '2020-07-12_04-38-48_UTC_1.jpg','2020-07-08_03-46-52_UTC_3.jpg','2020-08-15_15-26-20_UTC_3.jpg',
            '2020-08-15_15-26-20_UTC_1.jpg','2020-03-24_04-47-00_UTC_2.jpg','2020-08-12_03-52-05_UTC.jpg',
            '2020-08-08_03-56-17_UTC_3.jpg','2020-07-30_15-42-13_UTC.jpg','2020-07-12_04-38-48_UTC_2.jpg',
        ];
        return view('home/gallery', [
            'seo_title' => 'Gallery · '.setting('site.name'),
            'seo_desc'  => 'Photo gallery from Kesav Aarogyam Naturopathy & Panchkarma Center — treatments, therapies, ambience.',
            'images' => $images,
        ]);
    }

    public function testimonials()
    {
        return view('home/testimonials', [
            'seo_title' => 'Testimonials · '.setting('site.name'),
            'seo_desc'  => 'Read what our patients say after their Panchkarma and Ayurvedic therapies at Kesav Aarogyam.',
            'items' => (new TestimonialModel())->where('is_active',1)->orderBy('id','DESC')->findAll(),
        ]);
    }

    public function switchLang(string $lang)
    {
        if (in_array($lang, ['en','hi'], true)) session()->set('locale', $lang);
        return redirect()->back();
    }
}
