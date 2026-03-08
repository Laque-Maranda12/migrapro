<?php
/**
 * Template Part: Features Block
 * Редактируется через Customizer → ⭐ Преимущества
 */
$features = [
    [
        'text'  => mp_get('migrapro_feature_1', 'Опытные специалисты'),
        'icon'  => '<svg width="44" height="44" viewBox="0 0 44 44" fill="none"><circle cx="22" cy="22" r="22" fill="#E8EDF8"/><circle cx="22" cy="16" r="5" fill="#1A3C8F"/><path d="M12 32c0-5.5 4.5-10 10-10s10 4.5 10 10" stroke="#1A3C8F" stroke-width="2"/></svg>',
    ],
    [
        'text'  => mp_get('migrapro_feature_2', 'Комплексная юридическая поддержка'),
        'icon'  => '<svg width="44" height="44" viewBox="0 0 44 44" fill="none"><circle cx="22" cy="22" r="22" fill="#E8EDF8"/><rect x="12" y="14" width="20" height="16" rx="2" stroke="#1A3C8F" stroke-width="2"/><path d="M17 14v-3a3 3 0 013-3h4a3 3 0 013 3v3" stroke="#1A3C8F" stroke-width="2"/><path d="M12 22h20" stroke="#1A3C8F" stroke-width="2"/></svg>',
    ],
    [
        'text'  => mp_get('migrapro_feature_3', 'Гарантия правильности оформления'),
        'icon'  => '<svg width="44" height="44" viewBox="0 0 44 44" fill="none"><circle cx="22" cy="22" r="22" fill="#E8EDF8"/><rect x="13" y="13" width="18" height="18" rx="3" stroke="#1A3C8F" stroke-width="2"/><path d="M17 22l3 3 7-7" stroke="#1A3C8F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ],
];
?>
<section class="features">
  <div class="container">
    <div class="features__grid">
      <?php foreach ($features as $f): if (!$f['text']) continue; ?>
      <div class="feature">
        <div class="feature__icon"><?php echo $f['icon']; ?></div>
        <span class="feature__label"><?php echo esc_html($f['text']); ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
