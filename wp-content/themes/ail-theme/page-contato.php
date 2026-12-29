<?php
/**
 * Template: Contato
 * 100% fiel ao contato.html do protótipo
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><span>Contato</span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow">Contato</p>
				<h1>Vamos <em>conversar.</em></h1>
			</div>
			<p class="page-lede">Visitas, parcerias, concursos ou simplesmente uma boa conversa sobre literatura. A Academia está de portas abertas.</p>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="contact-layout">
			<div class="contact-copy reveal">
				<p class="eyebrow">Fale conosco</p>
				<h2>Uma casa de <em>palavras.</em></h2>
				<p>Escreva para a Academia, agende uma visita ou proponha uma parceria cultural. Respondemos em até três dias úteis.</p>
				<div class="contact-rows">
					<div class="contact-row">
						<span class="contact-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.5"/></svg></span>
						<div><h3>E-mail</h3><a href="mailto:contato@academiaita.com.br">contato@academiaita.com.br</a></div>
					</div>
					<div class="contact-row">
						<span class="contact-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></span>
						<div><h3>Instagram</h3><a href="https://www.instagram.com/academiadeletras.ita/" target="_blank" rel="noopener">@academiadeletras.ita</a></div>
					</div>
					<div class="contact-row">
						<span class="contact-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="2" y="3" width="20" height="18" rx="4.5" stroke="currentColor" stroke-width="1.5"/><path d="M8 17V7l10 5-10 5Z" fill="currentColor"/></svg></span>
						<div><h3>YouTube</h3><a href="https://www.youtube.com/@academiadeletras" target="_blank" rel="noopener">@academiadeletras</a></div>
					</div>
					<div class="contact-row">
						<span class="contact-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg></span>
						<div><h3>Endereço</h3><p>Sede da Academia · Itapetinga, Bahia</p></div>
					</div>
				</div>
			</div>

			<div class="form-card reveal" data-delay="3">
				<h2>Envie uma mensagem.</h2>
				<p>Preencha os campos abaixo e a secretaria da Academia retornará o contato.</p>
				<form data-demo-form>
					<div class="form-grid">
						<div class="field">
							<label for="nome">Nome</label>
							<input id="nome" name="nome" type="text" autocomplete="name" placeholder="Seu nome" required>
						</div>
						<div class="field">
							<label for="email">E-mail</label>
							<input id="email" name="email" type="email" autocomplete="email" placeholder="voce@email.com" required>
						</div>
						<div class="field field-full">
							<label for="assunto">Assunto</label>
							<select id="assunto" name="assunto">
								<option>Contato geral</option>
								<option>Concursos e editais</option>
								<option>Parcerias e imprensa</option>
								<option>Publicações</option>
							</select>
						</div>
						<div class="field field-full">
							<label for="mensagem">Mensagem</label>
							<textarea id="mensagem" name="mensagem" placeholder="Como podemos ajudar?" required></textarea>
						</div>
					</div>
					<div class="form-actions">
						<button class="btn btn-gold" type="submit">Enviar mensagem <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
					</div>
					<div class="form-success" data-form-success role="status" aria-live="polite">Mensagem registrada. A secretaria da Academia entrará em contato em breve.</div>
				</form>
			</div>
		</div>

		<div class="contact-map reveal">
			<iframe title="Mapa da Academia Itapetinguense de Letras em Itapetinga, Bahia" src="https://www.google.com/maps/embed?pb=!1m3!2m1!1s-15.2462875,-40.2453737!6i17" width="600" height="420" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
			<div class="contact-map-label">
				<p class="eyebrow">Endereço</p>
				<h3>Academia Itapetinguense de Letras</h3>
				<p>R. José Bonifácio, 46 - Centro, Itapetinga - BA, 45700-000</p>
				<button class="btn btn-gold contact-map-btn" type="button" data-map-modal-open>Ver mapa <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
			</div>
		</div>
	</div>
</section>

<div class="maps-modal" data-map-modal role="dialog" aria-modal="true" aria-label="Mapa da Academia no Google Maps" hidden>
	<div class="maps-modal-backdrop" data-map-modal-close></div>
	<div class="maps-modal-dialog">
		<div class="maps-modal-head">
			<div>
				<p class="eyebrow">Localização</p>
				<h3>Academia Itapetinguense de Letras</h3>
				<p>R. José Bonifácio, 46 - Centro, Itapetinga - BA, 45700-000</p>
			</div>
			<button class="maps-modal-close" type="button" data-map-modal-close aria-label="Fechar"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 3l10 10M13 3 3 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></button>
		</div>
		<iframe class="maps-modal-frame" title="Google Maps — R. José Bonifácio, 46 - Centro, Itapetinga - BA" data-map-modal-iframe data-src="https://www.google.com/maps/embed?pb=!1m3!2m1!1s-15.2462875,-40.2453737!6i17" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	</div>
</div>

<?php get_footer(); ?>
