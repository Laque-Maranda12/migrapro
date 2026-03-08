  <footer class="footer">
    <div class="container">
      <div class="footer__top">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
          <?php if (has_custom_logo()): $logo_id = get_theme_mod('custom_logo'); $logo_url = wp_get_attachment_image_url($logo_id, 'full'); ?>
            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>" class="logo__img logo__img--sm">
          <?php else: ?>
            <img src="<?php echo get_template_directory_uri(); ?>/img/logo.png" alt="МИГРАПРО" class="logo__img logo__img--sm">
          <?php endif; ?>
        </a>
      </div>

      <div class="footer__navrow">
        <a href="#">Услуги иностранным гражданам</a>
        <a href="#">Отмена депортации</a>
        <a href="#">Полезные статьи</a>
        <a href="#">Вопросы и ответы</a>
        <a href="#">Карта сайта</a>
        <a href="#">Контакты</a>
      </div>

      <hr class="footer__hr">

      <div class="footer__cols">
        <div class="footer__col">
          <a href="#">Получить РВП РФ</a>
          <a href="#">Получить квоту на РВП</a>
          <a href="#">Получить РВП по браку</a>
          <a href="#">Получить РВП по образованию</a>
        </div>
        <div class="footer__col">
          <a href="#">Получить ВНЖ РФ</a>
          <a href="#">Получить ВНЖ по браку</a>
          <a href="#">Получить ВНЖ по ребенку</a>
          <a href="#">Получить ВНЖ по родителям</a>
        </div>
        <div class="footer__col">
          <a href="#">Гражданство РФ</a>
          <a href="#">Гражданство РФ в общем порядке</a>
          <a href="#">Гражданство РФ в упрощенном порядке</a>
          <a href="#">Гражданство РФ по родителям</a>
          <a href="#">Гражданство РФ по детям</a>
          <a href="#">Гражданство РФ по браку</a>
        </div>
        <div class="footer__col">
          <a href="#">Оформление рабочей визы</a>
          <a href="#">Разрешение на привлечение и использование иностранных работников</a>
          <a href="#">Оформление приглашения для иностранцев</a>
          <a href="#">Разрешение на работу для студентов</a>
        </div>
      </div>

      <hr class="footer__hr">

      <div class="footer__bottom">
        <div class="footer__info">
          <p><?php echo nl2br(esc_html(mp_get('migrapro_address', 'Московская Область, Одинцовский р-н, п. Новоивановское, ул. Калинина 8'))); ?></p>
          <p>Ежедневно с 09:00 до 18:00</p>
          <?php $phone2 = mp_get('migrapro_phone2', '+7 (495) 127-23-87'); ?>
          <p class="footer__phone-num"><?php echo esc_html($phone2); ?></p>
          <div class="footer__info-socials">
            <a href="<?php echo esc_url(mp_get('migrapro_wa_link', '#')); ?>" aria-label="WhatsApp">
              <svg viewBox="0 0 32 32" width="28" height="28"><circle cx="16" cy="16" r="16" fill="#25D366"/><path d="M22.8 9.1A9.4 9.4 0 0016 6.5a9.5 9.5 0 00-8.2 14.2L6.5 25.5l4.9-1.3A9.5 9.5 0 0016 26a9.5 9.5 0 009.5-9.5c0-2.5-1-4.9-2.7-6.7z" fill="#fff"/></svg>
            </a>
            <a href="<?php echo esc_url(mp_get('migrapro_tg_link', '#')); ?>" aria-label="Telegram">
              <svg viewBox="0 0 32 32" width="28" height="28"><circle cx="16" cy="16" r="16" fill="#2AABEE"/><path d="M23.3 9.2l-2.8 13.1c-.2.9-.8 1.1-1.5.7l-4.3-3.2-2.1 2c-.2.2-.4.4-.9.4l.3-4.4 8-7.2c.3-.3-.1-.5-.5-.2l-9.9 6.2-4.3-1.3c-.9-.3-.9-.9.2-1.3l16.6-6.4c.8-.3 1.4.2 1.2 1.4z" fill="#fff"/></svg>
            </a>
          </div>
        </div>
        <div class="footer__social-block">
          <p>Мы в соц.сетях:</p>
          <div class="footer__social-icons">
            <a href="#" class="footer__si" aria-label="VK"><svg width="20" height="20" viewBox="0 0 20 20"><rect width="20" height="20" rx="4" fill="#4C75A3"/><text x="10" y="14" text-anchor="middle" fill="#fff" font-size="9" font-weight="700">VK</text></svg></a>
            <a href="#" class="footer__si" aria-label="Дзен"><svg width="20" height="20" viewBox="0 0 20 20"><rect width="20" height="20" rx="4" fill="#000"/><text x="10" y="14" text-anchor="middle" fill="#fff" font-size="9" font-weight="700">Dz</text></svg></a>
            <a href="#" class="footer__si" aria-label="YouTube"><svg width="20" height="20" viewBox="0 0 20 20"><rect width="20" height="20" rx="4" fill="#FF0000"/><text x="10" y="14" text-anchor="middle" fill="#fff" font-size="8" font-weight="700">▶</text></svg></a>
            <a href="#" class="footer__si" aria-label="OK"><svg width="20" height="20" viewBox="0 0 20 20"><rect width="20" height="20" rx="4" fill="#EE8208"/><text x="10" y="14" text-anchor="middle" fill="#fff" font-size="9" font-weight="700">OK</text></svg></a>
            <a href="#" class="footer__si" aria-label="VC"><svg width="20" height="20" viewBox="0 0 20 20"><rect width="20" height="20" rx="4" fill="#2787F5"/><text x="10" y="14" text-anchor="middle" fill="#fff" font-size="9" font-weight="700">vc</text></svg></a>
          </div>
        </div>
        <div class="footer__cta-block">
          <a href="#" class="btn btn--red">Помощь специалиста</a>
          <div class="footer__gov-links">
            <a href="#">🏛 Правительство МО</a>
            <a href="#">🏛 Госуслуги МО</a>
            <a href="#">🏛 Портал Госуслуг</a>
          </div>
        </div>
      </div>

      <div class="footer__legal"><p>ООО "Трудовой консультант" ИНН 7726801001</p></div>
      <div class="footer__credits"><a href="#">Сео продвижение сайтов и контекстной маркетинг. Заказать рекламу в интернете. Разработка создание сайтов.</a></div>
    </div>
  </footer>

  <?php wp_footer(); ?>
</body>
</html>
