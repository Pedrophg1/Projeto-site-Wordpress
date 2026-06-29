

<?php

function codise_local_enqueue_assets() {
	if ( is_admin() ) {
		return;
	}

	wp_enqueue_style(
		'codise-local-layout',
		site_url( '/local/styles.css' ),
		array(),
		'1.0.10'
	);

	wp_enqueue_script(
		'codise-local-main',
		site_url( '/local/main.js' ),
		array(),
		'1.0.1',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'codise_local_enqueue_assets' );

add_theme_support( 'title-tag' );
add_theme_support( 'post-thumbnails' );

function codise_local_last_updated_date_shortcode( $atts ) {
	$modified_time = get_lastpostmodified();

	if ( ! $modified_time ) {
		return '';
	}

	return date( 'd/m/Y \a\s H:i', strtotime( $modified_time ) - ( 3 * HOUR_IN_SECONDS ) );
}
add_shortcode( 'data-atualizada', 'codise_local_last_updated_date_shortcode' );

function codise_local_licitacoes_lista_shortcode() {
	$url = site_url( '/publicacoes/licitacoes_consultas.php' );
	$response = wp_remote_get( $url, array( 'timeout' => 15 ) );

	if ( is_wp_error( $response ) ) {
		return '<p>Nao foi possivel carregar a lista de licitacoes. <a href="' . esc_url( $url ) . '">Acesse o sistema de licitacoes</a>.</p>';
	}

	$body = wp_remote_retrieve_body( $response );
	if ( ! $body ) {
		return '<p>Nao ha licitacoes disponiveis para exibicao no momento. <a href="' . esc_url( $url ) . '">Acesse o sistema de licitacoes</a>.</p>';
	}

	return '<div class="licitacoes-sistema">' . $body . '</div>';
}
add_shortcode( 'licitacoes_lista', 'codise_local_licitacoes_lista_shortcode' );

function codise_local_header() {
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
		array(
			'label' => 'NOTICIAS',
			'href'  => home_url( '/noticias/' ),
			'items' => array(
				array( 'label' => 'Todas as noticias', 'href' => home_url( '/noticias/' ) ),
				array( 'label' => 'Destaques', 'href' => home_url( '/noticias/?categoria=destaque' ) ),
				array( 'label' => 'Curriculos', 'href' => home_url( '/noticias/?categoria=curriculos' ) ),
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
		array(
			'label' => 'SERVICOS',
			'href'  => home_url( '/servicos/' ),
			'items' => array(
				array( 'label' => 'Fale conosco', 'href' => codise_local_page_by_path( 'fale-conosco' ) ),
				array( 'label' => 'Perguntas frequentes', 'href' => codise_local_page_by_path( 'perguntas-frequentes' ) ),
				array( 'label' => 'Acompanhamento', 'href' => codise_local_page_by_path( 'acompanhamento-de-solicitacao' ) ),
			),
		),
	);
	?>
	<header class="site-header" id="topo">
		<div class="header-blue">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Pagina inicial da CODISE">
				<img src="<?php echo esc_url( site_url( '/local/logo_codise_teste.png' ) ); ?>" alt="CODISE Sergipe">
			</a>
			<form class="search-form" role="search">
				<label class="sr-only" for="searchInput">Pesquisar no site</label>
				<input id="searchInput" type="search" placeholder="Pesquise aqui...">
				<button type="submit" aria-label="Pesquisar">âŒ•</button>
			</form>
			<div class="access-tools" aria-label="Acessibilidade">
				<button type="button" data-font="up">a+</button>
				<button type="button" data-font="reset">a</button>
				<button type="button" data-font="down">a-</button>
			</div>
			<button class="theme-toggle" type="button" aria-label="Alternar tema" aria-pressed="false">â˜¾</button>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mainNav"><span></span><span></span><span></span></button>
		</div>
		<nav id="mainNav" class="main-nav" aria-label="Navegacao principal">
			<?php foreach ( $nav as $item ) : ?>
				<div class="nav-item">
					<a href="<?php echo esc_url( $item['href'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
					<div class="submenu">
						<?php foreach ( $item['items'] as $child ) : ?>
							<a href="<?php echo esc_url( $child['href'] ); ?>"><?php echo esc_html( $child['label'] ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</nav>
	</header>
	<?php
}

function codise_local_footer_legacy() {
	?>
	<footer class="site-footer">
		<a class="back-top" href="#topo">Voltar ao topo da pagina</a>
		<p>CODISE Sergipe Â© 2026. WordPress local.</p>
	</footer>
	<?php
}

function codise_local_footer() {
	?>
	<footer class="site-footer">
		<div class="footer-inner">
			<div class="footer-brand-block">
				<div class="footer-logo-panel">
					<img class="footer-codise-logo" src="<?php echo esc_url( site_url( '/wp-content/uploads/2019/07/codise-1.png' ) ); ?>" alt="CODISE">
					<img class="footer-gov-logo" src="<?php echo esc_url( site_url( '/wp-content/uploads/2016/07/logos_governo.png' ) ); ?>" alt="Governo de Sergipe">
					<div class="footer-color-bars" aria-hidden="true"><span></span><span></span><span></span></div>
				</div>
				<p><strong>Atualizado em:</strong> 08/06/2026 Ã s 11:05</p>
			</div>

			<div class="footer-contact">
				<h2>EndereÃ§o</h2>
				<p>Av. EmpresÃ¡rio JosÃ© Carlos Silva, 4444</p>
				<p>Bairro InÃ¡cio Barbosa, Aracaju/SE</p>
				<p>CEP: 49040-850</p>
				<p>CNPJ: 13.146.642/0001-45</p>

				<h2>Central de Atendimento</h2>
				<p>HorÃ¡rio de atendimento:<br><strong>07h Ã s 13h</strong></p>
				<p>Fone: <strong>55 (79) 3218-1000</strong></p>
			</div>

			<div class="footer-useful">
				<h2>Links Ãšteis</h2>
				<div class="footer-links-grid">
					<a href="https://maps.google.com/?q=Av.+Empres%C3%A1rio+Jos%C3%A9+Carlos+Silva,+4444,+Aracaju" target="_blank" rel="noopener" aria-label="Abrir endereÃ§o no mapa"><span class="footer-map-icon">G</span></a>
					<a href="https://www.transparencia.se.gov.br/" target="_blank" rel="noopener" aria-label="Portal da TransparÃªncia de Sergipe"><img src="<?php echo esc_url( site_url( '/wp-content/uploads/2019/07/transparencia.jpg' ) ); ?>" alt="Portal da TransparÃªncia"></a>
					<a href="https://psdi.se.gov.br/" target="_blank" rel="noopener" aria-label="PSDI"><img src="<?php echo esc_url( site_url( '/wp-content/uploads/2017/01/logo_psdi.png' ) ); ?>" alt="PSDI"></a>
					<a href="https://expresso.se.gov.br/" target="_blank" rel="noopener" aria-label="Expresso Sergipe"><img src="<?php echo esc_url( site_url( '/wp-content/uploads/2016/06/icon-expresso.png' ) ); ?>" alt="Expresso"></a>
					<a href="https://edocsergipe.se.gov.br/" target="_blank" rel="noopener" aria-label="e-Doc Sergipe"><img src="<?php echo esc_url( site_url( '/wp-content/uploads/2019/07/edoc.jpg' ) ); ?>" alt="e-Doc"></a>
					<a href="https://www.igesp.se.gov.br/" target="_blank" rel="noopener" aria-label="i-Gesp"><img src="<?php echo esc_url( site_url( '/wp-content/uploads/2019/07/i-gesp.jpg' ) ); ?>" alt="i-Gesp"></a>
				</div>
			</div>
		</div>
	</footer>
	<?php
}

function codise_local_page_by_path( $path ) {
	$page = get_page_by_path( $path );
	if ( ! $page ) {
		$parts = explode( '/', trim( $path, '/' ) );
		$slug = end( $parts );
		$pages = get_posts( array(
			'post_type'      => 'page',
			'name'           => $slug,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
		) );
		$page = $pages ? $pages[0] : null;
	}
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

function codise_local_attachment_url( $attachment_id, $size = 'large' ) {
	if ( ! $attachment_id ) {
		return '';
	}

	$file = get_post_meta( $attachment_id, '_wp_attached_file', true );
	if ( $file ) {
		return content_url( 'uploads/' . ltrim( str_replace( '\\', '/', $file ), '/' ) );
	}

	$url = wp_get_attachment_image_url( $attachment_id, $size );
	if ( $url ) {
		return $url;
	}

	$guid = get_post_field( 'guid', $attachment_id );
	if ( $guid && false !== strpos( $guid, '/wp-content/uploads/' ) ) {
		$path = substr( $guid, strpos( $guid, '/wp-content/uploads/' ) + strlen( '/wp-content/uploads/' ) );
		return content_url( 'uploads/' . ltrim( $path, '/' ) );
	}

	return '';
}

function codise_local_post_image_url( $post_id = 0, $size = 'large' ) {
	$post_id = $post_id ?: get_the_ID();
	$image = codise_local_attachment_url( get_post_thumbnail_id( $post_id ), $size );
	if ( $image ) {
		return $image;
	}

	$image = get_the_post_thumbnail_url( $post_id, $size );
	if ( $image ) {
		return $image;
	}

	$content = get_post_field( 'post_content', $post_id );
	if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $matches ) ) {
		return esc_url_raw( $matches[1] );
	}

	$attachments = get_posts( array(
		'post_type'      => 'attachment',
		'post_parent'    => $post_id,
		'post_mime_type' => 'image',
		'posts_per_page' => 1,
		'post_status'    => 'inherit',
	) );

	if ( $attachments ) {
		$image = codise_local_attachment_url( $attachments[0]->ID, $size );
		if ( $image ) {
			return $image;
		}
	}

	return site_url( '/wp-content/uploads/2019/01/04122018-Visita-Governador-Hydra-940x400.jpeg' );
}

function codise_local_prepare_legacy_content( $content ) {
	$content = preg_replace( '/<span[^>]*class=["\']mce_SELRES_start["\'][^>]*>.*?<\/span>/is', '', (string) $content );
	$content = preg_replace( '/\[\/?fusion[^\]]*\]/i', '', $content );
	$content = preg_replace( '/\[\/?(?:one|two|three|four|five|six)_[^\]]*\]/i', '', $content );
	$content = preg_replace( '/\[[a-z0-9_-]+(?:\s+[^\]]*)?\]\s*\[\/[a-z0-9_-]+\]/i', '', $content );
	$content = str_replace( array( "\r\n", "\r" ), "\n", $content );
	$content = preg_replace( "/\n{3,}/", "\n\n", $content );

	return trim( $content );
}

function codise_local_cards( $items ) {
	?>
	<div class="codise-card-grid">
		<?php foreach ( $items as $item ) : ?>
			<a class="codise-card" href="<?php echo esc_url( $item['href'] ); ?>" data-search-item>
				<span><?php echo esc_html( isset( $item['number'] ) ? $item['number'] : 'COD' ); ?></span>
				<h3><?php echo esc_html( $item['title'] ); ?></h3>
				<p><?php echo esc_html( $item['text'] ); ?></p>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}

function codise_local_child_page_cards( $parent_id, $title = 'Paginas relacionadas' ) {
	$children = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'post_parent'    => $parent_id,
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	) );

	if ( ! $children ) {
		return;
	}

	$items = array();
	$number = 1;
	foreach ( $children as $child ) {
		$intro = get_post_meta( $child->ID, '_codise_page_intro', true );
		if ( ! $intro ) {
			$intro = wp_trim_words( wp_strip_all_tags( $child->post_content ), 18 );
		}
		if ( ! $intro ) {
			$intro = 'Conteudo recuperado do site institucional antigo.';
		}

		$items[] = array(
			'number' => str_pad( (string) $number, 2, '0', STR_PAD_LEFT ),
			'title'  => get_the_title( $child ),
			'text'   => $intro,
			'href'   => get_permalink( $child ),
		);
		$number++;
	}
	?>
	<div class="section-title codise-subtitle">
		<span>Navegacao</span>
		<h2><?php echo esc_html( $title ); ?></h2>
	</div>
	<?php
	codise_local_cards( $items );
}

