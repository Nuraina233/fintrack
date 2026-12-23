<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        $data = [];
        $this->member('dashboard/index', $data);
    }
}