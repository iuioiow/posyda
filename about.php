<?php
$page_title = 'О компании - PlastMaster';
$current_page = 'about';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <img src="img/about_factory.jpg" class="img-fluid rounded shadow" alt="Цех производства">
            </div>
            <div class="col-lg-6 ps-lg-5 mt-4 mt-lg-0">
                <h1 class="fw-bold mb-4">О компании "PlastMaster"</h1>
                <p class="lead">Мы создаем удобство в каждой детали уже более 15 лет.</p>
                <p>Завод "PlastMaster" был основан в 2008 году как небольшое предприятие по выпуску одноразовых стаканчиков. Сегодня это мощный производственный комплекс полного цикла, оснащенный передовым европейским оборудованием.</p>
                <p>Мы специализируемся на производстве широкого спектра изделий из полимеров: от простой одноразовой посуды эконом-класса до премиальной многоразовой сервировки и сложной упаковки для пищевой промышленности.</p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <div class="bg-primary text-white p-5 rounded text-center">
                    <h2 class="mb-4">Наша миссия</h2>
                    <p class="fs-4 fst-italic">"Обеспечивать бизнес и потребителей качественной, безопасной и доступной посудой, внедряя технологии переработки и ответственного потребления."</p>
                </div>
            </div>
        </div>

        <h3 class="mb-4">Наши сертификаты</h3>
        <div class="row row-cols-2 row-cols-md-4 g-4 text-center">
             <div class="col">
                <div class="border p-4 rounded">
                    <i class="bi bi-file-earmark-check fs-1 text-success mb-2"></i>
                    <p class="mb-0 fw-bold">ISO 9001:2015</p>
                    <small class="text-muted">Менеджмент качества</small>
                </div>
             </div>
             <div class="col">
                <div class="border p-4 rounded">
                    <i class="bi bi-file-earmark-medical fs-1 text-success mb-2"></i>
                    <p class="mb-0 fw-bold">ГОСТ Р</p>
                    <small class="text-muted">Соответствие стандартам РФ</small>
                </div>
             </div>
             <div class="col">
                <div class="border p-4 rounded">
                    <i class="bi bi-recycle fs-1 text-success mb-2"></i>
                    <p class="mb-0 fw-bold">Эко-сертификат</p>
                    <small class="text-muted">Безопасность материалов</small>
                </div>
             </div>
             <div class="col">
                <div class="border p-4 rounded">
                    <i class="bi bi-award fs-1 text-success mb-2"></i>
                    <p class="mb-0 fw-bold">Лидер отрасли 2024</p>
                    <small class="text-muted">Национальная премия</small>
                </div>
             </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
