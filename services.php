<?php
$page_title = 'Услуги и Заказ - PlastMaster';
$current_page = 'services';
require_once 'includes/db.php';

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Получение данных
    $product_type = trim($_POST['product_type'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $customer_name = trim($_POST['customer_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Валидация
    if (empty($product_type) || empty($quantity) || empty($customer_name) || empty($address) || empty($phone)) {
        $message = "Все поля обязательны для заполнения.";
        $message_type = "danger";
    } elseif (!is_numeric($quantity) || $quantity <= 0) {
        $message = "Количество должно быть положительным числом.";
        $message_type = "danger";
    } else {
        // Сохранение
        try {
            if (isset($pdo)) {
                $stmt = $pdo->prepare("INSERT INTO orders (product_type, quantity, customer_name, address, phone) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$product_type, $quantity, $customer_name, $address, $phone]);
                $message = "Заказ успешно оформлен! Номер заказа: " . $pdo->lastInsertId();
                $message_type = "success";
            } else {
                $message = "Ошибка соединения с базой данных.";
                $message_type = "danger";
            }
        } catch (PDOException $e) {
            $message = "Ошибка БД: " . $e->getMessage();
            $message_type = "danger";
        }
    }
}

require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold">Каталог услуг и продукции</h1>
        
        <!-- Services Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm flex-row">
                    <img src="img/service_prod.jpg" class="card-img-left d-none d-lg-block" style="width: 200px; object-fit: cover;" alt="Производство">
                    <div class="card-body">
                        <h4 class="card-title text-primary">Серийное производство</h4>
                        <p class="card-text">Выпуск стандартных линеек одноразовой посуды (стаканы, тарелки, вилки, ложки) большими тиражами.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm flex-row">
                    <img src="img/service_custom.jpg" class="card-img-left d-none d-lg-block" style="width: 200px; object-fit: cover;" alt="Брендирование">
                    <div class="card-body">
                        <h4 class="card-title text-primary">Брендирование</h4>
                        <p class="card-text">Нанесение логотипов и фирменного стиля заказчика на любую продукцию (печать, тиснение).</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm flex-row">
                    <img src="img/service_design.jpg" class="card-img-left d-none d-lg-block" style="width: 200px; object-fit: cover;" alt="Дизайн">
                    <div class="card-body">
                        <h4 class="card-title text-primary">Разработка пресс-форм</h4>
                        <p class="card-text">Проектирование и создание уникальных форм для отливки эксклюзивных изделий.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm flex-row">
                    <img src="img/service_pack.jpg" class="card-img-left d-none d-lg-block" style="width: 200px; object-fit: cover;" alt="Упаковка">
                    <div class="card-body">
                        <h4 class="card-title text-primary">Комплектация и упаковка</h4>
                        <p class="card-text">Сборка наборов одноразовой посуды (вилка+ложка+салфетка) в индивидуальную упаковку.</p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-5">

        <!-- Order Form -->
        <div id="order-form" class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white p-3">
                        <h3 class="mb-0 text-center"><i class="bi bi-cart-plus me-2"></i>Форма заказа партии</h3>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="services.php#order-form" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="product_type" class="form-label">Выберите продукцию *</label>
                                    <select class="form-select" id="product_type" name="product_type" required>
                                        <option value="" selected disabled>-- Сделайте выбор --</option>
                                        <option value="Стаканы 200мл (ПП)">Стаканы 200мл (ПП)</option>
                                        <option value="Стаканы 500мл (ПЭТ)">Стаканы 500мл (ПЭТ)</option>
                                        <option value="Тарелки десертные 170мм">Тарелки десертные 170мм</option>
                                        <option value="Тарелки суповые 500мл">Тарелки суповые 500мл</option>
                                        <option value="Вилки столовые (уп. 100шт)">Вилки столовые (уп. 100шт)</option>
                                        <option value="Ланч-боксы 2-секционные">Ланч-боксы 2-секционные</option>
                                        <option value="Контейнеры с крышкой 750мл">Контейнеры с крышкой 750мл</option>
                                    </select>
                                    <div class="invalid-feedback">Пожалуйста, выберите тип продукции.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="quantity" class="form-label">Количество (шт/упаковок) *</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" min="1" placeholder="1000" required>
                                    <div class="invalid-feedback">Введите корректное количество.</div>
                                </div>

                                <div class="col-12">
                                    <label for="customer_name" class="form-label">ФИО Заказчика / Название компании *</label>
                                    <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Контактный телефон *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="+7 (___) ___-__-__" required>
                                </div>

                                <div class="col-12">
                                    <label for="address" class="form-label">Адрес доставки *</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" placeholder="Город, улица, дом, офис..." required></textarea>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Отправить заказ</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
