<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class LoginController extends BaseController
{
    public function index()
    {
        $session = session();

        if ($session->get('logged_in')) {
            return redirect()->to('/organization-hierarchy');;
        }

        return view('auth/login');
    }

    public function authenticate(): RedirectResponse
    {
        $session = session();

        if ($session->get('logged_in')) {
            return redirect()->to('/organization-hierarchy');;
        }

        $validation = service('validation');
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $validation->setRules($rules)->run($this->request->getPost())) {
            return redirect()->back()->withInput(['email' => $this->request->getPost('email')])->with('error', 'Invalid email or password.');
        }

        $email = $this->request->getPost('email', FILTER_SANITIZE_EMAIL);
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->findUserByEmail($email);

        if ($user && password_verify($password, $user['password'] ?? '')) {
            $session->set([
                'user_id'    => $user['id'],
                'email'      => $user['email'],
                'first_name' => $user['first_name'] ?? '',
                'last_name'  => $user['last_name'] ?? '',
                'role_id'    => $user['role_id'],
                'logged_in'  => true,
            ]);

            return redirect()->to('/organization-hierarchy');;
        }

        return redirect()->back()->withInput(['email' => $email])->with('error', 'Invalid email or password.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
