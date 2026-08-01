<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

class UserIdentity extends User implements IdentityInterface
{
    /**
     * Mencari identitas user berdasarkan primary key (id_user)
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * Mencari identitas user berdasarkan access token (tidak digunakan)
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    /**
     * Mengembalikan ID unik user untuk disimpan dalam session login
     */
    public function getId()
    {
        return $this->id_user;
    }

    /**
     * Mengembalikan auth key (kosongkan jika tabel tidak memilikinya)
     */
    public function getAuthKey()
    {
        return null;
    }

    /**
     * Memvalidasi auth key
     */
    public function validateAuthKey($authKey)
    {
        return false;
    }
}