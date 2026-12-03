import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const { homeLabel, tone } = attributes;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'trecova-companion' ) }>
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Home label', 'trecova-companion' ) } value={ homeLabel } placeholder={ __( 'Home', 'trecova-companion' ) } onChange={ ( v ) => setAttributes( { homeLabel: v } ) } />
					<SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Colour', 'trecova-companion' ) } value={ tone } options={ [ { value: 'light', label: __( 'Light (on dark background)', 'trecova-companion' ) }, { value: 'dark', label: __( 'Dark (on light background)', 'trecova-companion' ) } ] } onChange={ ( v ) => setAttributes( { tone: v } ) } />
				</PanelBody>
			</InspectorControls>
			<nav { ...useBlockProps( { className: `trecova-breadcrumb is-${ tone }` } ) } aria-label={ __( 'Breadcrumb', 'trecova-companion' ) }>
				<ol>
					<li><span>{ homeLabel || __( 'Home', 'trecova-companion' ) }</span></li>
					<li><span aria-current="page">{ __( 'Current page', 'trecova-companion' ) }</span></li>
				</ol>
			</nav>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
