<?php
include 'data.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Técnica NorthStudio - Lucas Martínez</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<section class="module-container">
    <div class="brands-header">
        <h2 class="brands-title">Primeras marcas para tu hogar</h2>
        <div class="brands-navigation">
    <button class="brands-nav-btn brands-prev" aria-label="Previous" lang="en">
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.8535 8.6465C17.8874 8.6803 17.9134 8.7189 17.9355 8.7588C17.9601 8.803 17.98 8.8502 17.9902 8.9014C18.0032 8.9661 18.0031 9.0329 17.9902 9.0977C17.9801 9.1488 17.96 9.196 17.9355 9.2402C17.9134 9.2804 17.8876 9.3194 17.8535 9.3535L9 18.207L8.293 17.5L16.293 9.5H0V8.5H16.293L8.293 0.5L9 -0.207L17.8535 8.6465Z" fill="currentColor"/>
        </svg>
    </button>
    <button class="brands-nav-btn brands-next" aria-label="Next" lang="en">
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.8535 8.6465C17.8874 8.6803 17.9134 8.7189 17.9355 8.7588C17.9601 8.803 17.98 8.8502 17.9902 8.9014C18.0032 8.9661 18.0031 9.0329 17.9902 9.0977C17.9801 9.1488 17.96 9.196 17.9355 9.2402C17.9134 9.2804 17.8876 9.3194 17.8535 9.3535L9 18.207L8.293 17.5L16.293 9.5H0V8.5H16.293L8.293 0.5L9 -0.207L17.8535 8.6465Z" fill="currentColor"/>
        </svg>
    </button>
</div>
    </div>

    <div class="swiper brands-swiper">
        <div class="swiper-wrapper">
            <?php foreach ($brands as $brand): ?>
                <?php 
                    $slug = strtolower(str_replace(' ', '-', $brand['name'])); 
                ?>
                <div class="swiper-slide">
                    <a href="<?= htmlspecialchars($brand['url']) ?>" class="brand-card" aria-label="<?= htmlspecialchars($brand['name']) ?>" lang="en">

                            <img class="brand-logo" src="<?=$brand['logo'] ?>" alt="<?=$brand['name'] ?>" loading="lazy">
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<section class="products-section">
    <div class="products-header">
        <h2><strong>Cocina:</strong> Preparar recetas de forma <strong>fácil y rápida</strong></h2>
        <p><strong>Electrodomésticos de cocina</strong> adaptados a tu estilo de vida <strong>desde 75,00 €</strong></p> 
    </div>

    <div class="products-showcase">
        <div class="showcase-banner">
            <img src="assets/img/card-producto.svg" alt="Woman cooking with a kitchen robot" loading="lazy" lang="en">
        </div>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <a href="<?= htmlspecialchars($product['url']) ?>" class="product-card" aria-label="View <?= htmlspecialchars($product['name']) ?>" lang="en">
                    <div class="product-image-container">
                        <img src="<?= htmlspecialchars($product['img']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy" lang="en">
                    </div>
                    <div class="product-info">
                        <span class="product-brand"><?= htmlspecialchars($product['brand']) ?></span>
                        <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                        <div class="product-arrow" aria-hidden="true">
                            <svg width="8" height="12" viewBox="0 0 7 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 10.5L6.5 5.5L1 0.5" stroke="currentColor" stroke-width="1.32414" stroke-linecap="square" stroke-linejoin="round"/>
                            </svg>
                    </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="products-action">
        <a href="#" class="btn-primary">Ir al catálogo</a>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>