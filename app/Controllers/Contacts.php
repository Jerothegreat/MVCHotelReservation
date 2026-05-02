<?php

namespace App\Controllers;

class Contacts extends BaseController
{
    protected $helpers = ['url'];

    public function index(): string
    {
        $data = [
            'activePage' => 'contacts',
            'pageTitle'  => "Contacts | Jero &amp; Vonn's Six Star Hotel",
        ];

        return view('contacts', $data);
    }
}
