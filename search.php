<?php get_header(); ?>

<section class="bg-secondary py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl md:text-5xl font-extrabold text-white text-center">
            Resultados para: <span class="text-primary">"<?php echo get_search_query(); ?>"</span>
        </h1>
        <p class="text-gray-400 text-center mt-4">
            Encontramos <?php echo $wp_query->found_posts; ?> veículos correspondentes
        </p>
    </div>
</section>

<section class="py-16 bg-gray-50 min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4">

        <?php if (have_posts()) : ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php while (have_posts()) : the_post(); ?>

                    <?php
                    // Reaproveitando sua lógica de variáveis ACF
                    $selo    = get_field('veiculo_selo');
                    $ano     = get_field('veiculo_ano');
                    $km      = get_field('veiculo_km');
                    $pqtd    = get_field('veiculo_parcelas_qtd');
                    $pvalor  = get_field('veiculo_parcela_valor');
                    $entrada = get_field('veiculo_entrada');
                    ?>

                    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden border border-gray-100 relative group">

                        <a href="<?php the_permalink(); ?>" class="h-48 bg-gray-200 relative block overflow-hidden">
                            <?php if ($selo): ?>
                                <span class="absolute top-4 right-4 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full z-10">
                                    <?php echo esc_html($selo); ?>
                                </span>
                            <?php endif; ?>
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition duration-500']); ?>
                            <?php else : ?>
                                <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">Sem Foto</div>
                            <?php endif; ?>
                        </a>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-secondary mb-2 hover:text-primary transition">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>

                            <div class="flex gap-4 text-gray-500 text-sm mb-6">
                                <span>📅 <?php echo esc_html($ano); ?></span>
                                <span>📍 <?php echo esc_html($km); ?></span>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="bg-gray-50 p-4 rounded-xl mb-6 block hover:bg-gray-100 transition">
                                <div class="text-primary font-black text-3xl">
                                    <?php echo $pqtd; ?>x R$ <?php echo $pvalor; ?>
                                </div>
                                <div class="text-gray-500 text-xs mt-1">
                                    Entrada: <?php echo esc_html($entrada); ?>
                                </div>
                            </a>

                            <div class="text-center">
                                <a href="<?php the_permalink(); ?>" class="text-secondary font-bold text-sm hover:underline">
                                    Ver Detalhes do Veículo →
                                </a>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            </div>

            <div class="mt-12 flex justify-center">
                <?php
                echo paginate_links(array(
                    'type' => 'list',
                    'class' => 'flex gap-2'
                ));
                ?>
            </div>

        <?php else : ?>
            <div class="text-center py-20 bg-white rounded-3xl shadow-sm border border-dashed border-gray-300">
                <div class="text-6xl mb-6">🔍</div>
                <h2 class="text-2xl font-bold text-secondary mb-4">Nenhum veículo encontrado</h2>
                <p class="text-gray-500 mb-8 max-w-md mx-auto">
                    Não encontramos resultados para sua busca. Tente buscar por termos mais genéricos como "Onix", "Fiat" ou "Diesel".
                </p>
                <a href="<?php echo site_url('/#estoque'); ?>" class="bg-primary text-white px-8 py-3 rounded-xl font-bold hover:bg-primary-dark transition">
                    Ver Todo o Estoque
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>