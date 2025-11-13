<?php

namespace app\models;

use yii\db\ActiveRecord;

class Exercise extends ActiveRecord
{
    public static function tableName()
    {
        return 'exercises';
    }

    public function rules()
    {
        return [
            [['course_id', 'type', 'question'], 'required'],
            [['course_id'], 'integer'],
            [['type'], 'string', 'max' => 50],
            [['question'], 'string'],
            [['data'], 'string'],
            [['created_at'], 'safe'],
        ];
    }

    public function getCourse()
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
    }
}
