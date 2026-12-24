<?php

if (!function_exists('getSidebarMenus')) {
    function getSidebarMenus(int $uaId): array
    {
        $db = db_connect();

        $builder = $db->table('user_role_rel urr');

        $builder->select([
            'mc.mc_id',
            'mc.idp',
            'mc.mc_name_en',
            'mc.mc_name_ms',
            'mc.mc_desc',
            'mc.mc_code',
            'mc.css',
            'mc.url',
            'mc.data_pos',
            'MAX(mrr.mrr_isview) AS can_view',
            'MAX(mrr.mrr_isadd) AS can_add',
            'MAX(mrr.mrr_isupdate) AS can_update',
            'MAX(mrr.mrr_isdelete) AS can_delete',
        ]);

        $builder->join(
            'role_lkp rl',
            'rl.id = urr.role_id'
        );

        $builder->join(
            'menu_role_rel mrr',
            'mrr.role_id = rl.id'
        );

        $builder->join(
            'menu_conf mc',
            'mc.mc_id = mrr.mc_id'
        );

        $builder->where('urr.ua_id', $uaId);
        $builder->where('urr.data_status', 1);
        $builder->where('rl.data_status', 1);
        $builder->where('mrr.data_status', 1);
        $builder->where('mc.data_status', 1);
        $builder->where('mrr.mrr_isview', 1);

        $builder->groupBy([
            'mc.mc_id',
            'mc.idp',
            'mc.mc_name_en',
            'mc.mc_name_ms',
            'mc.mc_desc',
            'mc.mc_code',
            'mc.css',
            'mc.url',
            'mc.data_pos',
        ]);

        $builder->orderBy('mc.data_pos', 'ASC');

        return $builder->get()->getResultArray();
    }
}


if (!function_exists('buildMenuTree')) {
    function buildMenuTree(
        array $menus,
        ?int $parentId = null,
        string $currentPath = ''
    ): array {

        $tree = [];

        foreach ($menus as $menu) {

            $currentParentId = isset($menu['idp'])
                ? (int) $menu['idp']
                : null;

            if ($currentParentId !== $parentId) {
                continue;
            }

            // Build child menus recursively
            $menu['children'] = buildMenuTree(
                $menus,
                (int) $menu['mc_id'],
                $currentPath
            );

            // Check current menu URL
            $menuUrl = trim($menu['url'] ?? '', '/');

            $menu['is_active'] = (
                $menuUrl !== '' &&
                $menuUrl !== '#' &&
                $currentPath === $menuUrl
            );

            // Check whether any child is active
            $menu['has_active_child'] = false;

            foreach ($menu['children'] as $child) {

                if (
                    !empty($child['is_active']) ||
                    !empty($child['has_active_child'])
                ) {
                    $menu['has_active_child'] = true;
                    break;
                }
            }

            $tree[] = $menu;
        }

        return $tree;
    }
}