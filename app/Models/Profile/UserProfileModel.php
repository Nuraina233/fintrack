<?php

namespace App\Models\Profile;

use CodeIgniter\Model;

class UserProfileModel extends Model
{
    protected $table            = 'user_profile';
    protected $primaryKey       = 'up_id';
    protected $returnType       = 'array';

    protected $allowedFields = [
        'ua_id',
        'up_full_name',
        'up_phone',
        'up_gender',
        'up_date_of_birth',
        'up_address',
        'up_profile_image',
    ];

    protected $useTimestamps = false;

    /**
     * Get profile by user ID.
     */
    public function getProfile(int $uaId): ?array
    {
        return $this->where('ua_id', $uaId)->first();
    }
}
