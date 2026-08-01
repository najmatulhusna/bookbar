<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Genres[] $genres */
/** @var app\models\BookDetail[] $books */
/** @var yii\data\Pagination $pages */
/** @var string|null $search */
/** @var string|null $selectedGenre */
/** @var string $sort */

$this->title = 'Catalog Buku - BookBar';

// Map icon gambar kustom kamu di folder web/images/genres/
$genreIcons = [
    'Pendidikan' => 'pendidikan.png',
    'Non-Fiksi'  => 'non-fiksi.png',
    'Fiksi'      => 'fiksi.png',
    'Novel'      => 'novel.png',
    'Komik'      => 'komik.png',
    'Buku impor' => 'buku-impor.png',
];
?>

<div class="catalog-wrapper">
    <!-- Header Utama (Sesuai Halaman 4 PDF) -->
    <div class="catalog-header">
        <h1 class="catalog-title">Catalog</h1>
        <p class="catalog-subtitle">Jelajahi, cari, dan saring seluruh pustaka koleksi BookBar</p>
    </div>

    <!-- Kotak Pencarian, Filter & Sorting Panel -->
    <div class="control-panel-card">
        <form method="get" action="<?= Url::to(['book/catalog']) ?>" class="filter-form" id="catalog-filter-form">
            <!-- Parameter r wajib ada jika prettyUrl dinonaktifkan di Yii2 -->
            <input type="hidden" name="r" value="book/catalog">
            <!-- Menyimpan status genre yang sedang terpilih saat submit form -->
            <input type="hidden" name="genre_id" value="<?= Html::encode($selectedGenre) ?>" id="selected-genre-input">

            <div class="search-sort-row">
                <!-- Input Pencarian -->
                <div class="search-box-container">
                    <span class="search-icon">🔍</span>
                    <input type="text" name="search" value="<?= Html::encode($search) ?>" class="search-input-field" placeholder="Cari judul buku atau penulis...">
                </div>

                <!-- Dropdown Urutan (Sorting) -->
                <div class="sort-box-container">
                    <select name="sort" class="sort-dropdown-select" onchange="document.getElementById('catalog-filter-form').submit();">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Terbaru rilis</option>
                        <option value="alphabetical" <?= $sort === 'alphabetical' ? 'selected' : '' ?>>Abjad (A - Z)</option>
                    </select>
                </div>
                
                <!-- Tombol Submit Pencarian -->
                <button type="submit" class="btn-search-submit">Cari</button>
            </div>

            <!-- Filter Pills / Chips Genre -->
            <div class="genre-pills-row">
                <span class="filter-label-text">Genre:</span>
                <div class="pills-list">
                    <!-- Tombol "Semua" -->
                    <button type="button" class="genre-pill-btn <?= empty($selectedGenre) ? 'active' : '' ?>" onclick="selectGenre('')">
                        Semua
                    </button>

                    <?php foreach ($genres as $genre): ?>
                        <button type="button" class="genre-pill-btn <?= (string)$selectedGenre === (string)$genre->id_genres ? 'active' : '' ?>" onclick="selectGenre('<?= $genre->id_genres ?>')">
                            <?= Html::encode($genre->name_genres) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- Menampilkan Hasil Pencarian Buku (Sesuai Halaman 5 & 6 PDF) -->
    <div class="catalog-results-section">
        <h2 class="results-title-info">
            <?php if (!empty($search)): ?>
                Hasil Pencarian: "<?= Html::encode($search) ?>"
            <?php else: ?>
                Katalog Buku Terbuka
            <?php endif; ?>
        </h2>

        <div class="books-display-grid">
            <?php if (empty($books)): ?>
                <div class="empty-books-panel">
                    <div class="empty-icon-box">📚</div>
                    <p class="empty-text">Buku Tidak Ditemukan</p>
                    <p class="empty-subtext">Maaf, kami tidak menemukan buku yang cocok dengan kriteria pencarian atau penyaringan Anda.</p>
                    <?= Html::a('Reset Pencarian', ['book/catalog'], ['class' => 'btn-reset-catalog']) ?>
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
                                <span class="info-genre-tag"><?= Html::encode($book->genres->name_genres ?? 'Umum') ?></span>
                                <h3 class="info-title" title="<?= Html::encode($book->title) ?>"><?= Html::encode($book->title) ?></h3>
                                <p class="info-author"><?= Html::encode($book->author) ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- PAGINATION DINAMIS KUSTOM BARU (Tema Pastel Blue Premium) -->
    <?php if ($pages->getPageCount() > 1): ?>
        <div class="pagination-container">
            <div class="custom-pastel-pagination">
                <!-- Tombol Sebelumnya -->
                <?php if ($pages->getPage() > 0): ?>
                    <a href="<?= Url::current(['page' => $pages->getPage()]) ?>" class="pag-btn">« Prev</a>
                <?php else: ?>
                    <span class="pag-btn disabled">« Prev</span>
                <?php endif; ?>

                <!-- Loop Angka Halaman -->
                <?php for ($i = 0; $i < $pages->getPageCount(); $i++): ?>
                    <a href="<?= Url::current(['page' => $i + 1]) ?>" class="pag-btn <?= $pages->getPage() === $i ? 'active' : '' ?>">
                        <?= $i + 1 ?>
                    </a>
                <?php endfor; ?>

                <!-- Tombol Selanjutnya -->
                <?php if ($pages->getPage() < $pages->getPageCount() - 1): ?>
                    <a href="<?= Url::current(['page' => $pages->getPage() + 2]) ?>" class="pag-btn">Next »</a>
                <?php else: ?>
                    <span class="pag-btn disabled">Next »</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    // Memilih genre & otomatis submit form pencarian
    function selectGenre(genreId) {
        document.getElementById('selected-genre-input').value = genreId;
        document.getElementById('catalog-filter-form').submit();
    }
