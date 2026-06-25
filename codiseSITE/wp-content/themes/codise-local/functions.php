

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

function codise_local_header() {
	$nav = array(
		array(
			'label' => 'A CODISE',
			'href'  => home_url( '/a-codise/' ),
			'items' => array(
				array( 'label' => 'Historia', 'href' => home_url( '/historia/' ) ),
				array( 'label' => 'Missao e visao', 'href' => home_url( '/missao-e-visao/' ) ),
				array( 'label' => 'Estrutura administrativa', 'href' => home_url( '/estrutura-administrativa/' ) ),
			),
		),
		array(
			'label' => 'INVESTIDOR',
			'href'  => home_url( '/apoio-ao-investidor/' ),
			'items' => array(
				array( 'label' => 'Por que investir', 'href' => home_url( '/por-que-investir-em-sergipe/' ) ),
				array( 'label' => 'Areas de investimento', 'href' => home_url( '/setores-economicos/' ) ),
				array( 'label' => 'Infraestrutura', 'href' => home_url( '/infraestrutura/' ) ),
			),
		),
		array(
			'label' => 'TRANSPARENCIA',
			'href'  => home_url( '/transparencia/' ),
			'items' => array(
				array( 'label' => 'Atos normativos', 'href' => home_url( '/atos-normativos/' ) ),
				array( 'label' => 'Balancetes', 'href' => home_url( '/balancetes-mensais/' ) ),
				array( 'label' => 'SIC presencial', 'href' => home_url( '/sic-presencial/' ) ),
			),
		),
		array(
			'label' => 'LICITACOES',
			'href'  => home_url( '/licitacoes/' ),
			'items' => array(
				array( 'label' => 'Consulta', 'href' => home_url( '/consulta-de-licitacoes/' ) ),
				array( 'label' => 'Inexigibilidades', 'href' => home_url( '/inexigibilidades/' ) ),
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
				array( 'label' => 'Fale conosco', 'href' => home_url( '/fale-conosco/' ) ),
				array( 'label' => 'Perguntas frequentes', 'href' => home_url( '/perguntas-frequentes/' ) ),
				array( 'label' => 'Acompanhamento', 'href' => home_url( '/acompanhamento-de-solicitacao/' ) ),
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


