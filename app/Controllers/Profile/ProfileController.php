<?php


namespace App\Controllers\Profile;

use App\Controllers\BaseController;
use App\Models\Profile\UserProfileModel;
use App\Models\Profile\UserAccessModel;

class ProfileController extends BaseController
{
    protected UserProfileModel $profile;
    protected UserAccessModel $access;

    public function __construct()
    {
        $this->profile = new UserProfileModel();
        $this->access = new UserAccessModel();
    }

    /**
     * Display profile.
     */
    public function index()
    {
        $uaId = (int) session()->get('ua_id');

        if (!$uaId) {
            return redirect()->to('/login');
        }

        $profile = $this->profile->getProfile($uaId);

        if (!$profile) {
            return redirect()->to('/dashboard')
                ->with('error', 'Profile not found.');
        }

        $this->member('profile/index', [
            'title'   => 'My Profile',
            'profile' => $profile,
        ]);
    }

    /**
     * Update personal information.
     */
    public function update()
    {
        $uaId = (int) session()->get('ua_id');

        if (!$uaId) {
            return redirect()->to('/login');
        }

        $profile = $this->profile->getProfile($uaId);

        if (!$profile) {
            return redirect()->back()
                ->with('error', 'Profile not found.');
        }

        $rules = [
            'up_full_name' => 'required|min_length[3]|max_length[150]',
            'up_phone'     => 'permit_empty|max_length[30]',
            'up_gender'    => 'permit_empty|in_list[Male,Female,Other]',
            'up_date_of_birth' => 'permit_empty|valid_date[Y-m-d]',
            'up_address'   => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->profile->update($profile['up_id'], [
            'up_full_name'     => $this->request->getPost('up_full_name'),
            'up_phone'         => $this->request->getPost('up_phone'),
            'up_gender'        => $this->request->getPost('up_gender'),
            'up_date_of_birth' => $this->request->getPost('up_date_of_birth') ?: null,
            'up_address'       => $this->request->getPost('up_address'),
        ]);

        return redirect()->to('/profile')
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Display security profile.
     */
    public function security()
    {
        $uaId = (int) session()->get('ua_id');

        if (!$uaId) {
            return redirect()->to('/login');
        }

        // Replace UserAccessModel with your actual account model.
        $account = $this->access->getAccountForSecurity($uaId);

        $this->member('profile/security', [
            'title'   => 'Account Security',
            'account' => $account,
        ]);
    }
}
