<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use app\models\User;

class SettingsController extends Controller
{
    public function beforeAction($action)
    {
        if (Yii::$app->user->isGuest) {
            $this->redirect(['auth/login'])->send();
            return false;
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $user = User::findOne(Yii::$app->user->id);
        return $this->render('index', ['user' => $user]);
    }

    public function actionUpdate()
    {
        $user = User::findOne(Yii::$app->user->id);
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('User');
            $user->name = $post['name'] ?? $user->name;
            $user->username = $post['username'] ?? $user->username;

            // Upload Foto Profil jika ada file baru
            $profileFile = UploadedFile::getInstance($user, 'profile');
            if ($profileFile) {
                if ($user->profile && file_exists(Yii::getAlias('@webroot/uploads/profiles/') . $user->profile)) {
                    @unlink(Yii::getAlias('@webroot/uploads/profiles/') . $user->profile);
                }
                $profileName = time() . '_p.' . $profileFile->extension;
                $profileFile->saveAs(Yii::getAlias('@webroot/uploads/profiles/') . $profileName);
                $user->profile = $profileName;
            }

            // Ganti Password baru jika diisi
            $newPassword = Yii::$app->request->post('new_password');
            if (!empty($newPassword)) {
                $user->password = Yii::$app->security->generatePasswordHash($newPassword);
            }

            if ($user->save()) {
                Yii::$app->session->setFlash('success', 'Profil berhasil diperbarui!');
            } else {
                Yii::$app->session->setFlash('error', 'Gagal memperbarui profil.');
            }
        }
        return $this->redirect(['index']);
    }
}
