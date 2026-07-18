<!-- Tambah Admin -->
<div class="form-page">
    <div class="form-card">
        <div class="form-card-header">
            <h3><i class="fas fa-user-shield"></i> Tambah Admin Baru</h3>
        </div>
        <div class="form-card-body">
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors() ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('admin/tambah_admin') ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label for="user"><i class="fas fa-id-card"></i> USER <span class="required">*</span></label>
                        <input type="text" id="user" name="user" class="form-control" placeholder="Masukkan USER" value="<?= set_value('user') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="nama"><i class="fas fa-user"></i> Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan Nama" value="<?= set_value('nama') ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jabatan"><i class="fas fa-briefcase"></i> Jabatan</label>
                        <input type="text" id="jabatan" name="jabatan" class="form-control" placeholder="Jabatan" value="<?= set_value('jabatan') ?>">
                    </div>
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Email" value="<?= set_value('email') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock"></i> Password <span class="required">*</span></label>
                        <div class="input-password-wrapper">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                            <button type="button" class="btn-toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="role"><i class="fas fa-user-tag"></i> Hak Akses <span class="required">*</span></label>
                        <select id="role" name="role" class="form-control" onchange="toggleUnitKerja()" required>
                            <option value="">-- Pilih Hak Akses --</option>
                            <option value="admin" <?= set_select('role', 'admin') ?>>Superadmin</option>
                            <option value="admin_unit" <?= set_select('role', 'admin_unit') ?>>Admin Unit</option>
                        </select>
                    </div>
                </div>

                <div class="form-row" id="unitKerjaGroup" style="display: none;">
                    <div class="form-group">
                        <label for="unit_kerja"><i class="fas fa-building"></i> Unit Kerja <span class="required">*</span></label>
                        <select id="unit_kerja" name="unit_kerja" class="form-control">
                            <option value="">-- Pilih Unit Kerja --</option>
                            <?php foreach ($list_unit_kerja as $u): ?>
                                <option value="<?= $u->nama_unit ?>" <?= set_select('unit_kerja', $u->nama_unit) ?>><?= $u->nama_unit ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="<?= base_url('admin/manajemen_admin') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleUnitKerja() {
        const role = document.getElementById('role').value;
        const unitGroup = document.getElementById('unitKerjaGroup');
        const unitSelect = document.getElementById('unit_kerja');
        if (role === 'admin_unit') {
            unitGroup.style.display = 'block';
            unitSelect.required = true;
        } else {
            unitGroup.style.display = 'none';
            unitSelect.required = false;
        }
    }

    document.addEventListener('DOMContentLoaded', toggleUnitKerja);

    function togglePassword() {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pwd.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
