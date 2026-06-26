<?php

namespace App\Controllers;

class Contact extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Contact Us - Tech Company',
        ];

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'name'    => 'required|min_length[3]',
                'email'   => 'required|valid_email',
                'message' => 'required|min_length[10]',
            ];

            if ($this->validate($rules)) {
                // Process contact form (e.g., send email, save to DB)
                // For now just set a success message
                session()->setFlashdata('success', 'Your message has been sent. We will get back to you shortly.');
                return redirect()->to('/contact');
            }

            $data['validation'] = $this->validator;
        }

        return view('pages/contact', $data);
    }
}
