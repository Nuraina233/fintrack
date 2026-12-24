<?php

namespace App\Models\Auth;
use App\Models\Api\TransdbModel;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
use CodeIgniter\Validation\ValidationInterface;
use function is_object;
use Override;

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

        $usr = $this->transdb->get_data('user_access', 'email', $data['identity'], ['data_status' => 1], 'row');

        if (empty($usr)) {
            $usr = $this->transdb->get_data('user_access', 'username', $data['identity'], ['data_status' => 1], 'row');
            if (empty($usr)) {
                return false;
            }
        }

        log_message('debug', 'User return: ' .print_r($usr, true));


        if(is_object($usr)){
            
            log_message('debug', 'user password: ' .$usr->password);
            log_message('debug', 'hash password: ' .$password_hashed);
            if($usr->password === $password_hashed){
                return $usr;
            }
            elseif (password_verify($data['password'], $usr->password)) {
                return $usr;
            }
            return false;
        }

        log_message('debug', 'Not Object');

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