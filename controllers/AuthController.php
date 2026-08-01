<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\User;

class AuthController extends Controller
{
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['book/dashboard']);
        }

        $model = new User();
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('User');
            $user = User::findOne(['username' => $post['username'] ?? '']);

            if ($user && Yii::$app->security->validatePassword($post['password'] ?? '', $user->password)) {
                if (Yii::$app->user->login(\app\models\UserIdentity::findOne($user->id_user), 3600 * 24 * 30)) {
                    return $this->redirect(['book/dashboard']);
                }
            }
            Yii::$app->session->setFlash('error', 'Username atau Password salah.');
        }
        return $this->render('login', ['model' => $model]);
    }

    public function actionSignup()
    {
        $model = new User();
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('User');
            $model->name = $post['name'] ?? '';
            $model->username = $post['username'] ?? '';
            $model->question = $post['question'] ?? '';
            $model->answer = $post['answer'] ?? '';
            $model->role = User::ROLE_VISITOR;

            if (!empty($post['password'])) {
                $model->password = Yii::$app->security->generatePasswordHash($post['password']);
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Pendaftaran sukses! Silakan login.');
                return $this->redirect(['login']);
            } else{
                $errors = $model->getErrors();
            $errorList = [];
            foreach ($errors as $attribute => $messages) {
                $errorList[] = implode(', ', $messages);
            }
            Yii::$app->session->setFlash('error', 'Gagal mendaftar: ' . implode(' | ', $errorList));
            }
        }
        return $this->render('signup', ['model' => $model]);
    }

    public function actionForgotPassword()
    {
        if (Yii::$app->request->isPost) {
            $username = Yii::$app->request->post('username');
            $user = User::findOne(['username' => $username]);

            if ($user) {
                // Simpan username di session sementara untuk keamanan proses reset
                Yii::$app->session->set('reset_username', $username);
                return $this->render('forgot-password-step2', ['user' => $user]);
            }
            Yii::$app->session->setFlash('error', 'Username tidak terdaftar.');
        }
        return $this->render('forgot-password');
    }

    public function actionResetPassword()
    {
        $username = Yii::$app->session->get('reset_username');
        if (!$username) {
            return $this->redirect(['forgot-password']);
        }

        $user = User::findOne(['username' => $username]);
        if (Yii::$app->request->isPost) {
            $answer = Yii::$app->request->post('answer');
            $newPassword = Yii::$app->request->post('new_password');

            if ($user && strtolower(trim($user->answer)) === strtolower(trim($answer))) {
                $user->password = Yii::$app->security->generatePasswordHash($newPassword);
                if ($user->save(false)) {
                    Yii::$app->session->remove('reset_username');
                    Yii::$app->session->setFlash('success', 'Reset password berhasil! Silakan login kembali.');
                    return $this->redirect(['login']);
                }
            }
            Yii::$app->session->setFlash('error', 'Jawaban pertanyaan keamanan salah!');
        }
        return $this->redirect(['forgot-password']);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect(['login']);
    }
}
