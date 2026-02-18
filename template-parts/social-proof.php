<?php

/**
 * Template Part: social proof
 */
?>

<!-- Social Proof -->
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-secondary mb-4">O Que Nossos Clientes Dizem</h2>
            <p class="text-lg text-gray-600">Mais de 500 famílias realizaram o sonho do carro próprio</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (have_rows('depoimentos_lista', 'option')): ?>
                <?php while (have_rows('depoimentos_lista', 'option')): the_row();
                    $iniciais   = get_sub_field('iniciais', 'option');
                    $nome       = get_sub_field('nome_cliente', 'option');
                    $texto      = get_sub_field('depoimento_texto', 'option');
                    $estrelas_num = get_sub_field('estrelas', 'option') ?: 5;
                ?>
                    <div class="bg-gray-50 p-8 rounded-xl border-l-4 border-primary">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white font-semibold">
                                <?php echo esc_html($iniciais); ?>
                            </div>
                            <div>
                                <h4 class="font-bold"><?php echo esc_html($nome); ?></h4>
                                <div class="text-amber-400">
                                    <?php echo str_repeat('⭐', (int)$estrelas_num); ?>
                                </div>
                            </div>
                        </div>
                        <p class="italic text-gray-600 leading-relaxed">
                            "<?php echo esc_html($texto); ?>"
                        </p>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>