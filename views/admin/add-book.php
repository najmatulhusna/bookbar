<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\BookDetail $book */
/** @var app\models\Genres[] $genres */

$this->title = 'Tambah Buku Baru - Admin';
?>

<div class="form-wrapper">
    <!-- Tombol Kembali dan Header Form -->
    <div class="form-navigation-row">
        <?= Html::a('← Kembali ke Daftar Buku', ['admin/book-list'], ['class' => 'back-to-list-link']) ?>
        <h1 class="form-title">Tambah Buku</h1>
        <p class="form-subtitle">Lengkapi detail buku, daftarkan bab, dan unggah berkas PDF/Cover buku di bawah ini</p>
    </div>

    <?php $form = ActiveForm::begin([
        'action' => ['admin/publish'],
        'options' => [
            'enctype' => 'multipart/form-data',
            'class' => 'book-activeform-layout'
        ],
    ]); ?>

    <div class="form-grid-layout">
        <!-- Panel Kiri: Informasi Utama Buku (Sesuai Halaman 11 & 12 PDF) -->
        <div class="form-left-card">
            <h3 class="panel-section-title">Detail Buku</h3>

            <!-- Baris Input Judul Buku -->
            <div class="form-input-element">
                <label class="custom-field-label">Judul Buku</label>
                <?= $form->field($book, 'title', [
                    'template' => "{input}\n{error}",
                ])->textInput([
                    'class' => 'custom-panel-input',
                    'placeholder' => 'Masukkan judul buku lengkap...',
                    'required' => true
                ]) ?>
            </div>

            <!-- Baris Input Penulis Buku -->
            <div class="form-input-element">
                <label class="custom-field-label">Nama Penulis / Author</label>
                <?= $form->field($book, 'author', [
                    'template' => "{input}\n{error}",
                ])->textInput([
                    'class' => 'custom-panel-input',
                    'placeholder' => 'Nama lengkap penulis...',
                    'required' => true
                ]) ?>
            </div>

            <!-- Baris Input Pilihan Genre -->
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

            <!-- Baris Input Total Halaman -->
            <div class="form-input-element">
                <label class="custom-field-label">Total Halaman Buku</label>
                <?= $form->field($book, 'total_page', [
                    'template' => "{input}\n{error}",
                ])->input('number', [
                    'class' => 'custom-panel-input',
                    'placeholder' => 'Contoh: 312',
                    'min' => 1,
                    'required' => true
                ]) ?>
            </div>

            <!-- Baris Input Sinopsis Buku -->
            <div class="form-input-element">
                <label class="custom-field-label">Sinopsis Buku</label>
                <?= $form->field($book, 'synopsis', [
                    'template' => "{input}\n{error}",
                ])->textarea([
                    'class' => 'custom-panel-textarea',
                    'rows' => 5,
                    'placeholder' => 'Tuliskan deskripsi singkat atau sinopsis buku di sini...'
                ]) ?>
            </div>

            <!-- Bagian Unggah File Berkas Fisik (Sesuai Halaman 12 PDF) -->
            <div class="file-upload-section">
                <h4 class="subpanel-title">Berkas Buku</h4>
                <div class="files-grid-row">
                    <!-- File Cover (.png / .jpg) -->
                    <div class="file-box-col">
                        <label class="custom-file-upload-label" for="book-cover-input">
                            <span class="upload-icon-label">🖼️</span>
                            <span class="upload-title-lbl">Cover Buku (.png atau .jpg)</span>
                            <span class="upload-action-lbl" id="cover-file-name-info">Pilih Gambar Cover</span>
                            <?= $form->field($book, 'cover', ['template' => '{input}'])->fileInput([
                                'id' => 'book-cover-input',
                                'style' => 'display:none',
                                'accept' => 'image/*'
                            ]) ?>
                        </label>
                    </div>

                    <!-- File PDF Buku (.pdf) -->
                    <div class="file-box-col">
                        <label class="custom-file-upload-label" for="book-pdf-input">
                            <span class="upload-icon-label">📕</span>
                            <span class="upload-title-lbl">Berkas Buku (.pdf)</span>
                            <span class="upload-action-lbl" id="pdf-file-name-info">Pilih Berkas PDF Buku</span>
                            <?= $form->field($book, 'file', ['template' => '{input}'])->fileInput([
                                'id' => 'book-pdf-input',
                                'style' => 'display:none',
                                'accept' => '.pdf'
                            ]) ?>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Tabel Daftar Bab Dinamis (Sesuai Halaman 11 PDF) -->
        <div class="form-right-card">
            <div class="toc-header-row">
                <h3 class="panel-section-title no-margin">Table of Contents</h3>
                <button type="button" class="btn-add-chapter-row" id="btn-add-chapter">+ Tambah Bab</button>
            </div>
            <p class="panel-subtitle-small">Petakan nama bab ke nomor halaman di PDF untuk membantu navigasi cepat visitor.</p>

            <!-- Wadah Input Baris Bab Dinamis -->
            <div class="chapters-dynamic-list" id="chapters-list-container">
                <!-- Baris Bab Pertama secara default -->
                <div class="chapter-input-row" data-index="0">
                    <span class="chapter-number-lbl">Bab 1</span>
                    <input type="text" name="Chapters[0][title]" class="custom-panel-input chap-title-field" placeholder="Nama Judul Bab..." required>
                    <input type="number" name="Chapters[0][page]" class="custom-panel-input chap-page-field" placeholder="Halaman PDF" min="1" required>
                    <button type="button" class="btn-remove-chapter-row">✕</button>
                </div>
            </div>

            <!-- Tombol Submit Akhir (Publish) -->
            <div class="publish-button-container">
                <?= Html::submitButton('Publish', ['class' => 'btn-publish-submit']) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<!-- Logika Javascript Dinamis Baris Bab & Deteksi Upload Nama File -->
