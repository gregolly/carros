<?php

/**
 * Template part: Simulation whatsapp
 */

// Recupera o telefone global das Options (ajuste o nome do campo se necessário)
$tel_global = get_field('telefone_contato', 'option');
$tel_limpo  = preg_replace('/[^0-9]/', '', $tel_global);

// Campos da Seção
$titulo    = get_field('simulacao_titulo', 'option');
$subtitulo = get_field('simulacao_subtitulo', 'option');
$btn_texto = get_field('simulacao_btn_texto', 'option');
$wpp_msg   = urlencode(get_field('simulacao_wpp_msg', 'option'));
$contador  = get_field('simulacao_contador', 'option');
?>

<!-- Simulação WhatsApp Direct -->
<section class="bg-primary py-20" id="simulacao">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">

            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-full mb-6 shadow-xl">
                <svg class="w-12 h-12 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                </svg>
            </div>

            <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-4"><?php echo $titulo; ?></h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto"><?php echo $subtitulo; ?></p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
                <?php if (have_rows('simulacao_beneficios', 'option')): while (have_rows('simulacao_beneficios', 'option')): the_row(); ?>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                            <div class="text-4xl mb-3"><?php the_sub_field('beneficio_icone', 'option'); ?></div>
                            <h3 class="text-white font-bold text-lg mb-2"><?php the_sub_field('beneficio_titulo', 'option'); ?></h3>
                            <p class="text-white/80 text-sm"><?php the_sub_field('beneficio_desc', 'option'); ?></p>
                        </div>
                <?php endwhile;
                endif; ?>
            </div>

            <a href="https://wa.me/<?php echo $tel_limpo; ?>?text=<?php echo $wpp_msg; ?>"
                target="_blank"
                class="inline-flex items-center justify-center gap-3 bg-white hover:bg-gray-50 text-emerald-800 px-10 py-5 rounded-xl font-bold text-xl shadow-2xl hover:shadow-3xl hover:scale-105 transition-all transform">
                <svg class="w-8 h-8 text-emerald-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                </svg>
                <span><?php echo $btn_texto; ?></span>
            </a>

            <div class="mt-10 items-center gap-3 px-6 py-3">
                <p class="text-white text-sm font-semibold"><?php echo $contador; ?></p>
            </div>
        </div>
    </div>
</section>