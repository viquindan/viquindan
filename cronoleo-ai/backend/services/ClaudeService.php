<?php

namespace app\services;

use Yii;
use yii\base\Component;

class ClaudeService extends Component
{
    private $apiKey;
    private $apiUrl;

    public function init()
    {
        parent::init();
        $this->apiKey = Yii::$app->params['claudeApiKey'];
        $this->apiUrl = Yii::$app->params['claudeApiUrl'];
    }

    /**
     * Generate course content using Claude API
     */
    public function generateCourseContent($topic, $subject = null, $ageRange = null)
    {
        $prompt = $this->buildCoursePrompt($topic, $subject, $ageRange);
        $response = $this->callClaudeAPI($prompt);

        return $this->parseCourseContent($response);
    }

    /**
     * Generate exercises based on course content
     */
    public function generateExercises($courseContent, $exerciseTypes)
    {
        $exercises = [];

        foreach ($exerciseTypes as $exerciseType) {
            $type = $exerciseType['type'];
            $quantity = $exerciseType['quantity'];

            for ($i = 0; $i < $quantity; $i++) {
                $prompt = $this->buildExercisePrompt($courseContent, $type);
                $response = $this->callClaudeAPI($prompt);
                $exercises[] = $this->parseExercise($response, $type);
            }
        }

        return $exercises;
    }

    /**
     * Generate standard test (8 multiple choice + 2 true/false)
     */
    public function generateStandardTest($courseContent)
    {
        return $this->generateExercises($courseContent, [
            ['type' => 'multiple_choice', 'quantity' => 8],
            ['type' => 'true_false', 'quantity' => 2]
        ]);
    }

    /**
     * Continue learning - generate additional content
     */
    public function generateAdditionalContent($courseContent)
    {
        $prompt = "Basándote en el siguiente contenido del curso, genera información adicional, conceptos más avanzados y ejemplos adicionales:\n\n" .
                  json_encode($courseContent) . "\n\n" .
                  "Devuelve la respuesta en formato JSON con las claves: mainConcepts (array), practicalExamples (array)";

        $response = $this->callClaudeAPI($prompt);
        return $this->parseAdditionalContent($response);
    }

    /**
     * Build course generation prompt
     */
    private function buildCoursePrompt($topic, $subject, $ageRange)
    {
        $ageContext = $ageRange ? " para estudiantes de {$ageRange} años" : "";
        $subjectContext = $subject ? " en la materia de {$subject}" : "";

        return "Eres un experto educador. Crea una lección completa sobre el tema '{$topic}'{$subjectContext}{$ageContext}.\n\n" .
               "Devuelve la respuesta en formato JSON con la siguiente estructura:\n" .
               "{\n" .
               "  \"introduction\": \"Introducción clara y concisa al tema\",\n" .
               "  \"mainConcepts\": [\"Concepto 1\", \"Concepto 2\", \"Concepto 3\", \"Concepto 4\"],\n" .
               "  \"practicalExamples\": [\"Ejemplo 1\", \"Ejemplo 2\", \"Ejemplo 3\"],\n" .
               "  \"additionalInfo\": \"Información adicional relevante\"\n" .
               "}\n\n" .
               "Asegúrate de que el contenido sea educativo, preciso y apropiado para la edad especificada.";
    }

    /**
     * Build exercise generation prompt
     */
    private function buildExercisePrompt($courseContent, $type)
    {
        $instructions = [
            'multiple_choice' => "Crea una pregunta de opción múltiple con 4 opciones. Formato JSON: {\"question\": \"...\", \"options\": [\"A\", \"B\", \"C\", \"D\"], \"correctIndex\": 0}",
            'true_false' => "Crea una pregunta de verdadero/falso. Formato JSON: {\"question\": \"...\", \"correctAnswer\": true/false}",
            'fill_blank' => "Crea una afirmación con palabras clave entre corchetes. Formato JSON: {\"statement\": \"La fotosíntesis es el proceso por el cual [las plantas] convierten [luz solar] en energía.\", \"blanks\": [\"las plantas\", \"luz solar\"]}",
            'matching' => "Crea 4 pares de conceptos e imágenes. Formato JSON: {\"pairs\": [{\"concept\": \"...\", \"imageUrl\": \"...\"}, ...]}",
            'memory' => "Crea una lista de imágenes para el juego de memoria. Formato JSON: {\"images\": [\"url1\", \"url2\", ...], \"difficulty\": \"low/medium/high\"}",
            'word_search' => "Crea 10 palabras relacionadas al tema. Formato JSON: {\"words\": [\"palabra1\", \"palabra2\", ...]}",
            'sequence' => "Crea una oración con palabras desordenadas. Formato JSON: {\"words\": [\"palabra1\", \"palabra2\", ...], \"correctOrder\": [0, 2, 1, 3, ...]}",
            'open_question' => "Crea una pregunta abierta reflexiva. Formato JSON: {\"question\": \"...\", \"expectedAnswer\": \"...\"}"
        ];

        $instruction = $instructions[$type] ?? $instructions['multiple_choice'];

        return "Basándote en el siguiente contenido del curso:\n\n" .
               json_encode($courseContent) . "\n\n" .
               $instruction . "\n\n" .
               "Devuelve solo el JSON sin texto adicional.";
    }

    /**
     * Call Claude API
     */
    private function callClaudeAPI($prompt)
    {
        $ch = curl_init($this->apiUrl);

        $data = [
            'model' => 'claude-3-5-sonnet-20241022',
            'max_tokens' => 2048,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ]
        ];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-api-key: ' . $this->apiKey,
                'anthropic-version: 2023-06-01'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            Yii::error("Claude API error: " . $response, __METHOD__);
            throw new \Exception("Error al generar contenido con IA: " . $httpCode);
        }

        $responseData = json_decode($response, true);

        if (!isset($responseData['content'][0]['text'])) {
            throw new \Exception("Respuesta inválida de Claude API");
        }

        return $responseData['content'][0]['text'];
    }

    /**
     * Parse course content from Claude response
     */
    private function parseCourseContent($response)
    {
        // Try to extract JSON from response
        $json = $this->extractJSON($response);

        if (!$json) {
            // Fallback: create basic structure
            return [
                'introduction' => $response,
                'mainConcepts' => [],
                'practicalExamples' => [],
                'additionalInfo' => ''
            ];
        }

        return $json;
    }

    /**
     * Parse exercise from Claude response
     */
    private function parseExercise($response, $type)
    {
        $json = $this->extractJSON($response);

        if (!$json) {
            // Fallback
            $json = ['question' => $response];
        }

        return [
            'type' => $type,
            'question' => $json['question'] ?? '',
            'data' => $json
        ];
    }

    /**
     * Parse additional content
     */
    private function parseAdditionalContent($response)
    {
        return $this->extractJSON($response);
    }

    /**
     * Extract JSON from text response
     */
    private function extractJSON($text)
    {
        // Try direct JSON decode
        $json = json_decode($text, true);
        if ($json) {
            return $json;
        }

        // Try to find JSON in text
        if (preg_match('/\{[^{}]*(?:\{[^{}]*\}[^{}]*)*\}/s', $text, $matches)) {
            $json = json_decode($matches[0], true);
            if ($json) {
                return $json;
            }
        }

        return null;
    }
}
