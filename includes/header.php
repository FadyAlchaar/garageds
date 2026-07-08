<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? clean($pageTitle) . ' — ' : '' ?>نظام فحص السيارات | Car Inspection System</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">
        <?php $settings = getSettings(); ?>
        <?php if (!empty($settings['logo_path']) && file_exists(APP_ROOT . '/' . $settings['logo_path'])): ?>
            <img src="<?= APP_URL . '/' . $settings['logo_path'] ?>" alt="Logo" class="nav-logo">
        <?php endif; ?>
        <div class="nav-title">
            <span class="nav-title-ar"><?= clean($settings['shop_name_ar'] ?? 'نظام الفحص') ?></span>
            <span class="nav-title-en"><?= clean($settings['shop_name_en'] ?? 'Inspection System') ?></span>
        </div>
    </div>
    <ul class="navbar-menu">
        <li><a href="<?= APP_URL ?>/modules/dashboard.php">
            <span class="ar">لوحة التحكم</span>
            <span class="en">Dashboard</span>
        </a></li>
        <li><a href="<?= APP_URL ?>/modules/report-new.php">
            <span class="ar">تقرير جديد</span>
            <span class="en">New Report</span>
        </a></li>
        <li><a href="<?= APP_URL ?>/modules/settings.php">
            <span class="ar">الإعدادات</span>
            <span class="en">Settings</span>
        </a></li>
    </ul>
</nav>

<main class="main-content">
