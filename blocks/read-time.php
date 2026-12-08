<?php
/**
 * Register read time block
 *
 * @package dwb
 * @since 0.2.0
 */

/**
 * Register the read time block from blocks/read-time/block.json.
 *
 * @return void
 */
function dwb_read_time_block_init() {
    register_block_type(
        DWB_ABSPATH . 'blocks/read-time',
        array(
            'render_callback' => 'render_block_digiwatt_read_time',
        )
    );
}
add_action( 'init', 'dwb_read_time_block_init' );

/**
 * Render the read time block.
 *
 * Uses the postId from block context, so the block works in Query Loops
 * and templates as well as in post content.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param string               $content    Block content (unused, dynamic block).
 * @param WP_Block|null        $block      Block instance.
 * @return string
 */
function render_block_digiwatt_read_time( $attributes, $content = '', $block = null ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- render_callback signature.
    $post_id = ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) ? (int) $block->context['postId'] : (int) get_the_ID();

    if ( ! $post_id ) {
        return '';
    }

    $wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'wp-block-dwb-read-time-block' ) );

    return sprintf(
        '<div %1$s>%2$s</div>',
        $wrapper_attributes,
        esc_html( dwb_reading_time( $attributes, $post_id ) )
    );
}
