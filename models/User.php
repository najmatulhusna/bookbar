<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id_user
 * @property string $name
 * @property string|null $username
 * @property string $password
 * @property string|null $profile
 * @property string|null $question
 * @property string|null $answer
 * @property string|null $role
 *
 * @property Comments[] $comments
 * @property Library[] $libraries
 * @property Ratings[] $ratings
 */
class User extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ROLE_ADMIN = 'admin';
    const ROLE_VISITOR = 'visitor';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'profile', 'question', 'answer'], 'default', 'value' => null],
            [['role'], 'default', 'value' => 'visitor'],
            [['name', 'password'], 'required'],
            [['role'], 'string'],
            [['name', 'profile'], 'string', 'max' => 100],
            [['username'], 'string', 'max' => 50],
            [['password', 'question', 'answer'], 'string', 'max' => 255],
            ['role', 'in', 'range' => array_keys(self::optsRole())],
            [['username'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_user' => 'Id User',
            'name' => 'Name',
            'username' => 'Username',
            'password' => 'Password',
            'profile' => 'Profile',
            'question' => 'Question',
            'answer' => 'Answer',
            'role' => 'Role',
        ];
    }

    /**
     * Gets query for [[Comments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(Comments::class, ['id_user' => 'id_user']);
    }

    /**
     * Gets query for [[Libraries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLibraries()
    {
        return $this->hasMany(Library::class, ['id_user' => 'id_user']);
    }

    /**
     * Gets query for [[Ratings]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRatings()
    {
        return $this->hasMany(Ratings::class, ['id_user' => 'id_user']);
    }


    /**
     * column role ENUM value labels
     * @return string[]
     */
    public static function optsRole()
    {
        return [
            self::ROLE_ADMIN => 'admin',
            self::ROLE_VISITOR => 'visitor',
        ];
    }

    /**
     * @return string
     */
    public function displayRole()
    {
        return self::optsRole()[$this->role];
    }

    /**
     * @return bool
     */
    public function isRoleAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function setRoleToAdmin()
    {
        $this->role = self::ROLE_ADMIN;
    }

    /**
     * @return bool
     */
    public function isRoleVisitor()
    {
        return $this->role === self::ROLE_VISITOR;
    }

    public function setRoleToVisitor()
    {
        $this->role = self::ROLE_VISITOR;
    }
}
