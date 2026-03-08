<?php
/**
 * Template Part: Service Cards Block
 * Редактируется через Customizer → 📋 Карточки услуг
 */
$cards = [
    [
        'title' => mp_get('migrapro_card_1_title', 'Организациям'),
        'text'  => mp_get('migrapro_card_1_text', 'Полный спектр правовой поддержки для компаний, нанимающих иностранных специалистов в России, включая оформление виз для высококвалифицированных специалистов (ВКС) и сотрудников по квоте и без'),
    ],
    [
        'title' => mp_get('migrapro_card_2_title', 'Иностранным гражданам'),
        'text'  => mp_get('migrapro_card_2_text', 'Консультация и помощь иностранным гражданам в процессе получения РВП (разрешения на временное проживание), ВНЖ (вид на жительство) и приобретения Российского гражданства'),
    ],
];
?>
<section class="cards">
  <div class="container">
    <div class="cards__grid">
      <?php foreach ($cards as $card): ?>
      <div class="card">
        <h3 class="card__title"><?php echo esc_html($card['title']); ?></h3>
        <p class="card__text"><?php echo esc_html($card['text']); ?></p>
        <a href="#" class="btn btn--blue btn--full">Узнать подробнее</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
