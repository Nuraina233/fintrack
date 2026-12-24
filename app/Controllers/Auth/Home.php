<?php

namespace app\Controllers\Auth;
use App\Controllers\BaseController;
use App\Models\Auth\HomeModel;

class Home extends BaseController
{
    protected $home;

    public function __construct()
    {
        $this->home = new HomeModel();
    }

    public function index()
    {
        // session()->destroy();

        if (!session()->get('isLoggedIn')) {
            redirect()->to('/login')->send();
            exit;
        }
    }

    public function login()
    {
        // Already logged in? Go to dashboard.
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/home');
        }

        return view('auth/login');
    }

    public function authenticate()
    {
        // Temporary dummy user
        $uaId = 1;

        log_message('debug', 'Post: ' .print_r($this->request->getPost(), true));
        $postData = $this->request->getPost();

        $dataLogin = [
            'identity' => $postData['identity'],
            'password' => $postData['password']
        ];

        $login = $this->home->login($dataLogin);

        log_message('debug', 'GET SESSION: ' .print_r(session()->session_id, true));

        if(!empty($login)){
            if(get_session(session()->session_id))
            $param = [

            ];
        }



        $db = \Config\Database::connect();

        $user = $db->table('user_access')
            ->where('ua_id', $uaId)
            ->where('data_status', 1)
            ->get()
            ->getRowArray();

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Retrieve menus based on user's permissions
        $menus = getSidebarMenus($uaId);

        // Store dummy user information in session
        session()->set([
            'ua_id'         => $user['ua_id'],
            'username'      => $user['username'],
            'email'         => $user['email'],
            'sidebar_menus' => $menus,
            'isLoggedIn'    => true,
        ]);

        return redirect()->to('/home');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}