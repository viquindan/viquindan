<?php

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Inicio de Sesión';
?>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0">
                        <i class="bi bi-mortarboard-fill"></i> Cronoleo AI
                    </h3>
                    <p class="mb-0 mt-2">Plataforma de Aprendizaje</p>
                </div>
                <div class="card-body p-5">
                    <h5 class="text-center mb-4">Iniciar Sesión</h5>

                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                        'options' => ['class' => 'needs-validation'],
                        'fieldConfig' => [
                            'template' => "{label}\n{input}\n{error}",
                            'labelOptions' => ['class' => 'form-label'],
                            'inputOptions' => ['class' => 'form-control'],
                            'errorOptions' => ['class' => 'invalid-feedback d-block'],
                        ],
                    ]); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'username')->textInput([
                            'autofocus' => true,
                            'placeholder' => 'Ingrese su usuario',
                            'class' => 'form-control form-control-lg'
                        ])->label('<i class="bi bi-person"></i> Usuario') ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'password')->passwordInput([
                            'placeholder' => 'Ingrese su contraseña',
                            'class' => 'form-control form-control-lg'
                        ])->label('<i class="bi bi-lock"></i> Contraseña') ?>
                    </div>

                    <div class="mb-3 form-check">
                        <?= $form->field($model, 'rememberMe')->checkbox([
                            'template' => "<div class='form-check'>{input} {label}</div>\n{error}",
                            'labelOptions' => ['class' => 'form-check-label'],
                            'class' => 'form-check-input'
                        ]) ?>
                    </div>

                    <div class="d-grid gap-2">
                        <?= Html::submitButton('<i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión', [
                            'class' => 'btn btn-primary btn-lg',
                            'name' => 'login-button'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
                <div class="card-footer text-center py-3 bg-light">
                    <small class="text-muted">
                        <i class="bi bi-shield-lock"></i> Acceso seguro
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        animation: fadeInUp 0.5s ease-in-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5568d3 0%, #64398d 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }
</style>