function codise_local_page_intro_text( $page ) {
	$intro = get_post_meta( $page->ID, '_codise_page_intro', true );
	if ( ! $intro ) {
		$intro = wp_trim_words( wp_strip_all_tags( $page->post_content ), 22 );
	}
	if ( ! $intro ) {
		$children_count = count( get_posts( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_parent'    => $page->ID,
			'posts_per_page' => -1,
			'fields'         => 'ids',
		) ) );
		$intro = $children_count ? $children_count . ' subpastas organizadas nesta area.' : 'Conteudo recuperado do site institucional antigo.';
	}

	return $intro;
}

function codise_local_transparency_tree( $parent_id ) {
	$children = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'post_parent'    => $parent_id,
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	) );

	if ( ! $children ) {
		return;
	}
	?>
	<div class="section-title codise-subtitle">
		<span>Navegacao</span>
		<h2>Pastas e subpastas de Transparencia</h2>
		<p>Conteudo do site antigo reorganizado no layout atual, preservando as categorias e os agrupamentos internos.</p>
	</div>
	<div class="codise-folder-grid">
		<?php foreach ( $children as $index => $child ) : ?>
			<?php
			$grandchildren = get_posts( array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_parent'    => $child->ID,
				'posts_per_page' => -1,
				'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			) );
			?>
			<section class="codise-folder-card" data-search-item>
				<a class="codise-folder-main" href="<?php echo esc_url( get_permalink( $child ) ); ?>">
					<span><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<div>
						<h3><?php echo esc_html( get_the_title( $child ) ); ?></h3>
						<p><?php echo esc_html( codise_local_page_intro_text( $child ) ); ?></p>
					</div>
				</a>
				<?php if ( $grandchildren ) : ?>
					<div class="codise-folder-children">
						<?php foreach ( $grandchildren as $grandchild ) : ?>
							<a href="<?php echo esc_url( get_permalink( $grandchild ) ); ?>">
								<?php echo esc_html( get_the_title( $grandchild ) ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>
	<?php
}

function codise_local_render_news_archive() {
	$category_slug = isset( $_GET['categoria'] ) ? sanitize_title( wp_unslash( $_GET['categoria'] ) ) : '';
	$paged = isset( $_GET['pg'] ) ? max( 1, absint( $_GET['pg'] ) ) : 1;
	$args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( $category_slug ) {
		$args['category_name'] = $category_slug;
	}

	$query = new WP_Query( $args );
	?>
	<div class="section-title">
		<span>Noticias</span>
		<h2><?php echo esc_html( $category_slug ? 'Noticias em ' . ucwords( str_replace( '-', ' ', $category_slug ) ) : 'Todas as noticias' ); ?></h2>
		<p>Publicacoes recuperadas do site antigo e exibidas no layout atual.</p>
	</div>
	<div class="codise-news-filters">
		<a href="<?php echo esc_url( home_url( '/noticias/' ) ); ?>">Todas</a>
		<?php foreach ( get_categories( array( 'hide_empty' => true ) ) as $category ) : ?>
			<a href="<?php echo esc_url( home_url( '/noticias/?categoria=' . $category->slug ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
		<?php endforeach; ?>
	</div>
	<?php if ( $query->have_posts() ) : ?>
		<div class="news-grid codise-news-archive-grid">
			<?php while ( $query->have_posts() ) : ?>
				<?php $query->the_post(); ?>
				<article class="news-card" data-search-item>
					<img src="<?php echo esc_url( codise_local_post_image_url( get_the_ID(), 'medium_large' ) ); ?>" alt="<?php the_title_attribute(); ?>">
					<span class="news-tag"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></span>
					<h3><?php the_title(); ?></h3>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt() ?: wp_strip_all_tags( get_the_content() ), 22 ) ); ?></p>
					<a href="<?php the_permalink(); ?>">Ler noticia</a>
				</article>
			<?php endwhile; ?>
		</div>
		<?php if ( $query->max_num_pages > 1 ) : ?>
			<nav class="codise-pagination" aria-label="Paginacao de noticias">
				<?php if ( $paged > 1 ) : ?>
					<a href="<?php echo esc_url( add_query_arg( array_filter( array( 'categoria' => $category_slug, 'pg' => $paged - 1 ) ), home_url( '/noticias/' ) ) ); ?>">Anterior</a>
				<?php endif; ?>
				<span><?php echo esc_html( $paged . ' de ' . $query->max_num_pages ); ?></span>
				<?php if ( $paged < $query->max_num_pages ) : ?>
					<a href="<?php echo esc_url( add_query_arg( array_filter( array( 'categoria' => $category_slug, 'pg' => $paged + 1 ) ), home_url( '/noticias/' ) ) ); ?>">Proxima</a>
				<?php endif; ?>
			</nav>
		<?php endif; ?>
	<?php else : ?>
		<p>Nenhuma noticia encontrada nesta categoria.</p>
	<?php endif; ?>
	<?php
	wp_reset_postdata();
}

