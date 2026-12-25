<div class="container-fluid px-0">

    <!-- Page Heading -->
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Account Security</h4>
        <p class="text-muted mb-0">
            Manage your password and account protection.
        </p>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Change Password -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-3 bg-primary bg-opacity-10
                                    text-primary p-3">
                            <i class="bi bi-shield-lock fs-4"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">Change Password</h5>
                            <p class="text-muted small mb-0">
                                Update your account password.
                            </p>
                        </div>
                    </div>

                    <form action="<?= site_url('profile/security/update-password') ?>"
                          method="post">

                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Current Password
                            </label>

                            <input type="password"
                                   name="current_password"
                                   class="form-control"
                                   placeholder="Enter current password"
                                   autocomplete="current-password"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                New Password
                            </label>

                            <input type="password"
                                   name="new_password"
                                   class="form-control"
                                   placeholder="Enter new password"
                                   autocomplete="new-password"
                                   minlength="8"
                                   required>

                            <small class="text-muted">
                                Use at least 8 characters.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Confirm New Password
                            </label>

                            <input type="password"
                                   name="confirm_password"
                                   class="form-control"
                                   placeholder="Confirm new password"
                                   autocomplete="new-password"
                                   minlength="8"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-2"></i>
                            Update Password
                        </button>

                    </form>

                </div>
            </div>
        </div>

        <!-- Account Information -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">Account Information</h5>

                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-3 bg-light p-3 me-3">
                            <i class="bi bi-person fs-5"></i>
                        </div>

                        <div>
                            <div class="fw-semibold">Username</div>
                            <small class="text-muted">
                                <?= esc($account['username'] ?? '-') ?>
                            </small>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex align-items-center">
                        <div class="rounded-3 bg-light p-3 me-3">
                            <i class="bi bi-envelope fs-5"></i>
                        </div>

                        <div>
                            <div class="fw-semibold">Email Address</div>
                            <small class="text-muted">
                                <?= esc($account['email'] ?? '-') ?>
                            </small>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Security Tips -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-info-circle text-primary fs-5"></i>
                        <h6 class="fw-bold mb-0">Security Tips</h6>
                    </div>

                    <ul class="text-muted small mb-0 ps-3">
                        <li class="mb-2">
                            Never share your password with anyone.
                        </li>
                        <li class="mb-2">
                            Avoid reusing passwords from other websites.
                        </li>
                        <li>
                            Always log out when using a shared device.
                        </li>
                    </ul>

                </div>
            </div>

        </div>

    </div>
</div>
