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
	?>
	<header class="site-header" id="topo">
		<div class="header-blue">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Pagina inicial da CODISE">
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
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'walker'         => new Codise_Walker_Nav_Menu(),
				) );
			}
			?>
		</nav>
	</header>
	<?php
}

function codise_local_footer_legacy() {
	?>
	<footer class="site-footer">
		<a class="back-top" href="#topo">Voltar ao topo da pagina</a>
		<p>CODISE Sergipe © 2026. WordPress local.</p>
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
				<p><strong>Atualizado em:</strong> 08/06/2026 às 11:05</p>
			</div>

			<div class="footer-contact">
				<h2>Endereço</h2>
				<p>Av. Empresário José Carlos Silva, 4444</p>
				<p>Bairro Inácio Barbosa, Aracaju/SE</p>
				<p>CEP: 49040-850</p>
				<p>CNPJ: 13.146.642/0001-45</p>

				<h2>Central de Atendimento</h2>
				<p>Horário de atendimento:<br><strong>07h às 13h</strong></p>
				<p>Fone: <strong>55 (79) 3218-1000</strong></p>
			</div>

			<div class="footer-useful">
				<h2>Links Úteis</h2>
				<div class="footer-links-grid">
					<a href="https://maps.google.com/?q=Av.+Empres%C3%A1rio+Jos%C3%A9+Carlos+Silva,+4444,+Aracaju" target="_blank" rel="noopener" aria-label="Abrir endereço no mapa"><span class="footer-map-icon">G</span></a>
					<a href="https://www.transparencia.se.gov.br/" target="_blank" rel="noopener" aria-label="Portal da Transparência de Sergipe"><img src="<?php echo esc_url( site_url( '/wp-content/uploads/2019/07/transparencia.jpg' ) ); ?>" alt="Portal da Transparência"></a>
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


class Codise_Walker_Nav_Menu extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( $depth === 0 ) {
			$output .= '<div class="submenu">';
		}
	}
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( $depth === 0 ) {
			$output .= '</div>';
		}
	}
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( $depth === 0 ) {
			$output .= '<div class="nav-item">';
		}
		
		$atts = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target )     ? $item->target     : '';
		$atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';
		$atts['href']   = ! empty( $item->url )        ? $item->url        : '';

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		
		$item_output = '<a' . $attributes . '>';
		$item_output .= $title;
		$item_output .= '</a>';
		
		$output .= $item_output;
	}
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( $depth === 0 ) {
			$output .= '</div>';
		}
	}
}


