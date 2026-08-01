<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "authors".
 *
 * @property int $id_author
 * @property int|null $id_book
 * @property string $name_author
 * @property string|null $bio
 *
 * @property BookDetail $book
 * @property BookDetail[] $bookDetails
 */
class Authors extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'authors';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_book', 'bio'], 'default', 'value' => null],
            [['id_book'], 'integer'],
            [['name_author'], 'required'],
            [['bio'], 'string'],
            [['name_author'], 'string', 'max' => 100],
            [['id_book'], 'exist', 'skipOnError' => true, 'targetClass' => BookDetail::class, 'targetAttribute' => ['id_book' => 'id_book']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_author' => 'Id Author',
            'id_book' => 'Id Book',
            'name_author' => 'Name Author',
            'bio' => 'Bio',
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
     * Gets query for [[BookDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookDetails()
    {
        return $this->hasMany(BookDetail::class, ['id_author' => 'id_author']);
    }

}
