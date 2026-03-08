<?php
/**
 * Template Part: Hero Block
 * Редактируется через Customizer → 🏠 Hero — главный экран
 */
$hero_title    = mp_get('migrapro_hero_title', 'Миграционные услуги');
$hero_subtitle = mp_get('migrapro_hero_subtitle', 'в Москве и Московской области');
$hero_image    = mp_get('migrapro_hero_image', get_template_directory_uri() . '/img/hero.png');
$card_title    = mp_get('migrapro_hero_card_title', 'Помогаем <span class="color-red">иностранным гражданам</span> в оформлении квоты на РВП, РВПО, РВП, ВНЖ, гражданства РФ,');
$card_desc     = mp_get('migrapro_hero_card_desc', 'а также <a href="#" class="link--blue">организациям, привлекающим иностранных сотрудников</a> в России при оформлении виз для сотрудников по квоте и без квот');
?>
<section class="hero">
  <div class="container">
    <div class="hero__grid">
      <div class="hero__text">
        <h1 class="hero__title"><span class="color-blue"><?php echo esc_html($hero_title); ?></span><br><?php echo esc_html($hero_subtitle); ?></h1>
      </div>
      <div class="hero__photo">
        <img src="<?php echo esc_url($hero_image); ?>" alt="<?php echo esc_attr($hero_title); ?>" loading="eager">
      </div>
    </div>
    <div class="hero__card">
      <h2 class="hero__card-title"><?php echo wp_kses_post($card_title); ?></h2>
      <p class="hero__card-desc"><?php echo wp_kses_post($card_desc); ?></p>
      <a href="#" class="btn btn--red">Задать вопрос</a>
    </div>
  </div>
</section>
