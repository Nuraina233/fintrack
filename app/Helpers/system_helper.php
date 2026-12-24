<?php

if (!function_exists('get_session')) {
    function get_session($session)
    {
        $db = db_connect();

        $builder = $db->table('audit_trail_access');
        $builder->where('session', $session);

        $query = $builder->get();

        return $query->getNumRows() > 0 ? $query->getResultArray : false;
    }
}