<script>
    // 1. Dinamis Tambah / Hapus Bab (TOC)
    let chapterIndex = 1;
    const container = document.getElementById('chapters-list-container');
    const btnAdd = document.getElementById('btn-add-chapter');

    if (btnAdd && container) {
        btnAdd.addEventListener('click', function() {
            const row = document.createElement('div');
            row.className = 'chapter-input-row';
            row.setAttribute('data-index', chapterIndex);

            row.innerHTML = `
                <span class="chapter-number-lbl">Bab ${chapterIndex + 1}</span>
                <input type="text" name="Chapters[${chapterIndex}][title]" class="custom-panel-input chap-title-field" placeholder="Nama Judul Bab..." required>
                <input type="number" name="Chapters[${chapterIndex}][page]" class="custom-panel-input chap-page-field" placeholder="Halaman PDF" min="1" required>
                <button type="button" class="btn-remove-chapter-row">✕</button>
            `;
            container.appendChild(row);
            chapterIndex++;
            reindexChapters();
        });

        // Hapus baris bab dinamis
        container.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-remove-chapter-row')) {
                const row = e.target.parentElement;
                row.remove();
                reindexChapters();
            }
        });
    }

    function reindexChapters() {
        const rows = container.querySelectorAll('.chapter-input-row');
        chapterIndex = rows.length;
        rows.forEach((row, idx) => {
            row.setAttribute('data-index', idx);
            row.querySelector('.chapter-number-lbl').innerText = `Bab ${idx + 1}`;
            row.querySelector('.chap-title-field').setAttribute('name', `Chapters[${idx}][title]`);
            row.querySelector('.chap-page-field').setAttribute('name', `Chapters[${idx}][page]`);
        });
    }

    // 2. Deteksi Nama Berkas Upload Instan untuk Informasikan User
    const coverInput = document.getElementById('book-cover-input');
    const pdfInput = document.getElementById('book-pdf-input');
    const coverInfo = document.getElementById('cover-file-name-info');
    const pdfInfo = document.getElementById('pdf-file-name-info');

    if (coverInput && coverInfo) {
        coverInput.addEventListener('change', function() {
            if (this.files[0]) {
                coverInfo.innerText = '✔️ ' + this.files[0].name;
                coverInfo.style.color = '#16A34A';
            }
        });
    }

    if (pdfInput && pdfInfo) {
        pdfInput.addEventListener('change', function() {
            if (this.files[0]) {
                pdfInfo.innerText = '✔️ ' + this.files[0].name;
                pdfInfo.style.color = '#16A34A';
            }
        });
    }
</script>

