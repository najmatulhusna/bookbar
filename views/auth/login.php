<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */

$this->title = 'Login - BookBar';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <div class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 256 256">
                    <path d="M216,40H56A16,16,0,0,0,40,56V200a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40ZM72,56H88V136H72ZM216,200H56V184H216v16Zm0-32H56V56H56V168H216Z"></path>
                </svg>
            </div>
            <h1 class="brand-title">BookBar</h1>
            <p class="brand-subtitle">Perpustakaan Digital Personal Anda</p>
        </div>

        <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= Yii::$app->session->getFlash('success') ?>
            </div>
        <?php endif; ?>

        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger" role="alert">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
        <?php endif; ?>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'options' => ['class' => 'auth-form'],
        ]); ?>

        <div class="input-group-custom">
            <label class="input-label">Username</label>
            <?= $form->field($model, 'username', [
                'template' => "{input}\n{error}",
            ])->textInput([
                'class' => 'form-control-custom',
                'placeholder' => '@username',
                'autofocus' => true
            ]) ?>
        </div>

        <div class="input-group-custom">
            <div class="label-row">
                <label class="input-label">Password</label>
                <?= Html::a('Lupa Password?', ['auth/forgot-password'], ['class' => 'forgot-link']) ?>
            </div>
            <?= $form->field($model, 'password', [
                'template' => "{input}\n{error}",
            ])->passwordInput([
                'class' => 'form-control-custom',
                'placeholder' => '••••••••'
            ]) ?>
        </div>

        <div class="form-group-button">
            <?= Html::submitButton('Login', ['class' => 'btn-submit-custom']) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="auth-footer">
            <p>Belum punya akun? <a href="<?= Url::to(['auth/signup']) ?>" class="signup-link">Sign Up</a></p>
        </div>
    </div>
</div>

<style>
/* CSS Desain Premium Pastel Blue untuk Login & Register */
body {
    background: #E0F2FE; /* Biru muda pastel */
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
    margin-bottom: 32px;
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
    font-size: 28px;
    font-weight: 700;
    color: #0369A1; /* Deep Teal Blue */
    margin: 0;
}

.brand-subtitle {
    font-size: 13px;
    color: #64748B;
    margin-top: 4px;
}

.input-group-custom {
    margin-bottom: 20px;
}

.input-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #0F172A;
    margin-bottom: 8px;
}

.label-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.label-row .input-label {
    margin-bottom: 0;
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

.forgot-link {
    font-size: 13px;
    font-weight: 500;
    color: #0EA5E9;
    text-decoration: none;
}

.forgot-link:hover {
    color: #0284C7;
    text-decoration: underline;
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
    transform: translateY(-1px);
}

.btn-submit-custom:active {
    transform: translateY(0);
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