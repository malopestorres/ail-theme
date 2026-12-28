<?php
/**
 * Template: Acadêmicos
 * 100% fiel ao academicos.html do protótipo (tabs: Atuais, Anteriores, Patronos)
 */
get_header();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><span>Acadêmicos</span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow">Acadêmicos</p>
				<h1>As vozes que sustentam <em>a Academia.</em></h1>
			</div>
			<p class="page-lede">Cada cadeira guarda uma trajetória. Cada patrono, uma linhagem literária.</p>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="tabs" role="tablist" aria-label="Categorias de acadêmicos">
			<button class="tab-btn is-active" type="button" role="tab" id="tab-atuais" aria-controls="atuais" aria-selected="true" data-tab="atuais">Atuais</button>
			<button class="tab-btn" type="button" role="tab" id="tab-anteriores" aria-controls="anteriores" aria-selected="false" tabindex="-1" data-tab="anteriores">Anteriores</button>
			<button class="tab-btn" type="button" role="tab" id="tab-patronos" aria-controls="patronos" aria-selected="false" tabindex="-1" data-tab="patronos">Patronos</button>
		</div>

		<?php
		// Acadêmicos atuais
		$atuais = new WP_Query([
			'post_type'      => 'academicos',
			'meta_query'     => [
				'relation' => 'AND',
				[
					'key'     => '_ail_status',
					'value'   => 'atual',
					'compare' => '=',
				],
			],
			'posts_per_page'   => -1,
			'orderby'          => 'menu_order',
			'order'            => 'ASC',
		]);
		?>
		<div class="tab-panel is-active" id="atuais" role="tabpanel" aria-labelledby="tab-atuais" data-tab-panel="atuais">
			<div class="members-grid">
				<?php if ($atuais->have_posts()): while ($atuais->have_posts()): $atuais->the_post();
					$chair = get_post_meta(get_the_ID(), '_ail_chair', true) ?: '';
					$patron = get_post_meta(get_the_ID(), '_ail_patron', true) ?: '';
					$thumb = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '';
				?>
				<article class="member-card reveal">
					<span class="member-chair"><?php echo esc_html($chair); ?></span>
					<span class="member-silhouette">
						<?php if ($thumb): ?>
							<img class="member-photo" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="1200" height="1500">
						<?php else: ?>
							<svg class="person-silhouette" viewBox="0 0 120 120" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true"><circle cx="60" cy="39" r="19" fill="currentColor"/><path d="M18 111c0-22.6 18.8-41 42-41s42 18.4 42 41v9H18v-9Z" fill="currentColor"/></svg>
						<?php endif; ?>
					</span>
					<h3><?php the_title(); ?></h3>
					<p><?php echo wp_kses($patron, array('br' => array())); ?></p>
					<?php $bio = get_post_meta(get_the_ID(), '_ail_bio', true); if ($bio): ?>
					<button type="button" class="member-bio-btn" data-bio-id="<?php echo esc_attr(get_the_ID()); ?>">Ver biografia <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
					<?php endif; ?>
				</article>
				<?php endwhile; wp_reset_postdata(); endif; ?>
			</div>
			<p class="members-note">A Academia mantém 20 cadeiras vitalícias. A relação é atualizada a cada nova posse, em sessão solene.</p>
		</div>

		<?php
		// Acadêmicos anteriores (in memoriam)
		$anteriores = new WP_Query([
			'post_type'      => 'academicos',
			'meta_query'     => [
				[
					'key'     => '_ail_status',
					'value'   => 'anterior',
					'compare' => '=',
				],
			],
			'posts_per_page'   => -1,
			'orderby'          => 'menu_order',
			'order'            => 'ASC',
		]);
		?>
		<div class="tab-panel" id="anteriores" role="tabpanel" aria-labelledby="tab-anteriores" data-tab-panel="anteriores">
			<div class="members-grid">
				<?php if ($anteriores->have_posts()): while ($anteriores->have_posts()): $anteriores->the_post();
					$chair = get_post_meta(get_the_ID(), '_ail_chair', true) ?: '';
					$patron = get_post_meta(get_the_ID(), '_ail_patron', true) ?: '';
					$thumb = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '';
				?>
				<article class="member-card reveal">
					<span class="member-chair"><?php echo esc_html($chair); ?></span>
					<span class="member-silhouette">
						<?php if ($thumb): ?>
							<img class="member-photo" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="1200" height="1500">
						<?php else: ?>
							<svg class="person-silhouette" viewBox="0 0 120 120" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true"><circle cx="60" cy="39" r="19" fill="currentColor"/><path d="M18 111c0-22.6 18.8-41 42-41s42 18.4 42 41v9H18v-9Z" fill="currentColor"/></svg>
						<?php endif; ?>
					</span>
					<span class="memorial-label">In memoriam</span>
					<h3><?php the_title(); ?></h3>
					<p><?php echo wp_kses($patron, array('br' => array())); ?></p>
					<?php $bio = get_post_meta(get_the_ID(), '_ail_bio', true); if ($bio): ?>
					<button type="button" class="member-bio-btn" data-bio-id="<?php echo esc_attr(get_the_ID()); ?>">Ver biografia <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
					<?php endif; ?>
				</article>
				<?php endwhile; wp_reset_postdata(); endif; ?>
			</div>
			<p class="members-note">Acadêmicos que construíram a história da AIL e permanecem vivos na memória da instituição.</p>
		</div>

		<?php
		// Patronos - usamos os mesmos acadêmicos mas filtrando por patrono, ou um CPT separado
		// Para simplificar, listamos patronos a partir dos metadados dos acadêmicos atuais
		$patronos_lista = [
			['cadeira' => 'Cadeira 01', 'nome' => 'Raul Seixas'],
			['cadeira' => 'Cadeira 03', 'nome' => 'Joaquim Nabuco'],
			['cadeira' => 'Cadeira 04', 'nome' => 'Cora Coralina'],
			['cadeira' => 'Cadeira 05', 'nome' => 'Ruy Barbosa'],
			['cadeira' => 'Cadeira 06', 'nome' => 'Carlos Drummond de Andrade'],
			['cadeira' => 'Cadeira 07', 'nome' => 'Janete Clair'],
			['cadeira' => 'Cadeira 08', 'nome' => 'Camilo de Jesus Lima'],
			['cadeira' => 'Cadeira 09', 'nome' => 'Dias Gomes'],
			['cadeira' => 'Cadeira 10', 'nome' => 'Gregório de Matos'],
			['cadeira' => 'Cadeira 11', 'nome' => 'Vinicius de Moraes'],
			['cadeira' => 'Cadeira 12', 'nome' => 'Castro Alves'],
			['cadeira' => 'Cadeira 13', 'nome' => 'José de Alencar'],
			['cadeira' => 'Cadeira 14', 'nome' => 'Monteiro Lobato'],
			['cadeira' => 'Cadeira 16', 'nome' => 'Ariano Suassuna'],
			['cadeira' => 'Cadeira 17', 'nome' => 'Machado de Assis'],
			['cadeira' => 'Cadeira 18', 'nome' => 'Nélida Piñon'],
			['cadeira' => 'Cadeira 19', 'nome' => 'Mário Quintana'],
			['cadeira' => 'Cadeira 20', 'nome' => 'Glauber Rocha'],
		];
		?>
		<div class="tab-panel" id="patronos" role="tabpanel" aria-labelledby="tab-patronos" data-tab-panel="patronos">
			<div class="patrons-grid">
				<?php foreach ($patronos_lista as $patrono): ?>
				<article class="patron-card reveal">
					<span class="patron-chair"><?php echo esc_html($patrono['cadeira']); ?></span>
					<h3><?php echo esc_html($patrono['nome']); ?></h3>
					<p>Patrono</p>
				</article>
				<?php endforeach; ?>
			</div>
			<p class="members-note">Os patronos dão nome às cadeiras e representam a linhagem literária que a Academia reverencia.</p>
		</div>
	</div>
