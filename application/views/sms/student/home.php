<div class="container" style="max-width: 960px; margin: 24px auto;">
    <h2 style="margin-bottom: 8px;">Student Home</h2>
    <p style="margin-top: 0;">You are logged in as <strong><?php echo html_escape($sms_user['full_name'] ?? ''); ?></strong>.</p>

    <div style="padding: 16px; border: 1px solid #e5e7eb; border-radius: 10px; background: #fff;">
        <p style="margin: 0 0 10px 0;">
            This SMS v1 demo currently has admin screens. Student-specific pages (fees status, attendance, profile) can be added next.
        </p>
        <a href="<?php echo site_url('sms/logout'); ?>" style="display: inline-block; padding: 10px 14px; background: #111827; color: #fff; border-radius: 8px; text-decoration: none;">Logout</a>
    </div>
</div>

