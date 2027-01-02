<?php
/**
 * Feed público do Instagram por username (sem login, sem API, sem conta comercial).
 *
 * Lê os dados públicos embutidos na página do perfil (mesmo método usado pelo
 * Instaloader 4.16+ em sessão anônima), com cachetransient no WordPress.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Busca recursivamente uma chave em arrays aninhados (payload Relay do Instagram).
 */
function ail_find_key( $data, $key ) {
	if ( ! is_array( $data ) ) {
		return null;
	}
	if ( isset( $data[ $key ] ) ) {
		return $data[ $key ];
	}
	foreach ( $data as $value ) {
		$found = ail_find_key( $value, $key );
		if ( null !== $found ) {
			return $found;
		}
	}
	return null;
}

/**
 * Coleta os posts do HTML do perfil público.
 *
 * @return array Lista de posts: code, url, image, caption, is_video, alt.
 */
function ail_parse_instagram_profile_html( $html ) {
	$posts = array();

	if ( ! preg_match_all( '/<script type="application\/json"[^>]*>(.*?)<\/script>/s', $html, $matches ) ) {
		return $posts;
	}

	foreach ( $matches[1] as $raw ) {
		$decoded = json_decode( $raw, true );
		if ( ! is_array( $decoded ) ) {
			continue;
		}
		$connection = ail_find_key( $decoded, 'polaris_ordered_timeline_connection' );
		if ( empty( $connection['edges'] ) || ! is_array( $connection['edges'] ) ) {
			continue;
		}
		foreach ( $connection['edges'] as $edge ) {
			$node = isset( $edge['node'] ) ? $edge['node'] : array();
			if ( empty( $node['code'] ) || empty( $node['display_uri'] ) ) {
				continue;
			}
			$caption = isset( $node['caption']['text'] ) ? (string) $node['caption']['text'] : '';
			$alt     = 'Post de @academiadeletras.ita no Instagram';
			if ( '' !== $caption ) {
				$short_caption = function_exists( 'mb_substr' )
					? mb_substr( $caption, 0, 100 )
					: substr( $caption, 0, 100 );
				$alt .= ': ' . $short_caption;
			}
			$posts[] = array(
				'code'     => sanitize_text_field( $node['code'] ),
				'url'      => 'https://www.instagram.com/p/' . rawurlencode( $node['code'] ) . '/',
				'image'    => esc_url_raw( $node['display_uri'] ),
				'caption'  => $caption,
				'alt'      => $alt,
				'is_video' => ! empty( $node['media_type'] ) && 2 === (int) $node['media_type'],
			);
		}
		if ( ! empty( $posts ) ) {
			break;
		}
	}

	return $posts;
}

/**
 * Retorna os posts mais recentes do perfil, com cache de 15 minutos.
 *
 * @param string $username Username do Instagram (sem @).
 * @param int    $limit    Quantidade de posts.
 * @return array
 */
function ail_get_instagram_posts( $username = 'academiadeletras.ita', $limit = 6 ) {
	$username = strtolower( ltrim( trim( $username ), '@' ) );
	$limit    = max( 1, min( 12, (int) $limit ) );
	$key      = 'ail_instagram_posts_' . md5( $username . ':' . $limit );
	$cached   = get_transient( $key );

	if ( is_array( $cached ) && ! empty( $cached ) ) {
		return $cached;
	}

	// Último cache válido persistido no banco (sobrevive à expiração dos transients
	// quando o Instagram bloqueia requisições do servidor com tela de login).
	$backup = get_option( 'ail_instagram_posts_backup', array() );
	if ( is_array( $backup ) && ! empty( $backup ) ) {
		set_transient( $key, $backup, 15 * MINUTE_IN_SECONDS );
		return $backup;
	}

	$response = wp_remote_get(
		'https://www.instagram.com/' . rawurlencode( $username ) . '/',
		array(
			'timeout' => 20,
			'headers' => array(
				'Accept'          => 'text/html',
				'Sec-Fetch-Dest'  => 'document',
				'Sec-Fetch-Mode'  => 'navigate',
				'Sec-Fetch-Site'  => 'none',
				'User-Agent'      => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
				'Accept-Language' => 'pt-BR,pt;q=0.9,en-US;q=0.8,en;q=0.7',
				'Cookie'          => 'sessionid=; mid=; ig_pr=1; ig_vw=1920; csrftoken=; s_network=; ds_user_id=',
			),
		)
	);

	if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
		$posts = ail_parse_instagram_profile_html( wp_remote_retrieve_body( $response ) );
		if ( ! empty( $posts ) ) {
			$posts = array_slice( $posts, 0, $limit );
			set_transient( $key, $posts, 15 * MINUTE_IN_SECONDS );
			set_transient( $key . '_stale', $posts, 30 * DAY_IN_SECONDS );
			update_option( 'ail_instagram_posts_backup', $posts, false );
			return $posts;
		}
	}

	// Fallback: último cache válido se o Instagram indisponibilizar temporariamente.
	$stale = get_transient( $key . '_stale' );
	if ( is_array( $stale ) && ! empty( $stale ) ) {
		return $stale;
	}

	return array();
}

/**
 * Renovação programática do cache (sem plugin, via WP-Cron nativo).
 * Mantém o feed aquecido mesmo em dias sem visitas à Home.
 */
if ( ! wp_next_scheduled( 'ail_instagram_refresh' ) ) {
	wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'ail_instagram_refresh' );
}
add_action( 'ail_instagram_refresh', function () {
	$username = 'academiadeletras.ita';
	$limit    = 6;
	delete_transient( 'ail_instagram_posts_' . md5( $username . ':' . $limit ) );
	ail_get_instagram_posts( $username, $limit );
} );

add_action( 'rest_api_init', function () {
	register_rest_route( 'ail/v1', '/instagram', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'args'                => array(
			'username' => array( 'default' => 'academiadeletras.ita', 'sanitize_callback' => 'sanitize_text_field' ),
			'limit'    => array( 'default' => 6, 'sanitize_callback' => 'absint' ),
		),
		'callback'            => function ( $request ) {
			$posts = ail_get_instagram_posts( $request->get_param( 'username' ), $request->get_param( 'limit' ) );
			return rest_ensure_response( array(
				'ok'       => ! empty( $posts ),
				'count'    => count( $posts ),
				'username' => strtolower( ltrim( trim( (string) $request->get_param( 'username' ) ), '@' ) ),
				'items'    => $posts,
			) );
		},
	) );
} );
