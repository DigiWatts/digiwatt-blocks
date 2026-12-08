<?php
/**
 * Register tagline block
 *
 * @package dwb
 * @since 0.1.0
 */

/**
 * Register the (legacy) tagline block from blocks/tagline/block.json.
 *
 * @return void
 */
function dwb_tagline_block_init() {
    register_block_type( DWB_ABSPATH . 'blocks/tagline' );
}
add_action( 'init', 'dwb_tagline_block_init' );
