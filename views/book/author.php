<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Authors $author */
/** @var app\models\BookDetail[] $books */

$this->title = 'Profil Penulis - ' . $author->name_author;
?>

<div class="author-profile-wrapper">
    <!-- Navigasi ke Catalog -->
    <div class="navigation-row">
        <?= Html::a('← Kembali', ['book/catalog'], ['class' => 'back-link']) ?>
    </div>

    <!-- Header Profil Penulis -->
    <div class="author-card-panel">
        <div class="author-grid">
            <!-- Representasi Avatar Pastel Besar -->
            <div class="author-avatar-col">
                <div class="author-avatar-placeholder">
                    <span><?= strtoupper(substr($author->name_author, 0, 1)) ?></span>
                </div>
            </div>

            <!-- Detail Biografi -->
            <div class="author-bio-col">
                <span class="badge-role">Penulis Buku</span>
                <h1 class="author-fullname"><?= Html::encode($author->name_author) ?></h1>
                
                <div class="author-bio-section">
                    <h3 class="bio-title">Biografi Singkat</h3>
                    <p class="bio-content">
                        <?= !empty($author->bio) ? nl2br(Html::encode($author->bio)) : 'Informasi biografi terperinci mengenai penulis ini belum diisi oleh tim kurator perpustakaan.' ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Karya Penulis Lainnya -->
    <section class="authored-books-section">
        <div class="section-header">
            <h2 class="section-title">Buku Ditulis oleh <?= Html::encode($author->name_author) ?></h2>
            <p class="section-subtitle">Daftar pustaka lengkap yang berhasil diterbitkan oleh penulis ini di BookBar</p>
        </div>

        <div class="authored-books-grid">
            <?php if (empty($books)): ?>
                <div class="empty-authored-panel">
                    <p class="empty-msg">Penulis ini belum memiliki buku yang terhubung di sistem kearsipan kami.</p>
                </div>
            <?php else: ?>
                <?php foreach ($books as $book): ?>
                    <div class="authored-card">
                        <a href="<?= Url::to(['book/detail', 'id' => $book->id_book]) ?>" class="authored-card-link">
                            <div class="cover-box">
                                <?php if ($book->cover): ?>
                                    <img src="<?= Url::to('@web/uploads/covers/' . $book->cover) ?>" alt="<?= Html::encode($book->title) ?>" class="cover-img">
                                <?php else: ?>
                                    <div class="cover-fallback">
                                        <span><?= Html::encode(substr($book->title, 0, 2)) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="authored-info">
                                <h3 class="authored-title" title="<?= Html::encode($book->title) ?>"><?= Html::encode($book->title) ?></h3>
                                <p class="authored-genres"><?= Html::encode($book->genres->name_genres ?? 'Umum') ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<style>
/* CSS Desain Profil Penulis */
.author-profile-wrapper {
    display: flex;
    flex-direction: column;
    gap: 36px;
}

.back-link {
    font-size: 14px;
    font-weight: 600;
    color: #0284C7;
    text-decoration: none !important;
}

.author-card-panel {
    background: #FFFFFF;
    border-radius: 24px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    padding: 36px;
    box-shadow: 0 4px 20px rgba(14, 165, 233, 0.05);
}

.author-grid {
    display: grid;
    grid-template-columns: 180px 1fr;
    gap: 36px;
    align-items: center;
}

.author-avatar-placeholder {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0284C7 0%, #0EA5E9 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 64px;
    font-weight: 800;
    color: #FFFFFF;
    box-shadow: 0 8px 20px rgba(14, 165, 233, 0.2);
}

.badge-role {
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 700;
    color: #0EA5E9;
    background: #E0F2FE;
    padding: 4px 10px;
    border-radius: 8px;
    display: inline-block;
}

.author-fullname {
    font-size: 28px;
    font-weight: 800;
    color: #0F172A;
    margin: 8px 0 16px;
}

.bio-title {
    font-size: 15px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 6px;
}

.bio-content {
    font-size: 14px;
    color: #475569;
    line-height: 1.6;
    margin: 0;
}

.authored-books-section {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.section-header {
    border-left: 4px solid #0284C7;
    padding-left: 16px;
}

.section-title {
    font-size: 18px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
}

.section-subtitle {
    font-size: 13px;
    color: #64748B;
    margin-top: 4px;
}

.authored-books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 24px;
}

.authored-card {
    background: #FFFFFF;
    border-radius: 16px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    overflow: hidden;
    transition: all 0.2s ease;
}

.authored-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 20px rgba(14, 165, 233, 0.1);
    border-color: #0EA5E9;
}

.authored-card-link {
    text-decoration: none !important;
    display: block;
}

.cover-box {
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

.cover-fallback {
    height: 100%;
    background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 800;
    color: #0369A1;
}

.authored-info {
    padding: 14px;
}

.authored-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E293B;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.authored-genres {
    font-size: 12px;
    color: #64748B;
    margin-top: 4px;
    margin-bottom: 0;
}

.empty-authored-panel {
    grid-column: 1 / -1;
    text-align: center;
    padding: 30px;
    background: #F1F5F9;
    border-radius: 12px;
    color: #64748B;
    font-size: 13.5px;
}

@media (max-width: 768px) {
    .author-grid {
        grid-template-columns: 1fr;
        text-align: center;
    }
    .author-avatar-placeholder {
        margin: 0 auto;
    }
}
</style>