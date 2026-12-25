
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">My Profile</h4>
            <p class="text-muted mb-0">Manage your personal information.</p>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="<?= site_url('profile/update') ?>" method="post">

                <?= csrf_field() ?>

                <div class="row g-3">

                    <div class="col-md-12">
                        <label class="form-label">Full Name</label>
                        <input type="text"
                               name="up_full_name"
                               class="form-control"
                               value="<?= esc(old('up_full_name', $profile['up_full_name'] ?? '')) ?>"
                               maxlength="150"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text"
                               name="up_phone"
                               class="form-control"
                               value="<?= esc(old('up_phone', $profile['up_phone'] ?? '')) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="up_gender" class="form-select">
                            <option value="">Select Gender</option>
                            <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                                <option value="<?= $gender ?>"
                                    <?= old('up_gender', $profile['up_gender'] ?? '') === $gender ? 'selected' : '' ?>>
                                    <?= $gender ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date"
                               name="up_date_of_birth"
                               class="form-control"
                               value="<?= esc(old('up_date_of_birth', $profile['up_date_of_birth'] ?? '')) ?>">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <textarea name="up_address"
                                  class="form-control"
                                  rows="3"><?= esc(old('up_address', $profile['up_address'] ?? '')) ?></textarea>
                    </div>

                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
