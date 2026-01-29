<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <div class="container">
        <a href="index.php" class="logo">Солнышко</a>
        <nav>
            <ul>
                <li><a href="about us.php"><i class="fas fa-heart"></i> О нас</a></li>
                <li><a href="contacts.php"><i class="fas fa-map-marker-alt"></i> Контакты</a></li>
                 <li><a href="zaiavki.php"><i class="fas fa-envelope"></i> Заявки</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Пользователь залогинен -->
                    <li>
                        <a href="logout.php" style="color: rgba(21, 95, 168, 0.8):; font-weight:600;">
                            <i class="fas fa-sign-out-alt"></i> Выйти (<?= htmlspecialchars($_SESSION['user_login']) ?>)
                        </a>
                    </li>
                <?php else: ?>
                    <!-- Гость -->
                    <li><a href="join.php"><i class="fas fa-sign-in-alt"></i> Вход</a></li>
                    <li><a href="reg.php"><i class="fas fa-user-plus"></i> Регистрация</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>