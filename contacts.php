<?php
$page_title = 'Контакты - PlastMaster';
$current_page = 'contacts';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold">Контакты</h1>
        
        <div class="row">
            <div class="col-lg-5 mb-4">
                <div class="card border-0 shadow-sm h-100 bg-primary text-white">
                    <div class="card-body p-4">
                        <h3 class="mb-4">Наши координаты</h3>
                        
                        <div class="mb-4">
                            <h5><i class="bi bi-geo-alt-fill me-2 opacity-75"></i> Адрес:</h5>
                            <p class="ms-4">620000, г. Екатеринбург,<br>ул. Заводская, д. 45, литера А</p>
                        </div>
                        
                        <div class="mb-4">
                            <h5><i class="bi bi-telephone-fill me-2 opacity-75"></i> Отдел продаж:</h5>
                            <p class="ms-4 mb-1"><a href="tel:+73432000000" class="text-white text-decoration-none">+7 (343) 200-00-00</a></p>
                            <p class="ms-4"><a href="tel:+79001234567" class="text-white text-decoration-none">+7 (900) 123-45-67</a></p>
                        </div>
                        
                        <div class="mb-4">
                            <h5><i class="bi bi-envelope-fill me-2 opacity-75"></i> Email:</h5>
                            <p class="ms-4 mb-0"><a href="mailto:sales@plastmaster.ru" class="text-white text-decoration-none">sales@plastmaster.ru</a> (Заказы)</p>
                            <p class="ms-4"><a href="mailto:info@plastmaster.ru" class="text-white text-decoration-none">info@plastmaster.ru</a> (Общие вопросы)</p>
                        </div>
                        
                        <div>
                            <h5><i class="bi bi-clock-fill me-2 opacity-75"></i> Режим работы:</h5>
                            <p class="ms-4 mb-0">Пн-Пт: 09:00 - 18:00</p>
                            <p class="ms-4">Сб-Вс: Выходной</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7 mb-4">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                     <!-- Заглушка карты -->
                    <div class="bg-light d-flex align-items-center justify-content-center h-100 position-relative" style="min-height: 400px; background: url('img/map.jpg') center/cover;">
                        <div class="bg-white p-4 rounded shadow text-center" style="opacity: 0.9;">
                            <h4 class="text-primary mb-2">Мы на карте</h4>
                            <p class="mb-0">г. Екатеринбург, ул. Заводская, 45</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