</script>

<style>
/* CSS Desain Pencarian, Filter & Pagination Premium */
.catalog-wrapper {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.catalog-header {
    border-bottom: 1.5px solid #E2E8F0;
    padding-bottom: 16px;
}

.catalog-title {
    font-size: 28px;
    font-weight: 800;
    color: #0369A1;
    margin: 0;
}

.catalog-subtitle {
    font-size: 14px;
    color: #64748B;
    margin-top: 6px;
}

/* Kotak Kontrol Panel */
.control-panel-card {
    background: #FFFFFF;
    border-radius: 20px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    padding: 24px;
    box-shadow: 0 4px 15px rgba(14, 165, 233, 0.03);
}

.search-sort-row {
    display: flex;
    gap: 16px;
    margin-bottom: 20px;
}

.search-box-container {
    flex-grow: 1;
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 16px;
    font-size: 16px;
    color: #94A3B8;
}

.search-input-field {
    width: 100%;
    padding: 14px 16px 14px 44px;
    font-size: 14px;
    border: 1.5px solid #E2E8F0;
    border-radius: 12px;
    background: #F8FAFC;
    color: #334155;
    transition: all 0.2s ease;
    box-sizing: border-box;
}

.search-input-field:focus {
    outline: none;
    border-color: #0EA5E9;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
}

.sort-box-container {
    width: 180px;
}

.sort-dropdown-select {
    width: 100%;
    padding: 14px 16px;
    font-size: 14px;
    border: 1.5px solid #E2E8F0;
    border-radius: 12px;
    background: #F8FAFC;
    color: #334155;
    cursor: pointer;
    box-sizing: border-box;
}

.sort-dropdown-select:focus {
    outline: none;
    border-color: #0EA5E9;
}

.btn-search-submit {
    background: #0369A1;
    color: #FFFFFF;
    border: none;
    padding: 0 28px;
    font-size: 14px;
    font-weight: 700;
    border-radius: 12px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(3, 105, 161, 0.15);
    transition: all 0.2s ease;
}

.btn-search-submit:hover {
    background: #0284C7;
}

/* Genre Pills Row */
.genre-pills-row {
    display: flex;
    align-items: center;
    gap: 16px;
    border-top: 1.5px dashed #F1F5F9;
    padding-top: 16px;
}

.filter-label-text {
    font-size: 13px;
    font-weight: 700;
    color: #475569;
}

.pills-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.genre-pill-btn {
    background: #F1F5F9;
    color: #475569;
    border: none;
    font-size: 12.5px;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.genre-pill-btn:hover {
    background: #E2E8F0;
    color: #1E293B;
}

.genre-pill-btn.active {
    background: #E0F2FE;
    color: #0369A1;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(14, 165, 233, 0.1);
}

/* Hasil Penjelajahan Buku */
.catalog-results-section {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.results-title-info {
    font-size: 18px;
    font-weight: 700;
    color: #1E293B;
    margin: 0;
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
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.info-genre-tag {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    color: #0EA5E9;
    letter-spacing: 0.5px;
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
    margin: 0;
}

/* Empty State */
.empty-books-panel {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: #FFFFFF;
    border: 2px dashed #CBD5E1;
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.empty-icon-box {
    font-size: 48px;
}

.empty-text {
    font-size: 16px;
    font-weight: 700;
    color: #475569;
    margin: 0;
}

.empty-subtext {
    font-size: 13px;
    color: #94A3B8;
    max-width: 360px;
    margin: 0;
}

.btn-reset-catalog {
    background: #0369A1;
    color: #FFFFFF !important;
    font-weight: 600;
    font-size: 13px;
    padding: 8px 20px;
    border-radius: 8px;
    text-decoration: none !important;
    margin-top: 8px;
}

/* CSS PAGINATION KUSTOM PASTEL BLUE */
.pagination-container {
    display: flex;
    justify-content: center;
    margin-top: 24px;
}

.custom-pastel-pagination {
    display: flex;
    align-items: center;
    gap: 6px;
    background-color: #FFFFFF;
    padding: 8px 16px;
    border-radius: 30px;
    border: 1.5px solid rgba(224, 242, 254, 0.8);
    box-shadow: 0 4px 10px rgba(14, 165, 233, 0.02);
}

.pag-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 8px;
    font-size: 13px;
    font-weight: 700;
    color: #475569 !important;
    border-radius: 50%;
    text-decoration: none !important;
    transition: all 0.2s ease;
    box-sizing: border-box;
}

.pag-btn:hover:not(.disabled) {
    background-color: #F1F5F9;
    color: #1E293B !important;
}

.pag-btn.active {
    background-color: #0369A1;
    color: #FFFFFF !important;
    box-shadow: 0 4px 10px rgba(3, 105, 161, 0.2);
}

.pag-btn.disabled {
    color: #94A3B8 !important;
    cursor: not-allowed;
    opacity: 0.5;
}

@media (max-width: 768px) {
    .search-sort-row {
        flex-direction: column;
    }
    .sort-box-container {
        width: 100%;
    }
}
</style>