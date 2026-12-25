
<?php

helper('menu');

$menus = session()->get('sidebar_menus') ?? [];

$currentPath = trim(service('uri')->getPath(), '/');

$menuTree = buildMenuTree($menus, null, $currentPath);

$username = session()->get('username') ?? 'My Account';

?>

<!DOCTYPE html>
<html lang="<?= esc(service('request')->getLocale()) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'FinTrack') ?></title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">

    <style>
        
        body {
            background: #F5F7FA;
            font-family: 'Poppins', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #102A43;
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 16px;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: width 0.3s ease;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .sidebar-brand {
            font-size: 22px;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 35px;
            white-space: nowrap;
        }

        .brand-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-collapse-btn {
            background: transparent;
            border: none;
            color: #CBD5E1;
            font-size: 16px;
            cursor: pointer;
            padding: 5px;
            border-radius: 6px;
        }

        .sidebar-collapse-btn:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        /* Sidebar links */
        .sidebar .nav-link {
            display: flex;
            align-items: center;
            color: #CBD5E1;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 13px;
            text-decoration: none;
            white-space: nowrap;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #2563EB;
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            font-size: 17px;
        }

        /* Submenus */
        .sidebar .submenu {
            padding-left: 15px;
            margin-left: 15px;
            border-left: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar .submenu .nav-link {
            font-size: 12px;
            padding: 10px 12px;
        }

        .submenu-arrow {
            font-size: 11px !important;
            transition: transform 0.2s ease;
        }

        .submenu-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            color: #CBD5E1;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 6px;
            cursor: pointer;
        }

        .submenu-toggle:hover {
            color: white;
            background: rgba(255,255,255,0.1);
        }

        .submenu-toggle[aria-expanded="true"] .submenu-arrow {
            transform: rotate(180deg);
        }

        /* Account footer */
        .sidebar-footer {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-footer button {
            display: flex;
            align-items: center;
        }

        /* Main content */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .top-navbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #E2E8F0;
            padding: 0 30px;
        }

        .page-content {
            padding: 30px;
        }

        /* Collapsed sidebar - desktop */
        .sidebar.collapsed {
            width: 70px;
            padding: 24px 10px;
        }

        /* Brand */
        .sidebar.collapsed .sidebar-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            padding: 0;
            margin-bottom: 35px;
        }

        .sidebar.collapsed .brand-content span {
            display: none;
        }

        /* Toggle button */
        .sidebar.collapsed .sidebar-collapse-btn {
            position: static;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 32px;
        }

        /* Hide labels but KEEP menu icons */
        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed .sidebar-profile-info,
        .sidebar.collapsed .sidebar-logout-icon {
            display: none;
        }

        /* Keep every parent menu icon visible */
        .sidebar.collapsed .menu-item > .d-flex {
            width: 100%;
        }

        .sidebar.collapsed .menu-item > .d-flex > .nav-link {
            width: 100%;
            flex: 1;
            justify-content: center;
            padding: 12px 5px;
        }

        .sidebar.collapsed .nav-link i {
            margin: 0;
        }

        /* Hide only submenu content and chevrons */
        .sidebar.collapsed .submenu,
        .sidebar.collapsed .submenu-toggle {
            display: none !important;
        }

        /* Main content */
        .main-content.expanded {
            margin-left: 70px;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .sidebar-brand {
                justify-content: center !important;
                padding: 0;
            }

            .sidebar-brand span,
            .sidebar .nav-link span,
            .sidebar-profile-info,
            .sidebar-logout-icon,
            .sidebar-collapse-btn,
            .submenu-arrow {
                display: none;
            }

            .sidebar .nav-link {
                justify-content: center;
                padding: 12px 5px;
            }

            .sidebar .nav-link i {
                margin: 0;
            }

            .sidebar .submenu,
            .sidebar .submenu-toggle {
                display: none;
            }

            .main-content,
            .main-content.expanded {
                margin-left: 70px;
            }

            .top-navbar {
                padding: 0 15px;
            }

            .page-content {
                padding: 20px 15px;
            }
        }

        .top-navbar {
            position: relative;
            z-index: 1050;
            overflow: visible;
        }

        .top-navbar .dropdown {
            position: relative;
        }

        #accountDropdownMenu {
            position: absolute;
            top: 100%;
            right: 0;
            left: auto;
            margin-top: 8px;

            display: none;
            min-width: 220px;

            z-index: 1060;
        }

        #accountDropdownMenu.show {
            display: block;
        }

    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-brand d-flex align-items-center justify-content-between">

            <div class="brand-content">
                <i class="bi bi-wallet2 text-primary"></i>
                <span>FinTrack</span>
            </div>

            <button type="button" class="sidebar-collapse-btn" id="sidebarCollapse">
                <i class="bi bi-chevron-left"></i>
            </button>

        </div>

        <nav class="nav flex-column">

            <?= view('partials/sidebar_menu', [
                'menus' => $menuTree,
                'currentPath' => $currentPath
            ]) ?>

        </nav>

        <!-- Account / Logout -->
        <div class="sidebar-footer">

            <form action="<?= base_url('logout') ?>" method="GET">

                <?= csrf_field() ?>

                <button type="submit"
                        class="nav-link w-100 border-0 bg-transparent text-start">

                    <i class="bi bi-person-circle"></i>

                    <span class="sidebar-profile-info">
                        <?= esc($username) ?>
                    </span>

                    <i class="bi bi-box-arrow-right ms-auto sidebar-logout-icon"></i>

                </button>

            </form>

        </div>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <header class="top-navbar d-flex align-items-center justify-content-between">

            <h6 class="mb-0 fw-semibold">
                <?= esc($title ?? 'Personal Finance Management') ?>
            </h6>

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-light rounded-circle">
                    <i class="bi bi-bell"></i>
                </button>

                <div class="dropdown">
                    <button
                        class="btn border-0 d-flex align-items-center gap-2 p-0"
                        type="button"
                        id="accountDropdown"
                        aria-expanded="false">

                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;">
                            <i class="bi bi-person"></i>
                        </div>

                        <div class="d-none d-sm-block text-start">
                            <small class="fw-semibold">
                                <?= esc($username) ?>
                            </small>
                        </div>

                        <i class="bi bi-chevron-down small"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                        id="accountDropdownMenu">

                        <li>
                            <a class="dropdown-item" href="<?= site_url('profile') ?>">
                                <i class="bi bi-person me-2"></i>Profile
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="<?= site_url('profile/security') ?>">
                                <i class="bi bi-shield-lock me-2"></i>Account Security
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="<?= site_url('profile/preferences') ?>">
                                <i class="bi bi-sliders me-2"></i>Personal Preferences
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="<?= site_url('profile/privacy') ?>">
                                <i class="bi bi-shield-check me-2"></i>Privacy & Data
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>


            </div>

        </header>

        <section class="page-content">
            <?= $contents ?? '' ?>
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            const toggleButton = document.getElementById('sidebarCollapse');

            toggleButton.addEventListener('click', function () {

                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');

                const isCollapsed = sidebar.classList.contains('collapsed');

                toggleButton.innerHTML = isCollapsed
                    ? '<i class="bi bi-list"></i>'
                    : '<i class="bi bi-chevron-left"></i>';

                toggleButton.title = isCollapsed
                    ? 'Expand sidebar'
                    : 'Collapse sidebar';

            });

        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const button = document.getElementById('accountDropdown');
            const menu = document.getElementById('accountDropdownMenu');

            if (!button || !menu) return;

            button.addEventListener('click', function (e) {
                e.stopPropagation();

                const isOpen = menu.classList.contains('show');

                menu.classList.toggle('show', !isOpen);
                button.setAttribute('aria-expanded', !isOpen);
            });

            document.addEventListener('click', function (e) {

                if (!button.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.remove('show');
                    button.setAttribute('aria-expanded', 'false');
                }

            });

        });
        </script>

</body>
</html>


