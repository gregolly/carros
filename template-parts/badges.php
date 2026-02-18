<?php
//Template Part: Badges
?>

<!-- Trust Badges -->
<section class="bg-white py-12 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-center">

            <?php if (have_rows('diferenciais_lista', 'option')): ?>
                <?php while (have_rows('diferenciais_lista', 'option')): the_row();
                    $icone     = get_sub_field('icone', 'option');
                    $titulo    = get_sub_field('titulo', 'option');
                    $descricao = get_sub_field('descricao');
                ?>
                    <div class="p-6">
                        <div class="w-16 h-16 bg-primary rounded-full mx-auto mb-4 flex items-center justify-center text-3xl text-white">
                            <?php echo esc_html($icone); ?>
                        </div>
                        <h3 class="text-lg font-bold text-secondary mb-2">
                            <?php echo esc_html($titulo); ?>
                        </h3>
                        <p class="text-gray-600 text-sm">
                            <?php echo esc_html($descricao); ?>
                        </p>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <p>Adicione diferenciais no painel administrativo.</p>
            <?php endif; ?>

        </div>
    </div>
</section>