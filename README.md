# МИГРАПРО — Тестовая верстка

Адаптивная верстка лендинга МИГРАПРО + WordPress-тема с админкой.

## Структура

```
├── migrapro/          — Статичная HTML/CSS/JS верстка
│   ├── index.html
│   ├── css/styles.css
│   ├── js/main.js
│   └── img/
│
├── migrapro-wp/       — WordPress-тема с CMS
│   ├── style.css
│   ├── functions.php
│   ├── header.php
│   ├── footer.php
│   ├── index.php
│   ├── template-parts/
│   │   ├── block-hero.php
│   │   ├── block-features.php
│   │   ├── block-cards.php
│   │   └── block-gov.php
│   ├── js/main.js
│   └── img/
```

## Технические детали

**Стек:** HTML5, CSS3, JavaScript (vanilla), WordPress (тема)

**Адаптивность:** Резиновая верстка с брейкпоинтами 1280px → 1100px → 768px → 420px → 375px

**WordPress-тема — возможности админки:**
- Редактирование всех текстов и изображений через Customizer (Внешний вид → Настроить)
- Изменение порядка блоков (hero, features, cards, gov) через поле в Customizer
- SEO: поле Meta Description в секции "🔍 SEO настройки"
- Редактирование контактов, телефонов, ссылок на соцсети
- Загрузка пользовательского логотипа через стандартный WordPress Custom Logo

**Установка WordPress-темы:**
1. Скопировать папку `migrapro-wp` в `/wp-content/themes/`
2. Активировать тему в Админке → Внешний вид → Темы
3. Перейти в Внешний вид → Настроить для редактирования контента

## Автор

Lazar (Alihan Alkhastov)
