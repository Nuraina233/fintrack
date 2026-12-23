<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid p-4">

    <div class="mb-4">
        <h4 class="ft-heading mb-1">
            Welcome to FinTrack!
        </h4>

        <p class="ft-subheading mb-0">
            Your personal financial management system.
        </p>
    </div>

    <div class="row g-3">

        <div class="col-md-4">

            <div class="ft-card">

                <div class="text-secondary mb-2">
                    Total Balance
                </div>

                <h3 class="fw-semibold">
                    RM 8,450.00
                </h3>

                <small class="text-income">
                    <i class="bi bi-graph-up-arrow"></i>
                    Your financial overview
                </small>

            </div>

        </div>

        <div class="col-md-4">

            <div class="ft-card">

                <div class="text-secondary mb-2">
                    Total Income
                </div>

                <h3 class="fw-semibold text-income">
                    RM 4,500.00
                </h3>

                <small class="text-secondary">
                    This month
                </small>

            </div>

        </div>

        <div class="col-md-4">

            <div class="ft-card">

                <div class="text-secondary mb-2">
                    Total Expenses
                </div>

                <h3 class="fw-semibold text-expense">
                    RM 2,300.00
                </h3>

                <small class="text-secondary">
                    This month
                </small>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>