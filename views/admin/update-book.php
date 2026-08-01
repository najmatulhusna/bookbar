<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\BookDetail $book */
/** @var app\models\Genres[] $genres */

$this->title = 'Edit Buku - Admin';
?>

<div class="form-wrapper">
    <!-- Tombol Kembali dan Header Form -->
    <div class="form-navigation-row">
        <?= Html::a('← Kembali ke Daftar Buku', ['admin/book-list'], ['class' => 'back-to-list-link']) ?>
        <h1 class="form-title">Edit Buku</h1>
        <p class="form-subtitle">Perbarui data buku <strong>"<?= Html::encode($book->title) ?>"</strong> di bawah ini</p>
    </div>

    <?php $form = ActiveForm::begin([
        'action' => ['admin/update-publish', 'id' => $book->id_book],
        'options' => [
            'enctype' => 'multipart/form-data',
            'class' => 'book-activeform-layout'
        ],
    ]); ?>

    <div class="form-grid-layout">
        <!-- Panel Kiri: Informasi Buku & Ganti File -->
        <div class="form-left-card">
            <h3 class="panel-section-title">Detail Informasi</h3>

            <!-- Input Judul -->
            <div class="form-input-element">
                <label class="custom-field-label">Judul Buku</label>
                <?= $form->field($book, 'title', [
                    'template' => "{input}\n{error}",
                ])->textInput([
                    'class' => 'custom-panel-input',
                    'required' => true
                ]) ?>
            </div>

            <!-- Input Penulis -->
            <div class="form-input-element">
                <label class="custom-field-label">Nama Penulis / Author</label>
                <?= $form->field($book, 'author', [
                    'template' => "{input}\n{error}",
                ])->textInput([
                    'class' => 'custom-panel-input',
                    'required' => true
                ]) ?>
            </div>

            <!-- Dropdown Genre -->
            <div class="form-input-element">
                <label class="custom-field-label">Genre Buku</label>
                <?= $form->field($book, 'id_genres', [
                    'template' => "{input}\n{error}",
                ])->dropDownList(
                    ArrayHelper::map($genres, 'id_genres', 'name_genres'),
                    [
                        'prompt' => '-- Pilih Genre Buku --',
                        'class' => 'custom-panel-input select-custom-icon',
                        'required' => true
                    ]
                ) ?>
            </div>

            <!-- Input Total Halaman -->
            <div class="form-input-element">
                <label class="custom-field-label">Total Halaman Buku</label>
                <?= $form->field($book, 'total_page', [
                    'template' => "{input}\n{error}",
                ])->input('number', [
                    'class' => 'custom-panel-input',
                    'min' => 1,
                    'required' => true
                ]) ?>
            </div>

            <!-- Input Sinopsis -->
            <div class="form-input-element">
                <label class="custom-field-label">Sinopsis Buku</label>
                <?= $form->field($book, 'synopsis', [
                    'template' => "{input}\n{error}",
                ])->textarea([
                    'class' => 'custom-panel-textarea',
                    'rows' => 5
                ]) ?>
            </div>

            <!-- Bagian Unggah & Tinjau Berkas Aktif -->
            <div class="file-upload-section">
                <h4 class="subpanel-title">Berkas Buku Terpilih</h4>
                <div class="files-grid-row">
                    <!-- File Cover -->
                    <div class="file-box-col">
                        <!-- Preview Cover Lama jika ada -->
                        <?php if ($book->cover): ?>
                            <div class="mini-cover-preview-card">
                                <img src="<?= Url::to('@web/uploads/covers/' . $book->cover) ?>" alt="Cover" class="cover-thumb">
                                <span class="file-status-label">Gambar Aktif</span>
                            </div>
                        <?php endif; ?>

                        <label class="custom-file-upload-label" for="book-cover-input-edit">
                            <span class="upload-icon-label">🖼️</span>
                            <span class="upload-title-lbl">Ganti Gambar Cover</span>
                            <span class="upload-action-lbl" id="cover-file-name-info-edit">Pilih Berkas Baru (Opsional)</span>
                            <?= $form->field($book, 'cover', ['template' => '{input}'])->fileInput([
                                'id' => 'book-cover-input-edit',
                                'style' => 'display:none',
                                'accept' => 'image/*'
                            ]) ?>
                        </label>
                    </div>

                    <!-- File PDF -->
                    <div class="file-box-col">
                        <?php if ($book->file): ?>
                            <div class="mini-file-preview-card">
                                <span class="file-icon-thumb">📕</span>
                                <span class="active-file-title" title="<?= Html::encode($book->file) ?>"><?= Html::encode(substr($book->file, 11)) ?></span>
                                <span class="file-status-label">Dokumen Aktif</span>
                            </div>
                        <?php endif; ?>

                        <label class="custom-file-upload-label" for="book-pdf-input-edit">
                            <span class="upload-icon-label">📕</span>
                            <span class="upload-title-lbl">Ganti Berkas Buku (.pdf)</span>
                            <span class="upload-action-lbl" id="pdf-file-name-info-edit">Pilih PDF Baru (Opsional)</span>
                            <?= $form->field($book, 'file', ['template' => '{input}'])->fileInput([
                                'id' => 'book-pdf-input-edit',
                                'style' => 'display:none',
                                'accept' => '.pdf'
                            ]) ?>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Keterangan (Daftar Bab sudah otomatis dipertahankan di database) -->
        <div class="form-right-card flex-info-card">
            <h3 class="panel-section-title">Pemberitahuan Sistem</h3>
            
            <div class="admin-notice-panel">
                <div class="notice-icon">⚙️</div>
                <h4 class="notice-headline">Edit Daftar Isi (TOC)</h4>
                <p class="notice-paragraph">Untuk versi BookBar saat ini, pemetaan bab (*Table of Contents*) terikat secara otomatis dengan berkas PDF buku yang diunggah. Jika Anda ingin mengganti struktur bab, Anda dapat melakukannya via antarmuka manajemen basis data phpMyAdmin, atau dengan menghapus lalu menerbitkan ulang buku baru.</p>
            </div>

            <div class="publish-button-container" style="margin-top: auto; padding-top: 24px;">
                <?= Html::submitButton('Simpan Perubahan', ['class' => 'btn-publish-submit']) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<script>
    // Deteksi Berkas Baru Edit
    const coverEdit = document.getElementById('book-cover-input-edit');
    const pdfEdit = document.getElementById('book-pdf-input-edit');
    const coverInfoEdit = document.getElementById('cover-file-name-info-edit');
    const pdfInfoEdit = document.getElementById('pdf-file-name-info-edit');

    if (coverEdit && coverInfoEdit) {
        coverEdit.addEventListener('change', function() {
            if (this.files[0]) {
                coverInfoEdit.innerText = '✔️ Berkas Baru: ' + this.files[0].name;
                coverInfoEdit.style.color = '#16A34A';
            }
        });
    }

    if (pdfEdit && pdfInfoEdit) {
        pdfEdit.addEventListener('change', function() {
            if (this.files[0]) {
                pdfInfoEdit.innerText = '✔️ Berkas Baru: ' + this.files[0].name;
                pdfInfoEdit.style.color = '#16A34A';
            }
        });
    }
