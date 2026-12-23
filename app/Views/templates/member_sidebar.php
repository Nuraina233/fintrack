
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FinTrack</title>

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

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #102A43;
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 16px;
            color: white;
        }

        .sidebar-brand {
            font-size: 22px;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 35px;
        }

        .sidebar .nav-link {
            color: #CBD5E1;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 13px;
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

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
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

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .sidebar-brand span,
            .sidebar .nav-link span {
                display: none;
            }

            .sidebar .nav-link {
                text-align: center;
            }

            .sidebar .nav-link i {
                margin: 0;
            }

            .main-content {
                margin-left: 70px;
            }

            .top-navbar {
                padding: 0 15px;
            }

            .page-content {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <i class="bi bi-wallet2 text-primary"></i>
            <span>FinTrack</span>
        </div>

        <nav class="nav flex-column">

            <a href="<?= base_url('/') ?>"
               class="nav-link <?= service('uri')->getPath() == '' ? 'active' : '' ?>">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <a href="<?= base_url('transactions') ?>" class="nav-link">
                <i class="bi bi-arrow-left-right"></i>
                <span>Transactions</span>
            </a>

            <a href="<?= base_url('income') ?>" class="nav-link">
                <i class="bi bi-wallet"></i>
                <span>Income</span>
            </a>

            <a href="<?= base_url('expenses') ?>" class="nav-link">
                <i class="bi bi-credit-card"></i>
                <span>Expenses</span>
            </a>

            <a href="<?= base_url('budgets') ?>" class="nav-link">
                <i class="bi bi-pie-chart"></i>
                <span>Budgets</span>
            </a>

            <a href="<?= base_url('savings') ?>" class="nav-link">
                <i class="bi bi-piggy-bank"></i>
                <span>Savings Goals</span>
            </a>

            <a href="<?= base_url('reports') ?>" class="nav-link">
                <i class="bi bi-bar-chart"></i>
                <span>Reports</span>
            </a>

            <a href="<?= base_url('settings') ?>" class="nav-link">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>

        </nav>

        <div class="mt-auto pt-4">
            <a href="<?= base_url('logout') ?>" class="nav-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <!-- Top Navbar -->
        <header class="top-navbar d-flex align-items-center justify-content-between">

            <h6 class="mb-0 fw-semibold">Personal Finance Management</h6>

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-light rounded-circle">
                    <i class="bi bi-bell"></i>
                </button>

                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                         style="width: 36px; height: 36px;">
                        <i class="bi bi-person"></i>
                    </div>

                    <div class="d-none d-sm-block">
                        <small class="fw-semibold">My Account</small>
                    </div>
                </div>

            </div>

        </header>

        <!-- Page Content -->
        <section class="page-content">

            <?= $contents ?>

        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
