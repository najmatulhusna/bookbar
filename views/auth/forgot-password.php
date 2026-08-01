<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */

$this->title = 'Lupa Password - BookBar';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 256 256">
                    <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8H120a8,8,0,0,1,0-16h4V124H120a8,8,0,0,1,0-16h16a8,8,0,0,1,8,8v40h4A8,8,0,0,1,144,176Zm-12-76a12,12,0,1,1,12-12A12,12,0,0,1,132,100Z"></path>
                </svg>
            </div>
            <h1 class="brand-title">Lupa Password</h1>
            <p class="brand-subtitle">Masukkan username untuk memverifikasi akun Anda</p>
        </div>

        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger" role="alert">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
        <?php endif; ?>

        <?= Html::beginForm(['forgot-password'], 'post', ['class' => 'auth-form']) ?>

        <div class="input-group-custom">
            <label class="input-label" for="username-input">Username</label>
            <?= Html::textInput('username', '', [
                'id' => 'username-input',
                'class' => 'form-control-custom',
                'placeholder' => '@username',
                'required' => true,
                'autofocus' => true
            ]) ?>
        </div>

        <div class="form-group-button">
            <?= Html::submitButton('Cari Akun', ['class' => 'btn-submit-custom']) ?>
        </div>

        <?= Html::endForm() ?>

        <div class="auth-footer">
            <p>Ingat password? <?= Html::a('Kembali ke Login', ['login'], ['class' => 'signup-link']) ?></p>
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
    max-width: 440px;
    box-shadow: 0 10px 30px rgba(14, 165, 233, 0.12);
    border: 1px solid rgba(224, 242, 254, 0.8);
}

.auth-brand {
    text-align: center;
    margin-bottom: 28px;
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
    font-size: 25px;
    font-weight: 700;
    color: #0369A1;
    margin: 0;
}

.brand-subtitle {
    font-size: 13px;
    color: #64748B;
    margin-top: 6px;
    line-height: 1.4;
}

.input-group-custom {
    margin-bottom: 24px;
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