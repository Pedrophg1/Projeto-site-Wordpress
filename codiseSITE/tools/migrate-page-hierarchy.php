<?php
require_once dirname( __DIR__ ) . '/wp-load.php';

if ( ! function_exists( 'get_page_by_path' ) ) {
	fwrite( STDERR, "WordPress nao carregou corretamente.\n" );
	exit( 1 );
}

function codise_migration_page( $slug, $title = '', $content = '' ) {
	global $wpdb;

	$page = get_page_by_path( $slug );
	if ( $page ) {
		return $page;
	}

	$page_id = $wpdb->get_var( $wpdb->prepare(
		"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_name = %s AND post_status <> 'trash' ORDER BY ID ASC LIMIT 1",
		$slug
	) );

	if ( $page_id ) {
		return get_post( $page_id );
	}

	$id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title ?: ucwords( str_replace( '-', ' ', $slug ) ),
		'post_name'    => $slug,
		'post_content' => $content,
	) );

	if ( is_wp_error( $id ) || ! $id ) {
		fwrite( STDERR, "Falha ao criar pagina: {$slug}\n" );
		return null;
	}

	return get_post( $id );
}

function codise_migration_update_page( $slug, $args ) {
	$page = codise_migration_page( $slug, isset( $args['title'] ) ? $args['title'] : '' );
	if ( ! $page ) {
		return false;
	}

	$update = array( 'ID' => $page->ID );
	foreach ( array( 'post_parent', 'menu_order', 'post_title', 'post_content' ) as $field ) {
		if ( array_key_exists( $field, $args ) ) {
			$update[ $field ] = $args[ $field ];
		}
	}

	if ( count( $update ) > 1 ) {
		wp_update_post( $update );
	}

	if ( isset( $args['kind'] ) ) {
		update_post_meta( $page->ID, '_codise_page_kind', $args['kind'] );
	}

	if ( isset( $args['transparency_category'] ) ) {
		update_post_meta( $page->ID, '_codise_transparency_category', $args['transparency_category'] );
	}

	if ( isset( $args['intro'] ) ) {
		update_post_meta( $page->ID, '_codise_page_intro', $args['intro'] );
	}

	return true;
}

$parents = array(
	'a-codise'              => codise_migration_page( 'a-codise', 'A CODISE' ),
	'apoio-ao-investidor'   => codise_migration_page( 'apoio-ao-investidor', 'Apoio ao investidor' ),
	'transparencia'         => codise_migration_page( 'transparencia', 'Transparencia' ),
	'licitacoes'            => codise_migration_page( 'licitacoes', 'Licitacoes' ),
	'servicos'              => codise_migration_page( 'servicos', 'Servicos' ),
	'intranet'              => codise_migration_page( 'intranet', 'Intranet' ),
	'estrutura-administrativa' => codise_migration_page( 'estrutura-administrativa', 'Estrutura Administrativa' ),
);

$top_kinds = array(
	'transparencia' => 'transparencia',
	'licitacoes' => 'licitacoes',
	'servicos' => 'servicos',
	'intranet' => 'intranet',
	'estrutura-administrativa' => 'estrutura',
);

foreach ( $top_kinds as $slug => $kind ) {
	codise_migration_update_page( $slug, array( 'kind' => $kind ) );
}

$groups = array(
	'a-codise' => array(
		array( 'historia', 'Historia' ),
		array( 'missao-e-visao', 'Missao e Visao' ),
		array( 'estrutura-administrativa', 'Estrutura Administrativa' ),
		array( 'companhia-de-desenvolvimento-economico-de-sergipe', 'Companhia de Desenvolvimento Economico de Sergipe' ),
	),
	'apoio-ao-investidor' => array(
		array( 'por-que-investir-em-sergipe', 'Por que investir em Sergipe?' ),
		array( 'setores-economicos', 'Areas de Investimento' ),
		array( 'infraestrutura', 'Infraestrutura' ),
		array( 'localizacao-privilegiada', 'Localizacao Privilegiada' ),
		array( 'sergipe', 'Sergipe' ),
		array( 'mapa', 'Mapa Politico' ),
	),
	'servicos' => array(
		array( 'acompanhamento-de-solicitacao', 'Acompanhamento de Solicitacao' ),
		array( 'fale-conosco', 'Fale Conosco' ),
		array( 'perguntas-frequentes', 'Perguntas Frequentes' ),
		array( 'sic-presencial', 'SIC Presencial' ),
	),
	'intranet' => array(
		array( 'assinatura-codise', 'Assinatura CODISE' ),
	),
	'licitacoes' => array(
		array( 'consulta-de-licitacoes', 'Consulta de Licitacoes' ),
		array( 'inexigibilidades', 'Inexigibilidades' ),
		array( 'licitacoes-e-contratos', 'Licitacoes e Contratos' ),
	),
	'estrutura-administrativa' => array(
		array( 'organograma', 'Organograma', 'organograma' ),
		array( 'diretorias', 'Diretorias', 'diretorias' ),
		array( 'estrutura-de-cargos', 'Estrutura de Cargos' ),
		array( 'composicao-do-conselho', 'Composicao do Conselho' ),
		array( 'jetons-2', 'Jetons' ),
		array( 'atos-normativos', 'Atos Normativos' ),
	),
);

