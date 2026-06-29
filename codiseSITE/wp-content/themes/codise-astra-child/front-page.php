<?php
$nav = array(
	array(
		'label' => 'A CODISE',
		'href'  => home_url( '/a-codise/' ),
		'items' => array(
			array( 'label' => 'Historia', 'href' => codise_local_page_by_path( 'historia' ) ),
			array( 'label' => 'Missao e visao', 'href' => codise_local_page_by_path( 'missao-e-visao' ) ),
			array( 'label' => 'Estrutura administrativa', 'href' => codise_local_page_by_path( 'estrutura-administrativa' ) ),
		),
	),
	array(
		'label' => 'INVESTIDOR',
		'href'  => home_url( '/apoio-ao-investidor/' ),
		'items' => array(
			array( 'label' => 'Por que investir', 'href' => codise_local_page_by_path( 'por-que-investir-em-sergipe' ) ),
			array( 'label' => 'Areas de investimento', 'href' => codise_local_page_by_path( 'setores-economicos' ) ),
			array( 'label' => 'Infraestrutura', 'href' => codise_local_page_by_path( 'infraestrutura' ) ),
		),
	),
	array( 'label' => 'NOTICIAS', 'href' => '#noticias', 'items' => array( 'Institucional', 'Eventos', 'Comunicados' ) ),
	array(
		'label' => 'SERVICOS',
		'href'  => home_url( '/servicos/' ),
		'items' => array(
			array( 'label' => 'Fale conosco', 'href' => codise_local_page_by_path( 'fale-conosco' ) ),
			array( 'label' => 'Perguntas frequentes', 'href' => codise_local_page_by_path( 'perguntas-frequentes' ) ),
			array( 'label' => 'Acompanhamento', 'href' => codise_local_page_by_path( 'acompanhamento-de-solicitacao' ) ),
		),
	),
	array(
		'label' => 'TRANSPARENCIA',
		'href'  => home_url( '/transparencia/' ),
		'items' => array(
			array( 'label' => 'Atos normativos', 'href' => codise_local_page_by_path( 'atos-normativos' ) ),
			array( 'label' => 'Balancetes', 'href' => codise_local_page_by_path( 'balancetes-mensais' ) ),
			array( 'label' => 'Relatorios e SIC', 'href' => codise_local_page_by_path( 'relatorio-resumido-da-execucao-orcamentaria' ) ),
		),
	),
	array(
		'label' => 'LICITACOES',
		'href'  => home_url( '/licitacoes/' ),
		'items' => array(
			array( 'label' => 'Consulta', 'href' => codise_local_page_by_path( 'consulta-de-licitacoes' ) ),
			array( 'label' => 'Inexigibilidades', 'href' => codise_local_page_by_path( 'inexigibilidades' ) ),
			array( 'label' => 'Documentos', 'href' => home_url( '/licitacoes/#documentos' ) ),
		),
	),
	array(
		'label' => 'INTRANET',
		'href'  => home_url( '/intranet/' ),
		'items' => array(
			array( 'label' => 'Publicacoes', 'href' => site_url( '/publicacoes/login.php' ) ),
			array( 'label' => 'Protocolos', 'href' => site_url( '/protocolo/protocolo.php' ) ),
			array( 'label' => 'QR', 'href' => site_url( '/QR/get.php' ) ),
		),
	),
);
$banner_codise = content_url('uploads/2019/07/codise-1-940x400.png');
$documents = array(
	array( 'type' => 'PDF', 'title' => 'Regulamento interno de licitacoes e contratos', 'href' => site_url( '/wp-content/uploads/2018/11/Regulamento-Interno-de-Licitações-e-Contratos-CODISE-Final-3.pdf' ) ),
	array( 'type' => 'PDF', 'title' => 'Decreto de criacao da CODISE', 'href' => site_url( '/wp-content/uploads/2018/11/Decreto-3353-76-Criacao-Codise.pdf' ) ),
	array( 'type' => 'PDF', 'title' => 'Estrutura organizacional da CODISE', 'href' => site_url( '/wp-content/uploads/2019/08/RESOLUCAO-CONAD-N_-84-2018-ALTERA-A-ESTRUTURA-ORGANIZACIONAL-DA-CODISE.pdf' ) ),
);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<header class="site-header" id="topo">
		<div class="header-blue">
			<a class="brand" href="#codise" aria-label="Pagina inicial da CODISE">
				<img src="<?php echo esc_url( site_url( '/local/logo_codise_teste.png' ) ); ?>" alt="CODISE Sergipe">
			</a>
			<form class="search-form" role="search">
				<label class="sr-only" for="searchInput">Pesquisar no site</label>
				<input id="searchInput" type="search" placeholder="Pesquise aqui...">
				<button type="submit" aria-label="Pesquisar">⌕</button>
			</form>
			<div class="access-tools" aria-label="Acessibilidade">
				<button type="button" data-font="up">a+</button>
				<button type="button" data-font="reset">a</button>
				<button type="button" data-font="down">a-</button>
			</div>
			<button class="theme-toggle" type="button" aria-label="Alternar tema" aria-pressed="false">☾</button>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mainNav"><span></span><span></span><span></span></button>
		</div>
		<nav id="mainNav" class="main-nav" aria-label="Navegacao principal">
			<?php foreach ( $nav as $item ) : ?>
				<div class="nav-item">
					<a href="<?php echo esc_attr( $item['href'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
					<div class="submenu">
						<?php foreach ( $item['items'] as $child ) : ?>
							<?php
							$child_label = is_array( $child ) ? $child['label'] : $child;
							$child_href  = is_array( $child ) ? $child['href'] : $item['href'];
							?>
							<a href="<?php echo esc_attr( $child_href ); ?>"><?php echo esc_html( $child_label ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</nav>
	</header>

	<main>
		<section class="hero-stage" id="codise" aria-label="Destaques principais">
    <article class="hero-slide hero-slide-main" data-search-item>
        <img 
            class="hero-banner-img"
            src="<?php echo esc_url($banner_codise); ?>" 
            alt="CODISE Sergipe"
        >

        <div class="slide-copy">
            <span>Desenvolvimento industrial</span>

            <h1>CODISE conecta Sergipe a novas oportunidades de investimento</h1>

            <p>
                Banco local gerado a partir do acervo existente, com WordPress funcional e layout adaptado do projeto Angular.
            </p>

            <div class="hero-actions">
                <a class="btn-primary" href="#investidor">Investir em Sergipe</a>
                <a class="btn-ghost" href="#servicos">Acessar serviços</a>
            </div>

            <div class="hero-metrics" aria-label="Indicadores institucionais">
                <strong>50+</strong>
                <span>anos de desenvolvimento</span>

                <strong><?php echo esc_html(wp_count_posts()->publish); ?></strong>
                <span>conteúdos importados</span>
            </div>
        </div>
    </article>
</section>

<div class="banner-modal" id="bannerModal" aria-hidden="true" hidden>
    <button type="button" class="banner-modal-close" aria-label="Fechar">
        ×
    </button>

    <img id="bannerModalImg" alt="Imagem ampliada">
</div>

		<section class="panel-section" id="investidor">
			<div class="section-title">
				<span>Investidor</span>
				<h2>Areas, incentivos e atendimento em uma experiencia mais clara.</h2>
				<p>Uma porta de entrada organizada para empresas que buscam localizacao, infraestrutura, seguranca institucional e acompanhamento tecnico.</p>
			</div>
			<div class="feature-grid">
				<article class="feature-card accent-blue" data-search-item>
					<img src="<?php echo esc_url( site_url( '/wp-content/uploads/2019/07/codise-1-940x400.png' ) ); ?>" alt="CODISE Sergipe">
					<div><h3>Atendimento ao investidor</h3><p>Orientacao para abertura, expansao e instalacao de empresas.</p><a href="#contato">Saiba mais</a></div>
				</article>
				<article class="feature-card accent-cyan" data-search-item>
					<img src="<?php echo esc_url( site_url( '/wp-content/uploads/2019/08/Disttrito-Industrial-SImão-Dias-940x400.jpg' ) ); ?>" alt="Distrito industrial">
					<div><h3>Distritos industriais</h3><p>Mapeamento de areas produtivas e infraestrutura estrategica.</p><a href="#sergipe">Ver areas</a></div>
				</article>
				<article class="feature-card accent-yellow" data-search-item>
					<img src="<?php echo esc_url( site_url( '/wp-content/uploads/2019/08/Codise_site_estrutura-01-940x400.png' ) ); ?>" alt="Estrutura CODISE">
					<div><h3>Projetos estrategicos</h3><p>Suporte a novas cadeias produtivas e oportunidades em Sergipe.</p><a href="#servicos">Explorar</a></div>
				</article>
			</div>
		</section>

		<section class="news-section" id="noticias">
			<div class="section-title">
				<span>Comunicacao</span>
				<h2>Noticias importadas</h2>
				<p>Conteudos recuperados do XML de exportacao do WordPress antigo.</p>
			</div>
			<div class="news-grid">
				<?php
				$news = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'post_status' => 'publish' ) );
				if ( $news->have_posts() ) :
					while ( $news->have_posts() ) : $news->the_post();
						$image = codise_local_post_image_url( get_the_ID(), 'large' );
						?>
						<article class="news-card" data-search-item>
							<img src="<?php echo esc_url( $image ); ?>" alt="<?php the_title_attribute(); ?>">
							<span class="news-tag">CODISE</span>
							<h3><?php the_title(); ?></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<a href="<?php the_permalink(); ?>">Leia mais</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</section>

		<section class="services-panel" id="servicos">
			<div class="section-title"><span>Servicos</span><h2>Canais rapidos</h2></div>
			<div class="services-grid">
				<a href="<?php echo esc_url( site_url( '/protocolo/protocolo.php' ) ); ?>" data-search-item><strong>Portal de Processos</strong><span>01</span></a>
				<a href="<?php echo esc_url( site_url( '/publicacoes/licitacoes_consultas.php' ) ); ?>" data-search-item><strong>Licitacoes</strong><span>02</span></a>
				<a href="#documentos" data-search-item><strong>Contratos</strong><span>03</span></a>
				<a href="#contato" data-search-item><strong>Ouvidoria</strong><span>04</span></a>
				<a href="#transparencia" data-search-item><strong>Dados e Indicadores</strong><span>05</span></a>
				<a href="#documentos" data-search-item><strong>Carta de Servicos</strong><span>06</span></a>
			</div>
		</section>

		<section class="split-section" id="sergipe">
			<div><span class="section-kicker">Conheca Sergipe</span><h2>Localizacao, logistica e ambiente favoravel para novos negocios.</h2></div>
			<p>O estado combina acesso estrategico, vocacao produtiva e programas de incentivo para empresas que buscam crescer com seguranca.</p>
		</section>

		<section class="documents-section" id="documentos">
			<div class="section-title"><span>Acervo existente</span><h2>Documentos em destaque</h2><p>Links apontam para arquivos reais mantidos em <code>wp-content/uploads</code>.</p></div>
			<div class="documents-list">
				<?php foreach ( $documents as $doc ) : ?>
					<article class="document-row" data-search-item>
						<span class="file-type"><?php echo esc_html( $doc['type'] ); ?></span>
						<div><h3><?php echo esc_html( $doc['title'] ); ?></h3><p>Arquivo recuperado do pacote CODISESITE.</p></div>
						<a href="<?php echo esc_url( $doc['href'] ); ?>" target="_blank" rel="noopener">Abrir</a>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="transparency-section" id="transparencia">
			<div class="link-column"><h2>Sistemas</h2><a href="<?php echo esc_url( site_url( '/protocolo/protocolo.php' ) ); ?>">Portal de Processos</a><a href="<?php echo esc_url( site_url( '/publicacoes/licitacoes_consultas.php' ) ); ?>">Licitacoes e contratos</a><a href="#documentos">Documentos institucionais</a><a href="#servicos">Dados e indicadores</a></div>
			<div class="link-column"><h2>Outros links</h2><a href="#contato">Telefones</a><a href="https://www.se.gov.br" target="_blank" rel="noopener">Governo de Sergipe</a><a href="#documentos">Acesso a informacao</a><a href="#transparencia">Transparencia publica</a></div>
			<div class="contact-card" id="contato"><img src="<?php echo esc_url( site_url( '/local/logo_codise_teste.png' ) ); ?>" alt="CODISE Sergipe"><p>Companhia de Desenvolvimento Economico de Sergipe. Desenvolvimento industrial com transparencia, atendimento publico e foco em novos investimentos.</p></div>
		</section>
	</main>

	<?php codise_local_footer(); ?>
	<?php wp_footer(); ?>
</body>
</html>
