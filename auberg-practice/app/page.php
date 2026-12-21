<?php
$photos = [
    'wash' => ['Кузов и колесо автомобиля покрыты пеной на мойке', 'Мойка автомобиля активной пеной'],
    'polish' => ['Мастер полирует белый капот машинкой', 'Полировка лакокрасочного покрытия'],
    'salon' => ['Задний ряд сидений и дверные панели чёрного кожаного салона', 'Салон автомобиля после чистки'],
    'film' => ['Мастер подгоняет прозрачную плёнку к корпусу бокового зеркала', 'Защита зеркала плёнкой'],
    'ceramic' => ['Отражение световых линий на кузове чёрного Mercedes-Benz', 'Блеск кузова с защитным покрытием'],
];
function arrow(string $direction = ''): string
{
    return '<svg class="arrow ' . $direction . '" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="1.85" aria-hidden="true"><path d="M3 12h17m-7-7 7 7-7 7"/></svg>';
}
function showError(string $key): void
{
    global $errorList;
    if (isset($errorList[$key])) {
        echo '<span class="error" role="alert">' . escape($errorList[$key]) . '</span>';
    }
}
function logo(): void
{ ?>
    <a class="brand" href="#top" aria-label="Auberg, в начало страницы">
        <svg viewBox="0 0 40 22" fill="currentColor" aria-hidden="true"><path d="M0 22 13 0h7L7 22zm11 0L24 0h7L18 22zm12 0 9-15 8 15h-7l-2-4-2 4z"/></svg>AUBERG
    </a>
<?php } ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101112">
    <title>Детейлинг в Тюмени — услуги и цены центра «Ауберг»</title>
    <meta name="description" content="Автомойка от 900 ₽, полировка кузова от 14 000 ₽ и химчистка салона от 15 000 ₽ в Тюмени. Центр «Ауберг», ул. Магистральная, 2в. Выберите услугу и оставьте заявку.">
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="assets/fonts/cyrillic.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="assets/fonts/latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/style.css">
    <script defer src="assets/site.js"></script>
</head>
<body id="top">
<a class="skip" href="#main">К содержанию</a>
<header><div class="wrap bar">
    <?php logo(); ?>
    <nav id="nav" aria-label="Основное меню">
        <a href="#services">Услуги и цены</a>
        <a href="#offers">Акции</a>
        <a href="#contacts">Контакты</a>
    </nav>
    <a class="phone" href="tel:+73452575744">+7 (3452) 57-57-44</a>
    <a class="link-button" href="#booking">Записаться <?= arrow('diagonal') ?></a>
    <button class="menu" type="button" aria-label="Меню" aria-expanded="false" aria-controls="nav"><span></span><span></span></button>
