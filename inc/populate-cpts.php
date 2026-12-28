<?php
/**
 * Popula os Custom Post Types com dados do protótipo
 * Acadêmicos, Diretoria, Presidentes
 */
require_once '/var/www/html/wp-load.php';

/* =========================================================
   1. ACADÊMICOS ATUAIS (20 cadeiras)
   ========================================================= */
$academicos_atuais = [
    ['chair' => 'Cadeira 01', 'name' => 'Ramiro Oliveira', 'patron' => 'Patrono: Raul Seixas', 'menu_order' => 1],
    ['chair' => 'Cadeira 02', 'name' => 'Washington Coutinho', 'patron' => 'Fundador · posse em 2001', 'menu_order' => 2],
    ['chair' => 'Cadeira 03', 'name' => 'Teto Machado', 'patron' => 'Patrono: Joaquim Nabuco', 'menu_order' => 3],
    ['chair' => 'Cadeira 04', 'name' => 'Oslúsia Fonseca', 'patron' => 'Patronesse: Cora Coralina', 'menu_order' => 4],
    ['chair' => 'Cadeira 05', 'name' => 'Robert Araújo', 'patron' => 'Patrono: Ruy Barbosa', 'menu_order' => 5],
    ['chair' => 'Cadeira 06', 'name' => 'Silvio Macedo', 'patron' => 'Patrono: Carlos Drummond de Andrade', 'menu_order' => 6],
    ['chair' => 'Cadeira 07', 'name' => 'Júlia Lícia', 'patron' => 'Patronesse: Janete Clair', 'menu_order' => 7],
    ['chair' => 'Cadeira 08', 'name' => 'José Andrade', 'patron' => 'Patrono: Camilo de Jesus Lima', 'menu_order' => 8],
    ['chair' => 'Cadeira 09', 'name' => 'Milton Macedo', 'patron' => 'Patrono: Dias Gomes', 'menu_order' => 9],
    ['chair' => 'Cadeira 10', 'name' => 'Joselice Coelho Dias', 'patron' => 'Patrono: Gregório de Matos', 'menu_order' => 10],
    ['chair' => 'Cadeira 11', 'name' => 'Wilson Ribeiro', 'patron' => 'Patrono: Vinicius de Moraes', 'menu_order' => 11],
    ['chair' => 'Cadeira 12', 'name' => 'Luciene Correia', 'patron' => 'Patrono: Castro Alves', 'menu_order' => 12],
    ['chair' => 'Cadeira 13', 'name' => 'Adriano Alcântara', 'patron' => 'Patrono: José de Alencar', 'menu_order' => 13],
    ['chair' => 'Cadeira 14', 'name' => 'Maria José Pereira', 'patron' => 'Patrono: Monteiro Lobato', 'menu_order' => 14],
    ['chair' => 'Cadeira 15', 'name' => 'Sérgio Fauaze', 'patron' => 'Acadêmico · cadeira 15', 'menu_order' => 15],
    ['chair' => 'Cadeira 16', 'name' => 'Najla Wanderley', 'patron' => 'Patrono: Ariano Suassuna', 'menu_order' => 16],
    ['chair' => 'Cadeira 17', 'name' => 'José Roberto Mota', 'patron' => 'Patrono: Machado de Assis', 'menu_order' => 17],
    ['chair' => 'Cadeira 18', 'name' => 'Ilva Carolina', 'patron' => 'Patronesse: Nélida Piñon', 'menu_order' => 18],
    ['chair' => 'Cadeira 19', 'name' => 'Janete Santos Silva', 'patron' => 'Patrono: Mário Quintana', 'menu_order' => 19],
    ['chair' => 'Cadeira 20', 'name' => 'Nilton Cirqueira', 'patron' => 'Patrono: Glauber Rocha', 'menu_order' => 20],
];

foreach ($academicos_atuais as $acad) {
    $existing = get_page_by_title($acad['name'], OBJECT, 'academicos');
    if ($existing) continue;
    
    $post_id = wp_insert_post([
        'post_title'   => $acad['name'],
        'post_content' => '<p>Acadêmico da cadeira ' . $acad['chair'] . ' da Academia Itapetinguense de Letras.</p>',
        'post_status'  => 'publish',
        'post_type'    => 'academicos',
        'menu_order'   => $acad['menu_order'],
    ]);
    
    if ($post_id && !is_wp_error($post_id)) {
        update_post_meta($post_id, '_ail_chair', $acad['chair']);
        update_post_meta($post_id, '_ail_patron', $acad['patron']);
        update_post_meta($post_id, '_ail_status', 'atual');
        echo "✅ Acadêmico atual: {$acad['name']} ({$acad['chair']})\n";
    } else {
        echo "❌ Erro ao criar {$acad['name']}: " . ($post_id->get_error_message() ?? 'erro desconhecido') . "\n";
    }
}

/* =========================================================
   2. ACADÊMICOS ANTERIORES (In memoriam)
   ========================================================= */
