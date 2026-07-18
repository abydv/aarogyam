<?php
namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\DoctorModel;
use App\Models\BlogModel;
use App\Models\TestimonialModel;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'services' => (new ServiceModel())->where('is_active',1)->orderBy('id')->findAll(8),
            'doctors' => (new DoctorModel())->where('is_active',1)->findAll(3),
            'blogs' => (new BlogModel())->where('published',1)->orderBy('id','DESC')->findAll(3),
            'testimonials' => (new TestimonialModel())->where('is_active',1)->orderBy('id','DESC')->findAll(6),
            'title' => lang('App.siteName'),
        ];
        return view('home/index', $data);
    }

    public function about()
    {
        return view('home/about', ['title' => lang('App.nav.about')]);
    }

    public function gallery()
    {
        $images = [
            '2020-08-08_03-56-17_UTC_5.jpg','2020-06-16_16-53-04_UTC_2.jpg','2020-08-16_02-23-25_UTC.jpg',
            '2020-07-12_04-38-48_UTC_1.jpg','2020-07-08_03-46-52_UTC_3.jpg','2020-08-15_15-26-20_UTC_3.jpg',
            '2020-08-15_15-26-20_UTC_1.jpg','2020-03-24_04-47-00_UTC_2.jpg','2020-08-12_03-52-05_UTC.jpg',
            '2020-08-08_03-56-17_UTC_3.jpg','2020-07-30_15-42-13_UTC.jpg','2020-07-12_04-38-48_UTC_2.jpg',
        ];
        return view('home/gallery', ['title' => lang('App.section.gallery'), 'images' => $images]);
    }

    public function testimonials()
    {
        $t = (new TestimonialModel())->where('is_active',1)->orderBy('id','DESC')->findAll();
        return view('home/testimonials', ['title' => lang('App.section.testimonials'), 'items' => $t]);
    }

    public function switchLang(string $lang)
    {
        if (in_array($lang, ['en','hi'], true)) {
            session()->set('locale', $lang);
        }
        return redirect()->back();
    }
}
