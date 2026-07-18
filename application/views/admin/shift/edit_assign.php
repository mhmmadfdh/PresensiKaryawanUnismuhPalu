<!-- Edit Assigned Shift -->
<div class="form-page">
    <div class="form-card">
        <div class="form-card-header">
            <h3><i class="fas fa-edit"></i> Edit Jadwal Shift</h3>
        </div>
        <div class="form-card-body">
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors() ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('admin/edit_jadwal_shift/' . $jadwal->id) ?>">
                <!-- Karyawan (Readonly) -->
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Karyawan</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($jadwal->nama) ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="shift_id"><i class="fas fa-clock"></i> Shift <span class="required">*</span></label>
                    <select id="shift_id" name="shift_id" class="form-control" required>
                        <option value="">-- Pilih Shift --</option>
                        <?php foreach ($list_shift as $s): ?>
                            <option value="<?= $s->id ?>" <?= set_select('shift_id', $s->id, $s->id == $jadwal->shift_id) ?>><?= $s->nama_shift ?> (<?= date('H:i', strtotime($s->jam_masuk)) ?> - <?= date('H:i', strtotime($s->jam_pulang)) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="hari"><i class="fas fa-calendar-day"></i> Hari Berlaku <span class="required">*</span></label>
                    <select id="hari" name="hari" class="form-control" required>
                        <option value="">-- Pilih Hari --</option>
                        <?php 
                        $days = [1=>'Senin', 2=>'Selasa', 3=>'Rabu', 4=>'Kamis', 5=>'Jumat', 6=>'Sabtu', 7=>'Minggu'];
                        foreach($days as $val => $name): 
                        ?>
                        <option value="<?= $val ?>" <?= set_select('hari', $val, $val == $jadwal->hari) ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-actions">
                    <a href="<?= base_url('admin/assign_shift') ?>" class="btn btn-secondary">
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
