<?php
/**
 * MigraPro Theme Functions
 * 
 * Регистрация настроек Customizer для редактирования контента,
 * порядка блоков и SEO мета-тегов без кода.
 */

// Подключение стилей и скриптов
function migrapro_enqueue() {
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap', [], null);
    wp_enqueue_style('migrapro-style', get_stylesheet_uri(), ['google-fonts'], '1.0.0');
    wp_enqueue_script('migrapro-main', get_template_directory_uri() . '/js/main.js', [], '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'migrapro_enqueue');

// Поддержка темы
function migrapro_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
}
add_action('after_setup_theme', 'migrapro_setup');

// SEO description в <head>
function migrapro_meta_description() {
    $desc = get_theme_mod('migrapro_seo_description', 'МИГРАПРО — миграционные услуги в Москве и Московской области. Помогаем иностранным гражданам в оформлении квоты на РВП, РВПО, ВНЖ, гражданства РФ.');
    if ($desc) {
        echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    }
}
add_action('wp_head', 'migrapro_meta_description', 1);


// ============================================
// CUSTOMIZER — Все настройки
// ============================================
function migrapro_customizer($wp_customize) {

    // ------------------------------------------
    // СЕКЦИЯ: SEO
    // ------------------------------------------
    $wp_customize->add_section('migrapro_seo', [
        'title'    => '🔍 SEO настройки',
        'priority' => 10,
    ]);

    $wp_customize->add_setting('migrapro_seo_description', [
        'default'           => 'МИГРАПРО — миграционные услуги в Москве и Московской области.',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('migrapro_seo_description', [
        'label'   => 'Meta Description',
        'section' => 'migrapro_seo',
        'type'    => 'textarea',
        'description' => 'Мета-тег description для поисковых систем (рекомендуется 150-160 символов)',
    ]);

    $wp_customize->add_setting('migrapro_seo_title', [
        'default'           => 'МИГРАПРО — Миграционные услуги в Москве и Московской области',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('migrapro_seo_title', [
        'label'   => 'Title страницы',
        'section' => 'migrapro_seo',
        'type'    => 'text',
    ]);

    // ------------------------------------------
    // СЕКЦИЯ: Порядок блоков
    // ------------------------------------------
    $wp_customize->add_section('migrapro_block_order', [
        'title'    => '📦 Порядок блоков',
        'priority' => 15,
    ]);

    $wp_customize->add_setting('migrapro_block_order', [
        'default'           => 'hero,features,cards,gov',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('migrapro_block_order', [
        'label'       => 'Порядок блоков на странице',
        'section'     => 'migrapro_block_order',
        'type'        => 'text',
        'description' => 'Укажите порядок блоков через запятую. Доступные блоки: hero, features, cards, gov. Пример: hero,cards,features,gov',
    ]);

    // ------------------------------------------
    // СЕКЦИЯ: Шапка и контакты
    // ------------------------------------------
    $wp_customize->add_section('migrapro_header', [
        'title'    => '📱 Шапка и контакты',
        'priority' => 20,
    ]);

    $controls = [
        'phone'   => ['Телефон (шапка)', '+7 (495) 154-33-85'],
        'hours'   => ['Часы работы', 'пн-пт: 09:00-18:00'],
        'phone2'  => ['Телефон (футер)', '+7 (495) 127-23-87'],
        'address' => ['Адрес', 'Московская Область, Одинцовский р-н, п. Новоивановское, ул. Калинина 8'],
        'wa_link' => ['Ссылка WhatsApp', '#'],
        'tg_link' => ['Ссылка Telegram', '#'],
    ];
    foreach ($controls as $key => $val) {
        $wp_customize->add_setting("migrapro_{$key}", [
            'default'           => $val[1],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("migrapro_{$key}", [
            'label'   => $val[0],
            'section' => 'migrapro_header',
            'type'    => 'text',
        ]);
    }

    // ------------------------------------------
    // СЕКЦИЯ: Hero блок
    // ------------------------------------------
    $wp_customize->add_section('migrapro_hero', [
        'title'    => '🏠 Hero — главный экран',
        'priority' => 25,
    ]);

    $wp_customize->add_setting('migrapro_hero_title', [
        'default'           => 'Миграционные услуги',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('migrapro_hero_title', [
        'label'   => 'Заголовок (синий)',
        'section' => 'migrapro_hero',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('migrapro_hero_subtitle', [
        'default'           => 'в Москве и Московской области',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('migrapro_hero_subtitle', [
        'label'   => 'Подзаголовок',
        'section' => 'migrapro_hero',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('migrapro_hero_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'migrapro_hero_image', [
        'label'   => 'Фото в Hero',
        'section' => 'migrapro_hero',
    ]));

    $wp_customize->add_setting('migrapro_hero_card_title', [
        'default'           => 'Помогаем <span class="color-red">иностранным гражданам</span> в оформлении квоты на РВП, РВПО, РВП, ВНЖ, гражданства РФ,',
        'sanitize_callback' => 'wp_kses_post',
    ]);
    $wp_customize->add_control('migrapro_hero_card_title', [
        'label'   => 'Текст карточки (HTML разрешен)',
        'section' => 'migrapro_hero',
        'type'    => 'textarea',
    ]);

    $wp_customize->add_setting('migrapro_hero_card_desc', [
        'default'           => 'а также <a href="#" class="link--blue">организациям, привлекающим иностранных сотрудников</a> в России при оформлении виз для сотрудников по квоте и без квот',
        'sanitize_callback' => 'wp_kses_post',
    ]);
    $wp_customize->add_control('migrapro_hero_card_desc', [
        'label'   => 'Описание карточки (HTML разрешен)',
        'section' => 'migrapro_hero',
        'type'    => 'textarea',
    ]);

    // ------------------------------------------
    // СЕКЦИЯ: Преимущества (features)
    // ------------------------------------------
    $wp_customize->add_section('migrapro_features', [
        'title'    => '⭐ Преимущества',
        'priority' => 30,
    ]);

    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("migrapro_feature_{$i}", [
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("migrapro_feature_{$i}", [
            'label'   => "Преимущество {$i} — текст",
            'section' => 'migrapro_features',
            'type'    => 'text',
        ]);
    }

    // ------------------------------------------
    // СЕКЦИЯ: Карточки услуг
    // ------------------------------------------
    $wp_customize->add_section('migrapro_cards', [
        'title'    => '📋 Карточки услуг',
        'priority' => 35,
    ]);

    for ($i = 1; $i <= 2; $i++) {
        $wp_customize->add_setting("migrapro_card_{$i}_title", [
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("migrapro_card_{$i}_title", [
            'label'   => "Карточка {$i} — заголовок",
            'section' => 'migrapro_cards',
            'type'    => 'text',
        ]);

        $wp_customize->add_setting("migrapro_card_{$i}_text", [
            'default'           => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ]);
        $wp_customize->add_control("migrapro_card_{$i}_text", [
            'label'   => "Карточка {$i} — описание",
            'section' => 'migrapro_cards',
            'type'    => 'textarea',
        ]);
    }

    // ------------------------------------------
    // СЕКЦИЯ: Гос. сервисы
    // ------------------------------------------
    $wp_customize->add_section('migrapro_gov', [
        'title'    => '🏛 Гос. сервисы',
        'priority' => 40,
    ]);

    $wp_customize->add_setting('migrapro_gov_title', [
        'default'           => 'ГОСУДАРСТВЕННЫЕ ОНЛАЙН СЕРВИСЫ ДЛЯ ИНОСТРАННЫХ ГРАЖДАН',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('migrapro_gov_title', [
        'label'   => 'Заголовок секции',
        'section' => 'migrapro_gov',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('migrapro_gov_subtitle', [
        'default'           => 'Здесь вы можете получить необходимую информацию для оформления РВП, ВНЖ и Российского гражданства',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('migrapro_gov_subtitle', [
        'label'   => 'Подзаголовок',
        'section' => 'migrapro_gov',
        'type'    => 'textarea',
    ]);

    // Гос. ссылки (8 штук)
    $gov_defaults = [
        'Проверить готовность документов РВП',
        'Проверить готовность документов ВНЖ',
        'Проверка наличия розыскных дел (ФССП)',
        'Проверить действительность разрешения на работу и патента',
        'Узнать идентификационный номер налогоплательщика (ИНН)',
        'Проверить наличие основания для запрета въездав РФ',
        'Запись в миграционный центр Сахарово',
        'Наличие исполнительных производств',
    ];
    for ($i = 1; $i <= 8; $i++) {
        $def = isset($gov_defaults[$i - 1]) ? $gov_defaults[$i - 1] : '';
        $wp_customize->add_setting("migrapro_gov_link_{$i}_text", [
            'default'           => $def,
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("migrapro_gov_link_{$i}_text", [
            'label'   => "Ссылка {$i} — текст",
            'section' => 'migrapro_gov',
            'type'    => 'text',
        ]);
        $wp_customize->add_setting("migrapro_gov_link_{$i}_url", [
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control("migrapro_gov_link_{$i}_url", [
            'label'   => "Ссылка {$i} — URL",
            'section' => 'migrapro_gov',
            'type'    => 'url',
        ]);
    }
}
add_action('customize_register', 'migrapro_customizer');


// ============================================
// Хелпер — получение значения с дефолтом
// ============================================
function mp_get($key, $default = '') {
    return get_theme_mod($key, $default);
}

// ============================================
// Хелпер — получение порядка блоков
// ============================================
function mp_get_block_order() {
    $order = mp_get('migrapro_block_order', 'hero,features,cards,gov');
    $blocks = array_map('trim', explode(',', $order));
    $allowed = ['hero', 'features', 'cards', 'gov'];
    return array_filter($blocks, function($b) use ($allowed) {
        return in_array($b, $allowed);
    });
}
