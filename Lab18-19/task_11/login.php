<?php

// Підключення до бази даних
include "db.php";
// Отримання та перевірка заповнення полів форми входу
if (isset($_POST["email"])) {
    $email = "";
    $pass = "";
    if (isset($_POST["email"]) && $_POST["email"] != "") {
        $email = $_POST["email"];
    }
    if (isset($_POST["pass"]) && $_POST["pass"] != "") {
        $pass = $_POST["pass"];
    }

    if ($email == "" || $pass == "") {
        $_SESSION["login_err"] = "Заповніть усі поля форми.";
        mysqli_close($db);
        header("Location: auth.php");
        exit;
    }
    // Пошук користувача в базі даних за електронною поштою
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    // Перевірка пароля, збереження даних у сесію та перехід за роллю
    if ($user && password_verify($pass, $user["password"])) {
        $_SESSION["userid"] = $user["userid"];
        $_SESSION["fullname"] = $user["fullname"];
        $_SESSION["role"] = $user["role"];
        mysqli_close($db);
        if ($user["role"] == "admin") {
            header("Location: admin.php");
        } else {
            header("Location: catalog.php");
        }
        exit;
    } else {
        // Повідомлення про помилку при невірних даних входу
        $_SESSION["login_err"] = "Неправильний Email або пароль.";
        mysqli_close($db);
        header("Location: auth.php");
        exit;
    }
} else {
    mysqli_close($db);
    header("Location: auth.php");
    exit;
}
?>
