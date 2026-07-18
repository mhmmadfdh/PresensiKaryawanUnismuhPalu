<!-- Rekap Presensi -->
<div class="rekap-page">

    <!-- Filter -->
    <div class="filter-card">
        <form method="GET" action="<?= base_url('admin/rekap') ?>" class="filter-form filter-form-wide">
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
            <?php if (isset($fitur_clear_foto) && $fitur_clear_foto == '1'): ?>
            <a href="javascript:void(0)" class="btn btn-warning btn-sm" onclick="showConfirm('Apakah Anda yakin ingin MENGHAPUS SEMUA FOTO presensi? Data presensi (jam, gps) akan tetap ada, hanya foto yang dihapus dari server.', ()=>{window.location='<?= base_url('admin/clear_foto_presensi') ?>'})">
                <i class="fas fa-eraser"></i> Clear Foto Presensi
            </a>
            <?php else: ?>
            <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="showConfirm('Apakah Anda yakin ingin menghapus SEMUA data presensi karyawan? Aksi ini tidak dapat dibatalkan.', ()=>{window.location='<?= base_url('admin/hapus_semua_presensi') ?>'})">
                <i class="fas fa-trash"></i> Hapus Semua Data
            </a>
            <?php endif; ?>
            <a href="<?= base_url('admin/export_excel') ?>?dari=<?= $dari ?>&sampai=<?= $sampai ?>&karyawan=<?= $karyawan_id ?>"
               class="btn btn-success btn-sm"><i class="fas fa-file-csv"></i> Export CSV</a>

            <a href="<?= base_url('admin/export_pdf') ?>?dari=<?= $dari ?>&sampai=<?= $sampai ?>&karyawan=<?= $karyawan_id ?>"
               target="_blank" class="btn btn-danger btn-sm"><i class="fas fa-print"></i> Cetak PDF</a>
        </div>
    </div>

    <!-- Form Hapus Terpilih -->
    <form id="formHapusTerpilih" method="POST" action="<?= base_url('admin/hapus_selected_presensi') ?>" style="display:none"></form>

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
                        <th>Jam Masuk</th>
                        <th>Selfie Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Selfie Pulang</th>
                        <th>GPS</th>
                        <th>Status Masuk</th>
                        <th>Status Pulang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekap)): ?>
                        <tr><td colspan="12" class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Tidak ada data presensi</p>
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
                                    <?php if ($r->jam_masuk): ?>
                                        <span class="time-badge"><i class="fas fa-clock"></i> <?= date('H:i', strtotime($r->jam_masuk)) ?></span>
                                        <?php if (isset($r->jarak_masuk) && $r->jarak_masuk !== null): ?>
                                            <br><small class="text-muted"><i class="fas fa-map-marker-alt"></i> <?= $r->jarak_masuk ?>m</small>
                                        <?php endif; ?>
                                    <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($r->foto_masuk)): ?>
                                        <img src="<?= base_url('uploads/selfie/' . $r->foto_masuk) ?>"
                                             class="rekap-selfie-thumb"
                                             onclick="lihatFoto('<?= base_url('uploads/selfie/' . $r->foto_masuk) ?>', '<?= addslashes(htmlspecialchars($r->nama, ENT_QUOTES)) ?> - Masuk')"
                                             title="Klik untuk perbesar">
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($r->jam_pulang): ?>
                                        <span class="time-badge"><i class="fas fa-clock"></i> <?= date('H:i', strtotime($r->jam_pulang)) ?></span>
                                        <?php if (isset($r->jarak_pulang) && $r->jarak_pulang !== null): ?>
                                            <br><small class="text-muted"><i class="fas fa-map-marker-alt"></i> <?= $r->jarak_pulang ?>m</small>
                                        <?php endif; ?>
                                    <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($r->foto_pulang)): ?>
                                        <img src="<?= base_url('uploads/selfie/' . $r->foto_pulang) ?>"
                                             class="rekap-selfie-thumb"
                                             onclick="lihatFoto('<?= base_url('uploads/selfie/' . $r->foto_pulang) ?>', '<?= addslashes(htmlspecialchars($r->nama, ENT_QUOTES)) ?> - Pulang')"
                                             title="Klik untuk perbesar">
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($r->latitude)): ?>
                                        <a href="https://maps.google.com/?q=<?= $r->latitude ?>,<?= $r->longitude ?>"
                                           target="_blank" class="btn-action btn-reset" title="Lihat GPS" style="width: auto; padding: 4px 10px; border-radius: 6px; font-size: 12px;">
                                            <i class="fas fa-map-marker-alt"></i> Lihat
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($r->status === 'Hadir'): ?>
                                        <span class="badge badge-success">Hadir</span>
                                    <?php elseif ($r->status === 'Terlambat'): ?>
                                        <span class="badge badge-danger">Terlambat</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning"><?= $r->status ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($r->status_pulang)): ?>
                                        <?php if ($r->status_pulang === 'Pulang Cepat'): ?>
                                            <span class="badge badge-warning">Pulang Cepat</span>
                                        <?php elseif ($r->status_pulang === 'Jam Kerja Tidak Terpenuhi'): ?>
                                            <span class="badge badge-danger">Jam Kerja Tidak Terpenuhi</span>
                                        <?php elseif ($r->status_pulang === 'Lembur'): ?>
                                            <span class="badge badge-info">Lembur</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary"><?= $r->status_pulang ?></span>
                                        <?php endif; ?>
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

<!-- Modal lihat foto selfie -->
<div class="modal-overlay" id="modalFoto">
    <div class="modal-box modal-foto-box">
        <div class="modal-header">
            <h3 id="modalFotoTitle"><i class="fas fa-camera"></i> Foto Selfie</h3>
            <button class="modal-close" onclick="document.getElementById('modalFoto').classList.remove('show')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body" style="text-align:center;padding:16px">
            <img id="modalFotoImg" src="" style="max-width:100%;border-radius:8px;max-height:70vh">
        </div>
    </div>
</div>

<script>
function lihatFoto(url, nama) {
    document.getElementById('modalFotoImg').src = url;
    document.getElementById('modalFotoTitle').innerHTML = '<i class="fas fa-camera"></i> ' + nama;
    document.getElementById('modalFoto').classList.add('show');
}
document.getElementById('modalFoto').addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('show');
});


// Filter for Unit Kerja table rows
function filterTable() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("searchFakultas");
    filter = input.value.toUpperCase();
    table = document.querySelector(".table");
    tr = table.getElementsByTagName("tr");

    for (i = 1; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[4]; // Index 4 is Fakultas/Unit Kerja column
        if (td) {
            txtValue = td.textContent || td.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

// Checkbox logic
function toggleAll(source) {
    const checkboxes = document.querySelectorAll('.row-check');
    checkboxes.forEach(cb => {
        // Hanya check yang barisnya sedang tampil (tdk terfilter)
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

    showConfirm('Hapus ' + checked.length + ' data presensi terpilih?', function() {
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
