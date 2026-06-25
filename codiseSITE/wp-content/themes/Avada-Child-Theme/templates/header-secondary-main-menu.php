<?php
/**
 * Template for the secondary menu in header.
 *
 * @author     ThemeFusion
 * @copyright  (c) Copyright by ThemeFusion
 * @link       http://theme-fusion.com
 * @package    Avada
 * @subpackage Core
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct script access denied.' );
}
?>

	<!-- Início cezar -->
	<?php

	$content_1 = avada_secondary_header_content( 'header_left_content' );
	$content_2 = avada_secondary_header_content( 'header_right_content' );
	?>

	<div class="fusion-secondary-header cezar">
		<div class="fusion-row">
			<?php if ( $content_1 ) : ?>
				<div class="fusion-alignleft">
					<?php echo $content_1; // WPCS: XSS ok. ?>
				</div>
			<?php endif; ?>
			<?php if ( $content_2 ) : ?>
				<div class="fusion-alignright">
					<?php echo $content_2; // WPCS: XSS ok. ?>
				</div>
			<?php endif; ?>
			<?php get_search_form(); ?>
		</div>
	</div>
	<!-- Fim cezar -->


	<div class="fusion-secondary-main-menu">
		<div class="fusion-row">
			<?php avada_main_menu(); ?>
			<?php avada_mobile_menu_search(); ?>
		</div>
	</div>
</div> <!-- end fusion sticky header wrapper -->
