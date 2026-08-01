<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\BookDetail $book */
/** @var app\models\Library $library */
/** @var app\models\BookChapter[] $chapters */

$this->title = 'Membaca - ' . $book->title;
?>

<div class="reader-container">
    <!-- Sidebar Kiri: Konten Bab / TOC (Halaman 8 PDF) -->
    <div class="reader-sidebar">
        <div class="sidebar-header">
            <?= Html::a('← Kembali', ['book/detail', 'id' => $book->id_book], ['class' => 'back-to-detail']) ?>
            <h2 class="book-mini-title"><?= Html::encode($book->title) ?></h2>
            <p class="book-mini-author"><?= Html::encode($book->author) ?></p>
        </div>

        <div class="chapters-wrapper">
            <h3 class="chapters-title">Daftar Isi</h3>
            <ul class="chapters-list">
                <?php if (empty($chapters)): ?>
                    <li class="chapter-empty">Bab digital belum diisi admin</li>
                <?php else: ?>
                    <?php foreach ($chapters as $chapter): ?>
                        <li class="chapter-item" data-page="<?= $chapter->page ?>">
                            <a href="#" class="chapter-link">
                                <span class="chap-num">Bab <?= $chapter->chapter_number ?></span>
                                <span class="chap-title"><?= Html::encode($chapter->chapter_title) ?></span>
                                <span class="chap-page">Hal <?= $chapter->page ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>
        
        <!-- Progress Bar Indicator -->
        <div class="reader-progress-section">
            <div class="progress-labels">
                <span>Progress Membaca</span>
                <span id="progress-percent">0%</span>
            </div>
            <div class="progress-bar-track">
                <div class="progress-bar-fill" id="progress-bar"></div>
            </div>
            <p class="progress-detail">Halaman terakhir dibaca: <strong id="lbl-last-read"><?= $library->last_read ?></strong> dari <?= $book->total_page ?></p>
        </div>
    </div>

    <!-- Konten Kanan: Embedded PDF Viewer menggunakan IFrame standar -->
    <div class="reader-main">
        <?php if ($book->file): ?>
            <!-- Menambahkan parameter page bawaan PDF agar langsung loncat ke riwayat halaman terakhir -->
            <iframe 
                id="pdf-iframe" 
                src="<?= Url::to('@web/uploads/books/' . $book->file) ?>#page=<?= $library->last_read ?>" 
                class="pdf-iframe-view" 
                frameborder="0"
                allow="autoplay">
            </iframe>
        <?php else: ?>
            <div class="no-pdf-view">
                <p>File buku PDF belum tersedia untuk dibaca.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- AJAX Update Progres Membaca Interaktif -->
<script>
    const idBook = <?= $book->id_book ?>;
    const totalPages = <?= $book->total_page ?>;
    let lastReadPage = <?= $library->last_read ?>;
    const updateProgressUrl = '<?= Url::to(['library/update-progress']) ?>';

    // Update Progres Bar visual saat dimuat pertama kali
    function calculatePercent(currentPage) {
        let pct = Math.round((currentPage / totalPages) * 100);
        if (pct > 100) pct = 100;
        document.getElementById('progress-percent').innerText = pct + '%';
        document.getElementById('progress-bar').style.width = pct + '%';
        document.getElementById('lbl-last-read').innerText = currentPage;
    }

    calculatePercent(lastReadPage);

    // Mencegah navigasi default pada bab & mendengarkan klik daftar isi untuk memindahkan halaman PDF
    document.querySelectorAll('.chapter-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const targetPage = parseInt(this.getAttribute('data-page'));
            
            // Pindahkan halaman pada Iframe PDF
            const iframe = document.getElementById('pdf-iframe');
            if (iframe) {
                const srcWithPage = iframe.src.split('#')[0] + '#page=' + targetPage;
                iframe.src = srcWithPage;
            }

            // Kirim progres terbaru ke database via Fetch API
            saveReadingProgress(targetPage);
        });
    });

    // Mengirim data progres membaca ke backend controller
    function saveReadingProgress(page) {
        if (page <= 0 || page > totalPages) return;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const formData = new FormData();
        formData.append('id_book', idBook);
        formData.append('current_page', page);
        formData.append('_csrf', csrfToken);

        fetch(updateProgressUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                calculatePercent(page);
            }
        })
        .catch(err => console.error('Gagal mencatat progres membaca:', err));
    }

    // Mengisi fungsionalitas tombol navigasi simulasi manual (opsional jika PDF tidak terdeteksi scroll otomatis)
    // Di lingkungan Iframe PDF browser modern, user juga bisa didorong mencatat progres mandiri
</script>

<style>
/* CSS Desain Imersif Pembaca PDF */
.reader-container {
    display: flex;
    margin: -40px; /* Mereset margin main-content layout master agar full screen */
    height: 100vh;
    overflow: hidden;
    background-color: #0F172A;
}

.reader-sidebar {
    width: 320px;
    background-color: #1E293B;
    border-right: 1.5px solid rgba(255, 255, 255, 0.1);
    color: #F8FAFC;
    display: flex;
    flex-direction: column;
    padding: 24px;
    box-sizing: border-box;
    flex-shrink: 0;
}

.back-to-detail {
    font-size: 13px;
    font-weight: 600;
    color: #38BDF8;
    text-decoration: none !important;
    display: inline-block;
    margin-bottom: 16px;
}

.book-mini-title {
    font-size: 18px;
    font-weight: 700;
    margin: 0;
    line-height: 1.4;
}

.book-mini-author {
    font-size: 12px;
    color: #94A3B8;
    margin: 4px 0 0 0;
}

.chapters-wrapper {
    flex-grow: 1;
    overflow-y: auto;
    margin: 24px 0;
    padding-right: 4px;
}

.chapters-title {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #94A3B8;
    margin-bottom: 12px;
}

.chapters-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.chapter-item {
    background: #334155;
    border-radius: 10px;
    transition: all 0.2s ease;
}

.chapter-item:hover {
    background: #0ea5e9;
}

.chapter-link {
    display: flex;
    flex-direction: column;
    padding: 10px 14px;
    text-decoration: none !important;
    color: #FFFFFF !important;
}

.chap-num {
    font-size: 11px;
    font-weight: 700;
    opacity: 0.8;
}

.chap-title {
    font-size: 13px;
    font-weight: 600;
    margin-top: 2px;
}

.chap-page {
    align-self: flex-end;
    font-size: 11px;
    font-weight: 600;
    opacity: 0.8;
}

.chapter-empty {
    font-size: 13px;
    color: #64748B;
    text-align: center;
    padding: 20px;
}

/* Progress bar */
.reader-progress-section {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding-top: 20px;
}

.progress-labels {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    font-weight: 600;
    color: #94A3B8;
}

.progress-bar-track {
    height: 8px;
    background: #475569;
    border-radius: 4px;
    overflow: hidden;
    margin: 8px 0;
}

.progress-bar-fill {
    width: 0%;
    height: 100%;
    background: #38BDF8;
    transition: width 0.3s ease;
}

.progress-detail {
    font-size: 11px;
    color: #94A3B8;
    margin: 0;
}

.reader-main {
    flex-grow: 1;
    background-color: #334155;
    position: relative;
}

.pdf-iframe-view {
    width: 100%;
    height: 100%;
    background: #FFFFFF;
}

.no-pdf-view {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #FFFFFF;
    text-align: center;
}
</style>