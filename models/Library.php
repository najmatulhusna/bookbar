<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "library".
 *
 * @property int $id_library
 * @property int $id_user
 * @property int $id_book
 * @property int|null $last_read
 * @property string|null $status
 *
 * @property BookDetail $book
 * @property User $user
 */
class Library extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_READING = 'reading';
    const STATUS_COMPLETED = 'completed';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'library';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['last_read'], 'default', 'value' => 1],
            [['status'], 'default', 'value' => 'reading'],
            [['id_user', 'id_book'], 'required'],
            [['id_user', 'id_book', 'last_read'], 'integer'],
            [['status'], 'string'],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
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
            'id_library' => 'Id Library',
            'id_user' => 'Id User',
            'id_book' => 'Id Book',
            'last_read' => 'Last Read',
            'status' => 'Status',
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
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_READING => 'reading',
            self::STATUS_COMPLETED => 'completed',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusReading()
    {
        return $this->status === self::STATUS_READING;
    }

    public function setStatusToReading()
    {
        $this->status = self::STATUS_READING;
    }

    /**
     * @return bool
     */
    public function isStatusCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function setStatusToCompleted()
    {
        $this->status = self::STATUS_COMPLETED;
    }
}
