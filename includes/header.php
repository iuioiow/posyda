<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'PlastMaster - Производство пластиковой посуды'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Оптовое производство одноразовой и многоразовой пластиковой посуды. Качественные материалы, низкие цены.'; ?>">
    <meta name="keywords" content="пластиковая посуда, производство, опт, одноразовая посуда, контейнеры, стаканы, тарелки">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <i class="bi bi-cup-straw fs-2 me-2"></i>
            PlastMaster
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'home') ? 'active fw-bold' : ''; ?>" href="index.php">Главная</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'about') ? 'active fw-bold' : ''; ?>" href="about.php">О компании</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'services') ? 'active fw-bold' : ''; ?>" href="services.php">Услуги</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'portfolio') ? 'active fw-bold' : ''; ?>" href="portfolio.php">Портфолио</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'contacts') ? 'active fw-bold' : ''; ?>" href="contacts.php">Контакты</a>
                </li>
            </ul>
            <a href="services.php#order-form" class="btn btn-primary ms-lg-3">Сделать заказ</a>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
