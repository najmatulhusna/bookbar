<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Genres $genre */
/** @var app\models\BookDetail[] $books */

$this->title = 'Buku ' . $genre->name_genres . ' - BookBar';
?>

<div class="genre-books-wrapper">
    <!-- Tombol Kembali dan Header Halaman -->
    <div class="page-header-row">
        <?= Html::a('← Kembali ke Catalog', ['book/catalog'], ['class' => 'btn-back-link']) ?>
        <div class="header-text-block">
            <span class="genre-badge-top">Kategori</span>
            <h1 class="genre-header-title"><?= Html::encode($genre->name_genres) ?></h1>
            <p class="genre-header-desc">Menampilkan koleksi buku yang berfokus pada bidang <?= Html::encode($genre->name_genres) ?></p>
        </div>
    </div>

    <!-- Grid Buku Sesuai Desain Halaman 5 & 6 PDF -->
    <div class="books-display-grid">
        <?php if (empty($books)): ?>
            <div class="empty-books-panel">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" viewBox="0 0 256 256" style="color: #94A3B8; margin-bottom: 16px;">
                    <path d="M228,64a12,12,0,0,1-12,12H164V200a12,12,0,0,1-12,12H44a12,12,0,0,1,0-24H136V76a12,12,0,0,1-12-12V44a12,12,0,0,1,24,0V64H216A12,12,0,0,1,228,64Z"></path>
                </svg>
                <p class="empty-text">Koleksi Buku Kosong</p>
                <p class="empty-subtext">Saat ini belum ada buku yang diterbitkan dalam kategori genre ini.</p>
            </div>
        <?php else: ?>
            <?php foreach ($books as $book): ?>
                <div class="book-item-card">
                    <a href="<?= Url::to(['book/detail', 'id' => $book->id_book]) ?>" class="book-item-link">
                        <div class="cover-container">
                            <?php if ($book->cover): ?>
                                <img src="<?= Url::to('@web/uploads/covers/' . $book->cover) ?>" alt="<?= Html::encode($book->title) ?>" class="cover-img">
                            <?php else: ?>
                                <div class="cover-text-fallback">
                                    <span><?= Html::encode(substr($book->title, 0, 2)) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="info-container">
                            <h3 class="info-title" title="<?= Html::encode($book->title) ?>"><?= Html::encode($book->title) ?></h3>
                            <p class="info-author"><?= Html::encode($book->author) ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
/* CSS Desain Koleksi Kategori */
.genre-books-wrapper {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.page-header-row {
    display: flex;
    flex-direction: column;
    gap: 16px;
    border-bottom: 1.5px solid #E2E8F0;
    padding-bottom: 24px;
}

.btn-back-link {
    align-self: flex-start;
    font-size: 14px;
    font-weight: 600;
    color: #0284C7;
    text-decoration: none !important;
    transition: color 0.2s ease;
}

.btn-back-link:hover {
    color: #0369A1;
}

.genre-badge-top {
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: #0EA5E9;
    background: #E0F2FE;
    padding: 4px 10px;
    border-radius: 8px;
    display: inline-block;
    margin-bottom: 8px;
}

.genre-header-title {
    font-size: 28px;
    font-weight: 800;
    color: #0F172A;
    margin: 0;
}

.genre-header-desc {
    font-size: 14px;
    color: #64748B;
    margin-top: 6px;
}

.books-display-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 24px;
}

.book-item-card {
    background: #FFFFFF;
    border-radius: 16px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    overflow: hidden;
    transition: all 0.2s ease;
}

.book-item-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 20px rgba(14, 165, 233, 0.1);
    border-color: #0EA5E9;
}

.book-item-link {
    text-decoration: none !important;
    display: block;
}

.cover-container {
    height: 240px;
    background-color: #F8FAFC;
    overflow: hidden;
    border-bottom: 1.5px solid rgba(224, 242, 254, 0.8);
}

.cover-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cover-text-fallback {
    height: 100%;
    background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 800;
    color: #0369A1;
}

.info-container {
    padding: 14px;
}

.info-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E293B;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.info-author {
    font-size: 12px;
    color: #64748B;
    margin-top: 4px;
    margin-bottom: 0;
}

.empty-books-panel {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: #FFFFFF;
    border: 2px dashed #E2E8F0;
    border-radius: 20px;
}

.empty-text {
    font-size: 16px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 4px;
}

.empty-subtext {
    font-size: 13px;
    color: #94A3B8;
}
</style>