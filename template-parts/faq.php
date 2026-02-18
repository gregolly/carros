<?php

/**
 * Template Part: FAQ
 */
?>

<!-- FAQ -->
<section class="bg-gray-50 py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-secondary mb-4">Dúvidas Frequentes</h2>
            <p class="text-lg text-gray-600">Tudo que você precisa saber antes de escolher seu carro</p>
        </div>

        <div class="space-y-4">
            <?php if (have_rows('faq_lista', 'option')): ?>
                <?php while (have_rows('faq_lista', 'option')): the_row();
                    $pergunta = get_sub_field('pergunta', 'option');
                    $resposta = get_sub_field('resposta', 'option');
                ?>
                    <div class="faq-item bg-white rounded-lg shadow overflow-hidden">
                        <div class="faq-question px-6 py-5 cursor-pointer flex justify-between items-center font-semibold text-secondary hover:bg-gray-50 transition">
                            <span><?php echo esc_html($pergunta); ?></span>
                            <span class="faq-icon transition transform">▼</span>
                        </div>
                        <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                            <p class="px-6 pb-5 text-gray-600">
                                <?php echo nl2br(esc_html($resposta)); ?>
                            </p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>