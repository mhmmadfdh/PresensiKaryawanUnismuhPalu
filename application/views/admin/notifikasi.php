<div class="notif-page" style="padding: 20px; max-width: 800px; margin: 0 auto;">
    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
        <a href="<?= base_url('admin') ?>" style="color: #666; font-size: 20px;"><i class="fas fa-arrow-left"></i></a>
        <h2 style="margin: 0; font-size: 20px; font-weight: 700;">Notifikasi Admin</h2>
    </div>

    <?php if (empty($notifikasi)): ?>
        <div style="text-align: center; padding: 50px 20px; background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <i class="fas fa-bell-slash" style="font-size: 50px; color: #ddd; margin-bottom: 15px;"></i>
            <p style="color: #999; margin: 0;">Belum ada notifikasi baru.</p>
        </div>
    <?php else: ?>
        <div class="notif-list" style="display: flex; flex-direction: column; gap: 12px;">
            <?php foreach ($notifikasi as $n): ?>
                <a href="<?= base_url($n->target_link ?: 'admin/pengajuan') ?>" class="notif-item <?= $n->is_read ? '' : 'unread' ?>" style="text-decoration: none; color: inherit; background: #fff; padding: 16px; border-radius: 12px; position: relative; border: 1px solid #eee; transition: all 0.2s; display: block;">
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: #e8f5e9; color: #2e7d32; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div style="flex: 1;">
                            <p style="margin: 0 0 4px 0; font-size: 15px; color: #333; line-height: 1.4;"><?= nl2br(htmlspecialchars($n->pesan)) ?></p>
                            <span style="font-size: 12px; color: #999;"><?= date('d M Y, H:i', strtotime($n->created_at)) ?></span>
                        </div>
                        <?php if (!$n->is_read): ?>
                            <div style="width: 8px; height: 8px; background: #2e7d32; border-radius: 50%;"></div>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .notif-item.unread {
        background: #f1f8e9 !important;
        border-color: #c8e6c9 !important;
    }
    .notif-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: #fafafa;
    }
</style>
