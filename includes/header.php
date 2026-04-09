<?php
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titulo_pagina) ? htmlspecialchars($titulo_pagina) . ' — ' : '' ?>Librería El Rincón Literario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="navbar-principal">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-book-half fs-4 text-gold"></i>
            <span class="brand-nombre">El Rincón <span class="text-gold">Literario</span></span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= $pagina_actual === 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-house-door me-1"></i>Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $pagina_actual === 'autores.php' ? 'active' : '' ?>" href="autores.php">
                        <i class="bi bi-people me-1"></i>Autores
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $pagina_actual === 'contacto.php' ? 'active' : '' ?>" href="contacto.php">
                        <i class="bi bi-envelope me-1"></i>Contacto
                    </a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-gold btn-sm px-4" href="#">
                        <i class="bi bi-cart3 me-1"></i>Mi carrito
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
