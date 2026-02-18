<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset=”<?php bloginfo('charset'); ?>”>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">

    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-white'); ?>>
    <?php wp_body_open(); ?>

    <?php
    // Buscando os dados do ACF
    $logo_main    = get_field('logo_texto_principal', 'option');
    $logo_special = get_field('logo_texto_destaque', 'option');
    $tel_display  = get_field('telefone_contato', 'option');
    $tel_link     = get_field('link_telefone', 'option');
    ?>

    <header class="bg-secondary sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="text-white text-2xl font-bold">
                    <a href="<?php echo site_url('/'); ?>" class="hover:text-primary">
                        <?php echo esc_html($logo_main); ?><span class="text-primary"><?php echo esc_html($logo_special); ?></span>
                    </a>
                </div>
                <div class="flex gap-4 items-center">
                    <a href="<?php echo esc_url($tel_link); ?>" class="text-white font-semibold flex items-center gap-2 hover:text-primary transition">
                        📞 <span class="hidden sm:inline"><?php echo esc_html($tel_display); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>