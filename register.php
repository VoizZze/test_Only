<?php
include 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $repeat_password = $_POST['repeat_password'];


    if ($password !== $repeat_password) {
        $errors[] = "Пароли не совпадают!";
    }


    $stmt = mysqli_prepare($connection, "SELECT * FROM test_Only WHERE email=? OR phone=?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $phone);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($res) > 0) {
        $errors[] = "Пользователь с таким телефоном или почтой уже существует!";
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($connection, "INSERT INTO test_Only (name, phone, email, password) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $password_hash);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: login.php");
            exit;
        } else {
            $errors[] = "Ошибка при регистрации!";
        }
    }
}
?>

<h2>Регистрация</h2>
<?php if($errors) { foreach($errors as $err) echo "<p style='color:red;'>$err</p>"; } ?>
<form method="post">
    <input type="text" name="name" placeholder="Имя" required><br>
    <input type="text" name="phone" placeholder="Телефон" required><br>
    <input type="email" name="email" placeholder="Почта" required><br>
    <input type="password" name="password" placeholder="Пароль" required><br>
    <input type="password" name="repeat_password" placeholder="Повтор пароля" required><br>
    <button type="submit">Зарегистрироваться</button>
</form>
<p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
