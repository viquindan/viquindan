<?php

namespace app\models;

use yii\db\ActiveRecord;

class Course extends ActiveRecord
{
    public static function tableName()
    {
        return 'courses';
    }

    public function rules()
    {
        return [
            [['subject', 'topic'], 'required'],
            [['subject', 'topic', 'difficulty', 'age_range'], 'string', 'max' => 255],
            [['is_gradable'], 'boolean'],
            [['content'], 'string'],
            [['created_at'], 'safe'],
        ];
    }

    public function getExercises()
    {
        return $this->hasMany(Exercise::class, ['course_id' => 'id']);
    }
}
