<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Dashboard';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5 text-center">
                    <h1 class="display-4 mb-4">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        ¡Bienvenido a Cronoleo AI!
                    </h1>
                    <p class="lead mb-4">
                        Has iniciado sesión exitosamente, <?= Html::encode(Yii::$app->user->identity->username) ?>
                    </p>
                    <hr class="my-4">
                    <p class="mb-4">
                        Esta es tu plataforma de aprendizaje inteligente. Desde aquí podrás acceder a todos los cursos y funcionalidades.
                    </p>
                    <div class="row mt-5">
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body">
                                    <i class="bi bi-book display-4 text-primary"></i>
                                    <h5 class="card-title mt-3">Mis Cursos</h5>
                                    <p class="card-text">Accede a todos tus cursos</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card border-success">
                                <div class="card-body">
                                    <i class="bi bi-clipboard-check display-4 text-success"></i>
                                    <h5 class="card-title mt-3">Ejercicios</h5>
                                    <p class="card-text">Practica con ejercicios</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card border-info">
                                <div class="card-body">
                                    <i class="bi bi-graph-up display-4 text-info"></i>
                                    <h5 class="card-title mt-3">Progreso</h5>
                                    <p class="card-text">Revisa tu progreso</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
