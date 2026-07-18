<div class="notif-page" style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px;">
    <div class="page-header-card" style="display: flex; align-items: center; gap: 15px; margin-bottom: 8px;">
        <a href="<?= base_url('karyawan') ?>" class="btn-back"><i class="fas fa-arrow-left"></i></a>
        <h2 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">Notifikasi</h2>
    </div>

    <?php if (empty($notifikasi)): ?>
        <div style="text-align: center; padding: 60px 20px; background: #fff; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <i class="fas fa-bell-slash" style="font-size: 60px; color: #ddd; margin-bottom: 15px;"></i>
            <p style="color: #999; margin: 0; font-size: 16px;">Belum ada notifikasi.</p>
        </div>
    <?php else: ?>
        <div class="notif-list" style="display: flex; flex-direction: column; gap: 12px;">
            <?php foreach ($notifikasi as $n): ?>
                <?php
                    // Determine icon and color based on notification content
                    $icon = 'fa-bell';
                    $icon_bg = '#f0f7ff';
                    $icon_color = '#1e88e5';
                    $pesan_lower = strtolower($n->pesan);
                    if (strpos($pesan_lower, 'cuti') !== false) {
                        $icon = 'fa-calendar-times';
                        $icon_bg = '#fff3e0';
                        $icon_color = '#ef6c00';
                    } else if (strpos($pesan_lower, 'dinas') !== false) {
                        $icon = 'fa-briefcase';
                        $icon_bg = '#e3f2fd';
                        $icon_color = '#1976d2';
                    } else if (strpos($pesan_lower, 'disetujui') !== false || strpos($pesan_lower, 'setuju') !== false) {
                        $icon = 'fa-check-circle';
                        $icon_bg = '#e8f5e9';
                        $icon_color = '#2e7d32';
                    } else if (strpos($pesan_lower, 'ditolak') !== false || strpos($pesan_lower, 'tolak') !== false) {
                        $icon = 'fa-times-circle';
                        $icon_bg = '#ffebee';
                        $icon_color = '#c62828';
                    }
                    $link = !empty($n->target_link) ? base_url($n->target_link) : base_url('karyawan/pengajuan');
                ?>
                <a href="<?= $link ?>" class="notif-item <?= $n->is_read ? '' : 'unread' ?>" style="text-decoration: none; color: inherit; background: #fff; padding: 16px; border-radius: 12px; position: relative; border: 1px solid #eee; transition: all 0.2s; display: block;">
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <div style="width: 42px; height: 42px; border-radius: 12px; background: <?= $icon_bg ?>; color: <?= $icon_color ?>; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 18px;">
                            <i class="fas <?= $icon ?>"></i>
                        </div>
                        <div style="flex: 1;">
                            <p style="margin: 0 0 6px 0; font-size: 14px; color: #333; line-height: 1.5;">
                                <?php
                                    $pesan = htmlspecialchars($n->pesan);
                                    if (strpos($pesan, '. Catatan: ') !== false) {
                                        $parts = explode('. Catatan: ', $pesan);
                                        echo nl2br($parts[0]);
                                        echo '
                                        <div style="margin-top: 10px; padding: 12px 14px; background: #fff8e1; border-left: 4px solid #ffb300; border-radius: 8px; font-size: 13px; color: #b78103; font-weight: 500; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: flex-start; gap: 8px;">
                                            <i class="fas fa-exclamation-circle" style="margin-top: 2px; flex-shrink: 0;"></i> 
                                            <span><strong style="font-weight: 700;">Catatan Admin:</strong> ' . $parts[1] . '</span>
                                        </div>';
                                    } else if (strpos($pesan, '. Alasan: ') !== false) {
                                        $parts = explode('. Alasan: ', $pesan);
                                        echo nl2br($parts[0]);
                                        echo '
                                        <div style="margin-top: 10px; padding: 12px 14px; background: #ffebee; border-left: 4px solid #e53935; border-radius: 8px; font-size: 13px; color: #c62828; font-weight: 500; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: flex-start; gap: 8px;">
                                            <i class="fas fa-info-circle" style="margin-top: 2px; flex-shrink: 0;"></i> 
                                            <span><strong style="font-weight: 700;">Alasan Penolakan:</strong> ' . $parts[1] . '</span>
                                        </div>';
                                    } else {
                                        echo nl2br($pesan);
                                    }
                                ?>
                            </p>
                            <span style="font-size: 12px; color: #999;">
                                <i class="fas fa-clock"></i> <?= date('d M Y, H:i', strtotime($n->created_at)) ?>
                            </span>
                        </div>
                        <?php if (!$n->is_read): ?>
                            <div style="width: 10px; height: 10px; background: #4caf50; border-radius: 50%; flex-shrink: 0; margin-top: 5px;"></div>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .notif-item.unread {
        background: #f9fff9 !important;
        border-color: #e0f2e1 !important;
    }
    .notif-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        background: #fafafa;
    }
</style>
