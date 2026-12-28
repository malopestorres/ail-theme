<?php
/**
 * Página inicial - Home
 * 100% fiel ao index.html do protótipo
 */
get_header();
?>

<section class="hero">
	<img class="hero-bg" src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/hero/hero-banner.jpg'); ?>" alt="Academia Itapetinguense de Letras" width="1920" height="1080">
	<div class="container hero-content">
		<div class="hero-copy">
			<p class="eyebrow eyebrow-light"><svg class="eyebrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7.5c0-1.1.9-2 2-2h4.5c.9 0 1.7.4 2.2 1 .5-.6 1.3-1 2.2-1H19.5c1.1 0 2 .9 2 2v10.2c0 .7-.6 1.3-1.3 1.3H15c-.8 0-1.5.3-2 .8-.5-.5-1.2-.8-2-.8H5.3c-.7 0-1.3-.6-1.3-1.3V7.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 6.5V18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>Academia Itapetinguense de Letras · desde 2000</p>
			<h1>A casa da palavra<br><em>em Itapetinga.</em></h1>
			<p class="hero-sub">Literatura, memória e encontros que mantêm viva a cultura do sertão baiano.</p>
			<div class="hero-actions">
				<a class="btn btn-gold" href="<?php echo esc_url(home_url('/a-academia/')); ?>">Conheça a Academia <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head reveal">
			<div>
				<p class="eyebrow"><svg class="eyebrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 9.8V20h10V9.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 20v-5h4v5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>A Academia</p>
				<h2>Uma história feita de encontros.</h2>
			</div>
			<a class="btn btn-gold" href="<?php echo esc_url(home_url('/a-academia/')); ?>">Conheça nossa história <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
		</div>
		<div class="about-grid">
			<div class="about-visual reveal">
				<div class="about-main"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/auditorio.jpg'); ?>" alt="Auditório da Academia Itapetinguense de Letras" loading="lazy" width="1032" height="774"></div>
				<div class="about-small"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/sala-reunioes.jpg'); ?>" alt="Sala de reuniões da Academia" loading="lazy" width="1032" height="774"></div>
				<div class="about-seal"><span>Desde</span><b>2000</b><span>Itapetinga</span></div>
			</div>
			<div class="about-copy reveal" data-delay="3">
				<p>Fundada em 20 de fevereiro de 2000, a Academia Itapetinguense de Letras reúne escritores, leitores e pesquisadores em torno da língua e da memória de Itapetinga.</p>
				<p>Desde a posse dos primeiros acadêmicos, em 2001, a AIL ocupa um lugar central na vida cultural da cidade — com sessões, publicações, concursos e audiências públicas.</p>
				<ol class="pillars">
					<li class="pillar"><span class="num">01</span><div><h3>Memória</h3><p>Preservar a história literária da cidade e do sertão baiano.</p></div></li>
					<li class="pillar"><span class="num">02</span><div><h3>Literatura</h3><p>Publicar, ler e celebrar a palavra em todas as suas formas.</p></div></li>
					<li class="pillar"><span class="num">03</span><div><h3>Cidade</h3><p>Abrir a Academia para quem vive e faz cultura em Itapetinga.</p></div></li>
				</ol>
			</div>
		</div>
</section>

<section class="section">
	<div class="container">
		<div class="voices-head reveal">
			<div>
				<p class="eyebrow"><svg class="eyebrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 18.5c0-2-1.8-3.5-4-3.5s-4 1.5-4 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="12" cy="9" r="2.5" stroke="currentColor" stroke-width="1.5"/><path d="M21 18.2c0-1.6-1.4-2.8-3.2-2.8-.8 0-1.5.2-2.1.6M3 18.2c0-1.6 1.4-2.8 3.2-2.8.8 0 1.5.2 2.1.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M17.8 11.2a2 2 0 1 0-1.3-3.6M6.2 11.2a2 2 0 1 1 1.3-3.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>Acadêmicos</p>
				<h2>As vozes da Academia.</h2>
			</div>
			<a class="btn btn-gold" href="<?php echo esc_url(home_url('/academicos/')); ?>">Todos os acadêmicos <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
		</div>
		<div class="voices-slider">
			<button class="voices-arrow voices-arrow-prev" type="button" data-voices-prev aria-label="Ver acadêmicos anteriores"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M14 8H3M7 3.5 2.5 8 7 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
			<button class="voices-arrow voices-arrow-next" type="button" data-voices-next aria-label="Ver próximos acadêmicos"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
			<div class="voices-track" data-voices-track>
			<?php
			$academicos = new WP_Query([
				'post_type'      => 'academicos',
				'meta_query'     => [
					[
						'key'     => '_ail_status',
						'value'   => 'atual',
						'compare' => '=',
					],
				],
				'posts_per_page' => -1,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			]);
			if ($academicos->have_posts()):
				while ($academicos->have_posts()): $academicos->the_post();
					$chair = get_post_meta(get_the_ID(), '_ail_chair', true) ?: '';
					$patron = get_post_meta(get_the_ID(), '_ail_patron', true) ?: '';
					$posse = get_post_meta(get_the_ID(), '_ail_posse', true) ?: '';
					$thumb = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: AIL_THEME_URI . '/assets/img/stock/open-book.jpg';
			?>
			<article class="voice-card reveal">
				<div class="voice-media">
					<span class="voice-silhouette">
						<?php if ($thumb && strpos($thumb, 'placeholder') === false): ?>
							<img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" style="width:100%;height:100%;object-fit:cover;object-position:top center;">
						<?php else: ?>
							<svg class="person-silhouette" viewBox="0 0 120 120" fill="none" aria-hidden="true"><circle cx="60" cy="39" r="19" fill="currentColor"/><path d="M18 111c0-22.6 18.8-41 42-41s42 18.4 42 41v9H18v-9Z" fill="currentColor"/></svg>
						<?php endif; ?>
					</span>
					<div class="voice-info">
						<span class="voice-chair"><?php echo esc_html($chair); ?></span>
						<span class="voice-name"><?php the_title(); ?></span>
						<span class="voice-patron"><?php echo wp_kses($patron, array('br' => array())); ?></span>
						<?php if ($posse): ?><span class="voice-posse">Posse: <?php echo esc_html($posse); ?></span><?php endif; ?>
					</div>
				</div>
			</article>
			<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
			</div>
		</div>
		<div class="voices-dots" data-voices-dots></div>
	</div>
