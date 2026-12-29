<?php
/**
 * Template: A Academia
 * História da fundação, idealizadores e patrono
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><span>A Academia</span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow">A Academia</p>
				<h1>Uma história escrita <em>a muitas mãos.</em></h1>
			</div>
			<p class="page-lede">Fundada em 2000, a Academia Itapetinguense de Letras reúne escritores, leitores e pesquisadores em torno da língua e da memória de Itapetinga.</p>
		</div>
	</div>
</section>

<section class="section" id="sobre">
	<div class="container">
		<div class="split">
			<div class="split-copy reveal">
				<p class="eyebrow">Início da Academia</p>
				<h2>A palavra como patrimônio.</h2>
				<p>A Academia Itapetinguense de Letras nasceu em 20 de fevereiro de 2000, por inspiração de Ramiro Antonio Moreira Oliveira e Valdemar de Souza Ferraz.</p>
				<p>A data oficial para a posse da diretoria da Academia foi no dia 26 de maio de 2001, as 21 horas, no salão de festas do Coroas Country Clube, a Academia Itapetinguense de Letras tornou-se socialmente reconhecida.</p>
				<p>A cerimônia foi oficializada pelo Doutor Ananias Pereira Freire, digníssimo Juiz de Direito da 1ª Vara Cível da Comarca de Itapetinga, que conferiu ao acadêmico Ramiro Antonio Moreira Oliveira o cargo de Presidente, e a todos os onze confrades seus respectivos títulos e responsabilidades. Quando da oportunidade, os membros acadêmicos, solenemente, prestaram o juramento nos seguintes termos: “Prometemos zelar pela língua pátria, usando-a sempre em defesa da paz, da liberdade de expressão do pensamento e da igualdade entre os povos. Que Deus nos ilumine”. Prestado o juramento, o representante do Patrono da Academia, Dr. José Vaz Sampaio Espinheira Filho, com uma brilhante oração, agradeceu a homenagem.</p>
				<p>Cada acadêmico teve a oportunidade de pronunciar-se a respeito de si e do seu Patrono e, de maneira enfática, todos foram calorosamente aplaudidos pelos convidados. Assim, os pronunciamentos tão eloquentes foram consagrados a fazer parte dos anais e arquivos da AIL e do acervo histórico de Itapetinga.</p>
				<p>Desde então, a AIL mantém viva a produção literária de Itapetinga e do sertão baiano — em sessões, publicações, concursos, audiências públicas e encontros abertos à comunidade.</p>
				<a class="link-arrow" href="<?php echo esc_url(home_url('/academicos/')); ?>">Conheça os acadêmicos <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
			<figure class="reveal" data-delay="3">
				<div class="photo-print">
					<img class="photo-print-back" src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/inicio-da-ail.jpg'); ?>" alt="" aria-hidden="true" width="1397" height="736">
					<img class="photo-print-front" src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/inicio-da-ail.jpg'); ?>" alt="Registro do início da Academia Itapetinguense de Letras" width="1397" height="736">
				</div>
				<figcaption class="figure-caption figure-caption-centered">Início da Academia · Itapetinga, Bahia</figcaption>
			</figure>
		</div>
	</div>
</section>

<section class="section section-paper" id="origem">
	<div class="container">
		<div class="section-head reveal">
			<div>
				<p class="eyebrow">Origem</p>
				<h2>Idealizadores <em>e Patrono.</em></h2>
			</div>
		</div>
		<div class="split origin-split">
			<article class="origin-card reveal">
				<div class="figure-frame figure-frame-tall">
					<img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/idealizadores-valdemar-ramiro.jpg'); ?>" alt="Valdemar Ferraz e Ramiro Oliveira, idealizadores da Academia" width="960" height="1049">
				</div>
				<div class="origin-card-body">
					<p class="eyebrow">Idealizadores da Academia</p>
					<h3>Valdemar Ferraz e Ramiro Oliveira</h3>
				</div>
			</article>
			<article class="origin-card reveal" id="patrono" data-delay="2">
				<div class="figure-frame figure-frame-tall">
					<img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/patrono-espinheira.jpg'); ?>" alt="Retrato do Dr. José Vaz Sampaio Espinheira, Patrono da Academia" width="351" height="430">
				</div>
				<div class="origin-card-body">
					<p class="eyebrow">Patrono da Academia</p>
					<h3>Dr. José Vaz Sampaio Espinheira.</h3>
				</div>
			</article>
		</div>
	</div>
</section>

<?php get_footer(); ?>