</section>

<section class="quote-section">
	<div class="container quote-inner reveal">
		<div class="quote-mark">“</div>
		<blockquote>Prometemos zelar pela língua pátria, usando-a sempre em defesa da paz, da liberdade de expressão do pensamento e da <br><em>igualdade entre os povos.</em></blockquote>
		<p class="quote-attribution">Juramento dos membros fundadores · 26 de maio de 2001</p>
	</div>
</section>

<?php
// Biografias cadastradas no meta _ail_bio (carregadas uma única vez para os modais)
$bios = new WP_Query([
	'post_type'      => 'academicos',
	'meta_key'       => '_ail_bio',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
]);
if ($bios->have_posts()):
?>
<div class="bio-transcripts" hidden>
	<?php while ($bios->have_posts()): $bios->the_post(); ?>
	<div id="bio-<?php echo esc_attr(get_the_ID()); ?>">
		<?php echo wp_kses_post(get_post_meta(get_the_ID(), '_ail_bio', true)); ?>
	</div>
	<?php endwhile; wp_reset_postdata(); ?>
</div>
<?php endif; ?>

<div class="audiencia-modal bio-modal" data-bio-modal hidden>
	<div class="audiencia-modal-backdrop" data-bio-close></div>
	<div class="audiencia-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="bio-modal-title">
		<div class="audiencia-modal-head">
			<div>
				<p class="eyebrow">Acadêmico · Biografia</p>
				<h3 id="bio-modal-title"></h3>
			</div>
			<button type="button" class="maps-modal-close" data-bio-close aria-label="Fechar biografia">
				<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 3l10 10M13 3 3 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
			</button>
		</div>
		<div class="audiencia-modal-body" data-bio-body></div>
	</div>
</div>

<?php get_footer(); ?>