function codise_local_upload_list( $folder, $title ) {
	$dir = WP_CONTENT_DIR . '/uploads/' . trim( $folder, '/' );
	if ( ! is_dir( $dir ) ) {
		return;
	}

	$files = glob( $dir . '/*.*' );
	if ( ! $files ) {
		return;
	}
	?>
	<div class="section-title codise-subtitle" id="documentos">
		<span>Arquivos</span>
		<h2><?php echo esc_html( $title ); ?></h2>
	</div>
	<div class="documents-list">
		<?php foreach ( $files as $file ) : ?>
			<?php
			$name = basename( $file );
			$url  = content_url( 'uploads/' . trim( $folder, '/' ) . '/' . $name );
			$ext  = strtoupper( pathinfo( $name, PATHINFO_EXTENSION ) );
			?>
			<article class="document-row" data-search-item>
				<span class="file-type"><?php echo esc_html( $ext ?: 'DOC' ); ?></span>
				<div>
					<h3><?php echo esc_html( preg_replace( '/[-_]+/', ' ', pathinfo( $name, PATHINFO_FILENAME ) ) ); ?></h3>
					<p><?php echo esc_html( size_format( filesize( $file ) ) ); ?> - arquivo original do CODISESITE</p>
				</div>
				<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">Abrir</a>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
}

