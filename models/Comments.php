<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "comments".
 *
 * @property int $id_comment
 * @property int|null $id_user
 * @property int|null $id_book
 * @property string|null $comment_text
 * @property string $comment_created_at
 *
 * @property BookDetail $book
 * @property User $user
 */
class Comments extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'comments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_user', 'id_book', 'comment_text'], 'default', 'value' => null],
            [['id_user', 'id_book'], 'integer'],
            [['comment_text'], 'string'],
            [['comment_created_at'], 'safe'],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id_user']],
            [['id_book'], 'exist', 'skipOnError' => true, 'targetClass' => BookDetail::class, 'targetAttribute' => ['id_book' => 'id_book']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_comment' => 'Id Comment',
            'id_user' => 'Id User',
            'id_book' => 'Id Book',
            'comment_text' => 'Comment Text',
            'comment_created_at' => 'Comment Created At',
        ];
    }

    /**
     * Gets query for [[Book]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBook()
    {
        return $this->hasOne(BookDetail::class, ['id_book' => 'id_book']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id_user' => 'id_user']);
    }

}
