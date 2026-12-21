<?php

// Підключення до бази даних
include "db.php";
// Отримання та перевірка даних із форми реєстрації
if (isset($_POST["email"])) {
    $name = "";
    $email = "";
    $phone = "";
    $pass = "";
    if (isset($_POST["name"]) && $_POST["name"] != "") {
        $name = $_POST["name"];
    }
    if (isset($_POST["email"]) && $_POST["email"] != "") {
        $email = $_POST["email"];
    }
    if (isset($_POST["phone"]) && $_POST["phone"] != "") {
        $phone = $_POST["phone"];
    }
    if (isset($_POST["pass"]) && $_POST["pass"] != "") {
        $pass = $_POST["pass"];
    }
    if ($name == "" || $email == "" || $phone == "" || $pass == "") {
        $_SESSION["reg_err"] = "Заповніть усі поля форми.";
        mysqli_close($db);
        header("Location: auth.php");
        exit;
    }
    // Перевірка, чи не зареєстрована вже така електронна пошта
    $checkSql = "SELECT userid FROM users WHERE email = ?";
    $checkStmt = mysqli_prepare($db, $checkSql);
    mysqli_stmt_bind_param($checkStmt, "s", $email);
    mysqli_stmt_execute($checkStmt);
    $checkRes = mysqli_stmt_get_result($checkStmt);
    if (mysqli_fetch_assoc($checkRes)) {
        $_SESSION["reg_err"] = "Користувач з такою електронною поштою вже існує!";
        mysqli_close($db);
        header("Location: auth.php");
        exit;
    } else {
        // Хешування пароля та запис нового клієнта до таблиці users
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (fullname, email, phone, password) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $hash);
        $result = mysqli_stmt_execute($stmt);
        // Автоматичний вхід користувача після успішної реєстрації
        if ($result) {
            $_SESSION["userid"] = mysqli_insert_id($db);
            $_SESSION["fullname"] = $name;
            $_SESSION["role"] = "client";
            mysqli_close($db);
            header("Location: catalog.php");
            exit;
        } else {
            $_SESSION["reg_err"] = "Помилка реєстрації користувача.";
            mysqli_close($db);
            header("Location: auth.php");
            exit;
        }
    }
} else {
    mysqli_close($db);
    header("Location: auth.php");
    exit;
}
?>