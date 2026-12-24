<?php
$locale = service('request')->getLocale();
?>

<?php foreach (($menus ?? []) as $menu): ?>

    <?php
    // Skip menus that should not appear in the sidebar
    if ((int) ($menu['is_menu'] ?? 1) !== 1) {
        continue;
    }

    // Get menu name based on selected language
    $menuName = $locale === 'ms'
        ? ($menu['mc_name_ms'] ?? $menu['mc_name_en'] ?? '')
        : ($menu['mc_name_en'] ?? $menu['mc_name_ms'] ?? '');

    // Get visible children
    $children = $menu['children'] ?? [];

    $visibleChildren = array_filter(
        $children,
        fn($child) => (int) ($child['is_menu'] ?? 1) === 1
    );

    $hasChildren = !empty($visibleChildren);

    // Menu properties
    $menuId = 'menu-' . $menu['mc_id'];
    $menuUrl = trim($menu['url'] ?? '', '/');

    $isActive = $menu['is_active'] ?? false;
    $hasActiveChild = $menu['has_active_child'] ?? false;
    ?>

    <div class="menu-item">

        <div class="d-flex align-items-center">

            <!-- Menu link -->
            <a href="<?= $menuUrl !== '' && $menuUrl !== '#'
                ? base_url($menuUrl)
                : '#' ?>"
                class="nav-link flex-grow-1 <?= $isActive ? 'active' : '' ?>"
                title="<?= esc($menuName) ?>">

                <i class="bi <?= esc($menu['css'] ?? 'bi-circle') ?>"></i>

                <span><?= esc($menuName) ?></span>

            </a>

            <!-- Submenu toggle -->
            <?php if ($hasChildren): ?>

                <button type="button"
                    class="submenu-toggle <?= $hasActiveChild ? 'active' : '' ?>"
                    data-bs-toggle="collapse"
                    data-bs-target="#<?= esc($menuId) ?>"
                    aria-expanded="<?= $hasActiveChild ? 'true' : 'false' ?>"
                    aria-controls="<?= esc($menuId) ?>">

                    <i class="bi bi-chevron-down submenu-arrow"></i>

                </button>

            <?php endif; ?>

        </div>

        <!-- Submenu -->
        <?php if ($hasChildren): ?>

            <div class="collapse <?= $hasActiveChild ? 'show' : '' ?>"
                id="<?= esc($menuId) ?>">

                <div class="submenu">

                    <?= view('partials/sidebar_menu', [
                        'menus' => $visibleChildren,
                        'currentPath' => $currentPath ?? null
                    ]) ?>

                </div>

            </div>

        <?php endif; ?>

    </div>

<?php endforeach; ?>