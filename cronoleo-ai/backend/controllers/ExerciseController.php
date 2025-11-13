<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\Course;
use app\models\Exercise;
use app\services\ClaudeService;

class ExerciseController extends Controller
{
    public $enableCsrfValidation = false;

    public function beforeAction($action)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::beforeAction($action);
    }

    /**
     * Generate exercises for a course
     */
    public function actionGenerate()
    {
        try {
            $data = Yii::$app->request->post();
            $courseId = $data['courseId'] ?? null;
            $exerciseRequests = $data['exercises'] ?? [];

            $course = Course::findOne($courseId);
            if (!$course) {
                return ['success' => false, 'message' => 'Curso no encontrado'];
            }

            $courseContent = json_decode($course->content, true);

            $claudeService = new ClaudeService();
            $exercises = $claudeService->generateExercises($courseContent, $exerciseRequests);

            // Save exercises
            foreach ($exercises as $exerciseData) {
                $exercise = new Exercise();
                $exercise->course_id = $courseId;
                $exercise->type = $exerciseData['type'];
                $exercise->question = $exerciseData['question'];
                $exercise->data = json_encode($exerciseData['data']);
                $exercise->save();
            }

            return [
                'success' => true,
                'exercises' => $exercises
            ];

        } catch (\Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Get standard test (8 multiple choice + 2 true/false)
     */
    public function actionStandardTest($id)
    {
        try {
            $course = Course::findOne($id);
            if (!$course) {
                return ['success' => false, 'message' => 'Curso no encontrado'];
            }

            // Check if exercises already exist
            $existingExercises = Exercise::find()->where(['course_id' => $id])->all();

            if (count($existingExercises) >= 10) {
                // Return existing exercises
                $exercises = array_map(function($ex) {
                    return [
                        'id' => $ex->id,
                        'type' => $ex->type,
                        'question' => $ex->question,
                        'data' => json_decode($ex->data, true)
                    ];
                }, array_slice($existingExercises, 0, 10));

                return ['success' => true, 'exercises' => $exercises];
            }

            // Generate new exercises
            $courseContent = json_decode($course->content, true);
            $claudeService = new ClaudeService();
            $exercises = $claudeService->generateStandardTest($courseContent);

            // Save exercises
            foreach ($exercises as &$exerciseData) {
                $exercise = new Exercise();
                $exercise->course_id = $id;
                $exercise->type = $exerciseData['type'];
                $exercise->question = $exerciseData['question'];
                $exercise->data = json_encode($exerciseData['data']);

                if ($exercise->save()) {
                    $exerciseData['id'] = $exercise->id;
                }
            }

            return [
                'success' => true,
                'exercises' => $exercises
            ];

        } catch (\Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Submit exercise answers
     */
    public function actionSubmit()
    {
        try {
            $data = Yii::$app->request->post();
            $courseId = $data['courseId'] ?? null;
            $answers = $data['answers'] ?? [];

            // Process answers and calculate score
            $correctCount = 0;
            $totalCount = count($answers);

            foreach ($answers as $answer) {
                $exerciseId = $answer['exerciseId'] ?? null;
                $userAnswer = $answer['answer'] ?? null;

                $exercise = Exercise::findOne($exerciseId);
                if ($exercise) {
                    $exerciseData = json_decode($exercise->data, true);

                    // Check answer based on exercise type
                    $isCorrect = $this->checkAnswer($exercise->type, $exerciseData, $userAnswer);
                    if ($isCorrect) {
                        $correctCount++;
                    }
                }
            }

            $score = $totalCount > 0 ? ($correctCount / $totalCount) * 100 : 0;

            return [
                'success' => true,
                'score' => $score,
                'correct' => $correctCount,
                'total' => $totalCount
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Check if answer is correct
     */
    private function checkAnswer($type, $exerciseData, $userAnswer)
    {
        switch ($type) {
            case 'multiple_choice':
                return isset($exerciseData['correctIndex']) && $userAnswer == $exerciseData['correctIndex'];

            case 'true_false':
                return isset($exerciseData['correctAnswer']) && $userAnswer == $exerciseData['correctAnswer'];

            case 'fill_blank':
                // Compare arrays
                if (!isset($exerciseData['blanks']) || !is_array($userAnswer)) {
                    return false;
                }
                return count(array_diff($exerciseData['blanks'], $userAnswer)) === 0;

            default:
                return false;
        }
    }
}
