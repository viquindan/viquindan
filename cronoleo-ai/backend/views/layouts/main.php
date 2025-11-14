<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Html;
use yii\helpers\Url;

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> - Cronoleo AI</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
    </style>

    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<?php if (!Yii::$app->user->isGuest): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= Url::to(['site/index']) ?>">
            <i class="bi bi-mortarboard-fill"></i> Cronoleo AI
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="navbar-text me-3">
                        <i class="bi bi-person-circle"></i> <?= Html::encode(Yii::$app->user->identity->username) ?>
                    </span>
                </li>
                <li class="nav-item">
                    <?= Html::beginForm(['site/logout'], 'post', ['class' => 'd-inline'])
                        . Html::submitButton(
                            '<i class="bi bi-box-arrow-right"></i> Cerrar Sesión',
                            ['class' => 'btn btn-outline-light btn-sm']
                        )
                        . Html::endForm()
                    ?>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

<main role="main" class="flex-shrink-0">
    <?= $content ?>
</main>

<footer class="footer mt-auto py-3 bg-dark text-light">
    <div class="container text-center">
        <span class="text-muted">© <?= date('Y') ?> Cronoleo AI - Plataforma de Aprendizaje</span>
    </div>
</footer>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
