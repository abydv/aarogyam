<?php
namespace App\Controllers;

use App\Models\ContactModel;
use Config\Services;

class Contact extends BaseController
{
    public function index()
    {
        return view('contact/index', ['title' => lang('App.contact.title')]);
    }

    public function submit()
    {
        $data = $this->request->getPost(['name','email','phone','subject','message']);
        $rules = [
            'name' => 'required|min_length[2]',
            'email' => 'required|valid_email',
            'message' => 'required|min_length[10]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        (new ContactModel())->insert($data);

        // Send email notification (best-effort)
        try {
            $email = Services::email();
            $email->setFrom(env('email.fromEmail','noreply@example.com'), env('email.fromName','Aarogyam'));
            $email->setTo(env('email.adminEmail','admin@example.com'));
            $email->setSubject('New contact enquiry: ' . ($data['subject'] ?? 'Website'));
            $email->setMessage(view('emails/contact_admin', $data));
            $email->send();
        } catch (\Throwable $e) { log_message('error', $e->getMessage()); }

        return redirect()->to('/contact')->with('success', lang('App.msg.contactSent'));
    }
}
