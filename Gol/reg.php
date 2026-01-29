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
    <title>Регистрация — Солнышко</title>
</head>
<body>

<?php include 'header.php'; ?>

<main class="form-page">
    <div class="form-container">
        <div class="form-card">
            <h2>Создать аккаунт</h2>
            <p class="form-desc">Заполните форму, чтобы начать пользоваться личным кабинетом</p>

            <form method="POST">
                <div class="form-group">
                    <label for="login">Логин</label>
                    <input type="text" id="login" name="login" placeholder="Придумайте логин" required>
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" placeholder="Минимум 8 символов" required>
                </div>

                <div class="form-group">
                    <label for="password2">Повторите пароль</label>
                    <input type="password" id="password2" name="password2" placeholder="Повторите пароль" required>
                </div>

                <button type="submit" class="btn-submit">Зарегистрироваться</button>
            </form>

            <div class="form-footer">
                <a href="join.php">Уже есть аккаунт? Войти</a>
            </div>

            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $login     = trim($_POST['login'] ?? '');
                $password  = $_POST['password'] ?? '';
                $password2 = $_POST['password2'] ?? '';

                $errors = [];

                if (strlen($login) < 3)     $errors[] = "Логин слишком короткий (минимум 3 символа)";
                if (strlen($password) < 8)  $errors[] = "Пароль должен быть не менее 8 символов";
                if ($password !== $password2) $errors[] = "Пароли не совпадают";

                if (empty($errors)) {
                    try {
                        $stmt = $conn->prepare("SELECT id FROM users WHERE login = ?");
                        $stmt->execute([$login]);
                        if ($stmt->fetch()) {
                            $errors[] = "Такой логин уже занят";
                        }

                        if (empty($errors)) {
                            $hashed = password_hash($password, PASSWORD_DEFAULT);

                            $stmt = $conn->prepare("INSERT INTO users (login, password) VALUES (?, ?)");
                            $stmt->execute([$login, $hashed]);

                            // Успех — перенаправляем на вход с сообщением
                            header("Location: join.php?success=1");
                            exit;
                        }
                    } catch (PDOException $e) {
                        $errors[] = "Ошибка базы данных: " . $e->getMessage();
                    }
                }

                // Выводим ошибки
                if (!empty($errors)) {
                    foreach ($errors as $err) {
                        echo '<div class="message error">' . htmlspecialchars($err) . '</div>';
                    }
                }

                // Сообщение об успехе (если пришли с redirect)
                if (isset($_GET['success'])) {
                    echo '<div class="message success">Регистрация успешна!<br>Теперь можно войти</div>';
                }
            }
            ?>
        </div>
    </div>
</main>
</body>

</html>