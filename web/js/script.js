// ================================
// GO TO CHAPTER PAGE
// ================================
function goToPage(page){

    let pdf = document.getElementById("pdfViewer");

    let src = pdf.src.split("#")[0];

    pdf.src = src + "#page=" + page;
}

// ================================
// ADD CHAPTER (ADD & EDIT)
// ================================
function addChapter(){

    let container = document.getElementById("chapter-container");
    let items = container.querySelectorAll(".chapter-item");

    // =========================
    // CEK CHAPTER TERAKHIR
    // =========================
    if(items.length > 0){

        let last = items[items.length - 1];

        let number = last.querySelector('input[name="chapter_number[]"]').value;
        let title  = last.querySelector('input[name="chapter_title[]"]').value;
        let page   = last.querySelector('input[name="page[]"]').value;

        if(number === "" || title === "" || page === ""){
            alert("Isi chapter sebelumnya dulu!");
            return;
        }
    }

    // =========================
    // TAMBAH CHAPTER BARU
    // =========================
    let html = `
    <div class="chapter-item">
        <input type="number" name="chapter_number[]" placeholder="Chapter Number" required>
        <input type="text" name="chapter_title[]" placeholder="Chapter Title" required>
        <input type="number" name="page[]" placeholder="Page" required>

        <button type="button" onclick="addChapter()">+</button>
        <button type="button" onclick="removeChapter(this)">x</button>
    </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
}

function removeChapter(btn){
    btn.parentElement.remove();
}

function validateForm(){
    let chapters = document.querySelectorAll('input[name="chapter_number[]"]');

    if(chapters.length === 0){
        alert("Minimal 1 chapter harus diisi");
        return false;
    }

    return true;
}

// ================================
// AUTO SCROLL KE CHAPTER AKTIF
// ================================
window.addEventListener("load", function(){

    let active = document.querySelector(".chapter-btn.active");

    if(active){
        let container = document.getElementById("chapterList");

        if(container){
            container.scrollTop = active.offsetTop - 100;
        }
    }

});