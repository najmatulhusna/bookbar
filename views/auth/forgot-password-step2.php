<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\User $user */

$this->title = 'Pertanyaan Keamanan - BookBar';

// Helper penerjemah list pertanyaan ke Indonesia yang bersahabat
$securityQuestions = [
    'What is your favorite color?' => 'Apa warna favorit Anda?',
    'What is the name of your first pet?' => 'Siapa nama hewan peliharaan pertama Anda?',
    'Where were you born?' => 'Di kota mana Anda lahir?',
    'What is your mother\'s maiden name?' => 'Siapa nama gadis ibu kandung Anda?',
];

$displayQuestion = $securityQuestions[$user->question] ?? $user->question;
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 256 256">
                    <path d="M160,16A80,80,0,0,0,80,96a8,8,0,0,0,16,0,64,64,0,1,1,64,64,8,8,0,0,0-8,8v16a8,8,0,0,0,16,0V174.13A80,80,0,0,0,160,16Zm-12,192a12,12,0,1,1,12-12A12,12,0,0,1,148,208Z"></path>
                </svg>
            </div>
            <h1 class="brand-title">Keamanan Akun</h1>
            <p class="brand-subtitle">Halo <strong><?= Html::encode($user->name) ?></strong>, jawab pertanyaan ini untuk mengatur ulang password Anda</p>
        </div>

        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger" role="alert">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
        <?php endif; ?>

        <?= Html::beginForm(['reset-password'], 'post', ['class' => 'auth-form']) ?>

        <!-- Panel Menampilkan Pertanyaan Keamanan Aktif -->
        <div class="question-panel">
            <span class="question-badge">Pertanyaan</span>
            <p class="question-text">"<?= Html::encode($displayQuestion) ?>"</p>
        </div>

        <div class="input-group-custom">
            <label class="input-label" for="answer-input">Jawaban Anda</label>
            <?= Html::textInput('answer', '', [
                'id' => 'answer-input',
                'class' => 'form-control-custom',
                'placeholder' => 'Masukkan jawaban Anda',
                'required' => true,
                'autocomplete' => 'off',
                'autofocus' => true
            ]) ?>
        </div>

        <div class="input-group-custom">
            <label class="input-label" for="new-password-input">Password Baru</label>
            <?= Html::passwordInput('new_password', '', [
                'id' => 'new-password-input',
                'class' => 'form-control-custom',
                'placeholder' => '••••••••',
                'required' => true
            ]) ?>
        </div>

        <div class="form-group-button">
            <?= Html::submitButton('Reset Password', ['class' => 'btn-submit-custom']) ?>
        </div>

        <?= Html::endForm() ?>

        <div class="auth-footer">
            <p><?= Html::a('Batal & Kembali ke Login', ['login'], ['class' => 'signup-link']) ?></p>
        </div>
    </div>
</div>

<style>
body {
    background: #E0F2FE;
    font-family: 'Poppins', 'Inter', sans-serif;
}

.auth-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

.auth-card {
    background: #FFFFFF;
    border-radius: 24px;
    padding: 40px;
    width: 100%;
    max-width: 460px;
    box-shadow: 0 10px 30px rgba(14, 165, 233, 0.12);
    border: 1px solid rgba(224, 242, 254, 0.8);
}

.auth-brand {
    text-align: center;
    margin-bottom: 24px;
}

.brand-icon {
    background: #0284C7;
    color: #FFFFFF;
    width: 60px;
    height: 60px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    box-shadow: 0 8px 16px rgba(14, 165, 233, 0.25);
}

.brand-title {
    font-size: 24px;
    font-weight: 700;
    color: #0369A1;
    margin: 0;
}

.brand-subtitle {
    font-size: 13px;
    color: #64748B;
    margin-top: 8px;
    line-height: 1.5;
}

.question-panel {
    background: #F0F9FF;
    border-left: 4px solid #0284C7;
    padding: 16px;
    border-radius: 12px;
    margin-bottom: 20px;
}

.question-badge {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: #0284C7;
    letter-spacing: 0.5px;
    display: inline-block;
    margin-bottom: 4px;
}

.question-text {
    font-size: 15px;
    font-weight: 600;
    color: #0369A1;
    margin: 0;
}

.input-group-custom {
    margin-bottom: 18px;
}

.input-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #0F172A;
    margin-bottom: 8px;
}

.form-control-custom {
    width: 100%;
    padding: 12px 16px;
    font-size: 14px;
    border: 1.5px solid #E2E8F0;
    border-radius: 12px;
    background: #F8FAFC;
    color: #334155;
    transition: all 0.2s ease-in-out;
}

.form-control-custom:focus {
    outline: none;
    border-color: #0EA5E9;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
}

.btn-submit-custom {
    width: 100%;
    padding: 14px;
    font-size: 15px;
    font-weight: 600;
    color: #FFFFFF;
    background: #0369A1;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(3, 105, 161, 0.2);
    margin-top: 10px;
}

.btn-submit-custom:hover {
    background: #0284C7;
}

.auth-footer {
    text-align: center;
    margin-top: 24px;
    font-size: 14px;
    color: #64748B;
}

.signup-link {
    color: #0369A1;
    font-weight: 600;
    text-decoration: none;
}

.signup-link:hover {
    color: #0284C7;
    text-decoration: underline;
}
</style>