<?php
/**
 * Register Post Header block
 *
 * @package dwb
 * @since 0.2.0
 */

/**
 * Register the (legacy) Post Header block from blocks/post-header/block.json.
 *
 * The block is hidden from the inserter; it still renders in old posts.
 *
 * @access public
 * @return void
 */
function dwb_post_header_block_init() {
    register_block_type(
        DWB_ABSPATH . 'blocks/post-header',
        array(
            'render_callback' => 'render_block_digiwatt_post_header',
        )
    );
}
add_action( 'init', 'dwb_post_header_block_init' );

/**
 * Render the Post Header block.
 *
 * @access public
 * @param mixed $attributes (array).
 * @return html
 */
function render_block_digiwatt_post_header( $attributes ) {
    global $post;

    $html                  = '';
    $header_content_styles = '';
    $header_content_style  = array();
    $no_thumb_style        = '';
    $align_image           = '';

    if ( ! empty( $attributes['textColor'] ) ) {
        $header_content_style['color'] = $attributes['textColor'];
    }

    if ( ! empty( $attributes['backgroundColor'] ) ) {
        $header_content_style['background-color'] = $attributes['backgroundColor'];
    }

    if ( ! has_post_thumbnail() && ! empty( $attributes['backgroundColor'] ) ) {
        $no_thumb_style = 'style="background:' . $attributes['backgroundColor'] . '; height:400px;">';
    }

    if ( ! empty( $attributes['align'] ) ) {
        $align_image = ' align' . $attributes['align'];
    }

    $header_content_styles = implode(
        ' ',
        array_map(
            function ( $v, $k ) {
                return $k . ':' . $v . ';';
            },
            $header_content_style,
            array_keys( $header_content_style )
        )
    );

    $html                 .= '<div class="columns image-' . $attributes['imageAlign'] . '">';
        $html             .= '<div class="column">';
            $html         .= '<div class="header-content" style="' . $header_content_styles . '">';
                $html     .= '<div class="title">';
                    $html .= '<h1 class="entry-title">' . get_the_title( $post ) . '</h1>';
                $html     .= '</div>';
                $html     .= '<div class="meta">';
                    $html .= get_dwb_post_header_posted_on( $attributes['showAuthor'] );
                $html     .= '</div>';
            $html         .= '</div>';
        $html             .= '</div>';

    if ( has_post_thumbnail() ) :
        $html     .= '<div class="column column-image">';
            $html .= '<div class="post-thumbnail">' . get_dwb_post_header_post_thumbnail( $attributes['featuredImageSizeSlug'], $post->ID ) . '</div>';
        $html     .= '</div>';
        else :
            $html .= '<div class="column column-image no-thumb" ' . $no_thumb_style . '></div>'; // force style here.
        endif;
        $html .= '</div>';

        $wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $align_image ) );

        return sprintf(
            '<header %1$s>%2$s</header>',
            $wrapper_attributes,
            $html
        );
}

/**
 * Get post date and author.
 *
 * @access public
 * @param bool $show_author byline (default: true).
 * @return html
 */
function get_dwb_post_header_posted_on( $show_author = true ) {
    $html = '';

    $html .= wp_kses_post( '<div class="entry-date"><a href="' . get_permalink() . '" rel="bookmark"><time class="entry-date" datetime="' . get_the_date( 'c' ) . '">' . get_the_date() . '</time></a></div>' );

    if ( $show_author ) {
        $html .= wp_kses_post( '<div class="byline"><span class="author vcard"><a class="url fn n" href="' . get_author_posts_url( get_the_author_meta( 'ID' ) ) . '" rel="author">By ' . get_the_author() . '</a></span></div>' );
    }

    return $html;
}

/**
 * Get the thumbnail.
 *
 * @access public
 * @param string $size (default: 'full').
 * @param int    $post_id (default: 0).
 * @return html
 */
function get_dwb_post_header_post_thumbnail( $size = 'full', $post_id = 0 ) {
    $thumb = '';

    if ( has_post_thumbnail( $post_id ) ) {
        $thumb_id      = get_post_thumbnail_id( $post_id );
        $thumb_src_url = wp_get_attachment_image_url( $thumb_id, $size );
        $thumb_meta    = wp_get_attachment_metadata( $thumb_id );
        $thumb_base    = '<img src="' . $thumb_src_url . '" class="img-responsive" />';
        $thumb         = wp_image_add_srcset_and_sizes( $thumb_base, $thumb_meta, $thumb_id );
    }

    return wp_kses_post( $thumb );
}
