<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */

$this->title = 'Sign Up - BookBar';

// Daftar pertanyaan keamanan interaktif
$securityQuestions = [
    'What is your favorite color?' => 'Apa warna favorit Anda?',
    'What is the name of your first pet?' => 'Siapa nama hewan peliharaan pertama Anda?',
    'Where were you born?' => 'Di kota mana Anda lahir?',
    'What is your mother\'s maiden name?' => 'Siapa nama gadis ibu kandung Anda?',
];
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 256 256">
                    <path d="M172,120a44,44,0,1,1-44-44A44,44,0,0,1,172,120Zm48,72a8,8,0,0,1-8,8H44a8,8,0,0,1-8-8,88,88,0,0,1,168,0Z"></path>
                </svg>
            </div>
            <h1 class="brand-title">Daftar Akun</h1>
            <p class="brand-subtitle">Gabung bersama BookBar sekarang</p>
        </div>

        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger" role="alert">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
        <?php endif; ?>

        <?php $form = ActiveForm::begin([
            'id' => 'signup-form',
            'options' => ['class' => 'auth-form'],
        ]); ?>

        <div class="input-group-custom">
            <label class="input-label">Nama Lengkap</label>
            <?= $form->field($model, 'name', [
                'template' => "{input}\n{error}",
            ])->textInput([
                'class' => 'form-control-custom',
                'placeholder' => 'Nama Lengkap Anda'
            ]) ?>
        </div>

        <div class="input-group-custom">
            <label class="input-label">Username</label>
            <?= $form->field($model, 'username', [
                'template' => "{input}\n{error}",
            ])->textInput([
                'class' => 'form-control-custom',
                'placeholder' => 'username_pilihan'
            ]) ?>
        </div>

        <div class="input-group-custom">
            <label class="input-label">Password</label>
            <?= $form->field($model, 'password', [
                'template' => "{input}\n{error}",
            ])->passwordInput([
                'class' => 'form-control-custom',
                'placeholder' => 'Pilih password yang kuat'
            ]) ?>
        </div>

        <div class="input-group-custom border-top-divider">
            <label class="input-label select-label-icon">Pertanyaan Keamanan (Lupa Password)</label>
            <?= $form->field($model, 'question', [
                'template' => "{input}\n{error}",
            ])->dropDownList($securityQuestions, [
                'prompt' => '-- Pilih Pertanyaan Keamanan --',
                'class' => 'form-control-custom select-custom'
            ]) ?>
        </div>

        <div class="input-group-custom">
            <label class="input-label">Jawaban Keamanan</label>
            <?= $form->field($model, 'answer', [
                'template' => "{input}\n{error}",
            ])->textInput([
                'class' => 'form-control-custom',
                'placeholder' => 'Jawaban Anda (ingat baik-baik)'
            ]) ?>
        </div>

        <div class="form-group-button">
            <?= Html::submitButton('Sign Up', ['class' => 'btn-submit-custom']) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="auth-footer">
            <p>Sudah punya akun? <a href="<?= Url::to(['auth/login']) ?>" class="signup-link">Login</a></p>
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
    max-width: 480px;
    box-shadow: 0 10px 30px rgba(14, 165, 233, 0.12);
    border: 1px solid rgba(224, 242, 254, 0.8);
}

.auth-brand {
    text-align: center;
    margin-bottom: 28px;
}

.brand-icon {
    background: #0EA5E9;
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
    font-size: 26px;
    font-weight: 700;
    color: #0369A1;
    margin: 0;
}

.brand-subtitle {
    font-size: 13px;
    color: #64748B;
    margin-top: 4px;
}

.input-group-custom {
    margin-bottom: 18px;
}

.border-top-divider {
    border-top: 1.5px dashed #E2E8F0;
    padding-top: 18px;
    margin-top: 24px;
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

.select-custom {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 12px center;
    background-repeat: no-repeat;
    background-size: 20px;
    padding-right: 40px;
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
    transform: translateY(-1px);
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
    position: relative;
    z-index: 10;
}

.signup-link:hover {
    color: #0284C7;
    text-decoration: underline;
}

.help-block-error {
    font-size: 12px;
    color: #EF4444;
    margin-top: 4px;
}
</style>