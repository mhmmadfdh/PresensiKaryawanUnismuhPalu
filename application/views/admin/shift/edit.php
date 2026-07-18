<!-- Edit Master Shift -->
<div class="form-page">
    <div class="form-card">
        <div class="form-card-header">
            <h3><i class="fas fa-clock"></i> Edit Shift</h3>
        </div>
        <div class="form-card-body">
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors() ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('admin/edit_shift/' . $shift_data->id) ?>">
                <div class="form-group">
                    <label for="nama_shift"><i class="fas fa-tag"></i> Nama Shift <span class="required">*</span></label>
                    <input type="text" id="nama_shift" name="nama_shift" class="form-control" value="<?= set_value('nama_shift', $shift_data->nama_shift) ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jam_masuk"><i class="fas fa-sign-in-alt"></i> Jam Masuk <span class="required">*</span></label>
                        <input type="time" id="jam_masuk" name="jam_masuk" class="form-control" value="<?= set_value('jam_masuk', $shift_data->jam_masuk) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="jam_pulang"><i class="fas fa-sign-out-alt"></i> Jam Pulang <span class="required">*</span></label>
                        <input type="time" id="jam_pulang" name="jam_pulang" class="form-control" value="<?= set_value('jam_pulang', $shift_data->jam_pulang) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="keterangan"><i class="fas fa-info-circle"></i> Keterangan</label>
                    <textarea id="keterangan" name="keterangan" class="form-control" rows="3" placeholder="Opsional..."><?= set_value('keterangan', $shift_data->keterangan) ?></textarea>
                </div>

                <div class="form-actions">
                    <a href="<?= base_url('admin/shift') ?>" class="btn btn-secondary">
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
