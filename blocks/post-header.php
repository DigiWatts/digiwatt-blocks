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

    $html           = '';
    $no_thumb_style = '';
    $align_image    = '';

    // Attributes are user-editable block comment JSON: allowlist / sanitize them.
    $image_align      = ( isset( $attributes['imageAlign'] ) && in_array( $attributes['imageAlign'], array( 'left', 'right' ), true ) ) ? $attributes['imageAlign'] : 'right';
    $text_color       = ( isset( $attributes['textColor'] ) && is_string( $attributes['textColor'] ) ) ? $attributes['textColor'] : '';
    $background_color = ( isset( $attributes['backgroundColor'] ) && is_string( $attributes['backgroundColor'] ) ) ? $attributes['backgroundColor'] : '';

    $header_content_style = array();

    if ( '' !== $text_color ) {
        $header_content_style[] = 'color:' . $text_color;
    }

    if ( '' !== $background_color ) {
        $header_content_style[] = 'background-color:' . $background_color;
    }

    // safecss_filter_attr() drops declarations with unsafe values.
    $header_content_styles = safecss_filter_attr( implode( ';', $header_content_style ) );

    if ( ! has_post_thumbnail() && '' !== $background_color ) {
        $no_thumb_style = ' style="' . esc_attr( safecss_filter_attr( 'background:' . $background_color . ';height:400px' ) ) . '"';
    }

    if ( ! empty( $attributes['align'] ) && in_array( $attributes['align'], array( 'wide', 'full' ), true ) ) {
        $align_image = 'align' . $attributes['align'];
    }

    $html                 .= '<div class="columns image-' . esc_attr( $image_align ) . '">';
        $html             .= '<div class="column">';
            $html         .= '<div class="header-content" style="' . esc_attr( $header_content_styles ) . '">';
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
            $html .= '<div class="column column-image no-thumb"' . $no_thumb_style . '></div>'; // force style here.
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
        // Adds the attachment's alt text, width/height, srcset and sizes.
        $thumb = wp_get_attachment_image(
            get_post_thumbnail_id( $post_id ),
            $size,
            false,
            array( 'class' => 'img-responsive' )
        );
    }

    return wp_kses_post( $thumb );
}
