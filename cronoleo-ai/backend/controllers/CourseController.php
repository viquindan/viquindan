<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\Course;
use app\services\ClaudeService;

class CourseController extends Controller
{
    public $enableCsrfValidation = false;

    public function beforeAction($action)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::beforeAction($action);
    }

    /**
     * Quick search - Generate course from simple topic
     */
    public function actionQuickSearch()
    {
        try {
            $topic = Yii::$app->request->post('topic');

            if (empty($topic)) {
                return ['success' => false, 'message' => 'El tema es requerido'];
            }

            $claudeService = new ClaudeService();
            $content = $claudeService->generateCourseContent($topic);

            // Save course to database
            $course = new Course();
            $course->subject = 'General';
            $course->topic = $topic;
            $course->difficulty = 'medium';
            $course->age_range = '11-13';
            $course->is_gradable = false;
            $course->content = json_encode($content);
            $course->created_at = date('Y-m-d H:i:s');

            if ($course->save()) {
                return [
                    'success' => true,
                    'courseId' => $course->id,
                    'content' => $content
                ];
            }

            return ['success' => false, 'message' => 'Error al guardar el curso'];

        } catch (\Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Create custom course
     */
    public function actionCreate()
    {
        try {
            $data = Yii::$app->request->post();

            $course = new Course();
            $course->subject = $data['subject'] ?? '';
            $course->topic = $data['topic'] ?? '';
            $course->difficulty = $data['difficulty'] ?? '';
            $course->age_range = $data['ageRange'] ?? '';
            $course->is_gradable = $data['isGradable'] ?? false;
            $course->created_at = date('Y-m-d H:i:s');

            // Generate content
            $claudeService = new ClaudeService();
            $content = $claudeService->generateCourseContent(
                $course->topic,
                $course->subject,
                $course->age_range
            );

            $course->content = json_encode($content);

            if ($course->save()) {
                // Generate exercises if requested
                if (!empty($data['exercises'])) {
                    $exercises = $claudeService->generateExercises($content, $data['exercises']);
                    // Save exercises (simplified for now)
                    foreach ($exercises as $exercise) {
                        $exerciseModel = new \app\models\Exercise();
                        $exerciseModel->course_id = $course->id;
                        $exerciseModel->type = $exercise['type'];
                        $exerciseModel->question = $exercise['question'];
                        $exerciseModel->data = json_encode($exercise['data']);
                        $exerciseModel->save();
                    }
                }

                return [
                    'success' => true,
                    'courseId' => $course->id,
                    'content' => $content
                ];
            }

            return ['success' => false, 'message' => 'Error al crear el curso'];

        } catch (\Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * View course
     */
    public function actionView($id)
    {
        try {
            $course = Course::findOne($id);

            if (!$course) {
                return ['success' => false, 'message' => 'Curso no encontrado'];
            }

            return [
                'success' => true,
                'course' => [
                    'id' => $course->id,
                    'subject' => $course->subject,
                    'topic' => $course->topic,
                    'content' => json_decode($course->content, true)
                ]
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Continue learning - Get additional content
     */
    public function actionContinue($id)
    {
        try {
            $course = Course::findOne($id);

            if (!$course) {
                return ['success' => false, 'message' => 'Curso no encontrado'];
            }

            $currentContent = json_decode($course->content, true);

            $claudeService = new ClaudeService();
            $additionalContent = $claudeService->generateAdditionalContent($currentContent);

            return [
                'success' => true,
                'additionalContent' => $additionalContent
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
