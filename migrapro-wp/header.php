<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

  <!-- TOPBAR -->
  <header class="topbar">
    <div class="container topbar__inner">
      <?php if (has_custom_logo()): ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
          <?php
          $logo_id = get_theme_mod('custom_logo');
          $logo_url = wp_get_attachment_image_url($logo_id, 'full');
          ?>
          <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>" class="logo__img">
        </a>
      <?php else: ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
          <img src="<?php echo get_template_directory_uri(); ?>/img/logo.png" alt="МИГРАПРО" class="logo__img">
        </a>
      <?php endif; ?>

      <div class="topbar__rating">
        <span class="topbar__stars">★★★★★</span>
        <span class="topbar__rating-text">Наш рейтинг<br>на основе Яндекс</span>
      </div>

      <div class="topbar__socials">
        <a href="<?php echo esc_url(mp_get('migrapro_wa_link', '#')); ?>" class="topbar__social" aria-label="WhatsApp">
          <svg viewBox="0 0 32 32" width="32" height="32"><circle cx="16" cy="16" r="16" fill="#25D366"/><path d="M22.8 9.1A9.4 9.4 0 0016 6.5a9.5 9.5 0 00-8.2 14.2L6.5 25.5l4.9-1.3A9.5 9.5 0 0016 26a9.5 9.5 0 009.5-9.5c0-2.5-1-4.9-2.7-6.7zM16 23.7a7.9 7.9 0 01-4-1.1l-.3-.2-3 .8.8-2.9-.2-.3A7.9 7.9 0 018.1 16 7.9 7.9 0 0116 8.1a7.9 7.9 0 015.6 2.3A7.9 7.9 0 0123.9 16a7.9 7.9 0 01-7.9 7.7zm4.3-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1-.2.2-.6.8-.8 1-.1.2-.3.2-.5.1-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.4.1-.5l.4-.4.2-.4c.1-.2 0-.3 0-.4-.1-.1-.5-1.3-.7-1.8-.2-.5-.4-.4-.5-.4h-.5c-.1 0-.4.1-.6.3-.2.2-.8.8-.8 2s.8 2.3.9 2.5c.1.1 1.7 2.5 4 3.5.6.2 1 .4 1.4.5.6.2 1.1.1 1.5.1.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1-.1-.1-.3-.2-.5-.3z" fill="#fff"/></svg>
        </a>
        <a href="<?php echo esc_url(mp_get('migrapro_tg_link', '#')); ?>" class="topbar__social" aria-label="Telegram">
          <svg viewBox="0 0 32 32" width="32" height="32"><circle cx="16" cy="16" r="16" fill="#2AABEE"/><path d="M23.3 9.2l-2.8 13.1c-.2.9-.8 1.1-1.5.7l-4.3-3.2-2.1 2c-.2.2-.4.4-.9.4l.3-4.4 8-7.2c.3-.3-.1-.5-.5-.2l-9.9 6.2-4.3-1.3c-.9-.3-.9-.9.2-1.3l16.6-6.4c.8-.3 1.4.2 1.2 1.4z" fill="#fff"/></svg>
        </a>
      </div>

      <div class="topbar__contacts">
        <?php $phone = mp_get('migrapro_phone', '+7 (495) 154-33-85'); ?>
        <a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $phone)); ?>" class="topbar__phone">
          <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M12.9 9.9l-2.7-1.2a.7.7 0 00-.8.2L8.1 10.4a10.8 10.8 0 01-4.5-4.5L5.1 4.6a.7.7 0 00.2-.8L4.1 1.1A.7.7 0 003.4.7L1 1.1a.7.7 0 00-.6.8A12.3 12.3 0 0012.1 13.6a.7.7 0 00.8-.6l.4-2.4a.7.7 0 00-.4-.7z" fill="#1A3C8F"/></svg>
          <?php echo esc_html($phone); ?>
        </a>
        <span class="topbar__hours"><?php echo esc_html(mp_get('migrapro_hours', 'пн-пт: 09:00-18:00')); ?></span>
      </div>

      <a href="#" class="btn btn--red topbar__cta">Бесплатная консультация</a>

      <a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $phone)); ?>" class="topbar__mobile-phone" aria-label="Позвонить">
        <svg width="18" height="18" viewBox="0 0 14 14" fill="none"><path d="M12.9 9.9l-2.7-1.2a.7.7 0 00-.8.2L8.1 10.4a10.8 10.8 0 01-4.5-4.5L5.1 4.6a.7.7 0 00.2-.8L4.1 1.1A.7.7 0 003.4.7L1 1.1a.7.7 0 00-.6.8A12.3 12.3 0 0012.1 13.6a.7.7 0 00.8-.6l.4-2.4a.7.7 0 00-.4-.7z" fill="#fff"/></svg>
      </a>
      <button class="burger" id="burger" aria-label="Открыть меню" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <!-- NAVIGATION -->
  <nav class="nav" id="nav">
    <div class="nav__mobile-header">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
        <?php if (has_custom_logo()): ?>
          <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>" class="logo__img">
        <?php else: ?>
          <img src="<?php echo get_template_directory_uri(); ?>/img/logo.png" alt="МИГРАПРО" class="logo__img">
        <?php endif; ?>
      </a>
      <a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $phone)); ?>" class="topbar__mobile-phone topbar__mobile-phone--nav" aria-label="Позвонить">
        <svg width="18" height="18" viewBox="0 0 14 14" fill="none"><path d="M12.9 9.9l-2.7-1.2a.7.7 0 00-.8.2L8.1 10.4a10.8 10.8 0 01-4.5-4.5L5.1 4.6a.7.7 0 00.2-.8L4.1 1.1A.7.7 0 003.4.7L1 1.1a.7.7 0 00-.6.8A12.3 12.3 0 0012.1 13.6a.7.7 0 00.8-.6l.4-2.4a.7.7 0 00-.4-.7z" fill="#fff"/></svg>
      </a>
      <button class="nav__close" id="navClose" aria-label="Закрыть меню">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M15 5L5 15M5 5l10 10" stroke="#1a1a1a" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
    </div>

    <div class="nav__mobile-cta">
      <a href="#" class="btn btn--blue btn--full">Бесплатная консультация</a>
    </div>

    <?php
    $nav_items = [
      'Услуги'    => ['Услуги для иностранных граждан', 'Услуги для организаций'],
      'РВП'       => ['Отказ в выдаче рвп', 'Уведомление по РВП для иностранных граждан', 'Что будет: если не подтверждать РВП', 'Проверка готовности РВП', 'Квота на РВП', 'РВП по браку'],
      'ВНЖ'       => ['Получить ВНЖ РФ', 'Получить ВНЖ по браку', 'Получить ВНЖ по ребенку', 'Получить ВНЖ по родителям'],
      'Гражданство' => ['Гражданство РФ', 'Гражданство РФ в общем порядке', 'Гражданство РФ в упрощенном порядке', 'Гражданство РФ по родителям', 'Гражданство РФ по детям', 'Гражданство РФ по браку'],
      'Разрешение на работу/виза в рф' => ['Оформление рабочей визы', 'Разрешение на привлечение и использование иностранных работников', 'Оформление приглашения для иностранцев', 'Разрешение на работу для студентов'],
      'Отмена депортации' => ['Отмена депортации'],
      'Информация' => ['Полезные статьи', 'Вопросы и ответы'],
    ];
    ?>
    <div class="nav__list">
      <?php foreach ($nav_items as $label => $children): ?>
      <div class="nav__item" data-dropdown>
        <button class="nav__link" aria-expanded="false"><?php echo esc_html($label); ?> <svg class="nav__chevron" width="10" height="6" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg></button>
        <div class="nav__dropdown">
          <?php foreach ($children as $child): ?>
            <a href="#"><?php echo esc_html($child); ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="nav__footer">
      <div class="nav__footer-socials">
        <a href="<?php echo esc_url(mp_get('migrapro_wa_link', '#')); ?>" aria-label="WhatsApp">
          <svg viewBox="0 0 32 32" width="36" height="36"><circle cx="16" cy="16" r="16" fill="#25D366"/><path d="M22.8 9.1A9.4 9.4 0 0016 6.5a9.5 9.5 0 00-8.2 14.2L6.5 25.5l4.9-1.3A9.5 9.5 0 0016 26a9.5 9.5 0 009.5-9.5c0-2.5-1-4.9-2.7-6.7z" fill="#fff"/></svg>
        </a>
        <a href="<?php echo esc_url(mp_get('migrapro_tg_link', '#')); ?>" aria-label="Telegram">
          <svg viewBox="0 0 32 32" width="36" height="36"><circle cx="16" cy="16" r="16" fill="#2AABEE"/><path d="M23.3 9.2l-2.8 13.1c-.2.9-.8 1.1-1.5.7l-4.3-3.2-2.1 2c-.2.2-.4.4-.9.4l.3-4.4 8-7.2c.3-.3-.1-.5-.5-.2l-9.9 6.2-4.3-1.3c-.9-.3-.9-.9.2-1.3l16.6-6.4c.8-.3 1.4.2 1.2 1.4z" fill="#fff"/></svg>
        </a>
      </div>
      <div class="nav__footer-info">
        <p class="nav__footer-hours"><?php echo esc_html(mp_get('migrapro_hours', 'пн-пт: 09:00-18:00')); ?></p>
        <p class="nav__footer-phone">📞 +7 (999) 888-99-88</p>
        <p class="nav__footer-address"><?php echo esc_html(mp_get('migrapro_address', 'Московская Область, Одинцовский р-н, п. Новоивановское, ул. Калинина 8')); ?></p>
      </div>
    </div>
  </nav>
  <div class="overlay" id="overlay"></div>
