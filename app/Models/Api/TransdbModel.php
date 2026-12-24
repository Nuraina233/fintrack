<?php

namespace App\Models\Api;

use CodeIgniter\Model;
use CodeIgniter\Database\ConnectionInterface;

class TransdbModel extends Model
{
    protected $dbm;
    protected $db;

    public function __construct(ConnectionInterface &$db = null)
    {
        parent::__construct($db);
        $this->db = \Config\Database::connect('default');
        $this->dbm = \Config\Database::connect('master');
    }

    public function table_last_id($table_name = '', $pk_id = 'id')
    {
        $query = $this->db->query("SELECT {$pk_id} AS id FROM {$table_name} ORDER BY {$pk_id} DESC LIMIT 1");
        $last = $query->getrow();
        if ($query->getNumRows() > 0) {
            return $last->$pk_id;
        } else {
            return 0;
        }
    }

    public function updates($tableName, $wherefieldname, $id, array $data = null)
    {
        if ($data) {
            $builder = $this->db->table($tableName);
            if ($id == 0) {
                $builder->where($wherefieldname);

                return $builder->update($data);
            } else {
                if (is_array($wherefieldname)) {
                    foreach ($wherefieldname as $key => $value) {

                        $builder->where($key, $value);
                    }
                    return $builder->update($data);
                } else {
                    $builder->where($wherefieldname, $id);
                    return $builder->update($data);
                }
            }
        } else {
            return null;
        }
    }

    public function inserts($tableName, array $data = null)
    {

        if ($data) {
            $builder = $this->db->table($tableName);
            $builder->insert($data);
            return $this->db->insertID();
        } else {
            return null;
        }
    }

    public function getquery($sql, $rtn = 'getresult')
    {
        $data = $this->db->query($sql);
        return $data->$rtn();
    }

    public function gettablerow($table, $pk_field, $pk_val, $param = array())
    {

        $builder = $this->db->table($table);
        $builder->select('*')->where($pk_field, $pk_val);

        if (count($param) > 0) {
            foreach ($param as $key => $value) {
                $builder->where($key, $value);
            }
        }

        $query = $builder->get();

        $res = $query->getrow();

        return $res;
    }

    public function gettableresult($table, $pk_field, $pk_val, $param = array())
    {

        $builder = $this->db->table($table);
        $builder->select('*');
        $builder->where($pk_field, $pk_val);
        $builder->where('data_status_code', 'ACT');
        if (count($param) > 0) {
            foreach ($param as $key => $value) {
                $builder->where($key, $value);
            }
        }

        $query =  $builder->get();

        $res = $query->getresult();
        return $res;
    }

    public function get_data($table, $index, $value, $extra = [], $type = "row", $join = [])
    {
        $condition = '';
        if (!empty($extra)) {
            foreach ($extra as $key => $val) {
                $condition .= " AND $key = '$val'";
            }
        }

        $joinClause = '';
        if (!empty($join)) {
            foreach ($join as $joinTable => $onCondition) {
                $joinClause .= " JOIN $joinTable ON $onCondition";
            }
        }

        $sql = "SELECT * FROM $table $joinClause WHERE $index = '$value' $condition";

        log_message('debug', 'sql: ' .$sql);
        
        if ($type == "result") {
            $data = $this->db->query($sql)->getResult();
        } else {
            $data = $this->db->query($sql)->getRow();
        }

        return $data;
    }

    public function insert_data($table, $data = array())
    {
        // mpr($data);
        // pr($table);
        $this->dbm->table($table)->insert($data);

        return $this->dbm->insertID();
    }

    public function update_data($table, $index = 'id', $id = NULL, $data = [], $cond = [])
    {

        $builder = $this->db->table($table);
        $builder->where($index, $id);
        if (!empty($cond)) {
            foreach ($cond as $field => $value) {
                $builder->where($field, $value);
            }
        }
        $builder->update($data);
        $affectedRows = $this->db->affectedRows();

        if ($affectedRows > 0) {
            return $id;
        }
    }

    public function delete_data($table, $index = 'id', $id = NULL, $cond = [])
    {

        $builder = $this->db->table($table);
        $builder->where($index, $id);
        if (!empty($cond)) {
            foreach ($cond as $field => $value) {
                $builder->where($field, $value);
            }
        }
        $builder->update(['data_status_code' => 'DEL']);
        $affectedRows = $this->db->affectedRows();

        if ($affectedRows > 0) {
            return $id;
        }
    }
}
