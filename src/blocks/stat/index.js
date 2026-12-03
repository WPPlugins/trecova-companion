import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, RichText, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const { value, label, tone } = attributes;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'trecova-companion' ) }>
					<SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Text colour', 'trecova-companion' ) } value={ tone } options={ [ { value: 'auto', label: __( 'Automatic', 'trecova-companion' ) }, { value: 'light', label: __( 'Light (on dark background)', 'trecova-companion' ) }, { value: 'dark', label: __( 'Dark (on light background)', 'trecova-companion' ) } ] } onChange={ ( v ) => setAttributes( { tone: v } ) } />
				</PanelBody>
			</InspectorControls>
			<p { ...useBlockProps( { className: `trecova-stat is-${ tone }` } ) }>
				<RichText tagName="strong" className="trecova-stat__value" value={ value } allowedFormats={ [] } placeholder={ __( '42', 'trecova-companion' ) } onChange={ ( v ) => setAttributes( { value: v } ) } />
				<RichText tagName="span" className="trecova-stat__label" value={ label } allowedFormats={ [] } placeholder={ __( 'Caption', 'trecova-companion' ) } onChange={ ( v ) => setAttributes( { label: v } ) } />
			</p>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
