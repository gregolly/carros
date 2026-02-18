<?php

/**
 * Carros Theme functions and definitions
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/inc/scripts-and-styles.php';
require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/helpers.php';


// Hooks
add_action('wp_enqueue_scripts', 'carros_enqueue_scripts_and_styles');
add_action('after_setup_theme', 'carros_theme_setup');

// Filters 
add_filter('upload_mimes', 'carros_cc_mime_types');
add_filter('wp_check_filetype_and_exit', 'carros_fix_svg_mime_type');

if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title'    => 'Configurações do Tema',
        'menu_title'    => 'Opções do Tema',
        'menu_slug'     => 'theme-general-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));
}

function registrar_cpt_veiculos()
{
    $labels = array(
        'name'               => 'Veículos',
        'singular_name'      => 'Veículo',
        'menu_name'          => 'Estoque',
        'add_new'            => 'Adicionar Novo',
        'add_new_item'       => 'Adicionar Novo Veículo',
        'edit_item'          => 'Editar Veículo',
        'new_item'           => 'Novo Veículo',
        'view_item'          => 'Ver Veículo',
        'search_items'       => 'Buscar Veículos',
        'not_found'          => 'Nenhum veículo encontrado',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'query_var'          => true,
        'menu_icon'          => 'dashicons-car', // Ícone de carro no painel
        'supports'           => array('title', 'thumbnail', 'editor'), // Título e Foto Principal
        'rewrite'            => array('slug' => 'estoque'),
    );

    register_post_type('veiculos', $args);
}
add_action('init', 'registrar_cpt_veiculos');

function registrar_taxonomias_veiculos()
{
    // Argumentos padrão para todas as taxonomias para garantir visibilidade
    $default_args = array(
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'query_var'         => true,
    );

    // Marcas
    register_taxonomy('marca', 'veiculos', array_merge($default_args, array(
        'labels' => array('name' => 'Marcas', 'singular_name' => 'Marca'),
        'rewrite' => array('slug' => 'marca'),
    )));

    // Cores
    register_taxonomy('cor', 'veiculos', array_merge($default_args, array(
        'labels' => array('name' => 'Cores', 'singular_name' => 'Cor'),
        'rewrite' => array('slug' => 'cor'),
    )));

    // Anos
    register_taxonomy('ano', 'veiculos', array_merge($default_args, array(
        'labels' => array('name' => 'Anos', 'singular_name' => 'Ano'),
        'rewrite' => array('slug' => 'ano'),
    )));

    // Status (Atenção aqui)
    register_taxonomy('status_veiculo', 'veiculos', array_merge($default_args, array(
        'labels' => array(
            'name' => 'Status',
            'singular_name' => 'Status',
            'add_new_item' => 'Adicionar Novo Status',
        ),
        'rewrite' => array('slug' => 'situacao'),
        'default_term' => array(
            'name' => 'Em Estoque',
            'slug' => 'em-estoque',
            'description' => 'Veículos disponíveis para venda',
        ),
    )));

    // No seu functions.php, dentro da função registrar_taxonomias_veiculos
    register_taxonomy('faixa-preco', 'veiculos', array(
        'labels' => array(
            'name' => 'Faixas de Preço',
            'singular_name' => 'Faixa de Preço',
            'add_new_item' => 'Adicionar Nova Faixa (Ex: Até R$ 50.000)',
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'preco'),
    ));
}
add_action('init', 'registrar_taxonomias_veiculos');

/**
 * Filtra a query principal para exibir apenas carros "Em Estoque" no Archive
 */
function filtrar_estoque_principal($query)
{
    if (!is_admin() && $query->is_main_query() && is_post_type_archive('veiculos')) {

        $tax_query = array('relation' => 'AND');

        // 1. Filtro obrigatório: Em Estoque
        $tax_query[] = array(
            'taxonomy' => 'status_veiculo',
            'field'    => 'slug',
            'terms'    => 'em-estoque',
        );

        // 2. Filtros Dinâmicos (Marca, Cor, Ano, Preço)
        $filtros = array(
            'f_marca' => 'marca',
            'f_cor'   => 'cor',
            'f_ano'   => 'ano',
            'f_preco' => 'faixa-preco' // Nova taxonomia de preço
        );

        foreach ($filtros as $get_key => $taxonomy) {
            if (!empty($_GET[$get_key])) {
                $tax_query[] = array(
                    'taxonomy' => $taxonomy,
                    'field'    => 'slug',
                    'terms'    => $_GET[$get_key],
                );
            }
        }

        $query->set('tax_query', $tax_query);
    }
}
add_action('pre_get_posts', 'filtrar_estoque_principal');
