<?php
require dirname( __DIR__ ) . '/wp-load.php';

$pages = array(
	array(
		'title' => 'Transparencia',
		'slug'  => 'transparencia',
		'kind'  => 'transparencia',
		'intro' => 'Acesso organizado aos documentos de prestacao de contas, atos normativos, receitas, despesas, cargos, SIC e demais informacoes publicas.',
		'body'  => '<p>Esta area consolida as informacoes importadas do CODISESITE e os documentos encontrados no acervo local.</p>',
	),
	array(
		'title' => 'Estrutura Administrativa',
		'slug'  => 'estrutura-administrativa',
		'kind'  => 'estrutura',
		'intro' => 'Diretorias, organograma, composicao do conselho, cargos e base normativa da CODISE.',
		'body'  => '<p>Consulte a estrutura administrativa e os documentos relacionados a governanca institucional.</p>',
	),
	array(
		'title' => 'Licitacoes',
		'slug'  => 'licitacoes',
		'kind'  => 'licitacoes',
		'intro' => 'Consultas, contratos, inexigibilidades e documentos de licitacao recuperados do pacote original.',
		'body'  => '<p>A area de licitacoes combina paginas importadas do WordPress com arquivos reais existentes em uploads/licitacoes.</p>',
	),
	array(
		'title' => 'Intranet',
		'slug'  => 'intranet',
		'kind'  => 'intranet',
		'intro' => 'Acesso aos modulos internos preservados do CODISESITE: publicacoes, protocolo e QR.',
		'body'  => '<p>Os sistemas legados foram mantidos como links diretos para facilitar testes locais e futura reestruturacao.</p>',
	),
	array(
		'title' => 'Servicos',
		'slug'  => 'servicos',
		'kind'  => 'servicos',
		'intro' => 'Canais de atendimento, solicitacoes, perguntas frequentes e acesso a informacao.',
		'body'  => '<p>Servicos e canais digitais organizados em uma experiencia visual coerente com o novo portal.</p>',
	),
	array(
		'title' => 'Atos Normativos',
		'slug'  => 'atos-normativos',
		'kind'  => '',
		'category' => 'atos-normativos',
		'intro' => 'Normas, resolucoes, regimentos, estatutos e documentos institucionais.',
		'body'  => '<p>Documentos classificados a partir do acervo local importado do CODISESITE.</p>',
	),
	array(
		'title' => 'Balancetes Mensais',
		'slug'  => 'balancetes-mensais',
		'kind'  => '',
		'category' => 'balancetes',
		'intro' => 'Balancetes e demonstrativos contabeis mensais.',
		'body'  => '<p>Documentos classificados a partir do acervo local importado do CODISESITE.</p>',
	),
	array(
		'title' => 'Diarias e Passagens',
		'slug'  => 'diarias-e-passagens',
		'kind'  => '',
		'category' => 'diarias-passagens',
		'intro' => 'Documentos de viagens, deslocamentos, diarias e passagens.',
		'body'  => '<p>Documentos classificados a partir do acervo local importado do CODISESITE.</p>',
	),
	array(
		'title' => 'Receita Executada',
		'slug'  => 'receita-executada',
		'kind'  => '',
		'category' => 'receitas-orcamento',
		'intro' => 'Receita prevista, receita executada, LOA e demonstrativos orcamentarios.',
		'body'  => '<p>Documentos classificados a partir do acervo local importado do CODISESITE.</p>',
	),
	array(
		'title' => 'Registro de Repasses ou Transferencia',
		'slug'  => 'registro-de-repasses-ou-transferencia',
		'kind'  => '',
		'category' => 'repasses-pagamentos',
		'intro' => 'Registros de repasses, empenhos, pagamentos e transferencias.',
		'body'  => '<p>Documentos classificados a partir do acervo local importado do CODISESITE.</p>',
	),
	array(
		'title' => 'Relatorios Fiscais e SIC',
		'slug'  => 'relatorio-resumido-da-execucao-orcamentaria',
		'kind'  => '',
		'category' => 'relatorios-sic',
		'intro' => 'Relatorios estatisticos, fiscais e documentos de acesso a informacao.',
		'body'  => '<p>Documentos classificados a partir do acervo local importado do CODISESITE.</p>',
	),
	array(
		'title' => 'Classificacao de Cargos e Salarios',
		'slug'  => 'classificacao-de-cargos-e-salarios',
		'kind'  => '',
		'category' => 'cargos-salarios',
		'intro' => 'Classificacao de cargos, tabelas salariais, funcoes e folha de pagamento.',
		'body'  => '<p>Documentos classificados a partir do acervo local importado do CODISESITE.</p>',
	),
	array(
		'title' => 'Conselho, Jetons e Governanca',
		'slug'  => 'conselho-jetons-governanca',
		'kind'  => '',
		'category' => 'conselho-jetons',
		'intro' => 'Composicao de conselho, jetons e documentos de governanca.',
		'body'  => '<p>Documentos classificados a partir do acervo local importado do CODISESITE.</p>',
	),
	array(
		'title' => 'Licitacoes e Contratos',
		'slug'  => 'licitacoes-e-contratos',
		'kind'  => '',
		'category' => 'licitacoes-contratos',
		'intro' => 'Documentos de licitacao, contratos, anexos e prestacoes relacionadas.',
		'body'  => '<p>Documentos classificados a partir do acervo local importado do CODISESITE.</p>',
	),
);