$academicos_anteriores = [
    ['chair' => 'Cadeira 07', 'name' => 'Judith Jabur', 'patron' => 'Patronesse: Janete Clair<br>Fundadora · posse em 21.05.2001', 'menu_order' => 1],
    ['chair' => 'Cadeira 08', 'name' => 'José Iracildo da Franca', 'patron' => 'Patrono: Camilo de Jesus Lima<br>Fundador · posse em 21.05.2001', 'menu_order' => 2],
    ['chair' => 'Cadeira 10', 'name' => 'Jair Dias Coelho', 'patron' => 'Patrono: Gregório de Matos Guerra<br>Fundador · posse em 21.05.2001', 'menu_order' => 3],
    ['chair' => 'Cadeira 12', 'name' => 'Marvione Moraes Macedo', 'patron' => 'Patrono: Castro Alves<br>Fundadora · posse em 21.05.2001', 'menu_order' => 4],
    ['chair' => 'Cadeira 13', 'name' => 'Marcus Vinicius de Barros Wanderley', 'patron' => 'Patrono: José Martiniano de Alencar<br>Fundador · posse em 18.10.2003', 'menu_order' => 5],
    ['chair' => 'Cadeira 03', 'name' => 'Valdemar de Souza Ferraz', 'patron' => 'Patrono: Joaquim Nabuco<br>Fundador · posse em 21.05.2001', 'menu_order' => 6],
];

foreach ($academicos_anteriores as $acad) {
    $existing = get_page_by_title($acad['name'], OBJECT, 'academicos');
    if ($existing) continue;
    
    $post_id = wp_insert_post([
        'post_title'   => $acad['name'],
        'post_content' => '<p>Acadêmico in memoriam da cadeira ' . $acad['chair'] . ' da Academia Itapetinguense de Letras.</p>',
        'post_status'  => 'publish',
        'post_type'    => 'academicos',
        'menu_order'   => $acad['menu_order'],
    ]);
    
    if ($post_id && !is_wp_error($post_id)) {
        update_post_meta($post_id, '_ail_chair', $acad['chair']);
        update_post_meta($post_id, '_ail_patron', $acad['patron']);
        update_post_meta($post_id, '_ail_status', 'anterior');
        echo "✅ Acadêmico anterior: {$acad['name']} ({$acad['chair']})\n";
    } else {
        echo "❌ Erro ao criar {$acad['name']}: " . ($post_id->get_error_message() ?? 'erro desconhecido') . "\n";
    }
}

/* =========================================================
   3. DIRETORIA (gestão 2026–2027)
   ========================================================= */
$diretores = [
    ['name' => 'Ramiro Antonio Moreira Oliveira', 'role' => 'Presidente', 'menu_order' => 1],
    ['name' => 'Ilva de Amorim Silveira', 'role' => 'Vice-presidente', 'menu_order' => 2],
    ['name' => 'José Andrade Costa', 'role' => 'Tesoureiro', 'menu_order' => 3],
    ['name' => 'José Roberto Moreira Mota e Mota', 'role' => '1º Secretário', 'menu_order' => 4],
    ['name' => 'Nilton Cirqueira Santos', 'role' => '2º Secretário', 'menu_order' => 5],
    ['name' => 'Luciene Correia de Oliveira Silva', 'role' => 'Diretora de Eventos', 'menu_order' => 6],
];

foreach ($diretores as $dir) {
    $existing = get_page_by_title($dir['name'], OBJECT, 'diretoria');
    if ($existing) continue;
    
    $post_id = wp_insert_post([
        'post_title'   => $dir['name'],
        'post_content' => '<p>' . $dir['role'] . ' da diretoria da Academia Itapetinguense de Letras, gestão 2026–2027.</p>',
        'post_status'  => 'publish',
        'post_type'    => 'diretoria',
        'menu_order'   => $dir['menu_order'],
    ]);
    
    if ($post_id && !is_wp_error($post_id)) {
        update_post_meta($post_id, '_ail_role', $dir['role']);
        echo "✅ Diretor: {$dir['name']} ({$dir['role']})\n";
    } else {
        echo "❌ Erro ao criar {$dir['name']}: " . ($post_id->get_error_message() ?? 'erro desconhecido') . "\n";
    }
}

/* =========================================================
   4. PRESIDENTES (linha do tempo)
   ========================================================= */
$presidentes = [
    ['name' => 'Ramiro Antonio Moreira Oliveira', 'year' => '2001', 'title' => 'Primeira diretoria', 'content' => 'Em 26 de maio, tomam posse os acadêmicos fundadores. Ramiro Antonio Moreira Oliveira assume a presidência.', 'menu_order' => 1],
    ['name' => 'Judith Jabur de Moura', 'year' => '—', 'title' => 'Gestão histórica', 'content' => 'Judith Jabur de Moura preside a Academia em uma das gestões que marcaram a consolidação da AIL.', 'menu_order' => 2],
    ['name' => 'Ramiro Antonio Moreira Oliveira', 'year' => '2026', 'title' => 'Gestão atual', 'content' => 'Ramiro Antonio Moreira Oliveira retorna à presidência para o biênio 2026–2027.', 'menu_order' => 3],
];

foreach ($presidentes as $p) {
    $existing = get_page_by_title($p['name'] . ' - ' . $p['title'], OBJECT, 'presidentes');
    if ($existing) continue;
    
    $post_id = wp_insert_post([
        'post_title'   => $p['name'] . ' - ' . $p['title'],
        'post_content' => '<p>' . $p['content'] . '</p>',
        'post_status'  => 'publish',
        'post_type'    => 'presidentes',
        'menu_order'   => $p['menu_order'],
    ]);
    
    if ($post_id && !is_wp_error($post_id)) {
        update_post_meta($post_id, '_ail_year', $p['year']);
        echo "✅ Presidente: {$p['name']} - {$p['title']}\n";
    } else {
        echo "❌ Erro ao criar {$p['name']}: " . ($post_id->get_error_message() ?? 'erro desconhecido') . "\n";
    }
}

echo "\n🎉 CPTs populados!\n";
