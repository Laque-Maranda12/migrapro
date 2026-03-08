<?php
/**
 * Template Part: Gov Services Block
 * Редактируется через Customizer → 🏛 Гос. сервисы
 */
$title    = mp_get('migrapro_gov_title', 'ГОСУДАРСТВЕННЫЕ ОНЛАЙН СЕРВИСЫ ДЛЯ ИНОСТРАННЫХ ГРАЖДАН');
$subtitle = mp_get('migrapro_gov_subtitle', 'Здесь вы можете получить необходимую информацию для оформления РВП, ВНЖ и Российского гражданства');

$arrow_svg = '<svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 13L13 1M13 1H3M13 1v10" stroke="#1A3C8F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>
<section class="gov">
  <div class="container">
    <h2 class="gov__title"><?php echo esc_html($title); ?></h2>
    <p class="gov__subtitle"><?php echo esc_html($subtitle); ?></p>

    <div class="gov__grid">
      <?php
      // Сетка 3 колонки: 3 + 2+пустая + 2+пустая + 1
      $positions = [1,2,3, 4,5,'empty', 6,7,'empty', 8];
      foreach ($positions as $pos):
        if ($pos === 'empty'): ?>
          <span class="gov__link gov__link--empty" aria-hidden="true"></span>
        <?php else:
          $text = mp_get("migrapro_gov_link_{$pos}_text", '');
          $url  = mp_get("migrapro_gov_link_{$pos}_url", '#');
          if ($text):
        ?>
          <a href="<?php echo esc_url($url); ?>" class="gov__link" target="_blank" rel="noopener">
            <span><?php echo esc_html($text); ?></span>
            <?php echo $arrow_svg; ?>
          </a>
        <?php
          endif;
        endif;
      endforeach;
      ?>
    </div>
  </div>
</section>
