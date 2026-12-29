<?php
/**
 * Template: Livraria
 * Catálogo de demonstração (mock) — checkout próprio via plugin, sem WooCommerce.
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><span>Livraria</span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow">Livraria</p>
				<h1>Livros que guardam <em>a palavra.</em></h1>
			</div>
			<p class="page-lede">Obras de autoria dos membros da Academia Itapetinguense de Letras: do presidente em exercício aos demais acadêmicos que desejam compartilhar e vender os seus livros.</p>
		</div>
	</div>
</section>

<section class="section" id="catalogo">
	<div class="container">
		<div class="books-grid reveal">
			<article class="book-card">
				<div class="book-cover" aria-hidden="true">
					<span class="book-cover-kicker">Academia Itapetinguense de Letras</span>
					<span class="book-cover-title">Livro 1</span>
					<span class="book-cover-foot">Livraria da AIL</span>
				</div>
				<div class="book-info">
					<p class="eyebrow">Livro 1</p>
					<h3>Livro 1</h3>
					<p>aqui a descricao do livro</p>
					<span class="book-status">Em breve</span>
				</div>
			</article>
			<article class="book-card">
				<div class="book-cover book-cover-alt" aria-hidden="true">
					<span class="book-cover-kicker">Academia Itapetinguense de Letras</span>
					<span class="book-cover-title">Livro 2</span>
					<span class="book-cover-foot">Livraria da AIL</span>
				</div>
				<div class="book-info">
					<p class="eyebrow">Livro 2</p>
					<h3>Livro 2</h3>
					<p>aqui a descricao do livro</p>
					<span class="book-status">Em breve</span>
				</div>
			</article>
			<article class="book-card">
				<div class="book-cover" aria-hidden="true">
					<span class="book-cover-kicker">Academia Itapetinguense de Letras</span>
					<span class="book-cover-title">Livro 3</span>
					<span class="book-cover-foot">Livraria da AIL</span>
				</div>
				<div class="book-info">
					<p class="eyebrow">Livro 3</p>
					<h3>Livro 3</h3>
					<p>aqui a descricao do livro</p>
					<span class="book-status">Em breve</span>
				</div>
			</article>
		</div>
	</div>
</section>

<section class="section section-tight">
	<div class="container">
		<div class="statute-card reveal">
			<div>
				<p class="eyebrow eyebrow-light">Livraria</p>
				<h2>Publique com a Academia.</h2>
				<p>A livraria é um espaço para os livros de autoria dos membros da AIL — do presidente aos demais acadêmicos. Fale com a secretaria para disponibilizar a sua obra.</p>
			</div>
			<div class="statute-actions">
				<a class="btn btn-gold" href="<?php echo esc_url(home_url('/contato/')); ?>">Fale com a secretaria <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				<a class="btn btn-ghost" href="<?php echo esc_url(home_url('/revista-da-academia/')); ?>">Revista da Academia <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