function codise_local_document_title( $name ) {
	$title = pathinfo( $name, PATHINFO_FILENAME );
	$title = preg_replace( '/[-_]+/', ' ', $title );
	$title = preg_replace( '/\s+/', ' ', $title );
	return trim( $title );
}

function codise_local_document_matches( $text, $patterns ) {
	foreach ( $patterns as $pattern ) {
		if ( preg_match( $pattern, $text ) ) {
			return true;
		}
	}

	return false;
}

function codise_local_document_period( $text ) {
	$months = array(
		'janeiro' => array( 'number' => 1, 'label' => 'Janeiro' ),
		'jan' => array( 'number' => 1, 'label' => 'Janeiro' ),
		'fevereiro' => array( 'number' => 2, 'label' => 'Fevereiro' ),
		'fev' => array( 'number' => 2, 'label' => 'Fevereiro' ),
		'marco' => array( 'number' => 3, 'label' => 'Marco' ),
		'mar' => array( 'number' => 3, 'label' => 'Marco' ),
		'abril' => array( 'number' => 4, 'label' => 'Abril' ),
		'abr' => array( 'number' => 4, 'label' => 'Abril' ),
		'maio' => array( 'number' => 5, 'label' => 'Maio' ),
		'mai' => array( 'number' => 5, 'label' => 'Maio' ),
		'junho' => array( 'number' => 6, 'label' => 'Junho' ),
		'jun' => array( 'number' => 6, 'label' => 'Junho' ),
		'julho' => array( 'number' => 7, 'label' => 'Julho' ),
		'jul' => array( 'number' => 7, 'label' => 'Julho' ),
		'agosto' => array( 'number' => 8, 'label' => 'Agosto' ),
		'ago' => array( 'number' => 8, 'label' => 'Agosto' ),
		'setembro' => array( 'number' => 9, 'label' => 'Setembro' ),
		'set' => array( 'number' => 9, 'label' => 'Setembro' ),
		'outubro' => array( 'number' => 10, 'label' => 'Outubro' ),
		'out' => array( 'number' => 10, 'label' => 'Outubro' ),
		'novembro' => array( 'number' => 11, 'label' => 'Novembro' ),
		'nov' => array( 'number' => 11, 'label' => 'Novembro' ),
		'dezembro' => array( 'number' => 12, 'label' => 'Dezembro' ),
		'dez' => array( 'number' => 12, 'label' => 'Dezembro' ),
	);
	$year = 0;
	$month = 0;
	$month_label = 'Sem mes';
	$normalized = strtolower( remove_accents( str_replace( array( '-', '_', '.', '/' ), ' ', $text ) ) );

	if ( preg_match( '/\b(20[0-9]{2}|19[0-9]{2})\b/', $normalized, $matches ) ) {
		$year = (int) $matches[1];
	}

	foreach ( $months as $name => $data ) {
		if ( preg_match( '/\b' . preg_quote( $name, '/' ) . '\b/', $normalized ) ) {
			$month = $data['number'];
			$month_label = $data['label'];
			break;
		}
	}

	if ( ! $month ) {
		if ( preg_match( '/\b(0?[1-9]|1[0-2])\s+(20[0-9]{2}|19[0-9]{2})\b/', $normalized, $matches ) ) {
			$month = (int) $matches[1];
			$month_label = codise_local_month_label( $month );
			if ( ! $year ) {
				$year = (int) $matches[2];
			}
		} elseif ( preg_match( '/\b(20[0-9]{2}|19[0-9]{2})\s+(0?[1-9]|1[0-2])\b/', $normalized, $matches ) ) {
			$month = (int) $matches[2];
			$month_label = codise_local_month_label( $month );
			if ( ! $year ) {
				$year = (int) $matches[1];
			}
		}
	}

	return array(
		'year' => $year,
		'year_label' => $year ? (string) $year : 'Sem data',
		'month' => $month,
		'month_label' => $month ? $month_label : 'Sem mes',
	);
}

function codise_local_month_label( $month ) {
	$labels = array(
		1 => 'Janeiro',
		2 => 'Fevereiro',
		3 => 'Marco',
		4 => 'Abril',
		5 => 'Maio',
		6 => 'Junho',
		7 => 'Julho',
		8 => 'Agosto',
		9 => 'Setembro',
		10 => 'Outubro',
		11 => 'Novembro',
		12 => 'Dezembro',
	);

	return isset( $labels[ $month ] ) ? $labels[ $month ] : 'Sem mes';
}

