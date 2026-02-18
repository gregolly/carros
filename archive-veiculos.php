<?php get_header(); ?>

<main class="bg-gray-50 min-h-screen py-12">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div>
                <h1 class="text-4xl font-extrabold text-secondary mb-2">
                    Nosso <span class="text-primary">Estoque</span>
                </h1>
                <p class="text-gray-600">Explore nossa seleção de veículos revisados e com garantia.</p>
            </div>

            <div class="bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-100 text-sm font-medium text-gray-500">
                Exibindo <span class="text-secondary font-bold"><?php echo $wp_query->found_posts; ?></span> veículos disponíveis
            </div>
        </div>

        <?php get_template_part('template-parts/filters'); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (have_posts()) : while (have_posts()) : the_post();
                    // Buscando os campos do ACF que definimos antes
                    $selo    = get_field('veiculo_selo');
                    $ano     = get_field('veiculo_ano');
                    $km      = get_field('veiculo_km');
                    $pqtd    = get_field('veiculo_parcelas_qtd');
                    $pvalor  = get_field('veiculo_parcela_valor');
                    $entrada = get_field('veiculo_entrada');
            ?>
                    <article class="bg-white rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 group">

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
                            <div class="flex justify-between items-start mb-2">
                                <h2 class="text-xl font-bold text-secondary group-hover:text-primary transition-colors">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                            </div>

                            <div class="flex gap-4 text-gray-400 text-xs mb-6 font-medium">
                                <span class="flex items-center gap-1">📅 <?php echo esc_html($ano); ?></span>
                                <span class="flex items-center gap-1">📍 <?php echo esc_html($km); ?></span>
                            </div>

                            <div class="bg-gray-50 p-5 rounded-2xl mb-6 border border-gray-100">
                                <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider mb-1">Parcelas de:</p>
                                <div class="text-secondary font-black text-2xl flex items-baseline gap-1">
                                    <!-- <span class="text-sm font-bold text-primary"><?php echo $pqtd; ?>x</span> -->
                                    <span class="text-primary italic">R$</span> <?php echo $pvalor; ?>
                                </div>
                                <div class="text-gray-400 text-[11px] mt-2">
                                    <?php echo esc_html($entrada); ?>
                                </div>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="w-full bg-secondary text-white text-center py-4 rounded-xl font-bold text-sm hover:bg-primary transition-all flex items-center justify-center gap-2 group">
                                Ver Detalhes
                                <span class="group-hover:translate-x-1 transition-transform">→</span>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
        </div>

        <div class="mt-16 flex justify-center">
            <?php
                echo paginate_links(array(
                    'prev_text' => '<span class="px-4 py-2 bg-white rounded-lg shadow-sm">Anterior</span>',
                    'next_text' => '<span class="px-4 py-2 bg-white rounded-lg shadow-sm">Próximo</span>',
                    'type'      => 'list',
                    'class'     => 'flex gap-2'
                ));
            ?>
        </div>

    <?php else : ?>
        <div class="text-center py-20">
            <p class="text-gray-500 text-xl">Nenhum veículo encontrado no momento.</p>
            <a href="<?php echo home_url(); ?>" class="text-primary font-bold underline">Voltar para a Home</a>
        </div>
    <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>