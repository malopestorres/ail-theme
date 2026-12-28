<?php
/**
 * Adiciona submenus (dropdowns) ao menu "Menu Principal"
 * Links customizados para âncoras (ex: /a-academia/#sobre)
 */
require_once '/var/www/html/wp-load.php';

$menu_name = 'Menu Principal';
$menu = wp_get_nav_menu_object($menu_name);
if (!$menu) {
    echo "Menu '$menu_name' não encontrado.\n";
    exit(1);
}
$menu_id = $menu->term_id;

// Buscar itens principais por título para obter seus IDs no menu
$menu_items = wp_get_nav_menu_items($menu_id, ['post_status' => 'publish']);
$item_map = [];
foreach ($menu_items as $item) {
    $item_map[$item->title] = $item->ID;
}

echo "Itens do menu encontrados:\n";
foreach ($item_map as $title => $id) {
    echo "  $title => ID $id\n";
}

// Função para adicionar submenu
function add_submenu($menu_id, $parent_title, $title, $url) {
    global $item_map;
    if (!isset($item_map[$parent_title])) {
        echo "⚠️ Item pai '$parent_title' não encontrado no menu.\n";
        return;
    }
    $parent_id = $item_map[$parent_title];
    
    $item_id = wp_update_nav_menu_item($menu_id, 0, [
        'menu-item-object'       => 'custom',
        'menu-item-type'         => 'custom',
        'menu-item-url'          => $url,
        'menu-item-title'        => $title,
        'menu-item-parent-id'    => $parent_id,
        'menu-item-status'       => 'publish',
    ]);
    
    if (is_wp_error($item_id)) {
        echo "❌ Erro ao adicionar '$title': " . $item_id->get_error_message() . "\n";
    } else {
        echo "✅ Submenu adicionado: $title (pai: $parent_title)\n";
        $item_map[$title] = $item_id;
    }
}

// Submenus de "A Academia"
add_submenu($menu_id, 'A Academia', 'Sobre a Academia', '/a-academia/#sobre');
add_submenu($menu_id, 'A Academia', 'Diretoria', '/diretoria/');
add_submenu($menu_id, 'A Academia', 'Presidentes', '/presidentes/');
add_submenu($menu_id, 'A Academia', 'Estatuto', '/estatuto/');

// Submenus de "Acadêmicos"
add_submenu($menu_id, 'Acadêmicos', 'Atuais', '/academicos/#atuais');
add_submenu($menu_id, 'Acadêmicos', 'Anteriores', '/academicos/#anteriores');
add_submenu($menu_id, 'Acadêmicos', 'Patronos', '/academicos/#patronos');

// Submenus de "Produções Literárias"
add_submenu($menu_id, 'Produções Literárias', 'Revista da Academia', '/producoes-literarias/#revista');
add_submenu($menu_id, 'Produções Literárias', 'Poesias', '/producoes-literarias/#poesias');
add_submenu($menu_id, 'Produções Literárias', 'Contos', '/producoes-literarias/#contos');
add_submenu($menu_id, 'Produções Literárias', 'Crônicas', '/producoes-literarias/#cronicas');

// Submenus de "Concursos"
add_submenu($menu_id, 'Concursos', 'Editais', '/concursos/#editais');
add_submenu($menu_id, 'Concursos', 'Vencedores', '/concursos/#vencedores');

echo "\n🎉 Submenus adicionados!\n";
