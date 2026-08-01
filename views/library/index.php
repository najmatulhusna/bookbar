<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Library[] $libraryItems */
/** @var array $daysAgoData */

$this->title = 'My Library - BookBar';
?>

<div class="library-wrapper">
    <!-- Header Halaman My Library (Sesuai Halaman 9 PDF) -->
    <div class="library-header">
        <h1 class="library-title">My Library</h1>
        <p class="library-subtitle">Kelola dan pantau seluruh progres membaca buku favorit Anda di sini</p>
    </div>

    <!-- Grid Koleksi Buku di Library -->
    <div class="library-grid">
        <?php if (empty($libraryItems)): ?>
            <div class="empty-library-panel">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" viewBox="0 0 256 256" class="empty-icon">
                    <path d="M192,24H96A16,16,0,0,0,80,40V216a16,16,0,0,0,16,16h96a16,16,0,0,0,16-16V40A16,16,0,0,0,192,24Zm0,192H96V40h96Z"></path>
                </svg>
                <h3 class="empty-title">Perpustakaan Anda Masih Kosong</h3>
                <p class="empty-desc">Jelajahi catalog kami dan mulailah membaca buku untuk menambahkannya ke riwayat Anda!</p>
                <?= Html::a('Buka Catalog Buku', ['book/catalog'], ['class' => 'btn-catalog-redirect']) ?>
            </div>
        <?php else: ?>
            <?php foreach ($libraryItems as $item): ?>
                <?php 
                    $book = $item->book;
                    // PERBAIKAN: Mengganti Math.round() JavaScript menjadi fungsi bawaan PHP round()
                    $percent = $book->total_page > 0 ? round(($item->last_read / $book->total_page) * 100) : 0;
                    if ($percent > 100) $percent = 100;
                    
                    $daysAgo = $daysAgoData[$item->id_library] ?? 'Baru saja';
                ?>
                <div class="library-card">
                    <!-- Bagian Atas Card: Cover & Status -->
                    <div class="card-cover-section">
                        <?php if ($book->cover): ?>
                            <img src="<?= Url::to('@web/uploads/covers/' . $book->cover) ?>" alt="<?= Html::encode($book->title) ?>" class="library-book-cover">
                        <?php else: ?>
                            <div class="cover-placeholder-box">
                                <span>📚</span>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Badge Status (Reading / Completed) -->
                        <span class="status-badge <?= $item->status === 'completed' ? 'badge-completed' : 'badge-reading' ?>">
                            <?= $item->status === 'completed' ? 'Completed' : 'Reading' ?>
                        </span>
                    </div>

                    <!-- Detail Buku & Info Progress (Sesuai Halaman 9 PDF) -->
                    <div class="card-info-section">
                        <h3 class="lib-book-title" title="<?= Html::encode($book->title) ?>"><?= Html::encode($book->title) ?></h3>
                        <p class="lib-book-author"><?= Html::encode($book->author) ?></p>
                        
                        <!-- Progress Halaman -->
                        <div class="progress-container">
                            <div class="progress-text-row">
                                <span class="progress-lbl-page">Halaman <?= $item->last_read ?> / <?= $book->total_page ?></span>
                                <span class="progress-pct-lbl"><?= $percent ?>%</span>
                            </div>
                            <div class="progress-bar-track">
                                <div class="progress-bar-fill" style="width: <?= $percent ?>%;"></div>
                            </div>
                        </div>

                        <!-- Keterangan Waktu Terakhir Dibaca -->
                        <div class="last-read-time-row">
                            <span class="clock-icon">🕒</span>
                            <span class="time-text">Terakhir dibaca: <?= $daysAgo ?></span>
                        </div>
                    </div>

                    <!-- Panel Aksi Kontrol (Continue, Complete Toggle, Hapus) -->
                    <div class="card-actions-panel">
                        <!-- 1. Tombol Baca PDF -->
                        <?= Html::a('Continue', ['book/read', 'id' => $book->id_book], ['class' => 'btn-action-continue']) ?>

                        <!-- 2. Tombol Tandai Selesai / Membaca -->
                        <?= Html::a(
                            $item->status === 'completed' ? 'Set Reading' : 'Complete', 
                            ['library/toggle-status', 'id' => $item->id_library], 
                            [
                                'class' => $item->status === 'completed' ? 'btn-action-toggle-reading' : 'btn-action-toggle-complete',
                                'title' => 'Ubah status membaca buku'
                            ]
                        ) ?>

                        <!-- 3. Tombol Hapus Riwayat Membaca -->
                        <?= Html::a('✕', ['library/delete', 'id' => $item->id_library], [
                            'class' => 'btn-action-delete',
                            'title' => 'Hapus dari Library',
                            'data' => [
                                'confirm' => 'Apakah Anda yakin ingin menghapus buku "' . Html::encode($book->title) . '" dari daftar pustaka pribadi Anda?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
/* CSS Desain My Library Pastel Blue Premium */
.library-wrapper {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.library-header {
    border-bottom: 1.5px solid #E2E8F0;
    padding-bottom: 16px;
}

.library-title {
    font-size: 28px;
    font-weight: 800;
    color: #0369A1;
    margin: 0;
}

.library-subtitle {
    font-size: 14px;
    color: #64748B;
    margin-top: 6px;
}

.library-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 24px;
}

.library-card {
    background: #FFFFFF;
    border-radius: 20px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 15px rgba(14, 165, 233, 0.03);
    transition: all 0.3s ease;
}

.library-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 20px rgba(14, 165, 233, 0.08);
    border-color: #0EA5E9;
}

.card-cover-section {
    height: 180px;
    position: relative;
    background-color: #F8FAFC;
    overflow: hidden;
    border-bottom: 1px solid #E2E8F0;
}

.library-book-cover {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cover-placeholder-box {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
}

.status-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.badge-reading {
    background: #0EA5E9;
    color: #FFFFFF;
}

.badge-completed {
    background: #10B981;
    color: #FFFFFF;
}

.card-info-section {
    padding: 18px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.lib-book-title {
    font-size: 16px;
    font-weight: 700;
    color: #1E293B;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.lib-book-author {
    font-size: 12.5px;
    color: #64748B;
    margin: -4px 0 0 0;
}

/* Progress bar styling */
.progress-container {
    background-color: #F8FAFC;
    padding: 10px;
    border-radius: 12px;
    border: 1px solid #F1F5F9;
}

.progress-text-row {
    display: flex;
    justify-content: space-between;
    font-size: 11.5px;
    font-weight: 600;
    margin-bottom: 6px;
}

.progress-lbl-page {
    color: #475569;
}

.progress-pct-lbl {
    color: #0284C7;
}

.progress-bar-track {
    height: 6px;
    background: #E2E8F0;
    border-radius: 3px;
    overflow: hidden;
}

.progress-bar-fill {
    height: 100%;
    background: #0EA5E9;
    border-radius: 3px;
    transition: width 0.3s ease;
}

.last-read-time-row {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    color: #94A3B8;
}

/* Aksi Kontrol Panel bawah */
.card-actions-panel {
    display: flex;
    border-top: 1.5px solid #F1F5F9;
    background-color: #F8FAFC;
}

.btn-action-continue, .btn-action-toggle-complete, .btn-action-toggle-reading, .btn-action-delete {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 14px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
}

.btn-action-continue {
    flex-grow: 2;
    background-color: #F0F9FF;
    color: #0369A1 !important;
    border-right: 1px solid #F1F5F9;
}

.btn-action-continue:hover {
    background-color: #E0F2FE;
}

.btn-action-toggle-complete {
    flex-grow: 1;
    background-color: #FFFFFF;
    color: #10B981 !important;
    border-right: 1px solid #F1F5F9;
}

.btn-action-toggle-complete:hover {
    background-color: #ECFDF5;
}

.btn-action-toggle-reading {
    flex-grow: 1;
    background-color: #FFFFFF;
    color: #F59E0B !important;
    border-right: 1px solid #F1F5F9;
}

.btn-action-toggle-reading:hover {
    background-color: #FFFBEB;
}

.btn-action-delete {
    width: 48px;
    background-color: #FFFFFF;
    color: #EF4444 !important;
    font-size: 14px;
}

.btn-action-delete:hover {
    background-color: #FEF2F2;
}

/* Empty State */
.empty-library-panel {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 24px;
    background: #FFFFFF;
    border: 2px dashed #CBD5E1;
    border-radius: 24px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.empty-icon {
    color: #94A3B8;
    margin-bottom: 8px;
}

.empty-title {
    font-size: 18px;
    font-weight: 700;
    color: #334155;
    margin: 0;
}

.empty-desc {
    font-size: 13.5px;
    color: #64748B;
    max-width: 420px;
    margin: 0;
}

.btn-catalog-redirect {
    display: inline-block;
    background: #0369A1;
    color: #FFFFFF !important;
    font-weight: 600;
    font-size: 13px;
    padding: 10px 24px;
    border-radius: 10px;
    text-decoration: none !important;
    margin-top: 10px;
    box-shadow: 0 4px 12px rgba(3, 105, 161, 0.15);
}

.btn-catalog-redirect:hover {
    background: #0284C7;
}
</style>