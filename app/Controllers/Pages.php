<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Pages extends BaseController
{
    public function about(): string
    {
        $data = [
            'title' => 'About Us',
            'name'  => 'สมชาย'
        ];
        return view('about', $data);
    }
    public function show($id)
    {
        return "User ID: " . $id;
    }

    public function contact()
    {
        $data = [
            'title' => 'Contact',
        ];
        return view('contact', $data);
    }
}