function codise_local_documents_by_period( $documents ) {
	$groups = array();

	foreach ( $documents as $document ) {
		$year_key = $document['period']['year'] ? (string) $document['period']['year'] : 'sem-data';
		$month_key = $document['period']['month'] ? sprintf( '%02d', $document['period']['month'] ) : 'sem-mes';

		if ( ! isset( $groups[ $year_key ] ) ) {
			$groups[ $year_key ] = array(
				'year' => $document['period']['year'],
				'label' => $document['period']['year_label'],
				'months' => array(),
			);
		}

		if ( ! isset( $groups[ $year_key ]['months'][ $month_key ] ) ) {
			$groups[ $year_key ]['months'][ $month_key ] = array(
				'month' => $document['period']['month'],
				'label' => $document['period']['month_label'],
				'items' => array(),
			);
		}

		$groups[ $year_key ]['months'][ $month_key ]['items'][] = $document;
	}

	uasort( $groups, function ( $a, $b ) {
		if ( $b['year'] == $a['year'] ) { return 0; } return ( $b['year'] < $a['year'] ) ? -1 : 1;
	} );

	foreach ( $groups as $year_key => $year_group ) {
		uasort( $groups[ $year_key ]['months'], function ( $a, $b ) {
			if ( $b['month'] == $a['month'] ) { return 0; } return ( $b['month'] < $a['month'] ) ? -1 : 1;
		} );

		foreach ( $groups[ $year_key ]['months'] as $month_key => $month_group ) {
			usort( $groups[ $year_key ]['months'][ $month_key ]['items'], function ( $a, $b ) {
				return strnatcasecmp( $a['title'], $b['title'] );
			} );
		}
	}

	return $groups;
}

function codise_local_transparency_documents( $only_category = '' ) {
	$uploads_dir = WP_CONTENT_DIR . '/uploads';
	if ( ! is_dir( $uploads_dir ) ) {
		return;
	}

	$categories = array(
		'atos-normativos' => array(
			'title'    => 'Atos normativos',
			'intro'    => 'Leis, decretos, resolucoes, estatutos, regimentos e regulamentos.',
			'patterns' => array( '/\bato\b/i', '/n[Â°Âº]/iu', '/resolu/i', '/regimento/i', '/regulamento/i', '/estatuto/i', '/decreto/i', '/\blei\b/i', '/constitu/i', '/escritura/i', '/codigo.*etica/i' ),
			'items'    => array(),
		),
		'balancetes' => array(
			'title'    => 'Balancetes mensais',
			'intro'    => 'Balancetes e demonstrativos contabeis mensais.',
			'patterns' => array( '/balancete/i', '/\bcontabil\b/i' ),
			'items'    => array(),
		),
		'diarias-passagens' => array(
			'title'    => 'Diarias e passagens',
			'intro'    => 'Documentos de viagens, deslocamentos, diarias e passagens.',
			'patterns' => array( '/passagens?/i', '/di[aÃ¡]rias?/iu' ),
			'items'    => array(),
		),
		'receitas-orcamento' => array(
			'title'    => 'Receitas e orcamento',
			'intro'    => 'Receita prevista, receita executada, LOA e demonstrativos orcamentarios.',
			'patterns' => array( '/receita/i', '/\bloa\b/i', '/or[cÃ§]ament/i', '/dota[cÃ§][oÃµ]es/i', '/demonstrativo/i', '/detalhamento/i', '/quadro/i' ),
			'items'    => array(),
		),
		'repasses-pagamentos' => array(
			'title'    => 'Repasses, empenhos e pagamentos',
			'intro'    => 'Registros de repasses, empenhos, pagamentos e transferencias.',
			'patterns' => array( '/repasse/i', '/empenhos?/i', '/pagamentos?/i', '/transfer[eÃª]ncia/i' ),
			'items'    => array(),
		),
		'relatorios-sic' => array(
			'title'    => 'Relatorios, SIC e LAIP',
			'intro'    => 'Relatorios estatisticos e documentos de acesso a informacao.',
			'patterns' => array( '/relat[oÃ³]rio/i', '/\bsic\b/i', '/esic/i', '/\blaip\b/i', '/solicita/i' ),
			'items'    => array(),
		),
		'cargos-salarios' => array(
			'title'    => 'Cargos, salarios e folha',
			'intro'    => 'Classificacao de cargos, tabelas salariais, funcoes e folha de pagamento.',
			'patterns' => array( '/cargos?/i', '/sal[aÃ¡]ri/i', '/salarial/i', '/empregos?/i', '/fun[cÃ§][oÃµ]es?/i', '/gratificad/i', '/carga.*hor/i', '/folha/i' ),
			'items'    => array(),
		),
		'conselho-jetons' => array(
			'title'    => 'Conselho, jetons e governanca',
			'intro'    => 'Composicao de conselho, jetons e documentos de governanca.',
			'patterns' => array( '/conselho/i', '/jetons?/i', '/governan[cÃ§]a/i' ),
			'items'    => array(),
		),
		'licitacoes-contratos' => array(
			'title'    => 'Licitacoes e contratos',
			'intro'    => 'Documentos de licitacao, contratos, anexos e prestacoes relacionadas.',
			'patterns' => array( '/licita/i', '/contratos?/i', '/\btce\b/i', '/\btre\b/i', '/publix/i' ),
			'items'    => array(),
		),
	);

	if ( $only_category && ! isset( $categories[ $only_category ] ) ) {
		return;
	}

	$allowed_extensions = array( 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'xps' );
	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $uploads_dir, FilesystemIterator::SKIP_DOTS )
	);

	foreach ( $iterator as $file ) {
		if ( ! $file->isFile() ) {
			continue;
		}

		$extension = strtolower( pathinfo( $file->getFilename(), PATHINFO_EXTENSION ) );
		if ( ! in_array( $extension, $allowed_extensions, true ) ) {
			continue;
		}

		$relative = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $uploads_dir ) + 1 ) );
		$search_text = str_replace( array( '-', '_' ), ' ', $relative );
		$document = array(
			'name' => $file->getFilename(),
			'title' => codise_local_document_title( $file->getFilename() ),
			'url' => content_url( 'uploads/' . $relative ),
			'ext' => strtoupper( $extension ),
			'size' => size_format( $file->getSize() ),
			'path' => dirname( $relative ),
			'period' => codise_local_document_period( $relative ),
		);

		foreach ( $categories as $key => $category ) {
			if ( codise_local_document_matches( $search_text, $category['patterns'] ) ) {
				$categories[ $key ]['items'][] = $document;
			}
		}
	}

	foreach ( $categories as $key => $category ) {
		usort( $categories[ $key ]['items'], function ( $a, $b ) {
			return strnatcasecmp( $a['title'], $b['title'] );
		} );
	}
	?>
	<div class="section-title codise-subtitle" id="documentos-transparencia">
		<span>Transparencia</span>
		<h2><?php echo esc_html( $only_category ? 'Documentos desta categoria' : 'Documentos por categoria' ); ?></h2>
	</div>
	<div class="codise-document-groups">
		<?php foreach ( $categories as $key => $category ) : ?>
			<?php if ( $only_category && $only_category !== $key ) : ?>
				<?php continue; ?>
			<?php endif; ?>
			<?php if ( empty( $category['items'] ) ) : ?>
				<?php continue; ?>
			<?php endif; ?>
			<section class="codise-document-group" id="<?php echo esc_attr( $key ); ?>" data-search-item>
				<div class="codise-document-heading">
					<div>
						<h2><?php echo esc_html( $category['title'] ); ?></h2>
						<p><?php echo esc_html( $category['intro'] ); ?></p>
					</div>
					<span class="codise-document-count"><?php echo esc_html( count( $category['items'] ) ); ?> arquivos</span>
				</div>
				<div class="codise-timeline codise-timeline-horizontal">
					<?php foreach ( codise_local_documents_by_period( $category['items'] ) as $year_group ) : ?>
						<section class="codise-timeline-year" data-search-item>
							<div class="codise-timeline-year-label"><?php echo esc_html( $year_group['label'] ); ?></div>
							<div class="codise-timeline-track" aria-label="<?php echo esc_attr( 'Linha do tempo de ' . $year_group['label'] ); ?>">
								<?php foreach ( $year_group['months'] as $month_group ) : ?>
									<div class="codise-timeline-item">
										<div class="codise-timeline-marker" aria-hidden="true"></div>
										<div class="codise-timeline-content">
											<div class="codise-timeline-heading">
												<h3><?php echo esc_html( $month_group['label'] ); ?></h3>
												<span><?php echo esc_html( count( $month_group['items'] ) ); ?> arquivos</span>
											</div>
											<div class="codise-timeline-docs">
												<?php foreach ( $month_group['items'] as $document ) : ?>
													<article class="codise-timeline-doc" data-search-item>
														<span class="file-type file-type-small"><?php echo esc_html( $document['ext'] ); ?></span>
														<div>
															<h4><?php echo esc_html( $document['title'] ); ?></h4>
															<p><?php echo esc_html( $document['size'] ); ?> - <?php echo esc_html( $document['path'] ); ?></p>
														</div>
														<a href="<?php echo esc_url( $document['url'] ); ?>" target="_blank" rel="noopener">Abrir</a>
													</article>
												<?php endforeach; ?>
											</div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>
	</div>
	<?php
}

