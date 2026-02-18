<?php get_header(); ?>

<main class="min-h-[70vh] flex items-center justify-center bg-gray-50 py-20 px-4">
    <div class="max-w-2xl w-full text-center">
        <div class="mb-8">
            <span class="text-9xl font-black text-gray-200 block">404</span>
            <div class="inline-flex items-center justify-center w-24 h-24 bg-primary/10 rounded-full -mt-12 relative z-10">
                <span class="text-5xl">🚗</span>
            </div>
        </div>

        <h1 class="text-4xl font-extrabold text-secondary mb-4">
            Ops! Esse caminho não leva a <span class="text-primary">lugar nenhum.</span>
        </h1>
        <p class="text-lg text-gray-600 mb-10 leading-relaxed">
            O veículo ou a página que você está procurando pode ter sido removido,
            teve o nome alterado ou está temporariamente indisponível.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo site_url('/estoque'); ?>"
                class="bg-secondary hover:bg-secondary-dark text-white px-8 py-4 rounded-xl font-bold text-lg transition shadow-lg hover:-translate-y-1 flex items-center justify-center gap-2">
                📂 Ver Estoque Completo
            </a>

            <?php
            $tel_raw = get_field('telefone_contato', 'option');
            $tel_link = preg_replace('/[^0-9]/', '', $tel_raw);
            ?>
            <a href="https://wa.me/<?php echo $tel_link; ?>?text=Olá, não encontrei o que procurava no site e preciso de ajuda."
                target="_blank"
                class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-xl font-bold text-lg transition shadow-lg hover:-translate-y-1 flex items-center justify-center gap-2">
                💬 Falar com Consultor
            </a>
        </div>

        <div class="mt-12">
            <a href="<?php echo home_url(); ?>" class="text-gray-400 hover:text-secondary font-medium transition underline underline-offset-4">
                Voltar para a página inicial
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>