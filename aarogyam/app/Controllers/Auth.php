<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) return redirect()->to('/dashboard');
        return view('auth/login', ['title' => lang('App.auth.login')]);
    }

    public function doLogin()
    {
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');
        $user = (new UserModel())->verify($email, $password);
        if (! $user) return redirect()->back()->withInput()->with('error', lang('App.msg.invalid'));
        session()->set([
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'role' => $user['role'],
        ]);
        $redirect = session()->get('redirect_url');
        if (!$redirect) {
            $redirect = match ($user['role']) {
                'admin'        => '/admin',
                'editor'       => '/admin/blogs',
                'receptionist' => '/admin/appointments',
                default        => '/dashboard',
            };
        }
        session()->remove('redirect_url');
        return redirect()->to($redirect)->with('success', lang('App.msg.loggedIn'));
    }

    public function register()
    {
        if (session()->get('user_id')) return redirect()->to('/dashboard');
        return view('auth/register', ['title' => lang('App.auth.register')]);
    }

    public function doRegister()
    {
        $rules = [
            'name' => 'required|min_length[2]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'phone' => 'required|min_length[7]',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->request->getPost(['name','email','phone']);
        $data['password'] = password_hash((string)$this->request->getPost('password'), PASSWORD_DEFAULT);
        $data['role'] = 'patient';
        (new UserModel())->insert($data);
        return redirect()->to('/auth/login')->with('success', lang('App.msg.registered'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', lang('App.msg.loggedOut'));
    }
}
