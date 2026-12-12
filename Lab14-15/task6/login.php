<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Садовий центр - Авторизація</title>
    <link type="text/css" href="style.css" rel="stylesheet" />
</head>
<body>
    <div class="main">
        <div class="header">
            <img src="image/0.jpg" class="header-bg" alt="Садовий центр" />
            <div class="header-overlay"></div>
            <div class="header-logo">
                <a href="index.html" class="logo">Садовий центр</a>
                <a href="auth.html" class="account-log">Увійти / Реєстрація</a>
            </div>
        </div>
        <div class="menu">
            <ul id="nav">
                <li>
                    <a href="auth.html">Каталог товарів ▾</a>
                    <ul>
                        <li><a href="auth.html">Обробка ґрунту</a></li>
                        <li><a href="auth.html">Обрізка саду</a></li>
                        <li><a href="auth.html">Системи поливу</a></li>
                        <li><a href="auth.html">Садова техніка</a></li>
                        <li><a href="auth.html">Догляд і захист</a></li>
                        <li><a href="auth.html">Тачки та прибирання</a></li>
                    </ul>
                </li>
                <li><a href="auth.html">Новинки</a></li>
                <li><a href="auth.html">Акції</a></li>
                <li><a href="about.html#delivery">Доставка і оплата</a></li>
                <li><a href="about.html">Про нас</a></li>
            </ul>
        </div>
        <div class="content">
            <div class="login-box">
                <div class="form-block">
                    <h3>Авторизація успішна!</h3>
                    <p class="form-text">Ви увійшли в особистий кабінет "Садового центру"</p>
                    <?php

                    $email = "не визначено";
                    $pass = "не визначено";
                    if (isset($_POST["email"]) && $_POST["email"] != "") {
                        $email = $_POST["email"];
                    }
                    if (isset($_POST["pass"]) && $_POST["pass"] != "") {
                        $pass = $_POST["pass"];
                    }
                    $role = "Клієнт";
                    if ($email == "admin@mail.ua" && $pass == "admin123") {
                        $role = "Адміністратор";
                    }
                    $user = array(
                        "Електронна пошта" => $email,
                        "Пароль" => $pass,
                        "Роль" => $role
                    );
                    echo "<table class='about-table'>";
                    foreach ($user as $key => $val) {
                        echo "<tr><th>$key</th><td>$val</td></tr>";
                    }
                    echo "</table>";
                    echo "<p style='margin-bottom: 6px; font-size: 14px;'><b>Дані у масиві PHP:</b></p>";
                    echo "<pre style='background-color: #eff2eb; padding: 10px; margin-bottom: 18px; font-size: 13px; overflow-x: auto;'>";
                    var_dump($user);
                    echo "</pre>";
                    ?>
                    <div style="text-align: center;">
                        <?php

                        if ($role == "Адміністратор") {
                            echo "<a href='admin.html' class='slide-link' style='margin-right: 10px;'>Панель адміна</a>";
                        } else {
                            echo "<a href='catalog.html' class='slide-link' style='margin-right: 10px;'>До каталогу</a>";
                        }
                        ?>
                        <a href="auth.html" class="promo-link">Назад</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <div class="foot-box">
                <div class="foot-l">Садовий центр</div>
                <div class="foot-c">Виконав студент групи ІТ-41/1 Зякун Владислав Олександрович</div>
                <div class="foot-r">+38 (050) 123-45-67</div>
            </div>
        </div>
    </div>
</body>
</html>