foreach ( $pages as $page ) {
	$post = get_page_by_path( $page['slug'] );

	if ( ! $post && 'estrutura-administrativa' === $page['slug'] ) {
		$post = get_page_by_path( 'diretorias' );
	}

	if ( ! $post && 'licitacoes' === $page['slug'] ) {
		$post = get_page_by_path( 'resolucoes' );
	}

	$data = array(
		'post_title'   => $page['title'],
		'post_name'    => $page['slug'],
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_content' => $page['body'],
	);

	if ( $post ) {
		$data['ID'] = $post->ID;
		$id = wp_update_post( wp_slash( $data ), true );
	} else {
		$id = wp_insert_post( wp_slash( $data ), true );
	}

	if ( is_wp_error( $id ) ) {
		$fallback = get_page_by_path( $page['slug'] );
		if ( ! $fallback ) {
			echo 'Failed: ' . $page['title'] . PHP_EOL;
			continue;
		}
		$id = $fallback->ID;
	}

	update_post_meta( $id, '_codise_page_kind', $page['kind'] );
	update_post_meta( $id, '_codise_page_intro', $page['intro'] );
	if ( ! empty( $page['category'] ) ) {
		update_post_meta( $id, '_codise_transparency_category', $page['category'] );
	} else {
		delete_post_meta( $id, '_codise_transparency_category' );
	}
	echo 'Configured: ' . $page['title'] . ' #' . $id . PHP_EOL;
}

$renames = array(
	'1045-2' => array( 'Consulta de Licitacoes', 'consulta-de-licitacoes' ),
	'teste-2' => array( 'Consulta de Licitacoes', 'consulta-de-licitacoes-2' ),
	'1333-2' => array( 'Diretorias', 'diretorias' ),
	'atos-normativos-2' => array( 'Atos Normativos', 'atos-normativos' ),
	'composicao-do-conselho-2' => array( 'Composicao do Conselho', 'composicao-do-conselho' ),
	'fale-conosco-2' => array( 'Fale Conosco', 'contato' ),
);

foreach ( $renames as $old_slug => $rename ) {
	$post = get_page_by_path( $old_slug );
	if ( ! $post ) {
		continue;
	}
	wp_update_post( array(
		'ID'         => $post->ID,
		'post_title' => $rename[0],
		'post_name'  => $rename[1],
	) );
}

flush_rewrite_rules();
echo "Done\n";
