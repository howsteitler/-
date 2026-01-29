<?php
session_start();
include 'bd.php';  // подключаем файл с $conn
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Вход — Солнышко</title>
</head>
<body>

<?php include 'header.php'; ?>

<main class="form-page">
    <div class="form-container">
        <div class="form-card">
            <h2>Вход в личный кабинет</h2>
            <p class="form-desc">Введите логин и пароль</p>

            <form method="POST">
                <div class="form-group">
                    <label for="login">Логин</label>
                    <input type="text" id="login" name="login" placeholder="Ваш логин" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" placeholder="Ваш пароль" required>
                </div>

                <button type="submit" class="btn-submit">Войти</button>
            </form>

            <div class="form-footer">
                <a href="reg.php">Нет аккаунта? Зарегистрироваться</a>
            </div>

            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $login    = trim($_POST['login'] ?? '');
                $password = $_POST['password'] ?? '';

                $errors = [];

                if (empty($login) || empty($password)) {
                    $errors[] = "Заполните все поля";
                }

                if (empty($errors)) {
                    try {
                        $stmt = $conn->prepare("SELECT * FROM users WHERE login = ?");
                        $stmt->execute([$login]);
                        $user = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($user && password_verify($password, $user['password'])) {
                            // Успешный вход
                            $_SESSION['user_id']    = $user['id'];
                            $_SESSION['user_login'] = $user['login'];
                            header("Location: index.php");
                            exit;
                        } else {
                            $errors[] = "Неверный логин или пароль";
                        }
                    } catch (PDOException $e) {
                        $errors[] = "Ошибка базы данных: " . $e->getMessage();
                    }
                }

                // Выводим ошибки/успех
                if (!empty($errors)) {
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