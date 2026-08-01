<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\BookDetail[] $newestBooks */
/** @var app\models\BookDetail[] $trendingBooks */

$this->title = 'Dashboard - BookBar';
$user = Yii::$app->user->identity;
?>

<div class="dashboard-wrapper">
    <!-- Welcome Banner (Sesuai Halaman 3 PDF) -->
    <div class="welcome-banner">
        <div class="welcome-text">
            <span class="welcome-badge">Halo, Selamat Datang! 👋</span>
            <h1 class="welcome-user"><?= Html::encode($user->name) ?></h1>
            <p class="welcome-desc">Temukan jutaan petualangan, pengetahuan, dan inspirasi baru hari ini di perpustakaan digital BookBar.</p>
        </div>
        <div class="welcome-illustration">
            <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" fill="currentColor" viewBox="0 0 256 256">
                <path d="M216,40H56A16,16,0,0,0,40,56V200a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40ZM72,56H88V136H72V56Zm144,144H56V184H216v16Zm0-32H56V56H56V168H216Z"></path>
            </svg>
        </div>
    </div>

    <!-- Section: The Newest (Buku Terbaru) -->
    <section class="book-section">
        <div class="section-header">
            <h2 class="section-title">The Newest</h2>
            <p class="section-subtitle">Buku-buku terbaru yang baru saja masuk ke dalam koleksi kami</p>
        </div>
        
        <div class="book-grid">
            <?php if (empty($newestBooks)): ?>
                <div class="empty-state">Belum ada buku terbaru saat ini.</div>
            <?php else: ?>
                <?php foreach ($newestBooks as $book): ?>
                    <div class="book-card">
                        <a href="<?= Url::to(['book/detail', 'id' => $book->id_book]) ?>" class="card-link">
                            <div class="cover-wrapper">
                                <?php if ($book->cover): ?>
                                    <img src="<?= Url::to('@web/uploads/covers/' . $book->cover) ?>" alt="<?= Html::encode($book->title) ?>" class="book-cover">
                                <?php else: ?>
                                    <div class="cover-placeholder">
                                        <span><?= Html::encode(substr($book->title, 0, 2)) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="book-info">
                                <h3 class="book-title" title="<?= Html::encode($book->title) ?>"><?= Html::encode($book->title) ?></h3>
                                <p class="book-author"><?= Html::encode($book->author) ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Section: Trending -->
    <section class="book-section">
        <div class="section-header">
            <h2 class="section-title">Trending</h2>
            <p class="section-subtitle">Koleksi buku terpopuler yang paling banyak dibaca oleh pengunjung lain</p>
        </div>

        <div class="book-grid">
            <?php if (empty($trendingBooks)): ?>
                <div class="empty-state">Belum ada buku yang sedang trending.</div>
            <?php else: ?>
                <?php foreach ($trendingBooks as $book): ?>
                    <div class="book-card">
                        <a href="<?= Url::to(['book/detail', 'id' => $book->id_book]) ?>" class="card-link">
                            <div class="cover-wrapper">
                                <?php if ($book->cover): ?>
                                    <img src="<?= Url::to('@web/uploads/covers/' . $book->cover) ?>" alt="<?= Html::encode($book->title) ?>" class="book-cover">
                                <?php else: ?>
                                    <div class="cover-placeholder">
                                        <span><?= Html::encode(substr($book->title, 0, 2)) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="book-info">
                                <h3 class="book-title" title="<?= Html::encode($book->title) ?>"><?= Html::encode($book->title) ?></h3>
                                <p class="book-author"><?= Html::encode($book->author) ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<style>
/* CSS Desain Premium Pastel Dashboard */
.dashboard-wrapper {
    display: flex;
    flex-direction: column;
    gap: 40px;
}

.welcome-banner {
    background: linear-gradient(135deg, #0284C7 0%, #0369A1 100%);
    border-radius: 24px;
    padding: 36px;
    color: #FFFFFF;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 10px 25px rgba(2, 132, 199, 0.2);
}

.welcome-badge {
    background: rgba(255, 255, 255, 0.2);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.welcome-user {
    font-size: 32px;
    font-weight: 800;
    margin: 12px 0 8px;
}

.welcome-desc {
    font-size: 15px;
    opacity: 0.9;
    max-width: 580px;
    line-height: 1.6;
    margin: 0;
}

.welcome-illustration {
    opacity: 0.15;
}

.book-section {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.section-header {
    border-left: 4px solid #0EA5E9;
    padding-left: 16px;
}

.section-title {
    font-size: 22px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
}

.section-subtitle {
    font-size: 13px;
    color: #64748B;
    margin-top: 4px;
}

.book-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 24px;
}

.book-card {
    background: #FFFFFF;
    border-radius: 18px;
    overflow: hidden;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.book-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(14, 165, 233, 0.12);
    border-color: #0EA5E9;
}

.card-link {
    text-decoration: none !important;
    display: block;
}

.cover-wrapper {
    height: 260px;
    background-color: #F8FAFC;
    overflow: hidden;
    position: relative;
    border-bottom: 1.5px solid rgba(224, 242, 254, 0.8);
}

.book-cover {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.book-card:hover .book-cover {
    transform: scale(1.05);
}

.cover-placeholder {
    height: 100%;
    background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    font-weight: 800;
    color: #0369A1;
}

.book-info {
    padding: 16px;
}

.book-title {
    font-size: 15px;
    font-weight: 700;
    color: #1E293B;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.book-author {
    font-size: 12px;
    color: #64748B;
    margin-top: 6px;
    margin-bottom: 0;
}

.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px;
    background: #F1F5F9;
    border-radius: 12px;
    color: #64748B;
    font-size: 14px;
}

@media (max-width: 768px) {
    .welcome-banner {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
    .welcome-illustration {
        display: none;
    }
}
</style>