<?php
$kind = get_post_meta( get_the_ID(), '_codise_page_kind', true );
$transparency_category = get_post_meta( get_the_ID(), '_codise_transparency_category', true );
if ( ! $transparency_category ) {
	$transparency_category = codise_local_transparency_category_from_slug( get_post_field( 'post_name', get_the_ID() ) );
}
$hero_image = site_url( '/wp-content/uploads/2019/08/Disttrito-Industrial-SImão-Dias-940x400.jpg' );

if ( 'transparencia' === $kind || $transparency_category ) {
	$hero_image = site_url( '/wp-content/uploads/2019/08/Codise_site_estrutura-01-940x400.png' );
} elseif ( 'licitacoes' === $kind ) {
	$hero_image = site_url( '/wp-content/uploads/2019/01/04122018-Visita-Governador-Hydra-940x400.jpeg' );
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php codise_local_header(); ?>

	<main>
		<section class="codise-page-hero" style="--page-hero-image: url('<?php echo esc_url( $hero_image ); ?>')">
			<div>
				<span><?php echo esc_html( $kind ? strtoupper( $kind ) : 'CODISE' ); ?></span>
				<h1><?php the_title(); ?></h1>
				<p><?php echo esc_html( get_post_meta( get_the_ID(), '_codise_page_intro', true ) ?: 'Conteudo recuperado do CODISESITE e reorganizado no layout local.' ); ?></p>
			</div>
		</section>

		<section class="documents-section codise-content">
			<?php
			$codise_rendered_content = false;
			while ( have_posts() ) :
				the_post();
				if ( trim( wp_strip_all_tags( get_the_content() ) ) ) :
					$codise_rendered_content = true;
					?>
					<div class="codise-wp-content" data-search-item>
						<?php the_content(); ?>
					</div>
					<?php
				endif;
			endwhile;

			if ( ! $codise_rendered_content && trim( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) ) ) :
				?>
				<div class="codise-wp-content" data-search-item>
					<?php echo apply_filters( 'the_content', get_post_field( 'post_content', get_the_ID() ) ); ?>
				</div>
				<?php
			endif;

			if ( 'transparencia' === $kind ) {				echo '<h2 style="margin-top: 3rem; margin-bottom: 1.5rem; color: var(--codise-primary); font-family: \'Gotham Bold\', sans-serif;">Diversos</h2>';
				codise_local_cards( array(
					array( 'number' => '01', 'title' => 'Acompanhamento de solicitação', 'text' => '', 'href' => 'http://edocsergipe.se.gov.br/consultapublica/' ),
					array( 'number' => '02', 'title' => 'Atos Normativos e Portarias', 'text' => '', 'href' => '../atos-normativos-final/' ),
					array( 'number' => '03', 'title' => 'Carta Anual de Políticas Públicas e Governança Corporativa', 'text' => '', 'href' => 'https://codise.se.gov.br/carta-anual-politicas-publicas/' ),
					array( 'number' => '04', 'title' => 'Carta de Serviços ao Cidadão', 'text' => '', 'href' => ' https://codise.se.gov.br/carta-servicos-ao-cidadao/' ),
					array( 'number' => '05', 'title' => 'Composição dos Conselhos de Administração e Fiscal', 'text' => '', 'href' => '../conselho-2025/' ),
					array( 'number' => '06', 'title' => 'Contratos em vigor', 'text' => '', 'href' => 'https://codise.se.gov.br/consulta-de-licitacoes/' ),
					array( 'number' => '07', 'title' => 'Convênios', 'text' => '', 'href' => 'https://codise.se.gov.br/convenios/' ),
					array( 'number' => '08', 'title' => 'Convocações de Assembleias Gerais', 'text' => '', 'href' => 'https://codise.se.gov.br/convocacao-da-assembleia-geral-ordinaria/' ),
					array( 'number' => '09', 'title' => 'Estrutura Administrativa', 'text' => '', 'href' => 'http://codise.se.gov.br/estrutura-administrativa/' ),
					array( 'number' => '10', 'title' => 'Estatuto Social', 'text' => '', 'href' => '../wp-content/uploads/2025/08/ESTATUTO-SOCIAL-JUNTA.pdf' ),
					array( 'number' => '11', 'title' => 'Perguntas Frequentes', 'text' => '', 'href' => '../perguntas-frequentes/' ),
					array( 'number' => '12', 'title' => 'Registro de competências por setor', 'text' => '', 'href' => 'http://codise.se.gov.br/competencias/' ),
					array( 'number' => '13', 'title' => 'Termos de Anuência e de Adesão', 'text' => '', 'href' => 'https://codise.se.gov.br/termos-de-anuencia/' ),
					array( 'number' => '14', 'title' => 'LGPD', 'text' => '', 'href' => 'https://codise.se.gov.br/lgpd/' ),
					array( 'number' => '15', 'title' => 'PPA', 'text' => '', 'href' => 'https://codise.se.gov.br/ppa/' ),
					array( 'number' => '16', 'title' => 'LDO', 'text' => '', 'href' => 'https://codise.se.gov.br/ld/' ),
					array( 'number' => '17', 'title' => 'LOA', 'text' => '', 'href' => 'https://codise.se.gov.br/receita-prevista/' ),
					array( 'number' => '18', 'title' => 'Comprovantes de Envio para Publicação', 'text' => '', 'href' => ' https://codise.se.gov.br/convocacao-ago-codise/' ),
					array( 'number' => '19', 'title' => 'Fiscais de Contrato', 'text' => '', 'href' => ' https://codise.se.gov.br/fiscais-de-contrato/' ),
					array( 'number' => '20', 'title' => 'Cooperação Técnica', 'text' => '', 'href' => 'https://codise.se.gov.br/wp-content/uploads/2026/03/TERMO-DE-COOPERACAO-TECNICA-N-012026.pdf' )
				) );
				echo '<h2 style="margin-top: 3rem; margin-bottom: 1.5rem; color: var(--codise-primary); font-family: \'Gotham Bold\', sans-serif;">Despesas</h2>';
				codise_local_cards( array(
					array( 'number' => '21', 'title' => 'Diárias e Passagens', 'text' => '', 'href' => '/passagens-e-diarias/' ),
					array( 'number' => '22', 'title' => 'Jetons', 'text' => '', 'href' => '../relacao-de-jetons/' ),
					array( 'number' => '23', 'title' => 'Ordem Cronológica dos Pagamentos', 'text' => '', 'href' => 'https://www.transparencia.se.gov.br/Despesas/Pagamento?ano=2026&mes=5&orgao=193011&orgaoLabel=CODISE+-+COMPANHIA+DE+DESENVOLVIMENTO+ECONOMICO+DE+SERGIPE' ),
					array( 'number' => '24', 'title' => 'Empenhos e Pagamentos', 'text' => '', 'href' => 'https://www.transparencia.se.gov.br/Despesas/Empenho?ano=2026&mes=5&orgao=193011' ),
					array( 'number' => '25', 'title' => 'Despesas por Classificação Orçamentária', 'text' => '', 'href' => 'https://www.transparencia.se.gov.br/Despesas/ClassificacaoOrcamentaria' ),
					array( 'number' => '26', 'title' => 'Outras Informações de Despesa', 'text' => '', 'href' => 'https://www.transparencia.se.gov.br/Despesas' )
				) );
				echo '<h2 style="margin-top: 3rem; margin-bottom: 1.5rem; color: var(--codise-primary); font-family: \'Gotham Bold\', sans-serif;">Ouvidoria e Lei de Acesso à Informação (LAI)</h2>';
				codise_local_cards( array(
					array( 'number' => '27', 'title' => 'Ouvidoria / E-SIC', 'text' => '', 'href' => 'https://www.ouvidoria.se.gov.br/index' ),
					array( 'number' => '28', 'title' => 'SIC Presencial', 'text' => '', 'href' => '../sic-presencial' ),
					array( 'number' => '29', 'title' => 'Relatórios Estatísticos do e-SIC', 'text' => '', 'href' => 'https://codise.se.gov.br/relatorio-estatistico-do-e-sic/' )
				) );
				echo '<h2 style="margin-top: 3rem; margin-bottom: 1.5rem; color: var(--codise-primary); font-family: \'Gotham Bold\', sans-serif;">Pessoal</h2>';
				codise_local_cards( array(
					array( 'number' => '30', 'title' => 'Carga Horária', 'text' => '', 'href' => '../wp-content/uploads/2023/04/Carga-horaria-2023.pdf' ),
					array( 'number' => '31', 'title' => 'Classificação de cargos e salários', 'text' => '', 'href' => '../wp-content/uploads/2019/05/Classificação-de-cargos-e-salários-da-Codise-Ocupados-e-Vagos-1.pdf' ),
					array( 'number' => '32', 'title' => 'Estrutura de Vencimentos de Cargos', 'text' => '', 'href' => ' https://www.transparencia.se.gov.br/RecursosHumanos/RemuneracaoServidoresAtivos?ano=2026&mes=5&orgao=197' ),
					array( 'number' => '33', 'title' => 'Folha de Pagamento', 'text' => '', 'href' => 'https://www.transparencia.se.gov.br/RecursosHumanos/RemuneracaoServidoresAtivos' ),
					array( 'number' => '34', 'title' => 'Tabela de empregos públicos em comissão da CODISE', 'text' => '', 'href' => 'https://codise.se.gov.br/tabela-de-empregos-publicos-em-comissao-da-codise/' ),
					array( 'number' => '35', 'title' => 'Tabela de Funções Gratificadas da Codise', 'text' => '', 'href' => 'https://codise.se.gov.br/tabela-de-funcoes-gratificadas-da-codise/' ),
					array( 'number' => '36', 'title' => 'Tabela Salarial da Codise', 'text' => '', 'href' => 'https://codise.se.gov.br/tabela-salarial-da-codise/' ),
					array( 'number' => '37', 'title' => 'Quitação da Folha de Pagamento', 'text' => '', 'href' => '../quitacao-da-folha-de-pagamento-2/' ),
					array( 'number' => '38', 'title' => 'Concursos', 'text' => '', 'href' => ' https://codise.se.gov.br/concursos/' ),
					array( 'number' => '39', 'title' => 'Estagiários', 'text' => '', 'href' => ' ../estagiarios/' ),
					array( 'number' => '40', 'title' => 'Declaração de igualdade salarial', 'text' => '', 'href' => ' https://codise.se.gov.br/declaracao-de-igualdade-salarial/' ),
					array( 'number' => '41', 'title' => 'Relatório de Transparência e Igualdade Salarial', 'text' => '', 'href' => '../relatorio-transparencia-igualdadesalarial' )
				) );
				echo '<h2 style="margin-top: 3rem; margin-bottom: 1.5rem; color: var(--codise-primary); font-family: \'Gotham Bold\', sans-serif;">Receita</h2>';
				codise_local_cards( array(
					array( 'number' => '42', 'title' => 'Receita executada', 'text' => '', 'href' => '../receita-executada/' ),
					array( 'number' => '43', 'title' => 'Receita Mensal', 'text' => '', 'href' => 'https://www.transparencia.se.gov.br/Receitas/Prevista?ano=2026&mes=5&orgao=193011' ),
					array( 'number' => '44', 'title' => 'Receita prevista (LOA)', 'text' => '', 'href' => 'https://codise.se.gov.br/receita-prevista/' )
				) );
				echo '<h2 style="margin-top: 3rem; margin-bottom: 1.5rem; color: var(--codise-primary); font-family: \'Gotham Bold\', sans-serif;">Relatórios</h2>';
				codise_local_cards( array(
					array( 'number' => '45', 'title' => 'Balancetes Mensais', 'text' => '', 'href' => '../balancetes-mensais/' ),
					array( 'number' => '46', 'title' => 'Composição do Capital Social da Codise', 'text' => '', 'href' => '../wp-content/uploads/2021/07/Composicao-do-Capital-Social-Codise-2020.pdf' ),
					array( 'number' => '47', 'title' => 'Prestação de Contas Anual', 'text' => '', 'href' => '../plano-gestao-contas/' ),
					array( 'number' => '48', 'title' => 'Relatório Gestão Fiscal', 'text' => '', 'href' => '../relatorio-gestao-fiscal/' ),
					array( 'number' => '49', 'title' => 'Relatório Resumido da Execução Orçamentária', 'text' => '', 'href' => '../relatorio-resumido-da-execucao-orcamentaria/' )
				) );
				echo '<h2 style="margin-top: 3rem; margin-bottom: 1.5rem; color: var(--codise-primary); font-family: \'Gotham Bold\', sans-serif;">Informações Institucionais</h2>';
				codise_local_cards( array(
					array( 'number' => '50', 'title' => 'Estrutura Organizacional', 'text' => '', 'href' => '../estrutura-administrativa/ ' ),
					array( 'number' => '51', 'title' => 'Competências e/ou Atribuições', 'text' => '', 'href' => '../estrutura-administrativa/ ' ),
					array( 'number' => '52', 'title' => 'Responsáveis pela Gestão da Entidade', 'text' => '', 'href' => '../estrutura-administrativa/ ' ),
					array( 'number' => '53', 'title' => 'Capital Social', 'text' => '', 'href' => '../wp-content/uploads/2023/08/ESTATUTO-SOCIAL-2022-1.pdf' ),
					array( 'number' => '54', 'title' => 'Redes Sociais', 'text' => '', 'href' => 'https://www.instagram.com/codise.se/' )
				) );
			} elseif ( $transparency_category ) {
				codise_local_transparency_documents( $transparency_category );
			} elseif ( 'estrutura' === $kind ) {
				codise_local_cards( array(
					array( 'number' => '01', 'title' => 'Organograma', 'text' => 'Representacao visual da estrutura institucional.', 'href' => codise_local_page_by_path( 'organograma' ) ),
					array( 'number' => '02', 'title' => 'Diretorias', 'text' => 'Estrutura administrativa e competencias.', 'href' => codise_local_page_by_path( 'diretorias' ) ),
					array( 'number' => '03', 'title' => 'Estrutura de cargos', 'text' => 'Cargos, empregos publicos e funcoes.', 'href' => codise_local_page_by_path( 'estrutura-de-cargos' ) ),
					array( 'number' => '04', 'title' => 'Conselho', 'text' => 'Composicao do conselho e informacoes relacionadas.', 'href' => codise_local_page_by_path( 'composicao-do-conselho' ) ),
					array( 'number' => '05', 'title' => 'Jetons', 'text' => 'Registros de jetons e remuneracao de conselhos.', 'href' => codise_local_page_by_path( 'jetons-2' ) ),
					array( 'number' => '06', 'title' => 'Atos normativos', 'text' => 'Base normativa da organizacao interna.', 'href' => codise_local_page_by_path( 'atos-normativos' ) ),
				) );
			} elseif ( 'licitacoes' === $kind ) {
				codise_local_cards( array(
					array( 'number' => '01', 'title' => 'Consulta de Licitacoes', 'text' => 'Pagina importada de consulta de processos licitatorios.', 'href' => codise_local_page_by_path( 'consulta-de-licitacoes' ) ),
					array( 'number' => '02', 'title' => 'Inexigibilidades', 'text' => 'Consultas de inexigibilidades e documentos relacionados.', 'href' => codise_local_page_by_path( 'inexigibilidades' ) ),
					array( 'number' => '03', 'title' => 'Contratos', 'text' => 'Contratos, aditivos, apostilamentos e anexos.', 'href' => site_url( '/publicacoes/contrato.php' ) ),
					array( 'number' => '04', 'title' => 'Modulo legado', 'text' => 'Sistema antigo de publicacoes administrativas.', 'href' => site_url( '/publicacoes/login.php' ) ),
				) );
				codise_local_upload_list( 'licitacoes', 'Documentos de licitacoes encontrados no pacote' );
			} elseif ( 'intranet' === $kind ) {
				codise_local_cards( array(
					array( 'number' => '01', 'title' => 'Publicacoes', 'text' => 'Login do modulo legado de publicacoes.', 'href' => site_url( '/publicacoes/login.php' ) ),
					array( 'number' => '02', 'title' => 'Protocolos', 'text' => 'Sistema legado de protocolo e acompanhamento.', 'href' => site_url( '/protocolo/protocolo.php' ) ),
					array( 'number' => '03', 'title' => 'Consulta de protocolo', 'text' => 'Consulta publica de protocolo.', 'href' => site_url( '/protocolo/consultar.php' ) ),
					array( 'number' => '04', 'title' => 'QR', 'text' => 'Modulo QR recuperado do pacote original.', 'href' => site_url( '/QR/get.php' ) ),
				) );
			} elseif ( 'servicos' === $kind ) {
				codise_local_cards( array(
					array( 'number' => '01', 'title' => 'Acompanhamento de solicitacao', 'text' => 'Acompanhe solicitacoes e demandas.', 'href' => codise_local_page_by_path( 'acompanhamento-de-solicitacao' ) ),
					array( 'number' => '02', 'title' => 'Fale conosco', 'text' => 'Canais de atendimento institucional.', 'href' => codise_local_page_by_path( 'fale-conosco' ) ),
					array( 'number' => '03', 'title' => 'Perguntas frequentes', 'text' => 'Duvidas recorrentes e orientacoes.', 'href' => codise_local_page_by_path( 'perguntas-frequentes' ) ),
					array( 'number' => '04', 'title' => 'SIC presencial', 'text' => 'Servico de informacao ao cidadao.', 'href' => codise_local_page_by_path( 'sic-presencial' ) ),
				) );
			}
			?>
		</section>
	</main>

	<?php codise_local_footer(); ?>
	<?php wp_footer(); ?>
</body>
</html>
