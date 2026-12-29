<?php
/**
 * Template: Concursos
 * 100% fiel ao concursos.html do protótipo
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><span>Concursos</span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow">Concursos</p>
				<h1>A nova geração <em>da palavra.</em></h1>
			</div>
			<p class="page-lede">Concursos literários que revelam talentos, movimentam a cena cultural de Itapetinga e aproximam a Academia de novos escritores.</p>
		</div>
	</div>
</section>

<section class="section" id="editais">
	<div class="container">
		<div class="edital-card reveal">
			<div>
				<span class="status-pill is-open">Edital 2027</span>
				<h2>4º Concurso Literário<br><em>Valdemar de Souza Ferraz.</em></h2>
				<p>O 4º Concurso Literário da Academia Itapetinguense de Letras — Concurso Valdemar de Souza Ferraz — é dedicado ao gênero <strong>Contos</strong>, com temática livre e aberto ao público em geral.</p>
				<p>Cada participante poderá inscrever apenas um conto inédito de até duas laudas (formato Word, Arial 12). O texto deve ser enviado em PDF, com pseudônimo, nome do conto e os dados da ficha de inscrição (anexo 1), acompanhado de uma foto digital, para <a href="mailto:concursoail@gmail.com">concursoail@gmail.com</a>.</p>
				<p>A Comissão Organizadora, formada por três pessoas da sociedade civil de Itapetinga, selecionará os 10 melhores textos, que serão publicados no site da AIL junto com a foto do autor. Todos os candidatos receberão certificado de participação, e os três primeiros classificados receberão R$ 500,00, R$ 300,00 e R$ 200,00, respectivamente.</p>
				<div class="edital-actions">
					<a class="btn btn-gold" href="<?php echo esc_url(AIL_THEME_URI . '/assets/files/edital-4-concurso-ail.docx'); ?>" download="Edital_4_Concurso_AIL.docx">Baixar o edital <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 19h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
					<a class="btn btn-outline" href="<?php echo esc_url(home_url('/contato/')); ?>">Tirar dúvidas <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				</div>
			</div>
			<aside class="edital-aside">
				<h3>Datas importantes</h3>
				<div class="edital-step"><span>01</span><p><strong>Inscrições</strong><br>1º/03 a 30/04/2027</p></div>
				<div class="edital-step"><span>02</span><p><strong>Seleção prévia</strong><br>05/05 a 15/05/2027</p></div>
				<div class="edital-step"><span>03</span><p><strong>Vencedores</strong><br>Até 10/06/2027</p></div>
				<div class="edital-step"><span>04</span><p><strong>Premiação</strong><br>Data a divulgar posteriormente</p></div>
			</aside>
		</div>

		<div class="steps" id="edital">
			<div class="step-card reveal">
				<span class="step-num">01</span>
				<h3>Leia o edital</h3>
				<p>Confira as regras, os prazos e os critérios de avaliação antes de enviar seu texto.</p>
			</div>
			<div class="step-card reveal" data-delay="2">
				<span class="step-num">02</span>
				<h3>Envie seu texto</h3>
				<p>Reúna os poemas em um único arquivo, sem identificação no corpo do texto.</p>
			</div>
			<div class="step-card reveal" data-delay="5">
				<span class="step-num">03</span>
				<h3>Acompanhe o resultado</h3>
				<p>Os selecionados serão divulgados no site e convidados para a leitura pública.</p>
			</div>
		</div>
	</div>
</section>

<section class="section section-tight">
	<div class="container">
		<div class="statute-card reveal">
			<div>
				<p class="eyebrow eyebrow-light">Participe</p>
				<h2>A próxima voz pode ser a sua.</h2>
				<p>Acompanhe os editais abertos e as chamadas para publicação. Dúvidas podem ser encaminhadas diretamente à secretaria da Academia.</p>
			</div>
			<div class="statute-actions">
				<a class="btn btn-gold" href="<?php echo esc_url(home_url('/contato/')); ?>">Falar com a Academia <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				<a class="btn btn-ghost" href="<?php echo esc_url(home_url('/revista-da-academia/')); ?>">Ver produções <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
