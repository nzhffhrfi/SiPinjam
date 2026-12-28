<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view(session()->get('user_id') ? 'dashboard' : 'login');
    }
}
