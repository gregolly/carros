<?php

/**
 * Template Part: Hero
 */
?>
<!-- Hero Section -->
<?php
// Capturando as variáveis do ACF
$h_title_white   = get_field('hero_titulo_branco', 'option');
$h_title_color   = get_field('hero_titulo_destaque', 'option');
$h_description   = get_field('hero_descricao', 'option');

$btn1_text       = get_field('hero_btn_primario_texto', 'option');
$btn1_link       = get_field('hero_btn_primario_link', 'option');

$btn2_text       = get_field('hero_btn_secundario_texto', 'option');
$btn2_link       = get_field('hero_btn_secundario_link', 'option');
?>

<section class="bg-gradient-to-br from-primary to-secondary bg-secondary text-white py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/2 h-full bg-primary opacity-5"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                <?php echo esc_html($h_title_white); ?>
                <span class="text-primary"><?php echo esc_html($h_title_color); ?></span>
            </h1>

            <?php if ($h_description) : ?>
                <p class="text-lg sm:text-xl mb-8 opacity-90">
                    <?php echo nl2br(esc_html($h_description)); ?>
                </p>
            <?php endif; ?>

            <div class="flex flex-col sm:flex-row gap-4">
                <?php if ($btn1_link) : ?>
                    <a href="<?php echo esc_url($btn1_link); ?>" class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-lg font-semibold text-lg flex items-center justify-center gap-2 shadow-xl hover:shadow-2xl hover:-translate-y-1 transition transform">
                        <?php echo esc_html($btn1_text); ?>
                    </a>
                <?php endif; ?>

                <?php if ($btn2_link) : ?>
                    <a href="<?php echo esc_url($btn2_link); ?>" class="bg-white hover:bg-gray-100 text-secondary px-8 py-4 rounded-lg font-semibold text-lg flex items-center justify-center gap-2 shadow-xl hover:shadow-2xl hover:-translate-y-1 transition transform">
                        <?php echo esc_html($btn2_text); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>