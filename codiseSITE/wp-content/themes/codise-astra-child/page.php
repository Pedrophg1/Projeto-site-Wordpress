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

			if ( 'transparencia' === $kind ) {
				codise_local_cards( array(
					array( 'number' => '01', 'title' => 'Atos Normativos', 'text' => 'Normas, resolucoes, regimentos, estatutos e documentos institucionais.', 'href' => codise_local_page_by_path( 'atos-normativos' ) ),
					array( 'number' => '02', 'title' => 'Balancetes Mensais', 'text' => 'Balancetes, demonstrativos e publicacoes financeiras.', 'href' => codise_local_page_by_path( 'balancetes-mensais' ) ),
					array( 'number' => '03', 'title' => 'Diarias e Passagens', 'text' => 'Registro de deslocamentos, passagens e prestacao de contas.', 'href' => codise_local_page_by_path( 'diarias-e-passagens' ) ),
					array( 'number' => '04', 'title' => 'Receitas', 'text' => 'Receita prevista, receita executada e pecas orcamentarias.', 'href' => codise_local_page_by_path( 'receita-executada' ) ),
					array( 'number' => '05', 'title' => 'Repasses', 'text' => 'Registro de repasses ou transferencias.', 'href' => codise_local_page_by_path( 'registro-de-repasses-ou-transferencia' ) ),
					array( 'number' => '06', 'title' => 'Relatorios fiscais', 'text' => 'Relatorio de gestao fiscal e execucao orcamentaria.', 'href' => codise_local_page_by_path( 'relatorio-resumido-da-execucao-orcamentaria' ) ),
					array( 'number' => '07', 'title' => 'Cargos e salarios', 'text' => 'Classificacao de cargos, salarios, funcoes e gratificacoes.', 'href' => codise_local_page_by_path( 'classificacao-de-cargos-e-salarios' ) ),
					array( 'number' => '08', 'title' => 'SIC Presencial', 'text' => 'Acesso a informacao e atendimento ao cidadao.', 'href' => codise_local_page_by_path( 'sic-presencial' ) ),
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
