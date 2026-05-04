<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AntiFormController extends BaseController
{
    public function index()
    {
        return view('anti_form');
    }

    public function submit()
    {
        $name = $this->request->getPost('name');
        return view('anti_result', ['name' => $name]);
    }
}
