<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "book_chapter".
 *
 * @property int $id_chapter
 * @property int|null $id_book
 * @property int|null $page
 * @property int|null $chapter_number
 * @property string|null $chapter_title
 *
 * @property BookDetail $book
 */
class BookChapter extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'book_chapter';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_book', 'page', 'chapter_number', 'chapter_title'], 'default', 'value' => null],
            [['id_book', 'page', 'chapter_number'], 'integer'],
            [['chapter_title'], 'string', 'max' => 100],
            [['id_book'], 'exist', 'skipOnError' => true, 'targetClass' => BookDetail::class, 'targetAttribute' => ['id_book' => 'id_book']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_chapter' => 'Id Chapter',
            'id_book' => 'Id Book',
            'page' => 'Page',
            'chapter_number' => 'Chapter Number',
            'chapter_title' => 'Chapter Title',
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

}
