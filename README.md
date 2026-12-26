# Invoker Speed — сайт-тренировка комбо Invoker

Мини-игра в стиле Dota 2 Invoker: за 1 минуту нужно как можно быстрее вводить правильные комбинации орбов (Q / W / E).

## Что есть

- Регистрация и вход (PHP + MySQL)
- Игра на 60 секунд
- Рейтинг лучших результатов
- Тёмная тема с «орбами» Quas / Wex / Exort

## Как запустить в XAMPP

1. **Скопируй папку** `invoker-game` в `C:\xampp\htdocs\` (Windows) или `/opt/lampp/htdocs/` (Linux).

2. **Запусти XAMPP**: Apache + MySQL.

3. **Создай базу данных**:
   - Открой http://localhost/phpmyadmin
   - Вкладка «Импорт» → выбери файл `sql/database.sql` → «Вперёд»
   - Или выполни SQL вручную из этого файла.

4. **Открой сайт**:
   - http://localhost/invoker-game/

5. **VS Code**:
   - Открой папку `invoker-game` в VS Code
   - Можно править PHP, CSS, JS прямо там
   - Для удобства поставь расширения: PHP Intelephense, Live Server (не обязателен — сайт работает через Apache)

## Структура файлов

```
invoker-game/
├── index.php          — главная
├── register.php       — регистрация
├── login.php          — вход
├── logout.php         — выход
├── game.php           — игра (нужна авторизация)
├── leaderboard.php    — рейтинг
├── save_score.php     — сохранение очков (AJAX)
├── config.php         — подключение к БД и сессии
├── css/style.css
├── js/game.js
└── sql/database.sql
```

## Настройки БД

В `config.php` по умолчанию:

- Хост: `localhost`
- База: `invoker_game`
- Пользователь: `root`
- Пароль: пустой (стандарт XAMPP)

Если у тебя другой пароль MySQL — поменяй `DB_PASS`.

## Правила игры

| Действие              | Очки   |
|-----------------------|--------|
| Правильное комбо      | +10    |
| Неправильное комбо    | −2     |
| Время                 | 60 сек |

Все 10 скиллов Invoker доступны случайным образом.

## Комбо

| Комбо | Скилл            |
|-------|------------------|
| QQQ   | Cold Snap        |
| QQW   | Ghost Walk       |
| QQE   | Ice Wall         |
| WWW   | EMP              |
| WWQ   | Tornado          |
| WWE   | Alacrity         |
| EEE   | Sun Strike       |
| EEW   | Forge Spirit     |
| EEQ   | Chaos Meteor     |
| QWE   | Deafening Blast  |

Удачи, Invoker.