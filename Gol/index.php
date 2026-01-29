<?php
session_start();
include 'bd.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Центр раннего развития «Солнышко»</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header>
    <?php include 'header.php'; ?>
</header>
<main>
<<section class="hero hero-home">
    <div class="hero-bg">
        <img src="img/deti-risuyut.jpg" class="hero-bg-img">
    </div>
    <div class="hero-content">
        <h1>Добро пожаловать в «Солнышко»!</h1>
        <p>Яркий мир игр, творчества и открытий для твоего малыша</p>
    </div>
</section>

<section class="section about">
    <div class="container">
        <h2 class="center-title">О нашем центре</h2>
        <div class="about-layout">
            <div class="about-text-wrapper">
                <div class="about-text">
                    <p>Мы помогаем детям от 1 до 7 лет раскрывать свой уникальный потенциал в безопасной, радостной и поддерживающей атмосфере.</p>
                    <p>Более 300 семей уже с нами — и каждый день мы видим, как малыши становятся увереннее, любопытнее и счастливее!</p>
                    <p>Большое количество скидок и конкурсов </p>
                    <a href="about us.php" class="btn-secondary">Узнать подробнее</a>
                </div>
            </div>
        </div>
    </div>
</section>

    <section class="section directions-why-wrapper">
        <div class="container">
            <div class="two-columns">
                <div class="column directions-column">
                    <div class="column-content">
                        <h2>Куда мы развиваем?</h2>
                        <div class="cards">
                            <div class="card">
                                <div class="icon-box">
                            <i class="fas fa-puzzle-piece fa-3x icon"></i>
                            </div>
                                <h3>Раннее развитие (1-3 года)</h3>
                                <p>Сенсорика, моторика, первые слова, эмоции и дружба в игре.</p>
                            </div>
                            <div class="card">
                                <div class="icon-box">
                                <i class="fas fa-book-open fa-3x icon"></i>
                                </div>
                                <h3>Подготовка к школе (5-7 лет)</h3>
                                <p>Чтение, счёт, логика, речь + английский для самых смелых.</p>
                            </div>
                            <div class="card">
                                <div class="icon-box">
                                <i class="fas fa-music fa-3x icon"></i>
                                </div>
                                <h3>Творческие студии</h3>
                                <p>Рисование, лепка, музыка, театр, танцы — всё, что вдохновляет!</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="column why-column">
                    <div class="column-content">
                        <h2>Почему родители выбирают нас</h2>
                        <div class="cards why-cards">
                            <div class="card">
                                <div class="icon-box">
                                <i class="fas fa-users fa-3x icon"></i>
                                </div>
                                <h3>Маленькие группы</h3>
                                <p>До 8 детей — каждому уделяем максимум внимания.</p>
                            </div>
                            <div class="card">
                                <div class="icon-box">
                                <i class="fas fa-graduation-cap fa-3x icon"></i>
                                </div>
                                <h3>Опытные педагоги</h3>
                                <p>Специалисты с педагогическим и психологическим образованием.</p>
                            </div>
                            <div class="card">
                                <div class="icon-box">
                                <i class="fas fa-shield-alt fa-3x icon"></i>
                                </div>
                                <h3>Уют и безопасность</h3>
                                <p>Светлые классы, безопасные материалы, тёплая атмосфера.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<section class="section directions-why-wrapper">
    <section class="section welcome">
        <div class="container">
            <h2 class="title">Добро пожаловать, Солнышко!</h2>
            
            <div class="welcome-grid">
                <div class="welcome-text">
                    <p>Здесь каждый день — маленькое приключение!</p>
                    <p>Мы верим, что детство должно быть наполнено смехом, объятиями, новыми открытиями и ощущением, что тебя любят и принимают таким, какой ты есть.</p>
                    <p>В «Солнышке» ребёнок не просто занимается — он <strong>живёт</strong>, чувствует, пробует, ошибается, радуется и растёт в атмосфере безусловной поддержки.</p>
                    <p>Приходи — и убедись сам(а), что у нас действительно тепло, светло и по-настоящему по-домашнему уютно ❤️</p>
                </div>
</div>
            
            </div>

            <div class="stats-row">
                <div class="stat-item">
                    <span class="stat-number">300+</span>
                    <span class="stat-label">счастливых семей</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">5</span>
                    <span class="stat-label">лет с любовью к детям</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">18</span>
                    <span class="stat-label">направлений развития</span>
                </div>
            </div>
        </div>
    </section>
</section>
    <section class="section about-extended">
        <div class="container">

            <div class="about-content">
                <p>Центр раннего развития «Солнышко» — это место, где маленькие дети получают не просто знания, а уверенность в себе, любовь к обучению и навыки, которые останутся с ними на всю жизнь.</p>
                
                <p>Мы работаем с малышами от 1 до 7 лет и используем лучшие современные методики:</p>
                
                <ul class="features-list">
                    <li>Монтессори-подход и элементы Вальдорфской педагогики</li>
                    <li>Методика Зайцева, Домана, Мэрианны для раннего чтения и математики</li>
                    <li>Сенсорная интеграция и нейропсихологическая коррекция</li>
                    <li>Логопедические и дефектологические занятия (при необходимости)</li>
                    <li>Английский язык через игру (носители + наши педагоги)</li>
                    <li>Арт-терапия, сказкотерапия, музыкотерапия</li>
                </ul>

                <p>Наши педагоги — это не просто учителя. Это люди, которые искренне любят детей, постоянно учатся сами и видят в каждом ребёнке уникальную личность.</p>
            </div>
        </div>
    </section>
</main>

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
    </div>
</footer>
</body>
</html>