foreach ( $groups as $parent_slug => $children ) {
	$parent = $parents[ $parent_slug ];
	if ( ! $parent ) {
		continue;
	}

	$order = 1;
	foreach ( $children as $child ) {
		$args = array(
			'post_parent' => $parent->ID,
			'menu_order'  => $order,
			'post_title'  => $child[1],
		);
		if ( isset( $child[2] ) ) {
			$args['kind'] = $child[2];
		}
		codise_migration_update_page( $child[0], $args );
		$order++;
	}
}

$transparency_parent = $parents['transparencia'];
$transparency = array(
	array( 'atos-normativos', 'Atos Normativos', 'atos-normativos', 1, array(
		array( 'leis-e-decretos-federais', 'Leis e Decretos Federais' ),
		array( 'leis-e-decretos-estaduais', 'Leis e Decretos Estaduais' ),
		array( 'constituicoes', 'Constituicoes' ),
		array( 'resolucoes-regimentos-regulamentos-e-estatutos', 'Resolucoes, Regimentos, Regulamentos e Estatutos' ),
		array( 'atos-normativos-2018', 'Atos Normativos 2018' ),
		array( 'atos-normativos-2019', 'Atos Normativos 2019' ),
	) ),
	array( 'balancetes-mensais', 'Balancetes Mensais', 'balancetes', 2, array(
		array( 'balancetes-mensais-2018', 'Balancetes Mensais 2018' ),
		array( 'balancetes-mensais-de-2019', 'Balancetes Mensais de 2019' ),
	) ),
	array( 'diarias-e-passagens', 'Diarias e Passagens', 'diarias-passagens', 3, array() ),
	array( 'receita-executada', 'Receitas e Orcamento', 'receitas-orcamento', 4, array(
		array( 'lei-orcamentaria-anual', 'Receita Prevista' ),
		array( 'lei-orcamentaria-anual-2017', 'Lei Orcamentaria Anual 2017' ),
		array( 'loa-2018', 'Lei Orcamentaria Anual 2018' ),
		array( 'lei-orcamentaria-anual-2019', 'Lei Orcamentaria Anual 2019' ),
	) ),
	array( 'registro-de-repasses-ou-transferencia', 'Repasses, Empenhos e Pagamentos', 'repasses-pagamentos', 5, array(
		array( 'ordem-cronologica-dos-empenhos', 'Ordem Cronologica dos Empenhos' ),
		array( 'quitacao-da-folha-de-pagamento', 'Quitacao da Folha de Pagamento' ),
		array( 'quitacao-de-folha-de-pagamento-2017', 'Quitacao da Folha de Pagamento 2018' ),
		array( 'quitacao-da-folha-de-pagamento-2019', 'Quitacao da Folha de Pagamento 2019' ),
	) ),
	array( 'relatorio-resumido-da-execucao-orcamentaria', 'Relatorios Fiscais e SIC', 'relatorios-sic', 6, array(
		array( '1105-2', 'Relatorio Gestao Fiscal' ),
		array( 'teste', 'Solicite qualquer informacao' ),
	) ),
	array( 'classificacao-de-cargos-e-salarios', 'Cargos, Salarios e Folha', 'cargos-salarios', 7, array(
		array( 'empregos-publicos-em-comissao-da-codise', 'Empregos publicos em comissao da CODISE' ),
		array( 'gratificacoes-da-codise', 'Gratificacoes da CODISE' ),
		array( 'estrutura-de-cargos', 'Estrutura de Cargos' ),
	) ),
	array( 'conselho-jetons-governanca', 'Conselho, Jetons e Governanca', 'conselho-jetons', 8, array(
		array( 'composicao-do-conselho', 'Composicao do Conselho' ),
		array( 'composicao-do-conselho-2', 'Composicao do Conselho' ),
		array( 'jetons', 'Composicao do Conselho 2019' ),
		array( 'jetons-2', 'Jetons' ),
		array( 'jetons-2019', 'Jetons 2019' ),
	) ),
	array( 'licitacoes-e-contratos', 'Licitacoes e Contratos', 'licitacoes-contratos', 9, array(
		array( 'consulta-de-licitacoes', 'Consulta de Licitacoes' ),
		array( 'consulta-de-licitacoes-2', 'Consulta de Licitacoes' ),
		array( 'inexigibilidades', 'Inexigibilidades' ),
	) ),
	array( 'lgpd', 'LGPD', 'relatorios-sic', 10, array() ),
	array( 'outros-documentos', 'Outros Documentos', 'atos-normativos', 11, array() ),
);

if ( $transparency_parent ) {
	foreach ( $transparency as $group ) {
		list( $slug, $title, $category, $order, $children ) = $group;
		codise_migration_update_page( $slug, array(
			'post_parent' => $transparency_parent->ID,
			'menu_order' => $order,
			'post_title' => $title,
			'transparency_category' => $category,
		) );

		$group_page = codise_migration_page( $slug );
		if ( ! $group_page ) {
			continue;
		}

		$child_order = 1;
		foreach ( $children as $child ) {
			codise_migration_update_page( $child[0], array(
				'post_parent' => $group_page->ID,
				'menu_order' => $child_order,
				'post_title' => $child[1],
				'transparency_category' => $category,
			) );
			$child_order++;
		}
	}
}

echo "Hierarquia de paginas CODISE migrada.\n";
