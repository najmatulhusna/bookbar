<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "genres".
 *
 * @property int $id_genres
 * @property string $name_genres
 *
 * @property BookDetail[] $bookDetails
 */
class Genres extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'genres';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name_genres'], 'required'],
            [['name_genres'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_genres' => 'Id Genres',
            'name_genres' => 'Name Genres',
        ];
    }

    /**
     * Gets query for [[BookDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookDetails()
    {
        return $this->hasMany(BookDetail::class, ['id_genres' => 'id_genres']);
    }

}
