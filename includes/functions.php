<?php
/**
 * DigitWatt Blocks functions
 *
 * @package dwb
 * @since 0.2.0
 */

/**
 * Register the editor script shared by every block.
 *
 * All blocks are bundled into assets/build/blocks.js; each block.json
 * points its editorScript at this handle.
 *
 * @since 0.5.0
 * @return void
 */
function dwb_register_block_script() {
    $asset_file = include DWB_ASSETS_PATH . 'build/blocks.asset.php';

    wp_register_script(
        'dwb-block-script',
        DWB_ASSETS_URL . 'build/blocks.js',
        $asset_file['dependencies'],
        $asset_file['version'],
        true
    );
}
add_action( 'init', 'dwb_register_block_script', 5 );

/**
 * Version the dwb block assets with the plugin version.
 *
 * Styles registered from block.json "file:" paths are otherwise versioned
 * with the WordPress version, so they would not cache-bust on plugin updates.
 *
 * @since 0.5.0
 * @param array<string, mixed> $metadata Block metadata from block.json.
 * @return array<string, mixed>
 */
function dwb_block_metadata_version( $metadata ) {
    if ( isset( $metadata['name'] ) && 0 === strpos( $metadata['name'], 'dwb/' ) ) {
        $metadata['version'] = DWB_VERSION;
    }

    return $metadata;
}
add_filter( 'block_type_metadata', 'dwb_block_metadata_version' );

/**
 * Number of minutes it takes to read a post (200 words per minute).
 *
 * The editor preview in blocks/read-time/edit.js mirrors this; keep them in
 * sync. str_word_count() skips numbers and non-ASCII letters, which the
 * editor's @wordpress/wordcount counts, so the two can differ slightly.
 *
 * @since 0.5.0
 * @param int $post_id Post ID.
 * @return int
 */
function dwb_reading_minutes( $post_id ) {
    $content    = (string) get_post_field( 'post_content', $post_id );
    $word_count = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );

    return max( 1, (int) ceil( $word_count / 200 ) );
}

/**
 * Calculate post read time text.
 *
 * @access public
 * @param array<string, mixed> $attributes Block attributes (readTimeText, timePosition).
 * @param int                  $post_id    Post ID (default: the current post).
 * @return string
 */
function dwb_reading_time( $attributes, $post_id = 0 ) {
    $post_id = $post_id ? $post_id : (int) get_the_ID();
    $minutes = dwb_reading_minutes( $post_id );
    $text    = isset( $attributes['readTimeText'] ) ? (string) $attributes['readTimeText'] : '';

    if ( isset( $attributes['timePosition'] ) && 'before' === $attributes['timePosition'] ) {
        return $text . ' ' . $minutes;
    }

    return $minutes . ' ' . $text;
}
