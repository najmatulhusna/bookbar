<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);

// Deteksi otomatis apakah saat ini sedang membuka halaman login, signup, atau forgot password
$isAuthPage = Yii::$app->controller->id === 'auth';

// Mengambil identitas user yang sedang masuk
$user = Yii::$app->user->identity;
$isAdmin = $user && $user->role === 'admin';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    
    <!-- Google Fonts untuk tipografi modern dan elegan -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <?php $this->head() ?>
    <style>
        /* CSS Variabel untuk konsistensi warna pastel BookBar */
        :root {
            --bg-pastel: #E0F2FE;
            --primary-color: #0369A1;
            --secondary-color: #0EA5E9;
            --sidebar-bg: #FFFFFF;
            --text-main: #0F172A;
            --text-muted: #64748B;
            --accent-bg: #F0F9FF;
        }

        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            background-color: #F8FAFC;
            margin: 0;
            padding: 0;
            color: var(--text-main);
        }

        /* Container Pembungkus Halaman Utama */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Navigasi Sidebar Kiri */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            border-right: 1.5px solid rgba(224, 242, 254, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 32px 24px;
            position: fixed;
            height: 100vh;
            box-sizing: border-box;
            z-index: 100;
        }

        .brand-section {
            text-align: center;
            margin-bottom: 36px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: var(--primary-color);
            text-decoration: none;
            transition: transform 0.2s ease;
        }

        .brand-logo:hover {
            transform: scale(1.02);
            text-decoration: none;
        }

        .brand-logo svg {
            color: var(--secondary-color);
        }

        .brand-name {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
            letter-spacing: -0.5px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .nav-item:hover {
            background-color: var(--accent-bg);
            color: var(--primary-color);
            text-decoration: none;
        }

        /* State Menu Aktif */
        .nav-item.active {
            background-color: var(--primary-color);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(3, 105, 161, 0.2);
        }

        /* Menu Tambah Buku untuk Admin */
        .nav-item-admin {
            background-color: #0F172A;
            color: #FFFFFF !important;
            margin-top: 16px;
            border: 1px dashed rgba(255, 255, 255, 0.2);
        }

        .nav-item-admin:hover {
            background-color: #1E293B;
            text-decoration: none;
        }

        .logout-section {
            margin-top: auto;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 12px;
            background-color: #EF4444;
            color: #FFFFFF !important;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s ease, transform 0.1s ease;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.15);
        }

        .btn-logout:hover {
            background-color: #DC2626;
            text-decoration: none;
            transform: translateY(-1px);
        }

        /* Area Konten Utama */
        .main-content {
            flex-grow: 1;
            margin-left: 260px;
            padding: 40px;
            box-sizing: border-box;
            background-color: #F8FAFC;
            min-height: 100vh;
        }

        /* Pembungkus halaman otentikasi (tanpa sidebar) */
        .auth-layout {
            width: 100%;
            min-height: 100vh;
            background-color: var(--bg-pastel);
        }

        /* Responisvitas Layar Kecil (Mobile / Tablet) */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                padding: 24px 10px;
            }
            .brand-name {
                display: none;
            }
            .nav-item span {
                display: none;
            }
            .main-content {
                margin-left: 80px;
                padding: 20px;
            }
        }
    </style>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<?php if ($isAuthPage): ?>
    <!-- 1. Layout Khusus Halaman Auth (Tanpa Sidebar Kiri) -->
    <div class="auth-layout">
        <?= $content ?>
    </div>
