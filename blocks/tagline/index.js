import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	InspectorControls,
	MediaUpload,
	PanelColorSettings,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { Button } from '@wordpress/components';
import metadata from './block.json';

/*
 * Legacy block: hidden from the inserter (see block.json), kept so existing
 * content still renders and can be edited.
 */

function Content( { title, mediaURL } ) {
	return (
		<div className="tagline-wrapper">
			{ mediaURL && (
				<div className="image-wrapper">
					<img
						className="tagline-image"
						src={ mediaURL }
						alt={ __( 'tagline image', 'dwb' ) }
					/>
				</div>
			) }
			<div className="title-wrap">
				<RichText.Content tagName="h1" value={ title } />
			</div>
		</div>
	);
}

/**
 * 0.4.0 and earlier (block API v1): identical markup, but the wrapper
 * classes were added by the v1 save filter instead of useBlockProps.save().
 */
const v1 = {
	attributes: {
		...metadata.attributes,
		align: {
			type: 'string',
		},
	},
	supports: {
		align: [ 'wide', 'full' ],
	},
	save: ( { attributes: { title, mediaURL, bg_color: bgColor } } ) => (
		<div style={ { backgroundColor: bgColor } }>
			<Content title={ title } mediaURL={ mediaURL } />
		</div>
	),
};

function Edit( { attributes, setAttributes } ) {
	const { title, mediaID, mediaURL, bg_color: bgColor } = attributes;
	const blockProps = useBlockProps( {
		style: { backgroundColor: bgColor },
	} );

	return (
		<>
			<InspectorControls>
				<PanelColorSettings
					title={ __( 'Colors', 'dwb' ) }
					colorSettings={ [
						{
							label: __( 'Background color', 'dwb' ),
							value: bgColor,
							onChange: ( value ) =>
								setAttributes( { bg_color: value } ),
						},
					] }
				/>
			</InspectorControls>

			<div { ...blockProps }>
				<div className="tagline-wrapper">
					<MediaUpload
						onSelect={ ( media ) =>
							setAttributes( {
								mediaURL: media.url,
								mediaID: media.id,
							} )
						}
						allowedTypes={ [ 'image' ] }
						value={ mediaID }
						render={ ( { open } ) => (
							<Button
								className={
									mediaURL
										? 'image-button'
										: 'button button-large'
								}
								onClick={ open }
							>
								{ ! mediaURL ? (
									__( 'Upload Image', 'dwb' )
								) : (
									<div className="image-wrapper">
										<img
											className="tagline-image"
											src={ mediaURL }
											alt={ __( 'tagline image', 'dwb' ) }
										/>
									</div>
								) }
							</Button>
						) }
					/>
					<div className="title-wrap">
						<RichText
							tagName="h1"
							placeholder={ __( 'Tagline', 'dwb' ) }
							value={ title }
							onChange={ ( value ) =>
								setAttributes( { title: value } )
							}
						/>
					</div>
				</div>
			</div>
		</>
	);
}

function save( { attributes } ) {
	const { title, mediaURL, bg_color: bgColor } = attributes;

	return (
		<div
			{ ...useBlockProps.save( {
				style: { backgroundColor: bgColor },
			} ) }
		>
			<Content title={ title } mediaURL={ mediaURL } />
		</div>
	);
}

registerBlockType( metadata, {
	edit: Edit,
	save,
	deprecated: [ v1 ],
} );
