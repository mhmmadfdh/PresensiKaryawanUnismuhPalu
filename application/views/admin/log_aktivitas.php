<!-- Log Aktivitas -->
<style>
    .log-container {
        animation: fadeUp 0.5s ease-out;
    }
    .log-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: none;
        overflow: hidden;
    }
    .log-header {
        background: linear-gradient(135deg, #1E88E5 0%, #1565C0 100%);
        padding: 24px;
        color: white;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .log-header i {
        font-size: 24px;
        background: rgba(255,255,255,0.2);
        padding: 12px;
        border-radius: 12px;
    }
    .log-header h6 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .log-header p {
        margin: 4px 0 0;
        font-size: 0.85rem;
        opacity: 0.8;
    }
    .table-custom {
        margin: 0 !important;
        border-collapse: separate;
        border-spacing: 0 8px;
        padding: 0 20px 20px;
    }
    .table-custom thead th {
        border: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 1px;
        padding: 16px;
        background: transparent;
    }
    .table-custom tbody tr {
        background: #f8fafc;
        box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        transition: all 0.3s ease;
    }
    .table-custom tbody tr:hover {
        background: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.05);
    }
    .table-custom tbody td {
        border: none;
        padding: 16px;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    .table-custom tbody tr td:first-child {
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }
    .table-custom tbody tr td:last-child {
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }
    
    .role-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .role-superadmin { background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5; }
    .role-adminunit { background: #fef3c7; color: #d97706; border: 1px solid #fcd34d; }
    .role-karyawan { background: #e0f2fe; color: #0ea5e9; border: 1px solid #7dd3fc; }
    
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 20px;
        padding: 6px 16px;
        border: 1px solid #cbd5e1;
        outline: none;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #1E88E5 !important;
        color: white !important;
        border: none !important;
        border-radius: 8px;
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="log-container">
    <!-- Filter Card -->
    <div class="filter-card" style="margin-bottom: 24px;">
        <form method="GET" action="<?= base_url('admin/log_aktivitas') ?>" class="filter-form filter-form-wide">
            <div class="filter-group">
                <label>Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="<?= isset($dari) ? $dari : '' ?>">
            </div>
            <div class="filter-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="<?= isset($sampai) ? $sampai : '' ?>">
            </div>
            <div class="filter-group">
                <label>Cari Nama Pengguna</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama admin / unit..." value="<?= isset($nama) ? htmlspecialchars($nama) : '' ?>">
            </div>
            <div class="filter-group" style="flex: 0; min-width: 140px; display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; padding: 9px 12px;"><i class="fas fa-search"></i> Filter</button>
                <?php if (!empty($dari) || !empty($sampai) || !empty($nama)): ?>
                    <a href="<?= base_url('admin/log_aktivitas') ?>" class="btn btn-secondary" style="padding: 9px 12px; display: flex; align-items: center; justify-content: center;" title="Reset Filter"><i class="fas fa-undo"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="log-card">
        <div class="log-header">
            <i class="fas fa-shield-alt"></i>
            <div>
                <h6>Audit Trail Sistem</h6>
                <p>Rekam jejak seluruh aktivitas penting pengguna untuk menjaga keamanan data.</p>
            </div>
        </div>
        <div class="card-body" style="padding: 20px;">
            <div class="table-responsive" style="overflow-x: hidden;">
                <table class="table table-custom datatable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="15%">Waktu Kejadian</th>
                            <th width="20%">Pengguna</th>
                            <th width="15%">Role Akses</th>
                            <th width="35%">Deskripsi Aktivitas</th>
                            <th width="15%">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600; color: #334155;"><?= date('d M Y', strtotime($log->created_at)) ?></div>
                                    <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;"><i class="far fa-clock"></i> <?= date('H:i:s', strtotime($log->created_at)) ?></div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #64748b; font-weight: bold;">
                                            <?= strtoupper(substr($log->nama_user, 0, 1)) ?>
                                        </div>
                                        <span style="font-weight: 600; color: #0f172a;"><?= htmlspecialchars($log->nama_user) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($log->role === 'admin'): ?>
                                        <span class="role-badge role-superadmin"><i class="fas fa-crown"></i> Superadmin</span>
                                    <?php elseif ($log->role === 'admin_unit'): ?>
                                        <span class="role-badge role-adminunit"><i class="fas fa-user-tie"></i> Admin Unit</span>
                                    <?php else: ?>
                                        <span class="role-badge role-karyawan"><i class="fas fa-user"></i> Karyawan</span>
                                    <?php endif; ?>
                                </td>
                                <td style="color: #475569; font-weight: 500;">
                                    <?= htmlspecialchars($log->aktivitas) ?>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 6px; color: #64748b; font-size: 0.8rem; background: #f1f5f9; padding: 4px 8px; border-radius: 6px; width: max-content;">
                                        <i class="fas fa-network-wired"></i> <?= htmlspecialchars($log->ip_address) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan DataTables untuk mempermudah pencarian -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function() {
    $('.datatable').DataTable({
        "order": [[ 0, "desc" ]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json",
            "search": "",
            "searchPlaceholder": "Cari aktivitas..."
        },
        "drawCallback": function() {
            $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
        }
    });
});
</script>
