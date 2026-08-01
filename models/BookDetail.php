<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "book_detail".
 *
 * @property int $id_book
 * @property string|null $title
 * @property string|null $author
 * @property int|null $id_genres
 * @property string|null $synopsis
 * @property string|null $cover
 * @property string|null $file
 * @property int|null $total_page
 * @property string $book_created_at
 * @property int|null $id_author
 *
 * @property Authors $author0
 * @property Authors[] $authors
 * @property BookChapter[] $bookChapters
 * @property Comments[] $comments
 * @property Genres $genres
 * @property Library[] $libraries
 * @property Ratings[] $ratings
 */
class BookDetail extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'book_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'author', 'id_genres', 'synopsis', 'cover', 'file', 'id_author'], 'default', 'value' => null],
            [['total_page'], 'default', 'value' => 1],
            [['id_genres', 'total_page', 'id_author'], 'integer'],
            [['synopsis'], 'string'],
            [['book_created_at'], 'safe'],
            [['title'], 'string', 'max' => 200],
            [['author', 'cover', 'file'], 'string', 'max' => 100],
            [['id_genres'], 'exist', 'skipOnError' => true, 'targetClass' => Genres::class, 'targetAttribute' => ['id_genres' => 'id_genres']],
            [['id_author'], 'exist', 'skipOnError' => true, 'targetClass' => Authors::class, 'targetAttribute' => ['id_author' => 'id_author']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_book' => 'Id Book',
            'title' => 'Title',
            'author' => 'Author',
            'id_genres' => 'Id Genres',
            'synopsis' => 'Synopsis',
            'cover' => 'Cover',
            'file' => 'File',
            'total_page' => 'Total Page',
            'book_created_at' => 'Book Created At',
            'id_author' => 'Id Author',
        ];
    }

    /**
     * Gets query for [[Author0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthor0()
    {
        return $this->hasOne(Authors::class, ['id_author' => 'id_author']);
    }

    /**
     * Gets query for [[Authors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthors()
    {
        return $this->hasMany(Authors::class, ['id_book' => 'id_book']);
    }

    /**
     * Gets query for [[BookChapters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookChapters()
    {
        return $this->hasMany(BookChapter::class, ['id_book' => 'id_book']);
    }

    /**
     * Gets query for [[Comments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(Comments::class, ['id_book' => 'id_book']);
    }

    /**
     * Gets query for [[Genres]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGenres()
    {
        return $this->hasOne(Genres::class, ['id_genres' => 'id_genres']);
    }

    /**
     * Gets query for [[Libraries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLibraries()
    {
        return $this->hasMany(Library::class, ['id_book' => 'id_book']);
    }

    /**
     * Gets query for [[Ratings]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRatings()
    {
        return $this->hasMany(Ratings::class, ['id_book' => 'id_book']);
    }

}
