<?php
session_start();
include 'bd.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас — Солнышко</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header>
        <?php include 'header.php'; ?>
</header>

<main>
    <section class="hero hero-about"> 
        <div class="hero-bg">
        <img src="img/pon.jpg" class="hero-bg-img">
    </div>
        <div class="hero-content">
            <h1>О нас</h1>
            <p>Место, где каждый ребёнок — маленькое солнце</p>
        </div>
    </section>

    <section class="section" >
        <div class="container">
            <h2>Кто мы такие?</h2>
            
            <div class="about-grid">
                <div class="about-text">
                    <p>Центр раннего развития «Солнышко» — это команда из 18 педагогов, психологов и логопедов, которые уже более 8 лет помогают малышам от 1 до 7 лет чувствовать себя уверенно, интересно и счастливо.</p>
                    <p>Мы верим, что <strong>каждый ребёнок уникален</strong> и заслуживает, чтобы его развивали именно в той форме, которая ему нравится и комфортна.</p>
                    <p>Каждый наш педагог квалифицированный специалист, умеющий найти подход даже к самому трудному ребёнку, поэтому родители полностью доверяют нам</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Наши ценности</h2>
            
            <div class="cards" >
                <div class="card">
                    <div style="font-size: 3.5rem; color: #ff6b6b; margin-bottom: 1.5rem;">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Любовь и забота</h3>
                    <p>Каждый ребёнок для нас — личность, а не просто «группа».</p>
                </div>

                <div class="card">
                    <div style="font-size: 3.5rem; color: #4a90e2; margin-bottom: 1.5rem;">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h3>Творчество без границ</h3>
                    <p>Рисуем, лепим, поём, танцуем — всё, что вдохновляет и радует.</p>
                </div>

                <div class="card">
                    <div style="font-size: 3.5rem; color: #2ecc71; margin-bottom: 1.5rem;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Безопасность и уют</h3>
                    <p>Сертифицированные материалы, чистота, видеонаблюдение, тёплая атмосфера.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<footer>
    <footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-logo">
                <a href="index.php" class="logo">
                    <i class="fas fa-sun"></i> Солнышко
                </a>
                <p>Центр раннего развития детей 1–7 лет</p>
            </div>
            <div class="footer-contacts">
                <h4>Связаться с нами</h4>
                <p><i class="fas fa-map-marker-alt"></i> Приморский край, г. Находка, ул. Пирогова, 52А</p>
                <p><i class="fas fa-phone"></i> +7 (914) 555-0123</p>
                <p><i class="fas fa-envelope"></i> info@solnyshko.center</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2026 Центр раннего развития «Солнышко». Все права защищены.</p>
    </div>
</footer>
</body>
</html>