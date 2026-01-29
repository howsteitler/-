<?php
session_start();
include 'bd.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты — Солнышко</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <header>
            <?php include 'header.php'; ?>
    </header>
    
    <main style="flex: 1; display: flex; flex-direction: column; padding: 0; margin: 0;">
        <section style="flex: 1; position: relative; min-height: calc(100vh - 70px);">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2500!2d132.863139!3d42.776584!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDLCsDQ2JzM1LjciTiAxMzLCsDUxJzU4LjciRQ!5e0!3m2!1sru!2sru!4v1730000000000"
                width="100%" 
                height="100%" 
                style="border:0; position: absolute; top: 0; left: 0; right: 0; bottom: 0;"
                allowfullscreen="" 
                loading="lazy">
            </iframe>

            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 10; background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(8px); padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.25); max-width: 90%; width: 1000px; text-align: center;">
                <h2 style="margin-bottom: 2rem; color: #2c3e50;">Мы находимся здесь</h2>
                
                <div style="display: flex; justify-content: space-between; gap: 3rem; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 220px;">
                        <i class="fas fa-map-marker-alt fa-3x" style="color: #e74c3c; margin-bottom: 1rem;"></i>
                        <h3>Адрес</h3>
                        <p>Приморский край, г. Находка<br> 692921 улица Пирогова</p>
                    </div>

                    <div style="flex: 1; min-width: 220px;">
                        <i class="fas fa-phone-volume fa-3x" style="color: #4a90e2; margin-bottom: 1rem;"></i>
                        <h3>Телефон</h3>
                        <p>+7 (914) 555-0123</p>
                        <p style="color: #777; font-size: 0.95rem; margin-top: 0.5rem;">
                            Пн–Пт 8:00–18:00<br>Сб 9:00–14:00
                        </p>
                    </div>

                    <div style="flex: 1; min-width: 220px;">
                        <i class="fas fa-envelope fa-3x" style="color: #2ecc71; margin-bottom: 1rem;"></i>
                        <h3>Email</h3>
                        <p><a href="mailto:info@solnyshko.center">info@solnyshko.center</a></p>
                        <div style="margin-top: 1rem; font-size: 1.8rem;">
                            <a href="#" style="color: #4a90e2; margin: 0 0.8rem;"><i class="fab fa-vk fa-lg"></i></a>
                            <a href="#" style="color: #4a90e2; margin: 0 0.8rem;"><i class="fab fa-whatsapp fa-lg"></i></a>
                        </div>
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