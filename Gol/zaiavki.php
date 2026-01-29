<?php
session_start();
include 'bd.php';  // подключаем файл с $conn
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Заявка — Солнышко</title>
</head>
<body>

<?php include 'header.php'; ?>

<main class="form-page">
    <div class="form-container">
        <div class="form-card">
            <h2>Оставить заявку</h2>
            <p class="form-desc">Мы свяжемся с вами в ближайшее время</p>

            <form method="POST">
                <div class="form-group">
                    <label for="name">Ваше имя</label>
                    <input type="text" id="name" name="name" placeholder="Например, Анна" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="example@mail.ru" required>
                </div>

                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="tel" id="phone" name="phone" placeholder="+7 (XXX) XXX-XX-XX" required>
                </div>

                <div class="form-group">
                    <label for="message">Сообщение</label>
                    <textarea id="message" name="message" rows="8" placeholder="Возраст ребёнка, интересующие занятия, удобное время..." required></textarea>
                </div>

                <button type="submit" class="btn-submit">Отправить заявку</button>
            </form>

            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $name    = trim($_POST['name'] ?? '');
                $email   = trim($_POST['email'] ?? '');
                $phone   = trim($_POST['phone'] ?? '');
                $message = trim($_POST['message'] ?? '');

                $errors = [];

                if (empty($name))    $errors[] = "Введите имя";
                if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Неверный email";
                if (empty($phone))   $errors[] = "Введите телефон";
                if (empty($message)) $errors[] = "Введите сообщение";

                if (empty($errors)) {
                    try {
                        $stmt = $conn->prepare("INSERT INTO applications (name, email, phone, message) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$name, $email, $phone, $message]);

                        echo '<div class="message success">Заявка отправлена! Мы свяжемся с вами.</div>';
                    } catch (PDOException $e) {
                        echo '<div class="message error">Ошибка: ' . htmlspecialchars($e->getMessage()) . '</div>';
                    }
                } else {
                    foreach ($errors as $err) {
                        echo '<div class="message error">' . htmlspecialchars($err) . '</div>';
                    }
                }
            }
            ?>
        </div>
    </div>
</main>
</body>

</html>