</script>

<style>
/* CSS Tambahan Khusus untuk Halaman Edit/Update */
.mini-cover-preview-card, .mini-file-preview-card {
    display: flex;
    align-items: center;
    gap: 12px;
    background-color: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 10px;
    border-radius: 12px;
    margin-bottom: 12px;
}

.cover-thumb {
    width: 32px;
    height: 44px;
    object-fit: cover;
    border-radius: 4px;
}

.file-icon-thumb {
    font-size: 24px;
}

.active-file-title {
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    flex-grow: 1;
}

.file-status-label {
    font-size: 9.5px;
    font-weight: 700;
    text-transform: uppercase;
    color: #0369A1;
    background-color: #E0F2FE;
    padding: 2px 8px;
    border-radius: 6px;
    white-space: nowrap;
}

.flex-info-card {
    display: flex;
    flex-direction: column;
    min-height: 400px;
}

.admin-notice-panel {
    background-color: #FFFBEB;
    border-left: 4px solid #F59E0B;
    border-radius: 12px;
    padding: 20px;
    margin-top: 12px;
}

.notice-icon {
    font-size: 28px;
    margin-bottom: 12px;
}

.notice-headline {
    font-size: 14px;
    font-weight: 700;
    color: #78350F;
    margin: 0 0 8px 0;
}

.notice-paragraph {
    font-size: 12.5px;
    color: #92400E;
    line-height: 1.6;
    margin: 0;
}
</style>