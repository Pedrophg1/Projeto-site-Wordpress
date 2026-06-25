<?php
/**
 * Header-3-content template.
 *
 * @author     ThemeFusion
 * @copyright  (c) Copyright by ThemeFusion
 * @link       http://theme-fusion.com
 * @package    Avada
 * @subpackage Core
 * @since      5.1.0
 */

if ( 'v4' !== Avada()->settings->get( 'header_layout' ) && Avada()->settings->get( 'header_position' ) == 'Top' ) {
	return;
}

$header_content_3 = Avada()->settings->get( 'header_v4_content' );

?>

	<!-- Início cezar -->
	<?php

	$content_social = avada_secondary_header_content( 'header_left_content' );
	//$content_2 = avada_secondary_header_content( 'header_right_content' );
	?>

	<div class="fusion-header-content-3-wrapper">
	<?php if ( $content_social ) : ?>
		<div class="fusion-alignleft cezar">
			<?php echo $content_social; // WPCS: XSS ok. ?>
		</div>
	<?php endif; ?>
</div>
