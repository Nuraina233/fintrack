<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function __construct()
    {
        if (!session()->get('isLoggedIn')) {
            redirect()->to('/login')->send();
            exit;
        }
    }

    public function index()
    {
        $data = array_merge(
            $this->getCommonViewData(),
            [
                'title'       => 'Dashboard',
                'currentPage' => 'DASHBOARD',
            ]
        );
        log_message('debug', 'Dashboard data: ' .print_r($data, true));

        $this->member('dashboard/index', $data);
    }
}