</section>

<section class="quote-section">
	<div class="container quote-inner reveal">
		<div class="quote-mark">“</div>
		<blockquote>Prometemos zelar pela língua pátria, usando-a sempre em defesa da paz, da liberdade de expressão do pensamento e da <br><em>igualdade entre os povos.</em></blockquote>
		<p class="quote-attribution">Juramento dos membros fundadores · 26 de maio de 2001</p>
	</div>
</section>

<section class="section" id="sede">
	<div class="container">
		<div class="section-head reveal">
			<div>
				<p class="eyebrow"><svg class="eyebrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20V9l4-3 4 3 4-3 4 3v11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 20h16M9 20v-5h6v5M9 10h.01M15 10h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>A sede</p>
				<h2>Um lugar para a palavra.</h2>
				<p class="sede-lede">Biblioteca, auditório e salas de encontro: um espaço aberto à cidade, onde a literatura acontece durante todo o ano. A sede recebe sessões, lançamentos, rodas de conversa e visitas.</p>
			</div>
			<a class="btn btn-gold" href="<?php echo esc_url(home_url('/contato/')); ?>">Informações de visita <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
		</div>
		<div class="sede-trio reveal" data-sede-gallery>
			<button class="sede-trio-item" type="button" data-slide="0" data-title="A sede" data-description="A casa da Academia Itapetinguense de Letras em Itapetinga: ponto de encontro de escritores, leitores e da memória literária da cidade.">
				<img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/sede.jpg'); ?>" alt="Fachada e salão da sede da Academia" loading="lazy" width="1032" height="774">
				<span class="sede-trio-overlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="m15.5 15.5 5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
			</button>
			<button class="sede-trio-item" type="button" data-slide="1" data-title="Biblioteca" data-description="Acervo de literatura baiana, obras de acadêmicos e doações da comunidade, aberto à consulta e ao encontro com os livros.">
				<img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/biblioteca.jpg'); ?>" alt="Biblioteca da Academia" loading="lazy" width="1599" height="1066">
				<span class="sede-trio-overlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="m15.5 15.5 5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
			</button>
			<button class="sede-trio-item" type="button" data-slide="2" data-title="Auditório" data-description="Sessões solenes, lançamentos e encontros abertos ao público, onde a palavra ganha voz e reúne a comunidade.">
				<img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/auditorio.jpg'); ?>" alt="Auditório da Academia" loading="lazy" width="1032" height="774">
				<span class="sede-trio-overlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="m15.5 15.5 5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
			</button>
		</div>
		<div class="sede-lightbox" data-sede-lightbox role="dialog" aria-modal="true" aria-label="Fotos da sede" hidden>
			<div class="sede-lightbox-backdrop" data-lightbox-close></div>
			<div class="sede-lightbox-inner">
				<button class="sede-lightbox-close" type="button" data-lightbox-close aria-label="Fechar"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 3l10 10M13 3 3 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></button>
				<button class="sede-lightbox-arrow sede-lightbox-prev" type="button" data-lightbox-prev aria-label="Foto anterior"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M14 8H3M7 3.5 2.5 8 7 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
				<figure class="sede-lightbox-figure">
					<img data-lightbox-img src="" alt="">
					<figcaption>
						<span class="sede-lightbox-count" data-lightbox-count></span>
						<h3 data-lightbox-title></h3>
						<p data-lightbox-description></p>
					</figcaption>
				</figure>
				<button class="sede-lightbox-arrow sede-lightbox-next" type="button" data-lightbox-next aria-label="Próxima foto"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
			</div>
		</div>
	</div>
</section>

<?php
$instagram_posts = function_exists( 'ail_get_instagram_posts' ) ? ail_get_instagram_posts( 'academiadeletras.ita', 6 ) : array();
?>
<section class="section">
	<div class="container">
		<div class="insta-head reveal">
			<div>
				<p class="eyebrow"><svg class="eyebrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>Instagram</p>
				<h2>Acompanhe a Academia.</h2>
			</div>
			<a class="btn btn-gold" href="https://www.instagram.com/academiadeletras.ita/" target="_blank" rel="noopener">@academiadeletras.ita <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
		</div>
		<?php if ( ! empty( $instagram_posts ) ) : ?>
			<div class="insta-grid reveal">
				<?php foreach ( $instagram_posts as $post ) : ?>
					<a class="insta-item" href="<?php echo esc_url( $post['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $post['alt'] ); ?>">
						<img src="<?php echo esc_url( $post['image'] ); ?>" alt="<?php echo esc_attr( $post['alt'] ); ?>" loading="lazy" width="600" height="600">
						<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="reveal"><a class="link-arrow" href="https://www.instagram.com/academiadeletras.ita/" target="_blank" rel="noopener">Ver publicações no Instagram <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
