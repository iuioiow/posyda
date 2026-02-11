<?php
$page_title = 'Страница не найдена - 404';
http_response_code(404);
require_once 'includes/header.php';
?>

<div class="container">
    <div class="error-404">
        <i class="bi bi-exclamation-triangle display-1 text-warning mb-3"></i>
        <h1 class="display-1 fw-bold text-dark">404</h1>
        <h2 class="mb-4">Упс! Страница не найдена</h2>
        <p class="lead mb-4 text-center text-muted" style="max-width: 600px;">
            Возможно, страница была удалена, переименована или временно недоступна. 
            Попробуйте проверить правильность адреса или вернитесь на главную.
        </p>
        <a href="index.php" class="btn btn-primary btn-lg px-5 rounded-pill">На главную</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