function codise_local_transparency_reference_sections() {
	$sections = array(
		array(
			'title' => 'Acesso a informacao',
			'intro' => 'Canais de consulta, atendimento e acompanhamento das solicitacoes publicas.',
			'items' => array(
				array( 'title' => 'Acompanhamento de solicitacao', 'text' => 'Consulta publica de protocolos e demandas.', 'href' => 'http://edocsergipe.se.gov.br/consultapublica/' ),
				array( 'title' => 'Ouvidoria / E-SIC', 'text' => 'Registro e acompanhamento pelo canal oficial do Estado.', 'href' => 'https://www.ouvidoria.se.gov.br/index' ),
				array( 'title' => 'SIC Presencial', 'text' => 'Orientacoes para atendimento presencial ao cidadao.', 'href' => codise_local_page_by_path( 'sic-presencial' ) ),
				array( 'title' => 'Relatorios Estatisticos do e-SIC', 'text' => 'Indicadores e estatisticas de acesso a informacao.', 'href' => codise_local_page_by_path( 'relatorio-estatistico-do-e-sic' ) ),
				array( 'title' => 'Perguntas Frequentes', 'text' => 'Duvidas recorrentes sobre servicos e transparencia.', 'href' => codise_local_page_by_path( 'perguntas-frequentes' ) ),
			),
		),
		array(
			'title' => 'Institucional e governanca',
			'intro' => 'Documentos institucionais, conselhos, normas internas e estrutura administrativa.',
			'items' => array(
				array( 'title' => 'Atos Normativos e Portarias', 'text' => 'Normas, portarias e atos administrativos.', 'href' => codise_local_page_by_path( 'atos-normativos' ) ),
				array( 'title' => 'Carta Anual de Politicas Publicas e Governanca', 'text' => 'Diretrizes anuais de governanca corporativa.', 'href' => codise_local_page_by_path( 'carta-anual-politicas-publicas' ) ),
				array( 'title' => 'Carta de Servicos ao Cidadao', 'text' => 'Servicos oferecidos e orientacoes ao cidadao.', 'href' => codise_local_page_by_path( 'carta-servicos-ao-cidadao' ) ),
				array( 'title' => 'Conselhos de Administracao e Fiscal', 'text' => 'Composicao dos conselhos e registros relacionados.', 'href' => codise_local_page_by_path( 'conselhos-e-governanca' ) ),
				array( 'title' => 'Convocacoes de Assembleias Gerais', 'text' => 'Editais e registros das assembleias.', 'href' => codise_local_page_by_path( 'convocacao-da-assembleia-geral-ordinaria' ) ),
				array( 'title' => 'Estrutura Administrativa', 'text' => 'Organizacao administrativa da CODISE.', 'href' => codise_local_page_by_path( 'estrutura-administrativa' ) ),
				array( 'title' => 'Registro de competencias por setor', 'text' => 'Competencias e atribuicoes por unidade.', 'href' => codise_local_page_by_path( 'competencias' ) ),
				array( 'title' => 'Estatuto Social', 'text' => 'Documento societario vigente da companhia.', 'href' => 'https://codise.se.gov.br/wp-content/uploads/2025/08/ESTATUTO-SOCIAL-JUNTA.pdf' ),
				array( 'title' => 'LGPD', 'text' => 'Informacoes sobre protecao de dados pessoais.', 'href' => codise_local_page_by_path( 'lgpd' ) ),
			),
		),
		array(
			'title' => 'Licitacoes, contratos e convenios',
			'intro' => 'Contratacoes, fiscais, convenios, termos e documentos de cooperacao.',
			'items' => array(
				array( 'title' => 'Licitacoes', 'text' => 'Consulta aos processos licitatorios.', 'href' => codise_local_page_by_path( 'licitacoes' ) ),
				array( 'title' => 'Contratos em vigor', 'text' => 'Contratos administrativos e documentos relacionados.', 'href' => codise_local_page_by_path( 'consulta-de-licitacoes' ) ),
				array( 'title' => 'Fiscais de Contrato', 'text' => 'Relacao de fiscais responsaveis pelos contratos.', 'href' => codise_local_page_by_path( 'fiscais-de-contrato' ) ),
				array( 'title' => 'Convenios', 'text' => 'Convenios e instrumentos de parceria.', 'href' => codise_local_page_by_path( 'convenios' ) ),
				array( 'title' => 'Termos de Anuencia e de Adesao', 'text' => 'Termos publicados pela CODISE.', 'href' => codise_local_page_by_path( 'termos-de-anuencia' ) ),
				array( 'title' => 'Cooperacao Tecnica', 'text' => 'Termos e documentos de cooperacao tecnica.', 'href' => 'https://codise.se.gov.br/wp-content/uploads/2026/03/TERMO-DE-COOPERACAO-TECNICA-N-012026.pdf' ),
			),
		),
		array(
			'title' => 'Despesas',
			'intro' => 'Consultas de despesas, pagamentos, diarias, passagens e demais registros financeiros.',
			'items' => array(
				array( 'title' => 'Diarias e Passagens', 'text' => 'Registros de deslocamentos, diarias e passagens.', 'href' => codise_local_page_by_path( 'passagens-e-diarias' ) ),
				array( 'title' => 'Jetons', 'text' => 'Relacao de jetons e pagamentos aos conselhos.', 'href' => codise_local_page_by_path( 'relacao-de-jetons' ) ),
				array( 'title' => 'Ordem Cronologica dos Pagamentos', 'text' => 'Consulta no Portal da Transparencia de Sergipe.', 'href' => 'https://www.transparencia.se.gov.br/Despesas/Pagamento?ano=2026&mes=5&orgao=193011&orgaoLabel=CODISE+-+COMPANHIA+DE+DESENVOLVIMENTO+ECONOMICO+DE+SERGIPE' ),
				array( 'title' => 'Empenhos e Pagamentos', 'text' => 'Consulta de empenhos e pagamentos da CODISE.', 'href' => 'https://www.transparencia.se.gov.br/Despesas/Empenho?ano=2026&mes=5&orgao=193011' ),
				array( 'title' => 'Despesas por Classificacao Orcamentaria', 'text' => 'Consulta por classificacao orcamentaria.', 'href' => 'https://www.transparencia.se.gov.br/Despesas/ClassificacaoOrcamentaria' ),
				array( 'title' => 'Outras Informacoes de Despesa', 'text' => 'Demais consultas de despesa no portal estadual.', 'href' => 'https://www.transparencia.se.gov.br/Despesas' ),
			),
		),
		array(
			'title' => 'Pessoal',
			'intro' => 'Folha, cargos, salarios, estagiarios, concursos e informacoes funcionais.',
			'items' => array(
				array( 'title' => 'Carga Horaria', 'text' => 'Documento de carga horaria dos empregados.', 'href' => 'https://codise.se.gov.br/wp-content/uploads/2023/04/Carga-horaria-2023.pdf' ),
				array( 'title' => 'Classificacao de cargos e salarios', 'text' => 'Cargos ocupados, vagos e referencias salariais.', 'href' => codise_local_page_by_path( 'classificacao-de-cargos-e-salarios' ) ),
				array( 'title' => 'Estrutura de Vencimentos de Cargos', 'text' => 'Consulta de remuneracao no portal estadual.', 'href' => 'https://www.transparencia.se.gov.br/RecursosHumanos/RemuneracaoServidoresAtivos?ano=2026&mes=5&orgao=197' ),
				array( 'title' => 'Folha de Pagamento', 'text' => 'Consulta da folha de pagamento no portal estadual.', 'href' => 'https://www.transparencia.se.gov.br/RecursosHumanos/RemuneracaoServidoresAtivos' ),
				array( 'title' => 'Tabela de empregos publicos em comissao', 'text' => 'Empregos publicos em comissao da CODISE.', 'href' => codise_local_page_by_path( 'tabela-de-empregos-publicos-em-comissao-da-codise' ) ),
				array( 'title' => 'Tabela de Funcoes Gratificadas', 'text' => 'Funcoes gratificadas da CODISE.', 'href' => codise_local_page_by_path( 'tabela-de-funcoes-gratificadas-da-codise' ) ),
				array( 'title' => 'Tabela Salarial da Codise', 'text' => 'Tabela salarial publicada pela companhia.', 'href' => codise_local_page_by_path( 'tabela-salarial-da-codise' ) ),
				array( 'title' => 'Quitacao da Folha de Pagamento', 'text' => 'Comprovantes de quitacao da folha.', 'href' => codise_local_page_by_path( 'quitacao-da-folha-de-pagamento-2' ) ),
				array( 'title' => 'Concursos', 'text' => 'Informacoes sobre concursos e selecoes.', 'href' => codise_local_page_by_path( 'concursos' ) ),
				array( 'title' => 'Estagiarios', 'text' => 'Dados e documentos referentes a estagiarios.', 'href' => codise_local_page_by_path( 'estagiarios' ) ),
				array( 'title' => 'Declaracao de igualdade salarial', 'text' => 'Declaracao de igualdade salarial publicada.', 'href' => codise_local_page_by_path( 'declaracao-de-igualdade-salarial' ) ),
				array( 'title' => 'Relatorio de Transparencia e Igualdade Salarial', 'text' => 'Relatorios de transparencia salarial.', 'href' => codise_local_page_by_path( 'relatorio-transparencia-igualdadesalarial' ) ),
			),
		),
		array(
			'title' => 'Receita e planejamento',
			'intro' => 'Planejamento governamental, receitas previstas, executadas e demonstrativos.',
			'items' => array(
				array( 'title' => 'PPA', 'text' => 'Plano Plurianual.', 'href' => codise_local_page_by_path( 'ppa' ) ),
				array( 'title' => 'LDO', 'text' => 'Lei de Diretrizes Orcamentarias.', 'href' => codise_local_page_by_path( 'ld' ) ),
				array( 'title' => 'LOA', 'text' => 'Receita prevista e Lei Orcamentaria Anual.', 'href' => codise_local_page_by_path( 'receita-prevista' ) ),
				array( 'title' => 'Receita Executada', 'text' => 'Registros de execucao da receita.', 'href' => codise_local_page_by_path( 'receita-executada' ) ),
				array( 'title' => 'Receita Mensal', 'text' => 'Consulta mensal no Portal da Transparencia.', 'href' => 'https://www.transparencia.se.gov.br/Receitas/Prevista?ano=2026&mes=5&orgao=193011' ),
			),
		),
		array(
			'title' => 'Relatorios e contas',
			'intro' => 'Balancetes, prestacao de contas e relatorios fiscais e orcamentarios.',
			'items' => array(
				array( 'title' => 'Balancetes Mensais', 'text' => 'Balancetes e demonstrativos contabeis mensais.', 'href' => codise_local_page_by_path( 'balancetes-mensais' ) ),
				array( 'title' => 'Composicao do Capital Social da Codise', 'text' => 'Documento de composicao do capital social.', 'href' => 'https://codise.se.gov.br/wp-content/uploads/2021/07/Composicao-do-Capital-Social-Codise-2020.pdf' ),
				array( 'title' => 'Prestacao de Contas Anual', 'text' => 'Planos, gestao e prestacao anual de contas.', 'href' => codise_local_page_by_path( 'plano-gestao-contas' ) ),
				array( 'title' => 'Relatorio Gestao Fiscal', 'text' => 'Relatorios de gestao fiscal.', 'href' => codise_local_page_by_path( 'relatorio-gestao-fiscal' ) ),
				array( 'title' => 'Relatorio Resumido da Execucao Orcamentaria', 'text' => 'RREO e demonstrativos relacionados.', 'href' => codise_local_page_by_path( 'relatorio-resumido-da-execucao-orcamentaria' ) ),
				array( 'title' => 'Redes Sociais', 'text' => 'Canal institucional no Instagram.', 'href' => 'https://www.instagram.com/codise.se/' ),
			),
		),
	);
	?>
	<div class="section-title codise-subtitle">
		<span>Transparencia</span>
		<h2>Informacoes publicas por assunto</h2>
		<p>Conteudo reorganizado a partir da pagina atualizada da CODISE, mantendo o layout local e os acessos principais da area de transparencia.</p>
	</div>
	<div class="codise-transparency-directory">
		<?php foreach ( $sections as $section_index => $section ) : ?>
			<section class="codise-transparency-group" data-search-item>
				<div class="codise-transparency-heading">
					<span><?php echo esc_html( str_pad( (string) ( $section_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<div>
						<h3><?php echo esc_html( $section['title'] ); ?></h3>
						<p><?php echo esc_html( $section['intro'] ); ?></p>
					</div>
				</div>
				<div class="codise-transparency-links">
					<?php foreach ( $section['items'] as $item_index => $item ) : ?>
						<a href="<?php echo esc_url( $item['href'] ); ?>" data-search-item>
							<span><?php echo esc_html( str_pad( (string) ( $item_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<strong><?php echo esc_html( $item['title'] ); ?></strong>
							<small><?php echo esc_html( $item['text'] ); ?></small>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>
	</div>
	<?php
}

function codise_local_transparency_category_from_slug( $slug ) {
	$map = array(
		'atos-normativos' => 'atos-normativos',
		'balancetes-mensais' => 'balancetes',
		'diarias-e-passagens' => 'diarias-passagens',
		'receita-executada' => 'receitas-orcamento',
		'receitas' => 'receitas-orcamento',
		'registro-de-repasses-ou-transferencia' => 'repasses-pagamentos',
		'repasses' => 'repasses-pagamentos',
		'relatorio-resumido-da-execucao-orcamentaria' => 'relatorios-sic',
		'relatorios-fiscais' => 'relatorios-sic',
		'sic-presencial' => 'relatorios-sic',
		'classificacao-de-cargos-e-salarios' => 'cargos-salarios',
		'cargos-e-salarios' => 'cargos-salarios',
		'jetons-2' => 'conselho-jetons',
		'jetons' => 'conselho-jetons',
		'composicao-do-conselho' => 'conselho-jetons',
		'licitacoes-e-contratos' => 'licitacoes-contratos',
	);

	return isset( $map[ $slug ] ) ? $map[ $slug ] : '';
}