function codise_local_transparency_grouped_layout() {
    $groups = [
        [
            'title' => 'Diversos',
            'items' => [
                ['title' => 'Acompanhamento de solicitação', 'href' => 'http://edocsergipe.se.gov.br/consultapublica/'],
                ['title' => 'Atos Normativos e Portarias', 'href' => '../atos-normativos-final/'],
                ['title' => 'Carta Anual de Políticas Públicas e Governança Corporativa', 'href' => 'https://codise.se.gov.br/carta-anual-politicas-publicas/'],
                ['title' => 'Carta de Serviços ao Cidadão', 'href' => ' https://codise.se.gov.br/carta-servicos-ao-cidadao/'],
                ['title' => 'Composição dos Conselhos de Administração e Fiscal', 'href' => '../conselho-2025/'],
                ['title' => 'Contratos em vigor', 'href' => 'https://codise.se.gov.br/consulta-de-licitacoes/'],
                ['title' => 'Convênios', 'href' => 'https://codise.se.gov.br/convenios/'],
                ['title' => 'Convocações de Assembleias Gerais', 'href' => 'https://codise.se.gov.br/convocacao-da-assembleia-geral-ordinaria/'],
                ['title' => 'Estrutura Administrativa', 'href' => 'http://codise.se.gov.br/estrutura-administrativa/'],
                ['title' => 'Estatuto Social', 'href' => '../wp-content/uploads/2025/08/ESTATUTO-SOCIAL-JUNTA.pdf'],
                ['title' => 'Perguntas Frequentes', 'href' => '../perguntas-frequentes/'],
                ['title' => 'Registro de competências por setor', 'href' => 'http://codise.se.gov.br/competencias/'],
                ['title' => 'Termos de Anuência e de Adesão', 'href' => 'https://codise.se.gov.br/termos-de-anuencia/'],
                ['title' => 'LGPD', 'href' => 'https://codise.se.gov.br/lgpd/'],
                ['title' => 'PPA', 'href' => 'https://codise.se.gov.br/ppa/'],
                ['title' => 'LDO', 'href' => 'https://codise.se.gov.br/ld/'],
                ['title' => 'LOA', 'href' => 'https://codise.se.gov.br/receita-prevista/'],
                ['title' => 'Comprovantes de Envio para Publicação', 'href' => ' https://codise.se.gov.br/convocacao-ago-codise/'],
                ['title' => 'Fiscais de Contrato', 'href' => ' https://codise.se.gov.br/fiscais-de-contrato/'],
                ['title' => 'Cooperação Técnica', 'href' => 'https://codise.se.gov.br/wp-content/uploads/2026/03/TERMO-DE-COOPERACAO-TECNICA-N-012026.pdf'],
            ]
        ],
        [
            'title' => 'Despesas',
            'items' => [
                ['title' => 'Diárias e Passagens', 'href' => '/passagens-e-diarias/'],
                ['title' => 'Jetons', 'href' => '../relacao-de-jetons/'],
                ['title' => 'Ordem Cronológica dos Pagamentos', 'href' => 'https://www.transparencia.se.gov.br/Despesas/Pagamento?ano=2026&mes=5&orgao=193011&orgaoLabel=CODISE+-+COMPANHIA+DE+DESENVOLVIMENTO+ECONOMICO+DE+SERGIPE'],
                ['title' => 'Empenhos e Pagamentos', 'href' => 'https://www.transparencia.se.gov.br/Despesas/Empenho?ano=2026&mes=5&orgao=193011'],
                ['title' => 'Despesas por Classificação Orçamentária', 'href' => 'https://www.transparencia.se.gov.br/Despesas/ClassificacaoOrcamentaria'],
                ['title' => 'Outras Informações de Despesa', 'href' => 'https://www.transparencia.se.gov.br/Despesas'],
            ]
        ],
        [
            'title' => 'Ouvidoria e Lei de Acesso à Informação (LAI)',
            'items' => [
                ['title' => 'Ouvidoria / E-SIC', 'href' => 'https://www.ouvidoria.se.gov.br/index'],
                ['title' => 'SIC Presencial', 'href' => '../sic-presencial'],
                ['title' => 'Relatórios Estatísticos do e-SIC', 'href' => 'https://codise.se.gov.br/relatorio-estatistico-do-e-sic/'],
            ]
        ],
        [
            'title' => 'Pessoal',
            'items' => [
                ['title' => 'Carga Horária', 'href' => '../wp-content/uploads/2023/04/Carga-horaria-2023.pdf'],
                ['title' => 'Classificação de cargos e salários', 'href' => '../wp-content/uploads/2019/05/Classificação-de-cargos-e-salários-da-Codise-Ocupados-e-Vagos-1.pdf'],
                ['title' => 'Estrutura de Vencimentos de Cargos', 'href' => ' https://www.transparencia.se.gov.br/RecursosHumanos/RemuneracaoServidoresAtivos?ano=2026&mes=5&orgao=197'],
                ['title' => 'Folha de Pagamento', 'href' => 'https://www.transparencia.se.gov.br/RecursosHumanos/RemuneracaoServidoresAtivos'],
                ['title' => 'Tabela de empregos públicos em comissão da CODISE', 'href' => 'https://codise.se.gov.br/tabela-de-empregos-publicos-em-comissao-da-codise/'],
                ['title' => 'Tabela de Funções Gratificadas da Codise', 'href' => 'https://codise.se.gov.br/tabela-de-funcoes-gratificadas-da-codise/'],
                ['title' => 'Tabela Salarial da Codise', 'href' => 'https://codise.se.gov.br/tabela-salarial-da-codise/'],
                ['title' => 'Quitação da Folha de Pagamento', 'href' => '../quitacao-da-folha-de-pagamento-2/'],
                ['title' => 'Concursos', 'href' => ' https://codise.se.gov.br/concursos/'],
                ['title' => 'Estagiários', 'href' => ' ../estagiarios/'],
                ['title' => 'Declaração de igualdade salarial', 'href' => ' https://codise.se.gov.br/declaracao-de-igualdade-salarial/'],
                ['title' => 'Relatório de Transparência e Igualdade Salarial', 'href' => '../relatorio-transparencia-igualdadesalarial'],
            ]
        ],
        [
            'title' => 'Receita',
            'items' => [
                ['title' => 'Receita executada', 'href' => '../receita-executada/'],
                ['title' => 'Receita Mensal', 'href' => 'https://www.transparencia.se.gov.br/Receitas/Prevista?ano=2026&mes=5&orgao=193011'],
                ['title' => 'Receita prevista (LOA)', 'href' => 'https://codise.se.gov.br/receita-prevista/'],
            ]
        ],
        [
            'title' => 'Relatórios',
            'items' => [
                ['title' => 'Balancetes Mensais', 'href' => '../balancetes-mensais/'],
                ['title' => 'Composição do Capital Social da Codise', 'href' => '../wp-content/uploads/2021/07/Composicao-do-Capital-Social-Codise-2020.pdf'],
                ['title' => 'Prestação de Contas Anual', 'href' => '../plano-gestao-contas/'],
                ['title' => 'Relatório Gestão Fiscal', 'href' => '../relatorio-gestao-fiscal/'],
                ['title' => 'Relatório Resumido da Execução Orçamentária', 'href' => '../relatorio-resumido-da-execucao-orcamentaria/'],
            ]
        ],
        [
            'title' => 'Informações Institucionais',
            'items' => [
                ['title' => 'Estrutura Organizacional', 'href' => '../estrutura-administrativa/ '],
                ['title' => 'Competências e/ou Atribuições', 'href' => '../estrutura-administrativa/ '],
                ['title' => 'Responsáveis pela Gestão da Entidade', 'href' => '../estrutura-administrativa/ '],
                ['title' => 'Capital Social', 'href' => '../wp-content/uploads/2023/08/ESTATUTO-SOCIAL-2022-1.pdf'],
                ['title' => 'Redes Sociais', 'href' => 'https://www.instagram.com/codise.se/'],
            ]
        ],
    ];
    ?>
    <div class="codise-transparency-grouped">
        <?php foreach ($groups as $group) : ?>
            <div class="transparency-section">
                <h3 class="transparency-title"><?php echo esc_html($group['title']); ?></h3>
                <div class="transparency-search-bar">
                    <input type="text" placeholder="Search..." class="transparency-search-input">
                    <button class="transparency-search-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14" height="14" fill="#fff"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg>
                    </button>
                </div>
                <div class="transparency-items-grid">
                    <?php foreach ($group['items'] as $item) : ?>
                        <a href="<?php echo esc_url($item['href']); ?>" target="_blank" class="transparency-item">
                            <div class="transparency-icon">
                                <span>i</span>
                            </div>
                            <div class="transparency-item-title">
                                <?php echo esc_html($item['title']); ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <style>
    .codise-transparency-grouped { padding: 2rem 0; }
    .transparency-section { margin-bottom: 3.5rem; }
    .transparency-title { font-size: 1.2rem; font-weight: 700; color: #333; margin-bottom: 0.5rem; font-family: sans-serif; }
    .transparency-search-bar { display: flex; margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem; }
    .transparency-search-input { border: 1px solid #ddd; padding: 0.5rem; font-size: 0.9rem; width: 200px; outline: none; }
    .transparency-search-btn { background: #000; border: none; padding: 0.5rem 0.8rem; cursor: pointer; display: flex; align-items: center; justify-content: center; }
    .transparency-items-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; }
    .transparency-item { display: flex; align-items: flex-start; text-decoration: none; color: #444; transition: opacity 0.2s; }
    .transparency-item:hover { opacity: 0.8; color: #000; }
    .transparency-icon { background: #9ACD32; color: #fff; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-family: serif; font-size: 1.2rem; flex-shrink: 0; margin-right: 1rem; margin-top: 2px; }
    .transparency-item-title { font-size: 0.95rem; line-height: 1.3; font-family: sans-serif; }
    @media (max-width: 1024px) { .transparency-items-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px) { .transparency-items-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .transparency-items-grid { grid-template-columns: 1fr; } }
    </style>
    <?php
}
