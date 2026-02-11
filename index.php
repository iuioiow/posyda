<?php
$page_title = 'PlastMaster - Производство пластиковой посуды';
$page_description = 'Завод по производству пластиковой посуды. Опт и розница. Высокое качество.';
$current_page = 'home';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<header class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4 text-dark">Качественная пластиковая посуда для вашего бизнеса</h1>
        <p class="lead mb-4 text-secondary">Полный цикл производства: от дизайна до упаковки. Одноразовая и многоразовая посуда оптом.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="services.php" class="btn btn-primary btn-lg px-4">Каталог продукции</a>
            <a href="contacts.php" class="btn btn-outline-dark btn-lg px-4">Связаться с нами</a>
        </div>
    </div>
</header>

<!-- Advantages -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Почему выбирают нас</h2>
            <p class="text-muted">Мы гарантируем качество и безопасность нашей продукции</p>
        </div>
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded shadow-sm h-100">
                    <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                    <h4>Безопасные материалы</h4>
                    <p>Используем только сертифицированный пищевой пластик (ПП, ПС, ПЭТ), безопасный для здоровья.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded shadow-sm h-100">
                    <div class="feature-icon"><i class="bi bi-speedometer2"></i></div>
                    <h4>Высокая скорость</h4>
                    <p>Современные термопластавтоматы позволяют выпускать до 100 000 единиц продукции в сутки.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded shadow-sm h-100">
                    <div class="feature-icon"><i class="bi bi-currency-dollar"></i></div>
                    <h4>Лучшие цены</h4>
                    <p>Работаем без посредников. Гибкая система скидок для крупнооптовых покупателей.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Preview -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Наша продукция</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="img/cups.jpg" class="card-img-top" alt="Пластиковые стаканы">
                    <div class="card-body">
                        <h5 class="card-title">Стаканы</h5>
                        <p class="card-text">Для холодных и горячих напитков. Различные объемы: 0.2, 0.3, 0.5 л.</p>
                        <a href="services.php" class="btn btn-link text-decoration-none">Подробнее <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="img/plates.jpg" class="card-img-top" alt="Одноразовые тарелки">
                    <div class="card-body">
                        <h5 class="card-title">Тарелки</h5>
                        <p class="card-text">Суповые, десертные, секционные тарелки высокой прочности.</p>
                        <a href="services.php" class="btn btn-link text-decoration-none">Подробнее <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="img/containers.jpg" class="card-img-top" alt="Контейнеры для еды">
                    <div class="card-body">
                        <h5 class="card-title">Контейнеры</h5>
                        <p class="card-text">Герметичные контейнеры для доставки еды и хранения продуктов.</p>
                        <a href="services.php" class="btn btn-link text-decoration-none">Подробнее <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
