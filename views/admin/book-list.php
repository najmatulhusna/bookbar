<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\BookDetail[] $books */

$this->title = 'Kelola Buku - Admin BookBar';
?>

<div class="admin-wrapper">
    <!-- Header Halaman Kelola Buku (Sesuai Halaman 13 PDF) -->
    <div class="admin-header">
        <div class="header-left">
            <h1 class="admin-title">Daftar Buku</h1>
            <p class="admin-subtitle">Manajemen data katalog, unggah berkas PDF, dan kelola bab buku perpustakaan</p>
        </div>
        <div class="header-right">
            <?= Html::a('+ Tambah Buku Baru', ['admin/add-book'], ['class' => 'btn-add-book-custom']) ?>
        </div>
    </div>

    <!-- Tabel Data Buku -->
    <div class="table-responsive-card">
        <table class="custom-admin-table">
            <thead>
                <tr>
                    <th style="width: 80px; text-align: center;">Cover</th>
                    <th>Judul & Penulis</th>
                    <th>Genre</th>
                    <th style="width: 120px; text-align: center;">Total Halaman</th>
                    <th style="width: 150px; text-align: center;">Tanggal Rilis</th>
                    <th style="width: 160px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($books)): ?>
                    <tr>
                        <td colspan="6" class="table-empty-state">
                            <div class="empty-box-inner">
                                <span class="empty-icon-emoji">📚</span>
                                <p class="empty-p-text">Belum ada buku yang diterbitkan.</p>
                                <p class="empty-p-subtext">Klik tombol "+ Tambah Buku Baru" di pojok kanan atas untuk mulai mengisi katalog.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <!-- Kolom Cover Mini -->
                            <td style="text-align: center;">
                                <div class="mini-cover-frame">
                                    <?php if ($book->cover): ?>
                                        <img src="<?= Url::to('@web/uploads/covers/' . $book->cover) ?>" alt="Cover" class="mini-cover-img">
                                    <?php else: ?>
                                        <div class="mini-cover-placeholder">📖</div>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Kolom Judul & Penulis -->
                            <td>
                                <div class="title-meta-cell">
                                    <strong class="cell-book-title"><?= Html::encode($book->title) ?></strong>
                                    <span class="cell-book-author"><?= Html::encode($book->author) ?></span>
                                </div>
                            </td>

                            <!-- Kolom Genre -->
                            <td>
                                <span class="badge-genre-table">
                                    <?= Html::encode($book->genres->name_genres ?? 'Umum') ?>
                                </span>
                            </td>

                            <!-- Kolom Total Halaman -->
                            <td style="text-align: center;">
                                <span class="page-count-number"><?= $book->total_page ?> Hlm</span>
                            </td>

                            <!-- Kolom Tanggal Dibuat -->
                            <td style="text-align: center;">
                                <span class="created-at-date"><?= Yii::$app->formatter->asDate($book->book_created_at, 'medium') ?></span>
                            </td>

                            <!-- Kolom Panel Aksi Kontrol (Edit & Hapus) -->
                            <td style="text-align: center;">
                                <div class="action-buttons-group">
                                    <!-- Edit -->
                                    <?= Html::a('Edit', ['admin/update-book', 'id' => $book->id_book], ['class' => 'btn-table-edit']) ?>

                                    <!-- Hapus dengan Konfirmasi Modal Bawaan Yii -->
                                    <?= Html::a('Hapus', ['admin/delete-book', 'id' => $book->id_book], [
                                        'class' => 'btn-table-delete',
                                        'data' => [
                                            'confirm' => 'Apakah Anda yakin ingin menghapus buku "' . Html::encode($book->title) . '" secara permanen? Tindakan ini tidak dapat dibatalkan.',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
/* CSS Desain Admin Panel Pastel Blue Premium */
.admin-wrapper {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1.5px solid #E2E8F0;
    padding-bottom: 20px;
    gap: 20px;
}

.admin-title {
    font-size: 28px;
    font-weight: 800;
    color: #0369A1;
    margin: 0;
}

.admin-subtitle {
    font-size: 14px;
    color: #64748B;
    margin-top: 6px;
}

.btn-add-book-custom {
    display: inline-block;
    background-color: #0369A1;
    color: #FFFFFF !important;
    font-size: 14px;
    font-weight: 700;
    padding: 12px 24px;
    border-radius: 12px;
    text-decoration: none !important;
    box-shadow: 0 4px 12px rgba(3, 105, 161, 0.15);
    transition: all 0.2s ease;
}

.btn-add-book-custom:hover {
    background-color: #0284C7;
    transform: translateY(-1px);
}

/* Table Responsive Card Styling */
.table-responsive-card {
    background: #FFFFFF;
    border-radius: 20px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(14, 165, 233, 0.03);
}

.custom-admin-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 14px;
}

.custom-admin-table th {
    background-color: #F8FAFC;
    color: #475569;
    font-weight: 700;
    padding: 18px 20px;
    border-bottom: 1.5px solid #E2E8F0;
}

.custom-admin-table td {
    padding: 16px 20px;
    border-bottom: 1px solid #F1F5F9;
    color: #334155;
    vertical-align: middle;
}

.custom-admin-table tbody tr:hover {
    background-color: #F0F9FF;
}

/* Cover Mini */
.mini-cover-frame {
    width: 48px;
    height: 64px;
    border-radius: 6px;
    overflow: hidden;
    border: 1px solid #E2E8F0;
    background-color: #F1F5F9;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.mini-cover-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.mini-cover-placeholder {
    font-size: 20px;
}

/* Metadata Text Cell */
.title-meta-cell {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.cell-book-title {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
}

.cell-book-author {
    font-size: 12.5px;
    color: #64748B;
}

.badge-genre-table {
    background-color: #E0F2FE;
    color: #0369A1;
    font-weight: 700;
    font-size: 12px;
    padding: 4px 12px;
    border-radius: 8px;
    display: inline-block;
}

.page-count-number {
    font-weight: 600;
    color: #475569;
}

.created-at-date {
    font-size: 13px;
    color: #94A3B8;
}

/* Button Group Actions */
.action-buttons-group {
    display: flex;
    justify-content: center;
    gap: 8px;
}

.btn-table-edit, .btn-table-delete {
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 700;
    border-radius: 8px;
    text-decoration: none !important;
    transition: all 0.2s ease;
}

.btn-table-edit {
    background-color: #F0F9FF;
    color: #0284C7 !important;
    border: 1px solid #BAE6FD;
}

.btn-table-edit:hover {
    background-color: #0EA5E9;
    color: #FFFFFF !important;
    border-color: #0EA5E9;
}

.btn-table-delete {
    background-color: #FEF2F2;
    color: #EF4444 !important;
    border: 1px solid #FEE2E2;
}

.btn-table-delete:hover {
    background-color: #EF4444;
    color: #FFFFFF !important;
    border-color: #EF4444;
}

/* Empty State */
.table-empty-state {
    padding: 60px 20px !important;
    text-align: center;
}

.empty-box-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.empty-icon-emoji {
    font-size: 48px;
}

.empty-p-text {
    font-size: 16px;
    font-weight: 700;
    color: #475569;
    margin: 0;
}

.empty-p-subtext {
    font-size: 13px;
    color: #94A3B8;
    max-width: 360px;
    margin: 0;
}

@media (max-width: 768px) {
    .admin-header {
        flex-direction: column;
        align-items: flex-start;
    }
    .custom-admin-table th:nth-child(4),
    .custom-admin-table td:nth-child(4),
    .custom-admin-table th:nth-child(5),
    .custom-admin-table td:nth-child(5) {
        display: none;
    }
}
</style>