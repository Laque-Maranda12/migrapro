<?php get_header(); ?>

<main>
<?php
// Рендерим блоки в порядке, заданном в Customizer
$blocks = mp_get_block_order();
foreach ($blocks as $block) {
    get_template_part('template-parts/block', $block);
}
?>
</main>

<?php get_footer(); ?>
