<?php
require dirname( __DIR__ ) . '/wp-load.php';

function codise_directorias_legacy_content() {
	$file = WP_CONTENT_DIR . '/uploads/wpallimport/files/codise.WordPress.2019_05_08.xml';
	if ( ! is_file( $file ) ) {
		return '';
	}

	$xml = file_get_contents( $file );
	if ( false === $xml ) {
		return '';
	}

	$post_id_position = strpos( $xml, '<wp:post_id>1333</wp:post_id>' );
	if ( false === $post_id_position ) {
		return '';
	}

	$item_start = strrpos( substr( $xml, 0, $post_id_position ), '<item>' );
	$item_end = strpos( $xml, '</item>', $post_id_position );
	if ( false === $item_start || false === $item_end ) {
		return '';
	}

	$item = substr( $xml, $item_start, $item_end - $item_start + strlen( '</item>' ) );

	if ( ! preg_match( '/<content:encoded>\s*<!\[CDATA\[(.*?)\]\]>\s*<\/content:encoded>/s', $item, $match ) ) {
		return '';
	}

	$content = trim( $match[1] );
	$content = preg_replace( '/^.*?<p style="font-size: 18px;">/s', '<p class="codise-legacy-intro">', $content );
	$resumo_position = strpos( $content, '<h4>Resumo das Competências designadas a cada unidade</h4>' );
	if ( false !== $resumo_position ) {
		$content = substr( $content, $resumo_position );
	}
	$content = preg_replace( '/<p style="text-align: justify; padding-left: 12px;">&nbsp;<\/p>\s*/', '', $content );
	$content = str_replace( 'margin-bottom: 1 em', 'margin-bottom: 1em', $content );

	return '<section class="codise-competencies-section" data-search-item>'
		. '<div class="section-title codise-subtitle"><span>Competências</span><h2>Resumo das competências</h2><p>Descrições das competências designadas a cada unidade da estrutura administrativa.</p></div>'
		. '<div class="codise-competencies">'
		. $content
		. '</div></section>';
}

$structure_page = get_page_by_path( 'estrutura-administrativa' );

