<?php
$page_title = 'Портфолио - PlastMaster';
$current_page = 'portfolio';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold">Наши работы</h1>
        <p class="text-center lead mb-5">Примеры продукции, изготовленной для наших партнеров и сетей общественного питания.</p>
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <!-- Item 1 -->
            <div class="col">
                <div class="card h-100 portfolio-card border-0 shadow-sm">
                    <img src="img/port1.jpg" class="card-img-top" alt="Брендированные стаканы">
                    <div class="card-body">
                        <h5 class="card-title">Сеть кофеен "Morning Coffee"</h5>
                        <p class="card-text text-muted">Изготовление партии стаканов с индивидуальным дизайном и двухслойной стенкой.</p>
                    </div>
                </div>
            </div>
            <!-- Item 2 -->
            <div class="col">
                <div class="card h-100 portfolio-card border-0 shadow-sm">
                    <img src="img/port2.jpg" class="card-img-top" alt="Упаковка для суши">
                    <div class="card-body">
                        <h5 class="card-title">Ресторан "Сакура"</h5>
                        <p class="card-text text-muted">Премиальные черные контейнеры для суши и роллов с прозрачной крышкой.</p>
                    </div>
                </div>
            </div>
            <!-- Item 3 -->
            <div class="col">
                <div class="card h-100 portfolio-card border-0 shadow-sm">
                    <img src="img/port3.jpg" class="card-img-top" alt="Наборы для пикника">
                    <div class="card-body">
                        <h5 class="card-title">Торговая сеть "ВкусВилл"</h5>
                        <p class="card-text text-muted">Комплектация готовых наборов для пикника в эконом-упаковке.</p>
                    </div>
                </div>
            </div>
            <!-- Item 4 -->
            <div class="col">
                <div class="card h-100 portfolio-card border-0 shadow-sm">
                    <img src="img/port4.jpg" class="card-img-top" alt="Контейнеры для салатов">
                    <div class="card-body">
                        <h5 class="card-title">Фабрика-кухня "ОбедРу"</h5>
                        <p class="card-text text-muted">Прозрачные салатники объемом 250 и 500 мл с высокой крышкой.</p>
                    </div>
                </div>
            </div>
            <!-- Item 5 -->
            <div class="col">
                <div class="card h-100 portfolio-card border-0 shadow-sm">
                    <img src="img/port5.jpg" class="card-img-top" alt="Детская серия">
                    <div class="card-body">
                        <h5 class="card-title">Детский центр "Радуга"</h5>
                        <p class="card-text text-muted">Цветная пластиковая посуда из безопасного полипропилена.</p>
                    </div>
                </div>
            </div>
            <!-- Item 6 -->
            <div class="col">
                <div class="card h-100 portfolio-card border-0 shadow-sm">
                    <img src="img/port6.jpg" class="card-img-top" alt="Ланч-боксы">
                    <div class="card-body">
                        <h5 class="card-title">Служба доставки "FastFood"</h5>
                        <p class="card-text text-muted">Секционные ланч-боксы для комплексных обедов.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
