import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	BlockControls,
	InspectorControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { PanelBody, TextareaControl } from '@wordpress/components';
import metadata from './block.json';

/**
 * 0.4.0 and earlier: the image was an inline CSS background (with
 * `background-attachment: fixed`) and had no alt text. Kept so existing
 * content validates; it is upgraded to the current markup when re-saved.
 */
const v1 = {
	attributes: {
		text: {
			type: 'string',
			source: 'html',
			selector: '.text-inner p',
		},
		mediaID: {
			type: 'number',
		},
		mediaURL: {
			type: 'string',
		},
		align: {
			type: 'string',
		},
	},
	supports: {
		align: [ 'wide', 'full' ],
	},
	save: ( { attributes: { text, mediaURL } } ) => {
		const blockStyle = {
			background:
				mediaURL !== ''
					? 'url("' + mediaURL + '") no-repeat center center fixed'
					: 'none',
		};

		return (
			<div>
				<div className="image-wrap" style={ blockStyle }></div>
				<div className="about-text-wrap">
					<div className="text-inner">
						<RichText.Content tagName="p" value={ text } />
					</div>
				</div>
			</div>
		);
	},
	migrate: ( attributes ) => ( { ...attributes, mediaAlt: '' } ),
};

function Edit( { attributes, setAttributes } ) {
	const { text, mediaID, mediaURL, mediaAlt } = attributes;
	const blockProps = useBlockProps();

	const onSelectImage = ( media ) => {
		setAttributes( {
			mediaID: media.id,
			mediaURL: media.url,
			mediaAlt: media.alt || '',
		} );
	};

	return (
		<>
			{ !! mediaURL && (
				<BlockControls group="other">
					<MediaReplaceFlow
						mediaId={ mediaID }
						mediaURL={ mediaURL }
						allowedTypes={ [ 'image' ] }
						accept="image/*"
						onSelect={ onSelectImage }
						onReset={ () =>
							setAttributes( {
								mediaID: undefined,
								mediaURL: undefined,
								mediaAlt: '',
							} )
						}
						name={ __( 'Replace image', 'dwb' ) }
					/>
				</BlockControls>
			) }

			{ !! mediaURL && (
				<InspectorControls>
					<PanelBody title={ __( 'Image', 'dwb' ) }>
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __( 'Alternative text', 'dwb' ) }
							help={ __(
								'Describe the photo for people who can’t see it.',
								'dwb'
							) }
							value={ mediaAlt }
							onChange={ ( value ) =>
								setAttributes( { mediaAlt: value } )
							}
						/>
					</PanelBody>
				</InspectorControls>
			) }

			<div { ...blockProps }>
				{ mediaURL ? (
					<figure className="about-image">
						<img src={ mediaURL } alt={ mediaAlt } />
					</figure>
				) : (
					<MediaPlaceholder
						icon="format-image"
						labels={ { title: __( 'Photo', 'dwb' ) } }
						allowedTypes={ [ 'image' ] }
						accept="image/*"
						onSelect={ onSelectImage }
					/>
				) }
				<div className="about-text">
					<RichText
						tagName="p"
						placeholder={ __( 'A few words about you…', 'dwb' ) }
						value={ text }
						onChange={ ( value ) =>
							setAttributes( { text: value } )
						}
					/>
				</div>
			</div>
		</>
	);
}

function save( { attributes } ) {
	const { text, mediaID, mediaURL, mediaAlt } = attributes;

	return (
		<div { ...useBlockProps.save() }>
			{ !! mediaURL && (
				<figure className="about-image">
					<img
						src={ mediaURL }
						alt={ mediaAlt }
						className={
							mediaID ? `wp-image-${ mediaID }` : undefined
						}
					/>
				</figure>
			) }
			<div className="about-text">
				<RichText.Content tagName="p" value={ text } />
			</div>
		</div>
	);
}

registerBlockType( metadata, {
	edit: Edit,
	save,
	deprecated: [ v1 ],
} );