$content = <<<'HTML'
<div class="codise-directory-page">
  <section class="codise-directory-section">
    <h2>Presidência</h2>
    <div class="codise-directory-grid">
      <article class="codise-directory-card">
        <span>GAPRE</span>
        <h3>Gabinete da Presidência</h3>
        <p><strong>Ronaldo Botelho Guimarães</strong></p>
        <p>Diretor Presidente</p>
        <a href="tel:+557932181002">TEL: (79) 3218-1002</a>
      </article>
      <article class="codise-directory-card">
        <span>GAPRE</span>
        <h3>Gabinete da Presidência</h3>
        <p><strong>Dayse Araújo Figueiredo de Gois</strong></p>
        <p>Chefe de Gabinete</p>
        <a href="tel:+557932181004">TEL: (79) 3218-1004</a>
      </article>
    </div>
  </section>

  <section class="codise-directory-section">
    <h2>Diretorias</h2>
    <div class="codise-directory-grid">
      <article class="codise-directory-card">
        <span>DAF</span>
        <h3>Diretoria Administrativa e Financeira</h3>
        <p><strong>Roberto Leite Franco Neto</strong></p>
        <p>Diretor</p>
        <a href="tel:+557932181006">TEL: (79) 3218-1006</a>
      </article>
      <article class="codise-directory-card">
        <span>DTO</span>
        <h3>Diretoria Técnica Operacional</h3>
        <p><strong>Abner Melo Silva</strong></p>
        <p>Diretor</p>
        <a href="tel:+557932181009">TEL: (79) 3218-1009</a>
      </article>
      <article class="codise-directory-card">
        <span>DNN</span>
        <h3>Diretoria de Novos Negócios</h3>
        <p><strong>Carlos Augusto de Albuquerque Moraes Filho</strong></p>
        <p>Diretor</p>
        <a href="tel:+557932181077">TEL: (79) 3218-1077</a>
      </article>
      <article class="codise-directory-card">
        <span>DIJUR</span>
        <h3>Diretoria Jurídica e Estratégica de Processos</h3>
        <p><strong>Luzia Santos Gois</strong></p>
        <p>Diretora</p>
        <a href="tel:+557932181077">TEL: (79) 3218-1077</a>
      </article>
    </div>
  </section>

  <section class="codise-directory-section">
    <h2>Assessorias</h2>
    <div class="codise-directory-grid">
      <article class="codise-directory-card">
        <span>APLAC</span>
        <h3>Assessoria de Planejamento e Coordenação</h3>
        <p><strong>Marcos Nazareno Pacheco Bastos</strong></p>
        <p>Chefe de Assessoria</p>
        <a href="tel:+557932181085">TEL: (79) 3218-1085</a>
      </article>
      <article class="codise-directory-card">
        <span>ASCOI</span>
        <h3>Assessoria de Controle Interno</h3>
        <p><strong>Zarath Machado da Rocha</strong></p>
        <p>Chefe da ASCOI</p>
        <a href="tel:+557932181030">TEL: (79) 3218-1030</a>
      </article>
    </div>
  </section>

  <section class="codise-directory-section">
    <h2>Coordenadorias</h2>
    <div class="codise-directory-grid">
      <article class="codise-directory-card">
        <span>COLIC</span>
        <h3>Coordenadoria de Licitações e Contratos</h3>
        <p><strong>Erica Maisa Lima Poderoso</strong></p>
        <p>Chefe da COLIC</p>
        <a href="tel:+557932181075">TEL: (79) 3218-1075</a>
      </article>
      <article class="codise-directory-card">
        <span>COTIN</span>
        <h3>Coordenadoria de Tecnologia da Informação</h3>
        <p><strong>Francisco Ramos dos Reis Neto</strong></p>
        <p>Chefe da COTIN</p>
        <a href="tel:+557932181022">TEL: (79) 3218-1022</a>
      </article>
      <article class="codise-directory-card">
        <span>COGEI</span>
        <h3>Coordenadoria de Gestão Imobiliária</h3>
        <p><strong>Rita de Cássia Araújo</strong></p>
        <p>Chefe da COGEI</p>
        <a href="tel:+557932181082">TEL: (79) 3218-1082</a>
      </article>
      <article class="codise-directory-card">
        <span>COPLA</span>
        <h3>Coordenadoria de Planejamento</h3>
        <p><strong>Edla Dias da Silva Albuquerque</strong></p>
        <p>Chefe da COPLA</p>
        <a href="tel:+557932181112">TEL: (79) 3218-1112</a>
      </article>
      <article class="codise-directory-card">
        <span>COREM</span>
        <h3>Coordenadoria de Organização e Métodos</h3>
        <p><strong>Iêda Virgínia Gomes Macêdo</strong></p>
        <p>Chefe da COREM</p>
        <a href="tel:+557932181051">TEL: (79) 3218-1051</a>
      </article>
      <article class="codise-directory-card">
        <span>COAUDIN</span>
        <h3>Coordenadoria de Auditoria Interna</h3>
        <a href="tel:+557932181030">TEL: (79) 3218-1030</a>
      </article>
      <article class="codise-directory-card">
        <span>COTCON</span>
        <h3>Coordenadoria de Transparência e Controle</h3>
        <a href="tel:+557932181030">TEL: (79) 3218-1030</a>
      </article>
      <article class="codise-directory-card">
        <span>COPTDI</span>
        <h3>Coordenadoria de Proteção e Tratamento de Dados</h3>
        <p><strong>Michelle Florêncio Vieira dos Santos</strong></p>
        <a href="tel:+557932181030">TEL: (79) 3218-1030</a>
      </article>
      <article class="codise-directory-card">
        <span>COUVIN</span>
        <h3>Coordenadoria de Ouvidoria Interna</h3>
        <p><strong>Camila Santana S. de Menezes</strong></p>
        <p>Ouvidora Setorial Titular</p>
        <p><strong>Jânio Costa Menezes Júnior</strong></p>
        <p>Ouvidor Setorial Substituto</p>
        <a href="tel:+557932181061">TEL: (79) 3218-1061</a>
      </article>
    </div>
  </section>

  <section class="codise-directory-section">
    <h2>Comunicacao</h2>
    <div class="codise-directory-grid">
      <article class="codise-directory-card codise-directory-card-wide">
        <span>ASCOM</span>
        <h3>Assessoria de Comunicação</h3>
        <p>Secretaria de Estado do Desenvolvimento Econômico, da Ciência e Tecnologia (Sedetec)</p>
        <p><strong>Nayara de Arêdes Oliveira</strong></p>
        <p>Coordenadora</p>
        <a href="tel:+557932181122">TEL: (79) 3218-1122</a>
        <p><strong>Alanna Molina</strong></p>
        <p>Repórter</p>
        <a href="tel:+557932181122">TEL: (79) 3218-1122</a>
      </article>
    </div>
  </section>

  <aside class="codise-directory-hours">
    <strong>Horário de atendimento:</strong> 7h às 13h
  </aside>
</div>
HTML;

$content .= codise_directorias_legacy_content();

$page = get_page_by_path( 'estrutura-administrativa/diretorias' );
if ( ! $page ) {
	$page = get_page_by_path( 'diretorias' );
}
if ( ! $page ) {
	$pages = get_posts( array(
		'post_type'      => 'page',
		'name'           => 'diretorias',
		'post_status'    => 'any',
		'posts_per_page' => 1,
	) );
	$page = $pages ? $pages[0] : null;
}
$data = array(
	'post_title'   => 'Diretorias',
	'post_name'    => 'diretorias',
	'post_type'    => 'page',
	'post_status'  => 'publish',
	'post_content' => $content,
	'menu_order'   => 2,
);

if ( $structure_page ) {
	$data['post_parent'] = (int) $structure_page->ID;
}

if ( $page ) {
	$data['ID'] = $page->ID;
	$id = wp_update_post( wp_slash( $data ), true );
} else {
	$id = wp_insert_post( wp_slash( $data ), true );
}

if ( is_wp_error( $id ) ) {
	fwrite( STDERR, $id->get_error_message() . PHP_EOL );
	exit( 1 );
}

update_post_meta( $id, '_codise_page_kind', 'diretorias' );
update_post_meta( $id, '_codise_page_intro', 'Presidência, diretorias, assessorias e coordenadorias da estrutura administrativa da CODISE.' );
delete_post_meta( $id, '_codise_transparency_category' );

flush_rewrite_rules();

echo 'Configured: Diretorias #' . $id . PHP_EOL;
