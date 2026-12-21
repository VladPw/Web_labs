<?php

include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Садовий центр - Головна</title>
    <link type="text/css" href="style.css" rel="stylesheet">
</head>
<body>
    <div class="main">
        <?php

        include "header.php";
        // Визначення посилання на категорію техніки залежно від авторизації
        $techPage = "auth.php";
        if ($isLogged) {
            $techPage = "catalog.php?cat=4";
        }
        ?>
        <div class="content">
            <!-- Рекламний слайдер -->
            <div class="slider">
                <div class="item">
                    <img src="image/slide1.jpg" alt="Садовий інвентар">
                    <div class="slide-overlay"></div>
                    <div class="slideText">
                        <h1>Садовий інвентар для дому та дачі</h1>
                        <p>Ручний інструмент, системи поливу та садова техніка в одному каталозі</p>
                        <a href="<?php echo $catPage; ?>" class="slide-link">Перейти до каталогу</a>
                    </div>
                </div>
                <div class="item">
                    <img src="image/slide2.jpg" alt="Акції та знижки">
                    <div class="slide-overlay"></div>
                    <div class="slideText">
                        <h1>Сезонні знижки на товари</h1>
                        <p>Акційні ціни на окремі моделі інструментів для обробки ґрунту та обрізки</p>
                        <a href="<?php echo $salePage; ?>" class="slide-link">Переглянути акції</a>
                    </div>
                </div>
                <div class="item">
                    <img src="image/slide3.jpg" alt="Новинки каталогу">
                    <div class="slide-overlay"></div>
                    <div class="slideText">
                        <h1>Нові надходження каталогу</h1>
                        <p>Оновлені моделі секаторів, лопат, шлангів та засобів догляду за ділянкою</p>
                        <a href="<?php echo $newPage; ?>" class="slide-link">Дивитись новинки</a>
                    </div>
                </div>
                <div class="item">
                    <img src="image/slide4.jpg" alt="Доставка по Україні">
                    <div class="slide-overlay"></div>
                    <div class="slideText">
                        <h1>Доставка по всій Україні</h1>
                        <p>Відправка Новою Поштою, Укрпоштою, кур'єром по м. Суми або самовивіз</p>
                        <a href="about.php#delivery" class="slide-link">Умови доставки</a>
                    </div>
                </div>
                <a class="prev" onclick="minusSlide()">&#10094;</a>
                <a class="next" onclick="plusSlide()">&#10095;</a>
                <div class="slider-dots">
                    <span class="slider-dots_item" onclick="currentSlide(1)"></span>
                    <span class="slider-dots_item" onclick="currentSlide(2)"></span>
                    <span class="slider-dots_item" onclick="currentSlide(3)"></span>
                    <span class="slider-dots_item" onclick="currentSlide(4)"></span>
                </div>
            </div>
            <!-- Блок переваг магазину -->
            <div class="advantages">
                <div class="plus-box">
                    <img src="image/icon1.png" alt="Доставка по Україні">
                    <h4>Доставка по Україні</h4>
                    <p>Відправка поштою або самовивіз із пункту видачі в Сумах</p>
                </div>
                <div class="plus-box">
                    <img src="image/icon2.png" alt="Перевірені матеріали">
                    <h4>Якісні матеріали</h4>
                    <p>Інструменти зі сталі та міцного пластику з гарантією</p>
                </div>
                <div class="plus-box">
                    <img src="image/icon3.png" alt="Відомі виробники">
                    <h4>Відомі виробники</h4>
                    <p>Товари брендів Fiskars, Gardena, Gruntek, Stihl та інших</p>
                </div>
                <div class="plus-box">
                    <img src="image/icon4.png" alt="Шість категорій">
                    <h4>Шість категорій</h4>
                    <p>Інвентар для ґрунту, обрізки, поливу, прибирання та техніка</p>
                </div>
            </div>
            <!-- Огляд асортименту магазину -->
            <div class="assortment">
                <h2>Асортимент магазину</h2>
                <div class="promo">
                    <div class="promo-text">
                        <h3>Ручний інвентар та полив</h3>
                        <p>У каталозі представлені лопати, граблі, сапки, секатори, гілкорізи, садові пили та комплектуючі для поливу. Це базовий набір інструментів для весняної підготовки ґрунту, обрізки дерев і догляду за грядками.</p>
                        <a href="<?php echo $catPage; ?>" class="promo-link">Обрати інвентар &rarr;</a>
                    </div>
                    <img src="image/promo1.jpg" class="promo-img" alt="Ручний садовий інвентар">
                </div>
                <div class="promo">
                    <img src="image/promo2.jpg" class="promo-img" alt="Садова техніка">
                    <div class="promo-text">
                        <h3>Садова техніка</h3>
                        <p>Електричні та бензинові газонокосарки, тримери й культиватори для роботи на великих ділянках. У кожній картці товару вказано виробника, актуальну ціну, опис та наявність на складі.</p>
                        <a href="<?php echo $techPage; ?>" class="promo-link">Дивитись техніку &rarr;</a>
                    </div>
                </div>
                <div class="promo">
                    <div class="promo-text">
                        <h3>Догляд за рослинами та прибирання</h3>
                        <p>Обприскувачі, ручні сівалки, садові тачки, робочі рукавиці та інвентар для прибирання території. Усі товари згруповані за категоріями для зручного пошуку та замовлення через кошик.</p>
                        <a href="<?php echo $catPage; ?>" class="promo-link">Перейти до каталогу &rarr;</a>
                    </div>
                    <img src="image/promo3.jfif" class="promo-img" alt="Догляд за садом та прибирання">
                </div>
            </div>
            <!-- Блок переходу до авторизації або каталогу -->
            <div class="info-block">
                <h3>Доступ до каталогу товарів</h3>
                <p>Для перегляду повного списку товарів, цін, фільтрів та оформлення замовлення через кошик необхідно увійти в обліковий запис або зареєструватися на сайті.</p>
                <div class="info-btns">
                    <?php if ($isLogged) { ?>
                        <a href="catalog.php" class="btn-white">Перейти до каталогу</a>
                    <?php } else { ?>
                        <a href="auth.php" class="btn-white">Увійти / Зареєструватися</a>
                    <?php } ?>
                    <a href="about.php" class="btn-green">Детальніше про нас</a>
                </div>
            </div>
        </div>
        <!-- Нижня частина сторінки -->
        <div class="footer">
            <div class="foot-box">
                <div class="foot-l">Садовий центр</div>
                <div class="foot-c">Виконав студент групи ІТ-41/1 Зякун Владислав Олександрович</div>
                <div class="foot-r">+38 (050) 123-45-67</div>
            </div>
        </div>
    </div>
    <script>
        // Сценарій перемикання слайдів
        var slideIndex = 1;
        showSlides(slideIndex);
        function plusSlide() {
            showSlides(slideIndex += 1);
        }
        function minusSlide() {
            showSlides(slideIndex -= 1);
        }
        function currentSlide(n) {
            showSlides(slideIndex = n);
        }
        function showSlides(n) {
            let i;
            let slides = document.getElementsByClassName("item");
            let dots = document.getElementsByClassName("slider-dots_item");
            if (n > slides.length) {
                slideIndex = 1;
            }
            if (n < 1) {
                slideIndex = slides.length;
            }
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            for (i = 0; i < dots.length; i++) {
                dots[i].className = dots[i].className.replace(" active", "");
            }
            slides[slideIndex - 1].style.display = "block";
            dots[slideIndex - 1].className += " active";
        }
    </script>
</body>
</html>
<?php

// Закриття з'єднання з базою даних
mysqli_close($db);
?>