<?php else: ?>
    <!-- 2. Layout Utama Aplikasi BookBar dengan Sidebar -->
    <div class="app-container">
        <aside class="sidebar">
            <div>
                <!-- Brand BookBar -->
                <div class="brand-section">
                    <a href="<?= Url::to(['book/dashboard']) ?>" class="brand-logo">
                        <img src="<?= Url::to('@web/images/bookbar-logo.jpg') ?>" alt="Logo BookBar" style="width: 32px; height: 32px; object-fit: contain;">
                        <span class="brand-name">BookBar</span>
                    </a>
                </div>

                <!-- Menu Navigasi Utama -->
                <nav class="nav-menu">
                    <!-- Dashboard -->
                    <a href="<?= Url::to(['book/dashboard']) ?>" class="nav-item <?= Yii::$app->controller->id === 'book' && Yii::$app->controller->action->id === 'dashboard' ? 'active' : '' ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 256 256">
                            <path d="M224,120v88a16,16,0,0,1-16,16H144V160a16,16,0,0,0-16-16H112a16,16,0,0,0-16,16v64H48a16,16,0,0,1-16-16V120a16,16,0,0,1,5.27-11.89l72-64a16,16,0,0,1,21.46,0l72,64A16,16,0,0,1,224,120Z"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Catalog -->
                    <a href="<?= Url::to(['book/catalog']) ?>" class="nav-item <?= Yii::$app->controller->id === 'book' && (Yii::$app->controller->action->id === 'catalog' || Yii::$app->controller->action->id === 'genre') ? 'active' : '' ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 256 256">
                            <path d="M228,64a12,12,0,0,1-12,12H164V200a12,12,0,0,1-12,12H44a12,12,0,0,1,0-24H136V76a12,12,0,0,1-12-12V44a12,12,0,0,1,24,0V64H216A12,12,0,0,1,228,64Z"></path>
                        </svg>
                        <span>Catalog</span>
                    </a>

                    <!-- My Library -->
                    <a href="<?= Url::to(['library/index']) ?>" class="nav-item <?= Yii::$app->controller->id === 'library' ? 'active' : '' ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 256 256">
                            <path d="M192,24H96A16,16,0,0,0,80,40V216a16,16,0,0,0,16,16h96a16,16,0,0,0,16-16V40A16,16,0,0,0,192,24Zm0,192H96V40h96Z"></path>
                        </svg>
                        <span>My Library</span>
                    </a>

                    <!-- Settings -->
                    <a href="<?= Url::to(['settings/index']) ?>" class="nav-item <?= Yii::$app->controller->id === 'settings' ? 'active' : '' ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 256 256">
                            <path d="M128,80a48,48,0,1,0,48,48A48,48,0,0,0,128,80Zm0,80a32,32,0,1,1,32-32A32,32,0,0,1,128,160Z"></path>
                        </svg>
                        <span>Settings</span>
                    </a>

                    <!-- Menu Tambah Buku (Hanya Terbuka untuk Akun dengan Role Admin) -->
                    <?php if ($isAdmin): ?>
                        <a href="<?= Url::to(['admin/book-list']) ?>" class="nav-item nav-item-admin <?= Yii::$app->controller->id === 'admin' ? 'active' : '' ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 256 256">
                                <path d="M208,32H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32Zm-48,96H136v24a8,8,0,0,1-16,0V128H96a8,8,0,0,1,0-16h24V88a8,8,0,0,1,16,0v24h24a8,8,0,0,1,0,16Z"></path>
                            </svg>
                            <span>Add Books</span>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>

            <!-- Bagian Logout di bawah sidebar -->
            <div class="logout-section">
                <a href="<?= Url::to(['auth/logout']) ?>" class="btn-logout">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 256 256">
                        <path d="M112,216a8,8,0,0,1-8,8H48a16,16,0,0,1-16-16V48A16,16,0,0,1,48,32h56a8,8,0,0,1,0,16H48V208h56A8,8,0,0,1,112,216Zm109.66-93.66-40-40a8,8,0,0,0-11.32,11.32L196.69,120H104a8,8,0,0,0,0,16h92.69l-26.35,26.34a8,8,0,0,0,11.32,11.32l40-40A8,8,0,0,0,221.66,122.34Z"></path>
                    </svg>
                    <span>Log Out</span>
                </a>
            </div>
        </aside>

        <!-- Container Rendernya View Konten -->
        <main class="main-content">
            <!-- Alert Notifikasi Flash (Success / Error) Global -->
            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div style="background-color: #DEF7EC; color: #03543F; padding: 16px; border-radius: 12px; margin-bottom: 24px; border: 1.5px solid #BCF0DA; font-size: 14px; font-weight: 500;">
                    <?= Yii::$app->session->getFlash('success') ?>
                </div>
            <?php endif; ?>

            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div style="background-color: #FDE8E8; color: #9B1C1C; padding: 16px; border-radius: 12px; margin-bottom: 24px; border: 1.5px solid #FBD5D5; font-size: 14px; font-weight: 500;">
                    <?= Yii::$app->session->getFlash('error') ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>
<?php endif; ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>