<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ratings".
 *
 * @property int $id_rating
 * @property int|null $id_book
 * @property int|null $id_user
 * @property int|null $rating
 * @property string $recommendation
 *
 * @property BookDetail $book
 * @property User $user
 */
class Ratings extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const RECOMMENDATION_GOOD = 'Good';
    const RECOMMENDATION_BAD = 'Bad';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ratings';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_book', 'id_user', 'rating'], 'default', 'value' => null],
            [['id_book', 'id_user', 'rating'], 'integer'],
            [['recommendation'], 'required'],
            [['recommendation'], 'string'],
            ['recommendation', 'in', 'range' => array_keys(self::optsRecommendation())],
            [['id_book'], 'exist', 'skipOnError' => true, 'targetClass' => BookDetail::class, 'targetAttribute' => ['id_book' => 'id_book']],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id_user']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_rating' => 'Id Rating',
            'id_book' => 'Id Book',
            'id_user' => 'Id User',
            'rating' => 'Rating',
            'recommendation' => 'Recommendation',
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


    /**
     * column recommendation ENUM value labels
     * @return string[]
     */
    public static function optsRecommendation()
    {
        return [
            self::RECOMMENDATION_GOOD => 'Good',
            self::RECOMMENDATION_BAD => 'Bad',
        ];
    }

    /**
     * @return string
     */
    public function displayRecommendation()
    {
        return self::optsRecommendation()[$this->recommendation];
    }

    /**
     * @return bool
     */
    public function isRecommendationGood()
    {
        return $this->recommendation === self::RECOMMENDATION_GOOD;
    }

    public function setRecommendationToGood()
    {
        $this->recommendation = self::RECOMMENDATION_GOOD;
    }

    /**
     * @return bool
     */
    public function isRecommendationBad()
    {
        return $this->recommendation === self::RECOMMENDATION_BAD;
    }

    public function setRecommendationToBad()
    {
        $this->recommendation = self::RECOMMENDATION_BAD;
    }
}
