<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'upload_mimes',
	function ( $mimes ) {
		$mimes['vcf'] = 'text/vcard';
		return $mimes;
	}
);

add_filter(
	'pre_get_avatar_data',
	function ( $args, $id_or_email ) {
		if ( ! is_numeric( $id_or_email ) || ! empty( $args['url'] ) || empty( $args['class'] ) || ! get_site_icon_url() ) {
			return $args;
		}

		$classes = is_array( $args['class'] ) ? $args['class'] : preg_split( '/\s+/', $args['class'] );
		if ( in_array( 'wp-block-avatar__image', $classes, true ) ) {
			$args['default'] = '404';
		}

		return $args;
	},
	100,
	2
);

add_filter(
	'render_block_core/avatar',
	function ( $content, $block, $instance ) {
		if ( isset( $instance->context['commentId'] ) || ! ( $icon = get_site_icon_url( 96 ) ) ) {
			return $content;
		}

		$processor = new WP_HTML_Tag_Processor( $content );
		if ( ! $processor->next_tag( array( 'tag_name' => 'img', 'class_name' => 'wp-block-avatar__image' ) ) ) {
			return $content;
		}

		$src = $processor->get_attribute( 'src' );
		if ( ! is_string( $src ) || 'secure.gravatar.com' !== wp_parse_url( $src, PHP_URL_HOST ) ) {
			return $content;
		}

		$processor->set_attribute( 'data-avatar-fallback', $icon );
		return $processor->get_updated_html();
	},
	10,
	3
);

add_filter(
	'render_block_core/breadcrumbs',
	function ( $block_content ) {
		if ( ! shortcode_exists( 'rank_math_breadcrumb' ) ) {
			return $block_content;
		}

		return do_shortcode( '[rank_math_breadcrumb]' );
	}
);

add_filter(
	'block_core_breadcrumbs_items',
	function ( $items ) {
		if ( ! $items ) {
			return $items;
		}

		$last = array_key_last( $items );
		$items[ $last ]['label'] = wp_trim_words( $items[ $last ]['label'], 7, '…' );
		return $items;
	},
	20
);

add_filter(
	'rank_math/frontend/breadcrumb/html',
	function ( $html, $crumbs ) {
		if ( ! $crumbs ) {
			return $html;
		}

		$processor = new WP_HTML_Tag_Processor( $html );
		if ( ! $processor->next_tag( array( 'tag_name' => 'span', 'class_name' => 'last' ) ) ) {
			$processor = new WP_HTML_Tag_Processor( $html );
			$found     = false;
			while ( $processor->next_tag( 'a' ) ) {
				$processor->set_bookmark( 'last-link' );
				$found = true;
			}
			if ( ! $found || ! $processor->seek( 'last-link' ) ) {
				return $html;
			}
		}

		$last = end( $crumbs );
		if ( $processor->next_token() && '#text' === $processor->get_token_type() && isset( $last[0] ) ) {
			$text = $processor->get_modifiable_text();
			if ( $text === html_entity_decode( $last[0], ENT_QUOTES | ENT_HTML5, get_bloginfo( 'charset' ) ) ) {
				$processor->set_modifiable_text( wp_trim_words( $text, 7, '…' ) );
			}
		}
		return $processor->get_updated_html();
	},
	10,
	2
);

// Agrega un filtro para el bloque de consulta de WordPress
// que muestra los posts relacionados en la página de un post y los filtra por categorías
add_filter('render_block_data', function ($parsed_block) {
    if (
        is_single() &&
        isset($parsed_block['blockName']) &&
        $parsed_block['blockName'] === 'core/query' &&
        isset($parsed_block['attrs']['className']) &&
        strpos($parsed_block['attrs']['className'], 'is-style-is-related-posts') !== false
    ) {
        $category_ids = wp_get_post_categories(get_the_ID());

        if (!empty($category_ids)) {
            $parsed_block['attrs']['query']['categoryIds'] = $category_ids;
            $parsed_block['attrs']['query']['exclude'] = [get_the_ID()];
            $parsed_block['attrs']['query']['sticky'] = '';
            $parsed_block['attrs']['query']['perPage'] = 6;
        }
    }

    return $parsed_block;
});

add_action( 'pre_get_posts', 'smn_pre_get_posts' );
function smn_pre_get_posts($query) {
    if (!$query->is_main_query() || is_admin() ) return;

    if (is_search()) {
        $query->set('posts_per_page', 30);
    } elseif( is_tax( 'portfolio_category') ) {
        $query->set('posts_per_page', 24);
    }
}

function cmplz_show_banner_on_click() {
	?>
	<script>
        function addEvent(event, selector, callback, context) {
            document.addEventListener(event, e => {
                if ( e.target.closest(selector) ) {
                    callback(e);
                }
            });
        }
        addEvent('click', 'a.cmplz-show-banner, li.cmplz-show-banner > a', function(){
            event.preventDefault();
            document.querySelectorAll('.cmplz-manage-consent').forEach(obj => {
                obj.click();
            });
        });
	</script>
	<?php
}
add_action( 'wp_footer', 'cmplz_show_banner_on_click' );

// TEMPORAL: mantiene abierta la superposición móvil del menú para maquetarla. Poner a false o borrar al terminar.
define( 'SMN_DEBUG_NAV_OVERLAY', false );

function smn_force_nav_overlay_open( $block_content ) {
    $processor = new WP_HTML_Tag_Processor( $block_content );

    if ( ! $processor->next_tag( 'nav' ) ) {
        return $block_content;
    }

    while ( $processor->next_tag( array( 'class_name' => 'wp-block-navigation__responsive-container' ) ) ) {
        $processor->add_class( 'is-menu-open' );
        $processor->add_class( 'has-modal-open' );
        // Without these directives the Interactivity API can no longer remove the open classes.
        $processor->remove_attribute( 'data-wp-class--is-menu-open' );
        $processor->remove_attribute( 'data-wp-class--has-modal-open' );
    }

    return $processor->get_updated_html();
}

add_filter( 'render_block_core/navigation', function ( $block_content ) {
    if ( ! SMN_DEBUG_NAV_OVERLAY || ! is_user_logged_in() ) {
        return $block_content;
    }

    return smn_force_nav_overlay_open( $block_content );
} );


/**
 * Hero del blog (plantilla home): la portada con «Usar imagen destacada» toma la
 * destacada de la página de entradas (Noticias), no la de la primera entrada del bucle.
 */
add_filter(
	'render_block_data',
	function ( $block ) {
		if ( 'core/cover' !== ( $block['blockName'] ?? '' ) || empty( $block['attrs']['useFeaturedImage'] ) || ! is_home() ) {
			return $block;
		}
		$page = (int) get_option( 'page_for_posts' );
		if ( $page && has_post_thumbnail( $page ) ) {
			$GLOBALS['aldakin_hero_prev_post'] = $GLOBALS['post'] ?? null;
			$GLOBALS['post']                   = get_post( $page );
		}
		return $block;
	}
);
add_filter(
	'render_block_core/cover',
	function ( $content ) {
		if ( array_key_exists( 'aldakin_hero_prev_post', $GLOBALS ) ) {
			$GLOBALS['post'] = $GLOBALS['aldakin_hero_prev_post'];
			unset( $GLOBALS['aldakin_hero_prev_post'] );
		}
		return $content;
	}
);
