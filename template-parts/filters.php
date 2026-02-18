<?php
/* 
* Template Part: Filters
*/
?>
<section class="py-8 bg-white border-b border-gray-100 mb-8 rounded-3xl shadow-sm">
    <div class="max-w-7xl mx-auto px-6">
        <form method="get" action="<?php echo get_post_type_archive_link('veiculos'); ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

            <?php
            // Função auxiliar para evitar repetição e erros de chave indefinida
            function get_filter_val($key)
            {
                return isset($_GET[$key]) ? $_GET[$key] : '';
            }
            ?>

            <select name="f_marca" class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary transition">
                <option value="">Todas as Marcas</option>
                <?php
                $marcas = get_terms(['taxonomy' => 'marca', 'hide_empty' => true]);
                foreach ($marcas as $marca) :
                    echo '<option value="' . $marca->slug . '" ' . selected($_GET['f_marca'], $marca->slug, false) . '>' . $marca->name . '</option>';
                endforeach;
                ?>
            </select>

            <select name="f_cor" class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary transition">
                <option value="">Todas as Cores</option>
                <?php
                $cores = get_terms(['taxonomy' => 'cor', 'hide_empty' => true]);
                foreach ($cores as $cor) :
                    echo '<option value="' . $cor->slug . '" ' . selected($_GET['f_cor'], $cor->slug, false) . '>' . $cor->name . '</option>';
                endforeach;
                ?>
            </select>

            <select name="f_ano" class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary transition">
                <option value="">Qualquer Ano</option>
                <?php
                $anos = get_terms(['taxonomy' => 'ano', 'hide_empty' => true]);
                foreach ($anos as $ano) :
                    echo '<option value="' . $ano->slug . '" ' . selected($_GET['f_ano'], $ano->slug, false) . '>' . $ano->name . '</option>';
                endforeach;
                ?>
            </select>

            <select name="f_preco" class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary transition">
                <option value="">Qualquer valor</option>
                <?php
                $precos = get_terms([
                    'taxonomy'   => 'faixa-preco',
                    'hide_empty' => true, // Só mostra faixas que têm carros
                    'orderby'    => 'description', // Dica: use a descrição para ordenar numericamente
                    'order'      => 'ASC'
                ]);

                // Verifica se a chave existe no $_GET para evitar o Warning
                $selected_preco = isset($_GET['f_preco']) ? $_GET['f_preco'] : '';

                foreach ($precos as $preco) :
                    echo '<option value="' . $preco->slug . '" ' . selected($selected_preco, $preco->slug, false) . '>' . $preco->name . '</option>';
                endforeach;
                ?>
            </select>

            <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-bold rounded-xl transition flex items-center justify-center gap-2 shadow-lg shadow-primary/20">
                <span>🔍</span> Filtrar
            </button>
        </form>

        <?php if (!empty($_GET)) : ?>
            <div class="mt-4 flex justify-center">
                <a href="<?php echo get_post_type_archive_link('veiculos'); ?>" class="text-xs text-gray-400 hover:text-red-500 transition underline">
                    ✕ Limpar filtros e mostrar tudo
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>