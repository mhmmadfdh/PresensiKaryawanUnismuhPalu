<!-- Edit Karyawan -->
<div class="form-page">
    <div class="form-card">
        <div class="form-card-header">
            <h3><i class="fas fa-user-edit"></i> Edit Karyawan</h3>
        </div>
        <div class="form-card-body">
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors() ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('admin/edit_karyawan/' . $karyawan_data->id) ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label for="user"><i class="fas fa-id-card"></i> USER <span class="required">*</span></label>
                        <input type="text" id="user" name="user" class="form-control"
                               value="<?= set_value('user', $karyawan_data->user) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="nama"><i class="fas fa-user"></i> Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-control"
                               value="<?= set_value('nama', $karyawan_data->nama) ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jabatan"><i class="fas fa-briefcase"></i> Jabatan</label>
                        <input type="text" id="jabatan" name="jabatan" class="form-control"
                               value="<?= set_value('jabatan', $karyawan_data->jabatan) ?>">
                    </div>
                    <div class="form-group">
                        <label for="unit_kerja"><i class="fas fa-building"></i> Unit Kerja</label>
                        <?php if ($this->session->userdata('role') === 'admin_unit'): 
                            $admin_data = $this->db->get_where('users', ['id' => $this->session->userdata('user_id')])->row();
                        ?>
                            <input type="text" class="form-control" value="<?= $admin_data->unit_kerja ?>" readonly>
                            <input type="hidden" name="unit_kerja" value="<?= $admin_data->unit_kerja ?>">
                        <?php else: ?>
                            <select id="unit_kerja" name="unit_kerja" class="form-control">
                                <option value="">-- Pilih Unit Kerja --</option>
                                <?php if (!empty($list_unit_kerja)): ?>
                                    <?php foreach ($list_unit_kerja as $uk): ?>
                                        <option value="<?= $uk->nama_unit ?>" <?= (set_value('unit_kerja', $karyawan_data->unit_kerja) === $uk->nama_unit) ? 'selected' : '' ?>><?= $uk->nama_unit ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?= set_value('email', $karyawan_data->email) ?>">
                    </div>
                    <div class="form-group">
                        <!-- Empty space to match layout -->
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock"></i> Password <small>(kosongkan jika tidak diubah)</small></label>
                        <div class="input-password-wrapper">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Password baru...">
                            <button type="button" class="btn-toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="status"><i class="fas fa-toggle-on"></i> Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="aktif" <?= $karyawan_data->status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= $karyawan_data->status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="<?= base_url('admin/karyawan') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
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
