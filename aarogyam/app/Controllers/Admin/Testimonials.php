<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TestimonialModel;

class Testimonials extends BaseController
{
    public function index() { return view('admin/testimonials/index',['title'=>'Testimonials','items'=>(new TestimonialModel())->orderBy('id','DESC')->findAll()]); }
    public function create() { return view('admin/testimonials/form',['title'=>'New Testimonial']); }
    public function store()
    {
        $data = $this->request->getPost();
        $data['is_active'] = 1;
        (new TestimonialModel())->insert($data);
        return redirect()->to('/admin/testimonials')->with('success','Added');
    }
    public function delete(int $id) { (new TestimonialModel())->delete($id); return redirect()->to('/admin/testimonials')->with('success','Deleted'); }
}