</div></header>
<main id="main">
    <section class="hero" aria-label="Детейлинг-центр">
        <picture>
            <source media="(max-width: 720px)" srcset="assets/img/studio-small.webp">
            <img id="scene" src="assets/img/studio.webp" alt="Чёрный кроссовер под световыми рамками в боксе Auberg" title="Студия Auberg в Тюмени" width="1680" height="1260" fetchpriority="high">
        </picture>
        <div class="wrap hero-in">
            <div class="hero-copy">
                <a class="place" href="#contacts"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.8"/></svg>Тюмень, ул. Магистральная, 2в</a>
                <h1>Детейлинг<br>в Тюмени<span aria-hidden="true">.</span></h1>
                <p>Уход за кузовом и салоном автомобиля.<br>От бережной мойки до защиты плёнкой.</p>
                <a href="#services" class="button">Выбрать услугу <?= arrow('down') ?></a>
            </div>
            <div class="gallery" aria-label="Фотографии центра" hidden>
                <span aria-live="polite"><b id="slide">01</b> / 03</span>
                <button type="button" aria-label="Предыдущее фото" data-step="-1"><?= arrow('left') ?></button>
                <button type="button" aria-label="Следующее фото" data-step="1"><?= arrow() ?></button>
            </div>
        </div>
    </section>
    <section id="services" class="wrap section">
        <div class="section-top">
            <h2>Услуги и цены</h2>
            <div class="filters" role="group" aria-label="Фильтр услуг" hidden>
                <button type="button" data-filter="all" aria-pressed="true">Все услуги</button>
                <button type="button" data-filter="care" aria-pressed="false">Уход</button>
                <button type="button" data-filter="protect" aria-pressed="false">Защита</button>
            </div>
        </div>
        <div class="grid">
        <?php foreach ($services as $item):
            $slug = $item['slug'];
            [$alt,$title] = $photos[$slug] ?? [$item['name'], 'Услуга центра Auberg'];
        ?>
            <article id="<?= escape($slug) ?>" class="card" data-category="<?= escape($item['category']) ?>">
                <img src="assets/img/<?= escape($slug) ?>.webp" width="800" height="533" loading="lazy" decoding="async" alt="<?= escape($alt) ?>" title="<?= escape($title) ?>">
                <div class="card-info">
                    <h3><?= escape($item['name']) ?></h3>
                    <p><?= escape($item['description']) ?></p>
                    <div class="price">
                        <strong>от <?= number_format((int)$item['price_from'], 0, ',', ' ') ?> ₽</strong>
                        <a href="#booking" data-select="<?= (int)$item['id'] ?>" aria-label="Выбрать услугу «<?= escape($item['name']) ?>»"><?= arrow('diagonal') ?></a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
            <aside class="help">
                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M41 23a17 17 0 0 1-17 17c-3 0-5.8-.6-8.3-2L6 41l2.8-10C7.6 28.7 7 26 7 23a17 17 0 1 1 34 0Z"/><path d="M18 18a6 6 0 1 1 9 5c-2 1-3 2-3 5m0 3v3"/></svg>
                <h3>Как узнать<br>точную цену?</h3>
                <p>Стоимость зависит от класса и состояния автомобиля. Укажите модель и задачу в комментарии к заявке.</p>
                <a href="#booking">Оставить заявку <?= arrow('diagonal') ?></a>
            </aside>
        </div>
    </section>
    <section id="offers" class="wrap offers">
        <h2>Акции и бонусы</h2>
        <div class="grid">
        <?php foreach ($promotions as $i => $offer): ?>
            <div><span class="index" aria-hidden="true"><?= sprintf('%02d', $i+1) ?></span>
                <h3><?= escape($offer['title']) ?></h3>
                <p><?= escape($offer['description']) ?></p>
            </div>
        <?php endforeach; ?>
        </div>
    </section>
    <section class="contact">
        <div class="wrap split">
            <div id="contacts">
                <h2>Контакты</h2>
                <a class="big-phone" href="tel:+73452575744">+7 (3452) 57-57-44</a>
                <a class="mail" href="mailto:info@auberg.pro">info@auberg.pro</a>
                <address>Тюмень, ул. Магистральная, 2в</address>
                <p>Пн–Сб с 09:00 до 19:00</p>
                <a class="map" href="https://yandex.ru/maps/?rtext=~57.193923%2C65.549366&amp;rtt=auto" target="_blank" rel="noopener noreferrer">Построить маршрут <?= arrow('diagonal') ?></a>
            </div>
            <div id="booking">
                <h2>Заявка на запись</h2>
                <?php if ($success): ?>
                    <p class="success" role="status">Заявка сохранена в учебной базе. В центр она не отправлена.</p>
                <?php endif; ?>
                <?php showError('form'); ?>
                <form action="./#booking" method="post">
                    <input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>">
                    <label>Имя
                        <input required name="name" autocomplete="given-name" placeholder="Ваше имя" minlength="2" maxlength="80" value="<?= escape($data['name']) ?>">
                        <?php showError('name'); ?>
                    </label>
                    <label>Телефон
                        <input type="tel" required name="phone" autocomplete="tel" placeholder="+7 (___) ___-__-__" maxlength="24" value="<?= escape($data['phone']) ?>">
                        <?php showError('phone'); ?>
                    </label>
                    <label class="wide">Услуга
                        <select name="service" required>
                            <option value="">Выберите услугу</option>
                            <?php foreach ($services as $opt): ?>
                            <option value="<?= (int)$opt['id'] ?>" <?= (string)$opt['id'] === $data['service'] ? 'selected' : '' ?>><?= escape($opt['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php showError('service'); ?>
                    </label>
                    <label class="wide">Комментарий <span>необязательно</span>
                        <textarea name="comment" rows="3" maxlength="500" placeholder="Марка, модель и пожелания"><?= escape($data['comment']) ?></textarea>
                        <?php showError('comment'); ?>
                    </label>
                    <button class="button wide" type="submit">Отправить заявку <?= arrow('diagonal') ?></button>
                    <small class="wide">Учебная форма. Используйте вымышленные данные. Заявка останется в локальной базе.</small>
                </form>
            </div>
        </div>
    </section>
</main>
<footer><div class="wrap bar"><?php logo(); ?><small>Учебный проект по материалам <a href="https://auberg.pro/">auberg.pro</a></small><a class="up" href="#top">Наверх <?= arrow('up') ?></a></div></footer>
</body></html>
