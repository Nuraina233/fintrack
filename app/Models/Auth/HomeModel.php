<?php

namespace App\Models\Auth;
use App\Models\Api\TransdbModel;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
use CodeIgniter\Validation\ValidationInterface;

class HomeModel extends Model
{
    protected $dbm;
    protected $db;
    protected $transdb;

    public function __construct(?ConnectionInterface $db = null, ?ValidationInterface $validation = null)
    {
        $this->db = \Config\Database::connect('default');
        $this->dbm = \Config\Database::connect('master');
        $this->transdb = new TransdbModel();
    }

    protected $table            = 'user_access';
    protected $primaryKey       = 'ua_id';
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'username',
        'email',
        'password',
        'data_status'
    ];

    public function login($data = [])
    {
        $password_hashed = password_hash($data['password'], PASSWORD_DEFAULT);

        $builder = $this->db->table('user_access ua');
        $builder->select('ua.*, urr.urr_id');
        $builder->join('user_role_rel urr', 'urr.ua_id = ua.ua_id and urr.data_status = 1');
        $builder->groupStart()
            ->where('ua.email', $data['identity'])
            ->orWhere('ua.username', $data['identity'])
        ->groupEnd();
        $builder->where('ua.data_status', 1);
    
        $usr = $builder->get()->getRow();

        if (empty($usr)) {
            return false;
        }

        log_message('debug', 'User return: ' .print_r($usr, true));

            
        log_message('debug', 'user password: ' .$usr->password);
        log_message('debug', 'hash password: ' .$password_hashed);
        if($usr->password === $password_hashed){
            log_message('debug', 'same hash password');
            return $usr;
        }
        elseif (password_verify($data['password'], $usr->password)) {
            log_message('debug', 'password verified');
            return $usr;
        }
        
        return false;
    }

    public function getActiveUserById(int $uaId)
    {
        return $this->where('ua_id', $uaId)
                    ->where('data_status', 1)
                    ->first();
    }

    public function getActiveUserByEmail(string $email)
    {
        return $this->where('email', $email)
                    ->where('data_status', 1)
                    ->first();
    }
    
    
}