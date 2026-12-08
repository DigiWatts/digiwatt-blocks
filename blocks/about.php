<?php
/**
 * Register about block
 *
 * @package dwb
 * @since 0.1.0
 */

/**
 * Register the about block from blocks/about/block.json.
 *
 * @return void
 */
function dwb_about_block_init() {
    register_block_type( DWB_ABSPATH . 'blocks/about' );
}
add_action( 'init', 'dwb_about_block_init' );
