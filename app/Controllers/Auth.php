<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login(): string|RedirectResponse
    {
        $session = session();
        if ($session->get('logged_in')) {
            return $this->redirectAfterLogin((string) $session->get('role'));
        }

        return view('auth/login', [
            'pageTitle'  => 'Sign In - TECHSPHERE',
            'activePage' => 'login',
        ]);
    }

    public function attemptLogin(): RedirectResponse
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            return redirect()->to(site_url('login'))
                ->withInput()
                ->with('error', 'Please enter a valid email and password.');
        }

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        if ($user === null) {
            return redirect()->to(site_url('login'))
                ->withInput()
                ->with('error', 'User does not exist.');
        }

        if (!password_verify($password, $user['password_hash'])) {
            return redirect()->to(site_url('login'))
                ->withInput()
                ->with('error', 'Incorrect password.');
        }

        if ($user['status'] !== 'approved') {
            return redirect()->to(site_url('login'))
                ->withInput()
                ->with('error', 'Your reporter account is awaiting admin approval.');
        }

        $session = session();
        $session->regenerate(true);
        $session->set([
            'user_id'   => (int) $user['id'],
            'username'  => $user['username'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        return $this->redirectAfterLogin($user['role']);
    }

    public function register(): string|RedirectResponse
    {
        $session = session();
        if ($session->get('logged_in')) {
            return $this->redirectAfterLogin((string) $session->get('role'));
        }

        return view('auth/register', [
            'pageTitle'  => 'Join TechSphere - TECHSPHERE',
            'activePage' => 'register',
        ]);
    }

    public function attemptRegister(): RedirectResponse
    {
        $rules = [
            'username' => 'required|min_length[2]|max_length[100]|is_unique[users.username]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'    => 'required|min_length[6]|max_length[15]',
            'city'     => 'required|max_length[100]',
            'password' => 'required|min_length[8]',
            'role'     => 'required|in_list[visitor,reporter]',
        ];

        if (!$this->validate($rules)) {
            $errors = implode(' ', $this->validator->getErrors());
            return redirect()->to(site_url('register'))
                ->withInput()
                ->with('error', $errors ?: 'Invalid details. Please check your form.');
        }

        $role      = (string) $this->request->getPost('role');
        $status    = $role === 'reporter' ? 'pending' : 'approved';
        $userModel = new UserModel();

        $saved = $userModel->insert([
            'username'      => trim((string) $this->request->getPost('username')),
            'email'         => trim((string) $this->request->getPost('email')),
            'phone'         => trim((string) $this->request->getPost('phone')),
            'city'          => trim((string) $this->request->getPost('city')),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => $role,
            'status'        => $status,
        ]);

        if (!$saved) {
            return redirect()->to(site_url('register'))
                ->withInput()
                ->with('error', 'Registration failed. Please try again.');
        }

        $msg = $role === 'reporter'
            ? 'Account created! Awaiting admin approval before login.'
            : 'Registration successful! Please sign in.';

        return redirect()->to(site_url('login'))->with('success', $msg);
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(site_url('/'));
    }

    private function redirectAfterLogin(string $role): RedirectResponse
    {
        if ($role === 'reporter') {
            return redirect()->to(site_url('admin/articles'));
        }

        return redirect()->to(site_url('/'));
    }
}
