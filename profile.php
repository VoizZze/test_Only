<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = mysqli_prepare($connection, "SELECT * FROM test_Only WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $repeat_password = $_POST['repeat_password'];

    if ($password !== $repeat_password) {
        $errors[] = "Пароли не совпадают!";
    }

    $stmt = mysqli_prepare($connection, "SELECT * FROM users WHERE (email=? OR phone=?) AND id!=?");
    mysqli_stmt_bind_param($stmt, "ssi", $email, $phone, $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($res) > 0) {
        $errors[] = "Такой телефон или почта уже зарегистрированы!";
    }

    if (empty($errors)) {
        $password_hash = $password ? password_hash($password, PASSWORD_DEFAULT) : $user['password'];
        $stmt = mysqli_prepare($connection, "UPDATE users SET name=?, phone=?, email=?, password=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $name, $phone, $email, $password_hash, $_SESSION['user_id']);
        mysqli_stmt_execute($stmt);
        $success = "Данные обновлены!";
        $user = ['name'=>$name,'phone'=>$phone,'email'=>$email,'password'=>$password_hash]; 
    }
}
?>

<h2>Профиль</h2>
<?php 
if ($errors) foreach($errors as $err) echo "<p style='color:red;'>$err</p>";
if ($success) echo "<p style='color:green;'>$success</p>";
?>

<form method="post">
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required><br>
    <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required><br>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br>
    <input type="password" name="password" placeholder="Новый пароль (если хотите изменить)"><br>
    <input type="password" name="repeat_password" placeholder="Повтор нового пароля"><br>
    <button type="submit">Сохранить</button>
</form>
<p><a href="logout.php">Выйти</a></p>
