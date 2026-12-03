import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, SelectControl, ExternalLink } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const { showPhone, showEmail, showAddress, layout } = attributes;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Display', 'trecova-companion' ) }>
					<SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Layout', 'trecova-companion' ) } value={ layout } options={ [ { value: 'cards', label: __( 'Cards', 'trecova-companion' ) }, { value: 'list', label: __( 'Compact list', 'trecova-companion' ) } ] } onChange={ ( v ) => setAttributes( { layout: v } ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Phone', 'trecova-companion' ) } checked={ showPhone } onChange={ ( v ) => setAttributes( { showPhone: v } ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Email', 'trecova-companion' ) } checked={ showEmail } onChange={ ( v ) => setAttributes( { showEmail: v } ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Address', 'trecova-companion' ) } checked={ showAddress } onChange={ ( v ) => setAttributes( { showAddress: v } ) } />
					<ExternalLink href="options-general.php?page=trecova-companion">{ __( 'Edit contact details (Settings > Trecova)', 'trecova-companion' ) }</ExternalLink>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender block={ metadata.name } attributes={ attributes } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
