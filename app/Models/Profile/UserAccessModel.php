<?php

namespace App\Models\Profile;

use CodeIgniter\Model;

class UserAccessModel extends Model
{
    protected $table            = 'user_access';
    protected $primaryKey       = 'ua_id';
    protected $returnType       = 'array';

    protected $allowedFields = [
        'username',
        'email',
        'password',
        'data_status',
    ];

    protected $useTimestamps = false;

    /**
     * Get account information for security page.
     */
    public function getAccountForSecurity(int $uaId): ?array
    {
        return $this->select(
            'ua_id, username, email, date_created, date_modified'
        )
        ->where('ua_id', $uaId)
        ->first();
    }
}