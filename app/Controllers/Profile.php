<?php

namespace App\Controllers;

class Profile extends BaseController
{
    protected $helpers = ['url'];

    public function index(): string
    {
        $data = [
            'activePage' => 'profile',
            'pageTitle'  => "Company Profile | Jero &amp; Vonn's Six Star Hotel",
        ];

        return view('profile', $data);
    }
}
