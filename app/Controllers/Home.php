<?php

namespace App\Controllers;

class Home extends BaseController
{
    protected $helpers = ['url'];

    public function index(): string
    {
        $data = [
            'activePage' => 'home',
            'pageTitle'  => "Home | Jero &amp; Vonn's Six Star Hotel",
        ];

        return view('home', $data);
    }
}
