import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, ExternalLink } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';
import { HeadingLevelControl } from '../shared/controls';
import metadata from './block.json';

function Edit( { attributes, setAttributes } ) {
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'trecova-companion' ) }>
					<HeadingLevelControl value={ attributes.headingLevel } onChange={ ( v ) => setAttributes( { headingLevel: v } ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( '“Change my choices” button', 'trecova-companion' ) } checked={ attributes.showButton } onChange={ ( v ) => setAttributes( { showButton: v } ) } />
					<ExternalLink href="options-general.php?page=trecova-companion">{ __( 'Manage partners (Settings > Trecova)', 'trecova-companion' ) }</ExternalLink>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender block={ metadata.name } attributes={ attributes } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
