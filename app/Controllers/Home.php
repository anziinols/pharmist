<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Pharmist - Pharmaceutical Management Information System'
        ];

        return view('landing', $data);
    }
}
