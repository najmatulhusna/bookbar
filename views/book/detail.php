<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BookDetail $book */
/** @var app\models\Comments[] $comments */
/** @var float $averageRating */
/** @var int $goodCount */
/** @var int $badCount */
/** @var app\models\Ratings $userRating */

$this->title = $book->title . ' - BookBar';
?>

<div class="book-detail-wrapper">
    <!-- Tombol Kembali -->
    <div class="detail-navigation">
        <?= Html::a('← Kembali ke Catalog', ['book/catalog'], ['class' => 'back-link']) ?>
    </div>

    <!-- Panel Utama Informasi Buku (Sesuai Halaman 7 PDF) -->
    <div class="main-detail-card">
        <div class="detail-grid">
            <!-- Kolom Cover -->
            <div class="cover-column">
                <div class="detail-cover-box">
                    <?php if ($book->cover): ?>
                        <img src="<?= Url::to('@web/uploads/covers/' . $book->cover) ?>" alt="<?= Html::encode($book->title) ?>" class="detail-cover-img">
                    <?php else: ?>
                        <div class="detail-cover-placeholder">
                            <span>No Cover</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kolom Metadata -->
            <div class="metadata-column">
                <div class="meta-header">
                    <span class="meta-genre-badge"><?= Html::encode($book->genres->name_genres ?? 'Umum') ?></span>
                    <h1 class="meta-title"><?= Html::encode($book->title) ?></h1>
                    
                    <!-- Link Author Interaktif (DIPERBAIKI: Menggunakan rute nama sebagai fallback otomatis) -->
                    <p class="meta-author-row">
                        Ditulis Oleh: 
                        <?= Html::a(
                            Html::encode($book->author), 
                            ['book/author', 'name' => $book->author], 
                            ['class' => 'interactive-author-link']
                        ) ?>
                    </p>
                </div>

                <!-- Nilai Rating Singkat -->
                <div class="detail-rating-banner">
                    <div class="rating-badge-circle">
                        <span>★</span> <?= $averageRating ?> / 5
                    </div>
                    <div class="recommend-counter">
                        <span class="rec-good">👍 <?= $goodCount ?> Bagus</span>
                        <span class="rec-bad">👎 <?= $badCount ?> Kurang</span>
                    </div>
                </div>

                <div class="meta-synopsis">
                    <h3 class="synopsis-title">Sinopsis</h3>
                    <div class="synopsis-text">
                        <?= nl2br(Html::encode($book->synopsis)) ?>
                    </div>
                </div>

                <!-- Tombol Continue Reading (Pemicu PDF Viewer) -->
                <div class="action-buttons-container">
                    <?php if ($book->file): ?>
                        <?= Html::a('Continue Reading', ['book/read', 'id' => $book->id_book], ['class' => 'btn-continue-reading']) ?>
                    <?php else: ?>
                        <button class="btn-disabled-reading" disabled>File PDF Belum Tersedia</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Rating dan Review Panel Input -->
    <div class="rating-review-form-panel">
        <h2 class="section-panel-title">Beri Rating & Rekomendasi</h2>
        
        <?= Html::beginForm(['book/rate', 'id' => $book->id_book], 'post', ['class' => 'interactive-rate-form']) ?>
            <div class="rate-elements">
                <!-- Stars Selector -->
                <div class="stars-selector-group">
                    <label class="form-panel-label">Penilaian Bintang:</label>
                    <div class="rating-stars-input">
                        <?php for($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" <?= $userRating->rating == $i ? 'checked' : '' ?> required />
                            <label for="star<?= $i ?>" title="<?= $i ?> Bintang">★</label>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Recommendation Selector -->
                <div class="rec-selector-group">
                    <label class="form-panel-label">Rekomendasi Buku:</label>
                    <div class="rec-options">
                        <label class="rec-opt-btn">
                            <input type="radio" name="recommendation" value="Good" <?= $userRating->recommendation === 'Good' ? 'checked' : '' ?> required>
                            <span class="opt-label good-opt">👍 Merekomendasikan</span>
                        </label>
                        <label class="rec-opt-btn">
                            <input type="radio" name="recommendation" value="Bad" <?= $userRating->recommendation === 'Bad' ? 'checked' : '' ?> required>
                            <span class="opt-label bad-opt">👎 Tidak Merekomendasikan</span>
                        </label>
                    </div>
                </div>

                <div class="rate-submit-wrapper">
                    <button type="submit" class="btn-submit-rating">Simpan Penilaian</button>
                </div>
            </div>
        <?= Html::endForm() ?>
    </div>

    <!-- Kolom Komentar (Halaman Komentar Sesuai PDF) -->
    <div class="comments-section-panel">
        <h2 class="section-panel-title">Diskusi & Komentar (<?= count($comments) ?>)</h2>

        <!-- Form Tambah Komentar -->
        <div class="add-comment-form">
            <?= Html::beginForm(['book/add-comment', 'id' => $book->id_book], 'post') ?>
                <div class="form-group-custom">
                    <textarea name="comment_text" rows="3" placeholder="Tuliskan komentar atau diskusi menarik mengenai buku ini..." class="comment-textarea" required></textarea>
                </div>
                <div class="submit-comment-row">
                    <button type="submit" class="btn-submit-comment">Kirim Komentar</button>
                </div>
            <?= Html::endForm() ?>
        </div>

        <!-- List Daftar Komentar -->
        <div class="comments-list-box">
            <?php if (empty($comments)): ?>
                <p class="no-comment-placeholder">Belum ada komentar di buku ini. Jadilah yang pertama memberikan ulasan diskusi!</p>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment-card-item">
                        <div class="comment-user-avatar">
                            <?php if ($comment->user->profile): ?>
                                <img src="<?= Url::to('@web/uploads/profiles/' . $comment->user->profile) ?>" alt="Avatar" class="avatar-img">
                            <?php else: ?>
                                <div class="avatar-fallback"><?= strtoupper(substr($comment->user->name, 0, 1)) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="comment-bubble">
                            <div class="bubble-header">
                                <span class="bubble-username"><?= Html::encode($comment->user->name) ?></span>
                                <span class="bubble-date"><?= Yii::$app->formatter->asRelativeTime($comment->comment_created_at) ?></span>
                            </div>
                            <p class="bubble-text"><?= nl2br(Html::encode($comment->comment_text)) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* CSS Desain Detail Buku Imersif */
.book-detail-wrapper {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.back-link {
    font-size: 14px;
    font-weight: 600;
    color: #0284C7;
    text-decoration: none !important;
}

.main-detail-card {
    background: #FFFFFF;
    border-radius: 24px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    padding: 36px;
    box-shadow: 0 4px 20px rgba(14, 165, 233, 0.05);
}

.detail-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
}

.detail-cover-box {
    width: 100%;
    height: 380px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    border: 1px solid #E2E8F0;
}

.detail-cover-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.detail-cover-placeholder {
    height: 100%;
    background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    color: #0369A1;
}

.meta-genre-badge {
    background: #E0F2FE;
    color: #0369A1;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 8px;
    display: inline-block;
    margin-bottom: 12px;
}

.meta-title {
    font-size: 30px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 10px 0;
    line-height: 1.3;
}

.meta-author-row {
    font-size: 15px;
    color: #64748B;
    margin: 0;
}

.interactive-author-link {
    color: #0ea5e9;
    font-weight: 700;
    text-decoration: none !important;
    transition: color 0.2s ease;
}

.interactive-author-link:hover {
    color: #0369a1;
    text-decoration: underline !important;
}

.detail-rating-banner {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #F8FAFC;
    padding: 14px 20px;
    border-radius: 14px;
    margin: 20px 0;
    border: 1px solid #F1F5F9;
}

.rating-badge-circle {
    background: #FEF08A;
    color: #713F12;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 14px;
}

.recommend-counter {
    display: flex;
    gap: 16px;
    font-size: 13px;
    font-weight: 600;
}

.rec-good { color: #16A34A; }
.rec-bad { color: #DC2626; }

.meta-synopsis {
    margin-bottom: 32px;
}

.synopsis-title {
    font-size: 16px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 10px;
}

.synopsis-text {
    font-size: 14px;
    color: #475569;
    line-height: 1.7;
}

.btn-continue-reading {
    display: inline-block;
    background: #0369A1;
    color: #FFFFFF !important;
    font-weight: 700;
    padding: 14px 32px;
    border-radius: 12px;
    text-decoration: none !important;
    box-shadow: 0 4px 12px rgba(3, 105, 161, 0.25);
    transition: all 0.2s ease;
}

.btn-continue-reading:hover {
    background: #0284C7;
    transform: translateY(-2px);
}

.btn-disabled-reading {
    background: #E2E8F0;
    color: #94A3B8;
    font-weight: 600;
    padding: 14px 32px;
    border-radius: 12px;
    border: none;
    cursor: not-allowed;
}

/* Styling Rating Form */
.rating-review-form-panel, .comments-section-panel {
    background: #FFFFFF;
    border-radius: 20px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    padding: 28px;
}

.section-panel-title {
    font-size: 18px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 20px;
}

.rate-elements {
    display: flex;
    flex-wrap: wrap;
    gap: 32px;
    align-items: center;
}

.form-panel-label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 8px;
}

/* CSS Stars Rating Radio button trick */
.rating-stars-input {
    display: inline-flex;
    flex-direction: row-reverse;
}

.rating-stars-input input {
    display: none;
}

.rating-stars-input label {
    font-size: 32px;
    color: #CBD5E1;
    cursor: pointer;
    transition: color 0.1s ease;
    padding: 0 2px;
}

.rating-stars-input input:checked ~ label,
.rating-stars-input label:hover,
.rating-stars-input label:hover ~ label {
    color: #FACC15;
}

.rec-options {
    display: flex;
    gap: 16px;
}

.rec-opt-btn input {
    display: none;
}

.opt-label {
    display: inline-block;
    padding: 10px 16px;
    border-radius: 10px;
    border: 1.5px solid #E2E8F0;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.rec-opt-btn input:checked + .good-opt {
    background: #DCFCE7;
    border-color: #22C55E;
    color: #15803D;
}

.rec-opt-btn input:checked + .bad-opt {
    background: #FEE2E2;
    border-color: #EF4444;
    color: #B91C1C;
}

.btn-submit-rating {
    background: #0EA5E9;
    color: #FFFFFF;
    border: none;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: 700;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(14, 165, 233, 0.15);
}

/* Styling Komentar */
.comment-textarea {
    width: 100%;
    padding: 16px;
    border-radius: 12px;
    border: 1.5px solid #E2E8F0;
    background: #F8FAFC;
    font-size: 14px;
    transition: all 0.2s ease;
    box-sizing: border-box;
    resize: none;
}

.comment-textarea:focus {
    outline: none;
    border-color: #0ea5e9;
    background: #ffffff;
}

.submit-comment-row {
    display: flex;
    justify-content: flex-end;
    margin-top: 12px;
}

.btn-submit-comment {
    background: #0369A1;
    color: #FFFFFF;
    border: none;
    padding: 12px 24px;
    font-weight: 600;
    font-size: 13px;
    border-radius: 10px;
    cursor: pointer;
}

.comments-list-box {
    margin-top: 32px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.comment-card-item {
    display: flex;
    gap: 16px;
}

.comment-user-avatar {
    flex-shrink: 0;
}

.avatar-img {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-fallback {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #E2E8F0;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.comment-bubble {
    background: #F8FAFC;
    border-radius: 16px;
    padding: 16px;
    flex-grow: 1;
    border: 1px solid #F1F5F9;
}

.bubble-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 6px;
}

.bubble-username {
    font-size: 13px;
    font-weight: 700;
    color: #1E293B;
}

.bubble-date {
    font-size: 11px;
    color: #94A3B8;
}

.bubble-text {
    font-size: 13.5px;
    color: #334155;
    line-height: 1.6;
    margin: 0;
}

.no-comment-placeholder {
    text-align: center;
    color: #94A3B8;
    padding: 24px;
    font-size: 13.5px;
}

@media (max-width: 768px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
    .detail-cover-box {
        max-width: 240px;
        height: 320px;
        margin: 0 auto;
    }
    .rate-elements {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }
}
</style>