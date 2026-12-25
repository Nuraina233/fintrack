<?php

namespace app\Controllers\Auth;
use App\Controllers\BaseController;
use App\Models\Auth\HomeModel;
use App\Models\Api\TransdbModel;

class Home extends BaseController
{
    protected $home;
    protected $transdb;

    public function __construct()
    {
        $this->home = new HomeModel();
        $this->transdb = new TransdbModel();
    }

    // public function index()
    // {
    //     // session()->destroy();

    //     if (!session()->get('isLoggedIn')) {
    //         redirect()->to('/login')->send();
    //         exit;
    //     }

    //     return redirect()->to('/dashboard');
    // }

    public function login()
    {
        // Already logged in? Go to dashboard.
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function authenticate()
    {
        $postData = $this->request->getPost();

        $dataLogin = [
            'identity' => trim($postData['identity'] ?? ''),
            'password' => $postData['password'] ?? ''
        ];

        // Authenticate user
        $login = $this->home->login($dataLogin);

        if (empty($login)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid username/email or password.');
        }

        $uaId = $login->ua_id;

        // Regenerate session ID after successful authentication
        session()->regenerate(true);

        $sessionId = session()->session_id;

        // Get sidebar menus
        $menus = getSidebarMenus($uaId);

        // Set user session
        session()->set([
            'ua_id'         => $uaId,
            'urr_id'        => $login->urr_id,
            'username'      => $login->username,
            'email'         => $login->email,
            'sidebar_menus' => $menus,
            'isLoggedIn'    => true,
        ]);

        // Audit trail
        $existingSession = get_session($sessionId);

        if (!empty($existingSession)) {

            $param = [
                'date_modified' => date('Y-m-d H:i:s')
            ];

            $this->transdb->updates(
                'audit_trail_access',
                'session',
                $sessionId,
                $param
            );

        } else {

            $param = [
                'session' => $sessionId,
                'ua_id'   => $uaId,
                'urr_id'  => $login->urr_id,
                'action'  => 'LogIn',
                'login'   => date('Y-m-d H:i:s')
            ];

            $this->transdb->inserts('audit_trail_access', $param);
        }

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }
}