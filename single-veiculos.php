<?php
get_header();
$nome_veiculo = get_the_title();
$link_veiculo = get_permalink();
$whatsapp_global = get_field('telefone_contato', 'option'); // Seu campo de opções
$whatsapp_limpo  = preg_replace('/[^0-9]/', '', $whatsapp_global);
?>

<main class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <nav class="text-sm text-gray-500 mb-6">
            <a href="<?php echo site_url('/estoque'); ?>" class="hover:text-primary">Estoque</a>
            <span class="mx-2">/</span>
            <span class="text-secondary font-semibold"><?php the_title(); ?></span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            <div class="lg:col-span-2 space-y-8">

                <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                    <?php
                    $images = get_field('veiculo_galeria');
                    if ($images): ?>
                        <div class="grid grid-cols-2 gap-2 p-2">
                            <?php foreach ($images as $image): ?>
                                <a href="<?php echo esc_url($image['url']); ?>" class="block h-64 overflow-hidden rounded-xl" data-fancybox="gallery">
                                    <img src="<?php echo esc_url($image['sizes']['large']); ?>"
                                        alt="<?php echo esc_attr($image['alt']); ?>"
                                        class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="w-full h-[500px]">
                            <?php
                            $thumb_id = get_post_thumbnail_id();
                            $thumb_url = wp_get_attachment_image_src($thumb_id, 'full')[0];
                            ?>
                            <a href="<?php echo esc_url($thumb_url); ?>" data-fancybox="gallery">
                                <?php the_post_thumbnail('full', ['class' => 'w-full h-full object-cover cursor-zoom-in']); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h2 class="text-2xl font-bold text-secondary mb-6 italic border-l-4 border-primary pl-4">Descrição do Veículo</h2>
                    <div class="prose max-w-none text-gray-600">
                        <?php the_content(); ?>
                    </div>
                </div>

                <section class="py-16 bg-white border-t border-gray-100">
                    <div class="max-w-7xl mx-auto px-4">
                        <h2 class="text-3xl font-bold text-secondary mb-8">Veículos <span class="text-primary">Relacionados</span></h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <?php
                            $current_id = get_the_ID();
                            $marcas = wp_get_post_terms($current_id, 'marca', array("fields" => "ids"));

                            // 1. Tenta buscar pela mesma marca
                            $args = array(
                                'post_type'      => 'veiculos',
                                'posts_per_page' => 3,
                                'post__not_in'   => array($current_id),
                                'tax_query'      => array(
                                    'relation' => 'AND',
                                    array(
                                        'taxonomy' => 'status_veiculo',
                                        'field'    => 'slug',
                                        'terms'    => 'em-estoque',
                                    )
                                ),
                            );

                            // Se houver marcas, adiciona ao filtro
                            if (!empty($marcas)) {
                                $args['tax_query'][] = array(
                                    'taxonomy' => 'marca',
                                    'field'    => 'id',
                                    'terms'    => $marcas,
                                );
                            }

                            $related_query = new WP_Query($args);

                            // 2. Se não encontrou nada na mesma marca, busca os últimos do estoque geral
                            if (!$related_query->have_posts()) {
                                $args['tax_query'] = array(
                                    array(
                                        'taxonomy' => 'status_veiculo',
                                        'field'    => 'slug',
                                        'terms'    => 'em-estoque',
                                    )
                                );
                                $related_query = new WP_Query($args);
                            }

                            if ($related_query->have_posts()) :
                                while ($related_query->have_posts()) : $related_query->the_post(); ?>

                                    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-48 object-cover']); ?>
                                            <div class="p-4">
                                                <h4 class="font-bold text-secondary"><?php the_title(); ?></h4>
                                                <p class="text-primary font-black mt-2">
                                                    <?php echo get_field('veiculo_parcelas_qtd'); ?>x R$ <?php echo get_field('veiculo_parcela_valor'); ?>
                                                </p>
                                            </div>
                                        </a>
                                    </div>

                                <?php endwhile;
                                wp_reset_postdata();
                            else : ?>
                                <p class="text-gray-400 col-span-full text-center">Nenhum outro veículo disponível no momento.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">
                    <div class="bg-emerald-50 border border-emerald-100 p-4 rounded-2xl flex items-center gap-4">
                        <div class="text-2xl">🛡️</div>
                        <p class="text-emerald-800 text-sm font-medium">Este veículo possui <strong>Laudo Cautelar Aprovado</strong> e garantia de 90 dias.</p>
                    </div>


                    <div class="bg-secondary text-white p-8 rounded-3xl shadow-2xl relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 w-20 h-20 bg-primary opacity-20 rounded-full"></div>

                        <h1 class="text-3xl font-extrabold mb-2"><?php the_title(); ?></h1>
                        <p class="opacity-80 mb-6 italic">Ano <?php the_field('veiculo_ano'); ?> • <?php the_field('veiculo_km'); ?></p>

                        <!-- <div class="bg-white/10 p-6 rounded-2xl backdrop-blur-sm border border-white/10 mb-8">
                            <span class="block text-sm opacity-70 mb-1">Parcelas a partir de:</span>
                            <div class="text-4xl font-black text-primary">
                                <?php the_field('veiculo_parcelas_qtd'); ?>x R$ <?php the_field('veiculo_parcela_valor'); ?>
                            </div>
                            <span class="text-xs opacity-60 mt-2 block"><?php the_field('veiculo_entrada'); ?></span>
                        </div> -->

                        <?php
                        $tel_limpo = preg_replace('/[^0-9]/', '', get_field('telefone_contato', 'option'));
                        $link_wpp = "https://api.whatsapp.com/send?phone={$tel_limpo}&text=" . urlencode("Olá! vim pelo site e gostaria de negociar o carro " . get_the_title());
                        ?>

                        <div class="space-y-4">
                            <a href="<?php echo $link_wpp; ?>" target="_blank" class="w-full bg-primary hover:bg-primary-dark text-white py-4 rounded-xl font-bold text-center block shadow-lg transition transform hover:-translate-y-1">
                                🚀 Garantir esse Carro
                            </a>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100 sticky top-8">
                        <h3 class="text-2xl font-black text-secondary mb-2">Tenho Interesse</h3>
                        <p class="text-gray-500 text-sm mb-6">Preencha os dados abaixo e a nossa equipa entrará em contacto consigo em breve.</p>

                        <form id="form-interesse" class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Seu Nome</label>
                                <input type="text" id="lead_nome" name="nome" placeholder="Ex: João Silva" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary transition-all">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Telemóvel / WhatsApp</label>
                                <input type="tel" id="lead_tel" name="telefone" placeholder="(00) 00000-0000" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary transition-all">
                            </div>

                            <button type="submit"
                                id="btn-enviar-lead"
                                data-veiculo="<?php echo esc_attr($nome_veiculo); ?>"
                                data-zap="<?php echo esc_attr($whatsapp_limpo); ?>"
                                class="w-full bg-primary hover:bg-primary-dark text-white font-black py-4 rounded-xl transition-all">
                                ENVIAR INTERESSE
                            </button>
                        </form>

                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp_limpo; ?>&text=<?php echo urlencode("Olá! Estou no site e tenho interesse no veículo: $nome_veiculo. Link: $link_veiculo"); ?>"
                                target="_blank"
                                class="flex items-center justify-center gap-2 text-primary font-bold hover:underline">
                                <span>💬</span> Chamar direto no WhatsApp
                            </a>
                        </div>
                    </div>





                </div>
            </div>



        </div>
    </div>
</main>

<?php get_footer(); ?>