<style>
/* CSS Formulir Add / Edit Buku Premium */
.form-wrapper {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.form-navigation-row {
    border-bottom: 1.5px solid #E2E8F0;
    padding-bottom: 20px;
}

.back-to-list-link {
    font-size: 14px;
    font-weight: 600;
    color: #0284C7;
    text-decoration: none !important;
    display: inline-block;
    margin-bottom: 8px;
}

.form-title {
    font-size: 28px;
    font-weight: 800;
    color: #0369A1;
    margin: 0;
}

.form-subtitle {
    font-size: 14px;
    color: #64748B;
    margin-top: 6px;
}

.form-grid-layout {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 32px;
    align-items: start;
}

.form-left-card, .form-right-card {
    background: #FFFFFF;
    border-radius: 20px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    padding: 28px;
    box-shadow: 0 4px 15px rgba(14, 165, 233, 0.03);
}

.panel-section-title {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 24px;
    border-left: 4px solid #0EA5E9;
    padding-left: 10px;
}

.panel-section-title.no-margin {
    margin-bottom: 0;
}

.panel-subtitle-small {
    font-size: 12px;
    color: #94A3B8;
    margin-top: 4px;
    margin-bottom: 20px;
}

.form-input-element {
    margin-bottom: 20px;
}

.custom-field-label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 8px;
}

.custom-panel-input, .custom-panel-textarea {
    width: 100%;
    padding: 12px 16px;
    font-size: 14px;
    border: 1.5px solid #E2E8F0;
    border-radius: 12px;
    background: #F8FAFC;
    color: #334155;
    transition: all 0.2s ease;
    box-sizing: border-box;
}

.custom-panel-input:focus, .custom-panel-textarea:focus {
    outline: none;
    border-color: #0EA5E9;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
}

.select-custom-icon {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 14px center;
    background-repeat: no-repeat;
    background-size: 18px;
    padding-right: 40px;
}

.custom-panel-textarea {
    resize: none;
}

/* Bagian Upload Berkas */
.file-upload-section {
    border-top: 1.5px dashed #E2E8F0;
    margin-top: 24px;
    padding-top: 20px;
}

.subpanel-title {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
    margin: 0 0 16px 0;
}

.files-grid-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.custom-file-upload-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 24px 16px;
    background: #F8FAFC;
    border: 1.5px dashed #CBD5E1;
    border-radius: 14px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.custom-file-upload-label:hover {
    background-color: #F0F9FF;
    border-color: #0EA5E9;
}

.upload-icon-label {
    font-size: 32px;
    margin-bottom: 12px;
}

.upload-title-lbl {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
}

.upload-action-lbl {
    font-size: 11px;
    color: #0EA5E9;
    font-weight: 600;
    margin-top: 4px;
}

/* TOC Bab Panel Kanan */
.toc-header-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-add-chapter-row {
    background-color: #E0F2FE;
    color: #0369A1;
    border: none;
    font-size: 12px;
    font-weight: 700;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-add-chapter-row:hover {
    background-color: #0EA5E9;
    color: #FFFFFF;
}

.chapters-dynamic-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-height: 420px;
    overflow-y: auto;
    padding-right: 4px;
    margin-bottom: 24px;
}

.chapter-input-row {
    display: flex;
    align-items: center;
    gap: 12px;
    background-color: #F8FAFC;
    padding: 10px;
    border-radius: 12px;
    border: 1px solid #E2E8F0;
}

.chapter-number-lbl {
    font-size: 12px;
    font-weight: 700;
    color: #64748B;
    min-width: 44px;
}

.chap-title-field {
    flex-grow: 2;
}

.chap-page-field {
    width: 100px;
    text-align: center;
}

.btn-remove-chapter-row {
    background-color: transparent;
    border: none;
    color: #EF4444;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    padding: 4px 10px;
}

.btn-remove-chapter-row:hover {
    color: #DC2626;
}

/* Publish Button Row */
.publish-button-container {
    border-top: 1.5px solid #F1F5F9;
    padding-top: 20px;
    display: flex;
    justify-content: flex-end;
}

.btn-publish-submit {
    background-color: #0369A1;
    color: #FFFFFF;
    border: none;
    font-size: 14px;
    font-weight: 700;
    padding: 14px 36px;
    border-radius: 12px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(3, 105, 161, 0.25);
    transition: all 0.2s ease;
}

.btn-publish-submit:hover {
    background-color: #0284C7;
    transform: translateY(-1px);
}

.help-block-error {
    font-size: 11.5px;
    color: #EF4444;
    margin-top: 4px;
}

@media (max-width: 1024px) {
    .form-grid-layout {
        grid-template-columns: 1fr;
    }
}
</style>