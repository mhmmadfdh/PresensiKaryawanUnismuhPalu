<!-- Rekap Absensi Shalat -->
<div class="rekap-page">

    <!-- Filter -->
    <div class="filter-card">
        <form method="GET" action="<?= base_url('admin/rekap_shalat') ?>" class="filter-form filter-form-wide">
            <div class="filter-group">
                <label>Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="<?= $dari ?>">
            </div>
            <div class="filter-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="<?= $sampai ?>">
            </div>
            <div class="filter-group">
                <label>Karyawan</label>
                <div class="searchable-select-wrap">
                    <input type="text" class="form-control searchable-select-input" id="searchKaryawan"
                           placeholder="Ketik nama karyawan..." autocomplete="off"
                           oninput="filterKaryawan()">
                    <input type="hidden" name="karyawan" id="selectedKaryawan" value="<?= $karyawan_id ?>">
                    <div class="searchable-select-dropdown" id="dropdownKaryawan" style="display:none">
                        <div class="searchable-select-option" data-value="" onclick="pilihKaryawan('', 'Semua Karyawan')">Semua Karyawan</div>
                        <?php foreach ($list_karyawan as $k): ?>
                            <div class="searchable-select-option" data-value="<?= $k->id ?>" onclick="pilihKaryawan('<?= $k->id ?>', '<?= addslashes(htmlspecialchars($k->nama, ENT_QUOTES)) ?>')">
                                <?= $k->nama ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="filter-group">
                <label>Jenis Shalat</label>
                <select name="jenis" class="form-control">
                    <option value="">Semua</option>
                    <option value="dzuhur" <?= $jenis_filter === 'dzuhur' ? 'selected' : '' ?>>Dzuhur</option>
                    <option value="ashar" <?= $jenis_filter === 'ashar' ? 'selected' : '' ?>>Ashar</option>
                </select>
            </div>
            <div class="filter-group" style="flex:0">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
            </div>
        </form>
    </div>

    <!-- Export -->
    <div class="export-actions justify-between-flex">
        <span class="result-count"><i class="fas fa-list"></i> <strong><?= count($rekap) ?></strong> data ditemukan</span>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <button type="button" class="btn btn-danger btn-sm" id="btnHapusTerpilih" style="display:none" onclick="hapusTerpilih()">
                <i class="fas fa-trash"></i> Hapus Terpilih (<span id="countTerpilih">0</span>)
            </button>
            <a href="<?= base_url('admin/export_pdf_shalat') ?>?dari=<?= $dari ?>&sampai=<?= $sampai ?>&karyawan=<?= $karyawan_id ?>&jenis=<?= $jenis_filter ?>"
               target="_blank" class="btn btn-danger btn-sm"><i class="fas fa-print"></i> Cetak PDF</a>
        </div>
    </div>

    <!-- Form Hapus Terpilih -->
    <form id="formHapusTerpilih" method="POST" action="<?= base_url('admin/hapus_selected_shalat') ?>" style="display:none"></form>

    <!-- Tabel -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:36px"><input type="checkbox" id="checkAll" onchange="toggleAll(this)"></th>
                        <th>No</th>
                        <th>USER</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Shalat</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Lokasi Shalat</th>
                        <th>GPS</th>
                        <th>Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekap)): ?>
                        <tr><td colspan="11" class="empty-state">
                            <i class="fas fa-mosque"></i>
                            <p>Tidak ada data absensi shalat</p>
                        </td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($rekap as $r): ?>
                        <tr>
                            <td><input type="checkbox" class="row-check" value="<?= $r->id ?>" onchange="updateCount()"></td>
                            <td><?= $no++ ?></td>
                            <td><code><?= $r->user ?></code></td>
                            <td><strong><?= $r->nama ?></strong><br><small class="text-muted"><?= $r->jabatan ?></small></td>
                            <td><?= date('d/m/Y', strtotime($r->tanggal)) ?></td>
                            <td>
                                <?php if ($r->jenis_shalat === 'dzuhur'): ?>
                                    <span class="badge" style="background: #43a047; color: white;">Dzuhur</span>
                                <?php else: ?>
                                    <span class="badge" style="background: #ef6c00; color: white;">Ashar</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($r->jam_absen): ?>
                                    <span class="time-badge"><i class="fas fa-clock"></i> <?= date('H:i', strtotime($r->jam_absen)) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($r->status === 'Shalat'): ?>
                                    <span class="badge badge-success"><i class="fas fa-check"></i> Shalat</span>
                                <?php else: ?>
                                    <span class="badge badge-danger"><i class="fas fa-times"></i> Tidak Shalat</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($r->lokasi_shalat ?: '-') ?></td>
                            <td>
                                <?php if (!empty($r->latitude)): ?>
                                    <a href="https://maps.google.com/?q=<?= $r->latitude ?>,<?= $r->longitude ?>"
                                       target="_blank" class="btn btn-xs btn-info">
                                        <i class="fas fa-map-marker-alt"></i> Lihat
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($r->alasan)): ?>
                                    <div style="font-size: 11px; color: #c62828; line-height: 1.3; max-width: 200px;">
                                        <?= htmlspecialchars($r->alasan) ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (!empty($rekap)): ?>
        <div class="table-footer">
            Total: <?= count($rekap) ?> record &bull; Periode: <?= date('d/m/Y', strtotime($dari)) ?> - <?= date('d/m/Y', strtotime($sampai)) ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Checkbox logic
