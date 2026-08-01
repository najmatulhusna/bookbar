<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\User $user */

$this->title = 'Settings - BookBar';
?>

<div class="settings-wrapper">
    <!-- Header Halaman Settings (Sesuai Halaman 10 PDF) -->
    <div class="settings-header">
        <h1 class="settings-title">Settings</h1>
        <p class="settings-subtitle">Atur preferensi profil dan sistem keamanan sandi akun BookBar Anda</p>
    </div>

    <?php $form = ActiveForm::begin([
        'action' => ['settings/update'],
        'options' => [
            'enctype' => 'multipart/form-data',
            'class' => 'settings-form-layout'
        ],
    ]); ?>

    <div class="settings-grid">
        <!-- Kolom Kiri: Foto Profil Dinamis -->
        <div class="profile-picture-card">
            <h3 class="panel-section-title">Foto Profil</h3>
            
            <div class="avatar-display-wrapper">
                <?php if ($user->profile): ?>
                    <img id="profile-preview-img" src="<?= Url::to('@web/uploads/profiles/' . $user->profile) ?>" alt="Foto Profil" class="profile-large-avatar">
                <?php else: ?>
                    <div id="profile-preview-fallback" class="avatar-large-fallback">
                        <span><?= strtoupper(substr($user->name, 0, 1)) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tombol Pilih Berkas Kustom -->
            <div class="file-uploader-row">
                <label class="btn-custom-upload" for="user-profile-file">
                    <span>Unggah Foto Baru</span>
                    <?= $form->field($user, 'profile', ['template' => '{input}'])->fileInput([
                        'id' => 'user-profile-file',
                        'style' => 'display:none',
                        'accept' => 'image/*'
                    ]) ?>
                </label>
                <p class="upload-hint">Format yang didukung: PNG atau JPG. Maksimal 2MB.</p>
            </div>
        </div>

        <!-- Kolom Kanan: Detail Informasi Akun (Sesuai Halaman 10 PDF) -->
        <div class="profile-details-card">
            <h3 class="panel-section-title">Informasi Akun</h3>

            <!-- Nama Lengkap -->
            <div class="input-element-row">
                <label class="form-input-label">Nama Lengkap</label>
                <?= $form->field($user, 'name', [
                    'template' => "{input}\n{error}",
                ])->textInput([
                    'class' => 'custom-form-input',
                    'placeholder' => 'Nama Lengkap Anda'
                ]) ?>
            </div>

            <!-- Username -->
            <div class="input-element-row">
                <label class="form-input-label">Username</label>
                <?= $form->field($user, 'username', [
                    'template' => "{input}\n{error}",
                ])->textInput([
                    'class' => 'custom-form-input',
                    'placeholder' => 'username_anda'
                ]) ?>
            </div>

            <!-- Sandi Baru (Opsional) -->
            <div class="input-element-row divider-top">
                <label class="form-input-label">Password Baru (Kosongkan jika tidak diganti)</label>
                <?= Html::passwordInput('new_password', '', [
                    'class' => 'custom-form-input',
                    'placeholder' => '••••••••'
                ]) ?>
            </div>

            <!-- Tombol Simpan Perubahan -->
            <div class="form-submit-row">
                <?= Html::submitButton('Simpan Perubahan', ['class' => 'btn-submit-save']) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<!-- Preview Gambar Instan Sebelum Di-upload -->
<script>
    const fileInput = document.getElementById('user-profile-file');
    const previewImg = document.getElementById('profile-preview-img');
    const previewFallback = document.getElementById('profile-preview-fallback');

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (previewImg) {
                        previewImg.src = e.target.result;
                    } else if (previewFallback) {
                        const wrapper = document.querySelector('.avatar-display-wrapper');
                        wrapper.innerHTML = `<img id="profile-preview-img" src="${e.target.result}" class="profile-large-avatar" alt="Foto Profil">`;
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    }
</script>

<style>
/* CSS Desain Settings Premium Pastel */
.settings-wrapper {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.settings-header {
    border-bottom: 1.5px solid #E2E8F0;
    padding-bottom: 16px;
}

.settings-title {
    font-size: 28px;
    font-weight: 800;
    color: #0369A1;
    margin: 0;
}

.settings-subtitle {
    font-size: 14px;
    color: #64748B;
    margin-top: 6px;
}

.settings-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 32px;
    align-items: start;
}

.profile-picture-card, .profile-details-card {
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

/* Kiri: Avatar picture styles */
.profile-picture-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.avatar-display-wrapper {
    margin-bottom: 20px;
}

.profile-large-avatar {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 8px 20px rgba(14, 165, 233, 0.15);
    border: 3px solid #E0F2FE;
}

.avatar-large-fallback {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0284C7 0%, #0EA5E9 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    font-weight: 800;
    color: #FFFFFF;
    box-shadow: 0 8px 20px rgba(14, 165, 233, 0.15);
}

.file-uploader-row {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.btn-custom-upload {
    background: #E0F2FE;
    color: #0369A1;
    font-size: 13px;
    font-weight: 700;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-custom-upload:hover {
    background: #0EA5E9;
    color: #FFFFFF;
}

.upload-hint {
    font-size: 11px;
    color: #94A3B8;
    line-height: 1.4;
    max-width: 180px;
    margin: 0;
}

/* Kanan: Input Form details styles */
.profile-details-card {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.input-element-row {
    display: flex;
    flex-direction: column;
}

.divider-top {
    border-top: 1.5px dashed #F1F5F9;
    padding-top: 16px;
    margin-top: 8px;
}

.form-input-label {
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 8px;
}

.custom-form-input {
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

.custom-form-input:focus {
    outline: none;
    border-color: #0EA5E9;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
}

.form-submit-row {
    display: flex;
    justify-content: flex-end;
    margin-top: 12px;
}

.btn-submit-save {
    background: #0369A1;
    color: #FFFFFF;
    border: none;
    padding: 14px 32px;
    font-size: 14px;
    font-weight: 700;
    border-radius: 12px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(3, 105, 161, 0.2);
    transition: all 0.2s ease;
}

.btn-submit-save:hover {
    background: #0284C7;
    transform: translateY(-1px);
}

.help-block-error {
    font-size: 11.5px;
    color: #EF4444;
    margin-top: 4px;
}

@media (max-width: 768px) {
    .settings-grid {
        grid-template-columns: 1fr;
    }
}
</style>