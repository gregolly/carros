<section id="estoque" class="py-16 bg-gray-50">
    <?php get_template_part('template-parts/filters'); ?>

    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php
        $tax_query = array('relation' => 'AND');

        // Filtro fixo: Não mostrar "Vendidos" na vitrine principal
        $tax_query[] = array(
            'taxonomy' => 'status_veiculo',
            'field'    => 'slug',
            'terms'    => 'em-estoque',
            'operator' => 'IN',
        );

        $args = array(
            'post_type'      => 'veiculos',
            'posts_per_page' => 9,
            'tax_query'      => $tax_query,
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post();
                // Variáveis ACF
                $selo    = get_field('veiculo_selo');
                $ano     = get_field('veiculo_ano');
                $km      = get_field('veiculo_km');
                // $pqtd    = get_field('veiculo_parcelas_qtd');
                $pvalor  = get_field('veiculo_parcela_valor');
                $entrada = get_field('veiculo_entrada');

                $whatsapp_global = get_field('telefone_contato', 'option');
                $whatsapp_limpo  = preg_replace('/[^0-9]/', '', $whatsapp_global);
                $nome_carro = get_the_title();
                $link_whatsapp = "https://api.whatsapp.com/send?phone=" . $whatsapp_limpo . "&text=" . urlencode("Olá! Vi o carro *{$nome_carro}* no site e gostaria de mais informações.");
        ?>

                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden border border-gray-100 relative group">
                    <a href="<?php the_permalink(); ?>" class="block relative h-56 overflow-hidden">
                        <?php if (get_field('veiculo_oferta')): ?>
                            <span class="absolute top-4 left-4 bg-amber-400 text-secondary text-[15px] uppercase tracking-tighter font-black px-3 py-1.5 rounded-lg z-20 shadow-xl animate-pulse">
                                🔥 Oferta Imperdível
                            </span>
                        <?php endif; ?>

                        <?php if ($selo): ?>
                            <span class="absolute top-4 right-4 bg-primary text-white text-[10px] uppercase tracking-widest font-black px-3 py-1.5 rounded-full z-10 shadow-lg">
                                <?php echo esc_html($selo); ?>
                            </span>
                        <?php endif; ?>

                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition duration-500']); ?>
                        <?php else : ?>
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">Sem Foto</div>
                        <?php endif; ?>
                    </a>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-secondary mb-2 hover:text-primary transition">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>

                        <div class="flex gap-4 text-gray-500 text-sm mb-6">
                            <span>📅 <?php echo esc_html($ano); ?></span>
                            <span>📍 <?php echo esc_html($km); ?> km</span>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="bg-gray-50 p-4 rounded-xl mb-6 block hover:bg-gray-100 transition border border-transparent hover:border-gray-200">
                            <div class="text-primary font-black text-3xl">
                                R$ <?php echo $pvalor; ?>
                            </div>
                            <div class="text-gray-500 text-xs mt-1 italic">
                                Entrada de <?php echo esc_html($entrada); ?>
                            </div>
                        </a>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url($link_whatsapp); ?>" target="_blank" class="bg-primary text-white text-center py-3 rounded-lg font-bold text-sm hover:bg-primary-dark transition flex items-center justify-center gap-2">
                                <span>💬</span> Interesse
                            </a>
                            <a href="#simulacao" class="border border-gray-200 text-secondary text-center py-3 rounded-lg font-bold text-sm hover:bg-gray-50 transition flex items-center justify-center gap-1">
                                <span>📋</span> Simular
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata();
        else: ?>
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">Nenhum veículo disponível com estes filtros no momento.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-12 flex justify-center">
        <a href="<?php echo site_url('/estoque'); ?>"
            class="inline-flex items-center bg-secondary hover:bg-secondary-light text-white px-10 py-4 rounded-xl font-bold text-lg transition shadow-lg hover:-translate-y-1 gap-3 group">
            <span class="transition-transform group-hover:scale-110">📂</span> Ver Estoque Completo
        </a>
    </div>
</section>