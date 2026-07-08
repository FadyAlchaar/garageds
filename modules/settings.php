<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/app.php';

$pageTitle = 'الإعدادات | Settings';
$pdo       = db();
$msg       = '';
$msgType   = '';

if (isPost()) {
    $shopNameAr = trim($_POST['shop_name_ar'] ?? '');
    $shopNameEn = trim($_POST['shop_name_en'] ?? '');
    $address    = trim($_POST['shop_address']  ?? '');
    $phone      = trim($_POST['shop_phone']    ?? '');
    $email      = trim($_POST['shop_email']    ?? '');
    $logoPath   = null;

    // Handle logo upload
    if (!empty($_FILES['logo']['name'])) {
        $allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/svg+xml'];
        $ftype = mime_content_type($_FILES['logo']['tmp_name']);
        if (!in_array($ftype, $allowedTypes)) {
            $msg     = 'نوع الملف غير مسموح. يُقبل فقط: PNG, JPG, GIF, SVG | File type not allowed.';
            $msgType = 'error';
        } elseif ($_FILES['logo']['size'] > 2 * 1024 * 1024) {
            $msg     = 'حجم الملف أكبر من 2MB | File size exceeds 2MB';
            $msgType = 'error';
        } else {
            $ext      = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $filename = 'logo_' . time() . '.' . $ext;
            $dest     = APP_ROOT . '/assets/img/' . $filename;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $dest)) {
                $logoPath = 'assets/img/' . $filename;
            }
        }
    }

    if ($msgType !== 'error') {
        $current = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();
        if ($logoPath === null && !empty($current['logo_path'])) {
            $logoPath = $current['logo_path'];
        }

        if ($current) {
            $stmt = $pdo->prepare("
                UPDATE settings SET
                    shop_name_ar = :ar,
                    shop_name_en = :en,
                    shop_address = :addr,
                    shop_phone   = :phone,
                    shop_email   = :email,
                    logo_path    = :logo
                WHERE id = :id
            ");
            $stmt->execute([
                ':ar'    => $shopNameAr,
                ':en'    => $shopNameEn,
                ':addr'  => $address,
                ':phone' => $phone,
                ':email' => $email,
                ':logo'  => $logoPath,
                ':id'    => $current['id'],
            ]);
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO settings (shop_name_ar, shop_name_en, shop_address, shop_phone, shop_email, logo_path)
                VALUES (:ar, :en, :addr, :phone, :email, :logo)
            ");
            $stmt->execute([
                ':ar' => $shopNameAr, ':en' => $shopNameEn,
                ':addr' => $address, ':phone' => $phone,
                ':email' => $email,  ':logo' => $logoPath,
            ]);
        }
        $msg     = 'تم حفظ الإعدادات بنجاح ✅ | Settings saved successfully';
        $msgType = 'success';
    }
}

$settings = getSettings();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1>
        <span class="ar">إعدادات الورشة</span>
        <span class="en">Workshop Settings</span>
    </h1>
</div>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?>"><?= clean($msg) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <span class="ar">معلومات الورشة</span>
                <span class="en">Workshop Information</span>
            </div>
            <div class="form-group">
                <label class="required">
                    <span class="ar">اسم الورشة بالعربية</span>
                    <span class="en">Workshop Name (Arabic)</span>
                </label>
                <input type="text" name="shop_name_ar"
                    value="<?= clean($settings['shop_name_ar'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="required">
                    <span class="ar">اسم الورشة بالإنجليزية</span>
                    <span class="en">Workshop Name (English)</span>
                </label>
                <input type="text" name="shop_name_en"
                    value="<?= clean($settings['shop_name_en'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>
                    <span class="ar">العنوان</span>
                    <span class="en">Address</span>
                </label>
                <textarea name="shop_address" rows="2"><?= clean($settings['shop_address'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>
                    <span class="ar">رقم الهاتف</span>
                    <span class="en">Phone Number</span>
                </label>
                <input type="tel" name="shop_phone"
                    value="<?= clean($settings['shop_phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>
                    <span class="ar">البريد الإلكتروني</span>
                    <span class="en">Email</span>
                </label>
                <input type="email" name="shop_email"
                    value="<?= clean($settings['shop_email'] ?? '') ?>">
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="ar">شعار الورشة</span>
                <span class="en">Workshop Logo</span>
            </div>

            <?php if (!empty($settings['logo_path']) && file_exists(APP_ROOT . '/' . $settings['logo_path'])): ?>
            <div style="text-align:center; margin-bottom:1.5rem">
                <img src="<?= APP_URL . '/' . $settings['logo_path'] ?>"
                     alt="Current Logo"
                     style="max-height:120px; max-width:100%; border:1px solid var(--border); border-radius:var(--radius); padding:8px">
                <div class="en" style="margin-top:0.5rem; font-size:0.8rem">Current logo</div>
            </div>
            <?php else: ?>
            <div style="text-align:center; padding:2rem; background:#f9fafb; border-radius:var(--radius); margin-bottom:1rem; border:2px dashed var(--border)">
                <div style="font-size:3rem">🏪</div>
                <div class="ar" style="color:var(--text-muted)">لا يوجد شعار</div>
                <div class="en" style="color:var(--text-muted); font-size:0.8rem">No logo uploaded</div>
            </div>
            <?php endif; ?>

            <div class="form-group">
                <label>
                    <span class="ar">رفع شعار جديد</span>
                    <span class="en">Upload New Logo</span>
                </label>
                <input type="file" name="logo" accept="image/png,image/jpeg,image/gif,image/svg+xml"
                    style="padding:0.4rem; border:1px dashed var(--border)">
                <div class="en" style="font-size:0.75rem; color:var(--text-muted); margin-top:4px">
                    PNG, JPG, SVG — Max 2MB. Recommended: transparent PNG, min 300×100px
                </div>
            </div>

            <div class="card" style="background:#fffbeb; border-color:#fde68a; margin-top:1rem">
                <div class="ar" style="font-size:0.9rem; color:#92400e; font-weight:600">ملاحظة</div>
                <div class="en" style="font-size:0.8rem; color:#92400e; margin-top:4px">
                    The logo appears on the navigation bar and on every printed PDF report.
                    Use a transparent background PNG for best results.
                </div>
            </div>
        </div>
    </div>

    <div style="text-align:center; margin-top:1rem">
        <button type="submit" class="btn btn-primary btn-lg">
            💾 <span class="ar">حفظ الإعدادات</span>&nbsp;<span class="en">Save Settings</span>
        </button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
