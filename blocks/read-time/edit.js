import { __ } from '@wordpress/i18n';
import { count } from '@wordpress/wordcount';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';

export default function ReadTimeEdit( {
	attributes,
	setAttributes,
	context: { postId, postType },
} ) {
	const { readTimeText, timePosition } = attributes;

	const minutes = useSelect(
		( select ) => {
			if ( ! postId || ! postType ) {
				return null;
			}

			const record = select( coreStore ).getEditedEntityRecord(
				'postType',
				postType,
				postId
			);

			if ( ! record ) {
				return null;
			}

			const content =
				typeof record.content === 'function'
					? record.content( record )
					: record.content;

			// Strip shortcodes like dwb_reading_minutes() does on the front
			// end. PHP's str_word_count() still skips numbers and non-ASCII
			// letters, so the two counts can differ slightly on such posts.
			// Enclosing shortcodes lose their content too, as in PHP.
			const text = ( content || '' )
				.replace(
					/\[([a-z][\w-]*)(?:\s[^\]]*)?\][\s\S]*?\[\/\1\]/gi,
					' '
				)
				.replace( /\[\/?[a-z][\w-]*(?:\s[^\]]*)?\]/gi, ' ' );
			const words = count( text, 'words', {} );

			return Math.max( 1, Math.ceil( words / 200 ) );
		},
		[ postId, postType ]
	);

	// Outside a post (e.g. a template without a Query Loop) show a placeholder.
	const number = null === minutes ? 'X' : minutes;
	const readingTime =
		'before' === timePosition
			? readTimeText + ' ' + number
			: number + ' ' + readTimeText;

	const blockProps = useBlockProps( {
		className: 'wp-block-dwb-read-time-block',
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Read Time', 'dwb' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Number position', 'dwb' ) }
						value={ timePosition }
						options={ [
							{
								label: __( 'Before the text', 'dwb' ),
								value: 'before',
							},
							{
								label: __( 'After the text', 'dwb' ),
								value: 'after',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { timePosition: value } )
						}
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Text', 'dwb' ) }
						value={ readTimeText }
						onChange={ ( value ) =>
							setAttributes( { readTimeText: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>{ readingTime }</div>
		</>
	);
}