function toggleAll(source) {
    const checkboxes = document.querySelectorAll('.row-check');
    checkboxes.forEach(cb => {
        // Hanya check yang barisnya sedang tampil (tdk terfilter - tidak ada filter client-side untuk tabel shalat, jadi centang semua)
        const tr = cb.closest('tr');
        if (tr.style.display !== 'none') {
            cb.checked = source.checked;
        } else {
            cb.checked = false;
        }
    });
    updateCount();
}

function updateCount() {
    const checked = document.querySelectorAll('.row-check:checked').length;
    document.getElementById('countTerpilih').textContent = checked;
    document.getElementById('btnHapusTerpilih').style.display = checked > 0 ? 'inline-block' : 'none';

    const allVisible = document.querySelectorAll('.row-check').length;
    if (allVisible > 0 && checked === allVisible) {
        document.getElementById('checkAll').checked = true;
    } else {
        document.getElementById('checkAll').checked = false;
    }
}

function hapusTerpilih() {
    const checked = document.querySelectorAll('.row-check:checked');
    if (checked.length === 0) return;

    showConfirm('Hapus ' + checked.length + ' data presensi shalat terpilih?', function() {
        const form = document.getElementById('formHapusTerpilih');
        form.innerHTML = ''; // bersihkan form
        checked.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = cb.value;
            form.appendChild(input);
        });
        form.submit();
    });
}

// Searchable select for karyawan
function filterKaryawan() {
    const input = document.getElementById('searchKaryawan').value.trim().toLowerCase();
    const dd = document.getElementById('dropdownKaryawan');

    if (input.length === 0) {
        dd.style.display = 'none';
        document.getElementById('selectedKaryawan').value = '';
        return;
    }

    dd.style.display = 'block';
    const options = document.querySelectorAll('#dropdownKaryawan .searchable-select-option');
    let hasVisible = false;
    options.forEach(opt => {
        const text = opt.textContent.toLowerCase();
        const match = text.includes(input);
        opt.style.display = match ? '' : 'none';
        if (match) hasVisible = true;
    });

    if (!hasVisible) {
        dd.style.display = 'none';
    }
}

function pilihKaryawan(val, nama) {
    document.getElementById('selectedKaryawan').value = val;
    document.getElementById('searchKaryawan').value = nama;
    document.getElementById('dropdownKaryawan').style.display = 'none';
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const wrap = document.querySelector('.searchable-select-wrap');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('dropdownKaryawan').style.display = 'none';
    }
});

// Set initial value for searchable select
(function() {
    const selectedId = '<?= $karyawan_id ?>';
    if (selectedId) {
        const opt = document.querySelector('#dropdownKaryawan .searchable-select-option[data-value="' + selectedId + '"]');
        if (opt) {
            document.getElementById('searchKaryawan').value = opt.textContent.trim();
        }
    }
})();
</script>
