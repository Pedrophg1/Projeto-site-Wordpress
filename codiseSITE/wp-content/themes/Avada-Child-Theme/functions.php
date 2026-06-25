<?php



function theme_enqueue_styles() {

    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'avada-stylesheet' ) );

}

add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );



function avada_lang_setup() {

	$lang = get_stylesheet_directory() . '/languages';

	load_child_theme_textdomain( 'Avada', $lang );

}

add_action( 'after_setup_theme', 'avada_lang_setup' );




add_action( 'avada_after_header_wrapper', 'add_imagem' );
function add_imagem() {
	if ( has_category('Notícias',$post->ID) ) {
	    echo '<div class="testeira"><img src="http://codise.digamais.com/wp-content/uploads/2019/04/testeira-noticias.jpg" alt="Testeita Notícias" /></div>';
	}
}



