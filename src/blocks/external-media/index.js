import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls, RichText } from '@wordpress/block-editor';
import { PanelBody, TextControl, SelectControl, Notice } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

const KNOWN = /(youtube\.com|youtu\.be|youtube-nocookie\.com|vimeo\.com|dailymotion\.com|dai\.ly|google\.[a-z.]+\/maps|openstreetmap\.org)/i;

function Edit( { attributes, setAttributes } ) {
	const { url, title, ratio, caption } = attributes;
	const known = url && KNOWN.test( url );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'External content', 'trecova-companion' ) }>
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize type="url" label={ __( 'Address (URL)', 'trecova-companion' ) } help={ __( 'YouTube / Vimeo / Dailymotion video, or the “Embed a map” link from Google Maps / OpenStreetMap.', 'trecova-companion' ) } value={ url } onChange={ ( v ) => setAttributes( { url: v.trim() } ) } />
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Title (required, read by screen readers)', 'trecova-companion' ) } value={ title } onChange={ ( v ) => setAttributes( { title: v } ) } />
					<SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Format', 'trecova-companion' ) } value={ ratio } options={ [ { value: '16/9', label: '16:9' }, { value: '4/3', label: '4:3' }, { value: '1/1', label: '1:1' }, { value: '21/9', label: '21:9' } ] } onChange={ ( v ) => setAttributes( { ratio: v } ) } />
				</PanelBody>
			</InspectorControls>
			<figure { ...useBlockProps( { className: 'trecova-external' } ) }>
				{ url && ! known && <Notice status="warning" isDismissible={ false }>{ __( 'Unrecognised service: the content will not be displayed.', 'trecova-companion' ) }</Notice> }
				{ url && ! title && <Notice status="warning" isDismissible={ false }>{ __( 'Add a title (accessibility).', 'trecova-companion' ) }</Notice> }
				<div style={ { aspectRatio: ratio, background: '#0E1626', color: '#fff', borderRadius: 16, display: 'grid', placeItems: 'center', padding: 24, textAlign: 'center' } }>
					{ url ? `${ __( 'Content loaded on click:', 'trecova-companion' ) } ${ title || url }` : __( 'Paste the content address in the right-hand panel.', 'trecova-companion' ) }
				</div>
				<RichText tagName="figcaption" value={ caption } placeholder={ __( 'Caption (optional)', 'trecova-companion' ) } allowedFormats={ [ 'core/link' ] } onChange={ ( v ) => setAttributes( { caption: v } ) } />
			</figure>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
