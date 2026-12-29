<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#17140f">
	<link rel="icon" href="<?php echo esc_url(AIL_THEME_URI . '/assets/img/favicon.svg'); ?>" type="image/svg+xml">
	<script>document.documentElement.classList.add("js");</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip-link" href="#main">Ir para o conteúdo</a>
<header class="site-header" id="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Academia Itapetinguense de Letras">
			<img class="brand-logo" src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/logo.jpg'); ?>" width="300" height="219" alt="Brasão da Academia Itapetinguense de Letras">
			<span class="brand-text"><strong>Academia Itapetinguense</strong> <span>de Letras</span></span>
		</a>
		<nav class="main-nav" id="main-nav" aria-label="Navegação principal">
			<?php ail_main_menu('primary'); ?>
			<div class="mobile-nav-extra">
				<a class="btn btn-gold" href="<?php echo esc_url(home_url('/contato/')); ?>">Fale conosco <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				<p>Itapetinga · Bahia</p>
			</div>
		</nav>
		<div class="header-actions">
			<button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false" aria-controls="main-nav"><span></span><span></span></button>
		</div>
	</div>
</header>
<main id="main">
