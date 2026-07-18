<!-- Admin Dashboard -->
<div class="admin-dashboard" style="display: flex; flex-direction: column; gap: 24px;">
    
    <!-- Welcome Banner -->
    <div class="welcome-banner" style="background: linear-gradient(135deg, var(--primary) 0%, #1E3A8A 100%); border-radius: var(--radius-lg); padding: 24px 32px; color: white; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 30px rgba(37, 99, 235, 0.15); position: relative; overflow: hidden;">
        <div style="position: relative; z-index: 2;">
            <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 6px; letter-spacing: -0.5px;">Selamat Datang, Administrator! 👋</h2>
            <p style="font-size: 14px; color: rgba(255,255,255,0.85); margin: 0; max-width: 500px; line-height: 1.5;">Berikut adalah ringkasan absensi harian karyawan. Pantau terus tingkat kehadiran untuk menjaga produktivitas tim.</p>
        </div>
        <div style="font-size: 64px; opacity: 0.1; position: absolute; right: 32px; top: 50%; transform: translateY(-50%); z-index: 1;">
            <i class="fas fa-chart-line"></i>
        </div>
    </div>

    <!-- Overview Title -->
    <div style="display: flex; align-items: center; justify-content: space-between;">
        <h3 style="font-size: 18px; font-weight: 700; color: var(--text); margin: 0;">Ringkasan Hari Ini</h3>
        <span style="font-size: 13px; color: var(--text-secondary); background: #F1F5F9; padding: 6px 14px; border-radius: 20px; font-weight: 600;"><i class="fas fa-calendar-day"></i> <?= date('d M Y') ?></span>
    </div>

    <!-- Stat Cards -->
    <div class="stat-cards" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
        <div class="stat-card stat-primary" style="flex-direction: column; align-items: flex-start; gap: 8px; position: relative; padding: 20px;">
            <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                <span class="stat-label" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary);">Total Karyawan</span>
                <div class="stat-icon" style="background: transparent; color: var(--primary); font-size: 20px; width: auto; height: auto;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-info">
                <span class="stat-value" style="font-size: 28px; font-weight: 800; color: var(--text);"><?= $total_karyawan ?></span>
            </div>
            <div style="width: 100%; height: 3px; background: var(--primary-light); opacity: 0.2; border-radius: 2px; margin-top: 6px;"></div>
        </div>
        
        <div class="stat-card stat-success" style="flex-direction: column; align-items: flex-start; gap: 8px; position: relative; padding: 20px;">
            <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                <span class="stat-label" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary);">Hadir Hari Ini</span>
                <div class="stat-icon" style="background: transparent; color: var(--success); font-size: 20px; width: auto; height: auto;">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
            <div class="stat-info">
                <span class="stat-value" style="font-size: 28px; font-weight: 800; color: var(--text);"><?= $total_hadir ?></span>
            </div>
            <div style="width: 100%; height: 3px; background: var(--success); opacity: 0.2; border-radius: 2px; margin-top: 6px;"></div>
        </div>

        <div class="stat-card stat-danger" style="flex-direction: column; align-items: flex-start; gap: 8px; position: relative; padding: 20px;">
            <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                <span class="stat-label" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary);">Terlambat</span>
                <div class="stat-icon" style="background: transparent; color: var(--danger); font-size: 20px; width: auto; height: auto;">
                    <i class="fas fa-user-clock"></i>
                </div>
            </div>
            <div class="stat-info">
                <span class="stat-value" style="font-size: 28px; font-weight: 800; color: var(--text);"><?= $total_terlambat ?></span>
            </div>
            <div style="width: 100%; height: 3px; background: var(--danger); opacity: 0.2; border-radius: 2px; margin-top: 6px;"></div>
        </div>

        <div class="stat-card stat-warning" style="flex-direction: column; align-items: flex-start; gap: 8px; position: relative; padding: 20px;">
            <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                <span class="stat-label" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary);">Tingkat Kehadiran</span>
                <div class="stat-icon" style="background: transparent; color: var(--warning); font-size: 20px; width: auto; height: auto;">
                    <i class="fas fa-percentage"></i>
                </div>
            </div>
            <div class="stat-info" style="display: flex; align-items: baseline; gap: 8px;">
                <span class="stat-value" style="font-size: 28px; font-weight: 800; color: var(--text);">
                    <?= $total_karyawan > 0 ? round(($total_hadir / $total_karyawan) * 100) : 0 ?>%
                </span>
                <?php $rate = $total_karyawan > 0 ? round(($total_hadir / $total_karyawan) * 100) : 0; ?>
                <?php if($rate >= 80): ?>
                    <span style="color: var(--success); font-size: 11px; font-weight: bold;"><i class="fas fa-arrow-up"></i> Baik</span>
                <?php else: ?>
                    <span style="color: var(--danger); font-size: 11px; font-weight: bold;"><i class="fas fa-arrow-down"></i> Rendah</span>
                <?php endif; ?>
            </div>
            <div style="width: 100%; height: 3px; background: var(--warning); opacity: 0.2; border-radius: 2px; margin-top: 6px;">
                <div style="width: <?= $rate ?>%; height: 100%; background: var(--warning); border-radius: 2px;"></div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="chart-card">
        <div class="chart-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <?php
                $nama_bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            ?>
            <h3 style="margin: 0;"><i class="fas fa-chart-bar"></i> Grafik Kehadiran Harian — <?= $nama_bulan[(int)$bulan_filter] ?> <?= $tahun_filter ?></h3>
            <form method="GET" action="<?= base_url('admin/index') ?>" class="form-inline" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                <select name="bulan" class="form-control" onchange="this.form.submit()" style="max-width: 160px; padding: 4px 12px;">
                    <?php for ($b = 1; $b <= 12; $b++): ?>
                        <option value="<?= $b ?>" <?= ((int)$bulan_filter === $b) ? 'selected' : '' ?>><?= $nama_bulan[$b] ?></option>
                    <?php endfor; ?>
                </select>
                <select name="tahun" class="form-control" onchange="this.form.submit()" style="max-width: 120px; padding: 4px 12px;">
                    <?php for ($t = date('Y'); $t >= date('Y') - 3; $t--): ?>
                        <option value="<?= $t ?>" <?= ((int)$tahun_filter === $t) ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endfor; ?>
                </select>
                <select name="unit_kerja" class="form-control" onchange="this.form.submit()" style="max-width: 250px; padding: 4px 12px;">
                    <option value="">Semua Unit Kerja</option>
                    <?php if(!empty($list_fakultas)): ?>
                        <?php foreach($list_fakultas as $f): ?>
                            <option value="<?= $f->nama_unit ?>" <?= ($fakultas_filter === $f->nama_unit) ? 'selected' : '' ?>>
                                <?= $f->nama_unit ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </form>
        </div>
        <div class="chart-body">
            <canvas id="chartKehadiran" height="100"></canvas>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chartKehadiran');
    if (ctx) {
        const grafik = <?= json_encode($grafik) ?>;
        const tanggalLabel = grafik.map(g => g.tanggal);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: tanggalLabel,
                datasets: [
                    {
                        label: 'Hadir',
                        data: grafik.map(g => g.hadir),
                        backgroundColor: 'rgba(30, 64, 175, 0.8)', /* Unismuh Blue */
                        borderColor: 'rgba(30, 64, 175, 1)',
                        borderWidth: 1,
                        borderRadius: 6
                    },
                    {
                        label: 'Terlambat',
                        data: grafik.map(g => g.terlambat),
                        backgroundColor: 'rgba(147, 197, 253, 0.8)', /* Light Blue */
                        borderColor: 'rgba(147, 197, 253, 1)',
                        borderWidth: 1,
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { font: { family: 'Inter', size: 13 }, usePointStyle: true, padding: 20 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { font: { family: 'Inter' }, stepSize: 1 },
                        grid: { color: 'rgba(0,0,0,0.06)' }
                    },
                    x: {
                        ticks: { font: { family: 'Inter' } },
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>
