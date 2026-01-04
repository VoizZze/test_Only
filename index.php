<?php
include 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']); 
    $password = $_POST['password'];
    $captcha = $_POST['yandex_captcha_response'] ?? '';

    $captcha_valid = true; //Заглушка для вставки яндекс капчи(она условно бесплатная, поэтому пропускаю)

    if (!$captcha_valid) {
        $errors[] = "Проверка Captcha не пройдена!";
    } else {
        $stmt = mysqli_prepare($connection, "SELECT * FROM test_Only WHERE email=? OR phone=?");
        mysqli_stmt_bind_param($stmt, "ss", $login, $login);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($res)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                header("Location: profile.php");
                exit;
            } else {
                $errors[] = "Неверный пароль!";
            }
        } else {
            $errors[] = "Пользователь не найден!";
        }
    }
}
?>

<h2>Вход</h2>
<?php if($errors) { foreach($errors as $err) echo "<p style='color:red;'>$err</p>"; } ?>
<form method="post">
    <input type="text" name="login" placeholder="Email или телефон" required><br>
    <input type="password" name="password" placeholder="Пароль" required><br>
    <input type="hidden" name="yandex_captcha_response" value="example"><br>
    <button type="submit">Войти</button>
</form>
<p>Нет аккаунта? <a href="register.php">Регистрация</a></p>
