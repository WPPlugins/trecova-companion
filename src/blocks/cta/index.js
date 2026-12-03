import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, RichText, InspectorControls, URLInput } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl, BaseControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { HeadingLevelControl } from '../shared/controls';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const { title, text, buttonText, buttonUrl, variant, headingLevel, trackConversion } = attributes;
	const Tag = 'h' + headingLevel;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'trecova-companion' ) }>
					<SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Appearance', 'trecova-companion' ) } value={ variant } options={ [ { value: 'dark', label: __( 'Dark', 'trecova-companion' ) }, { value: 'accent', label: __( 'Cobalt', 'trecova-companion' ) }, { value: 'light', label: __( 'Light', 'trecova-companion' ) } ] } onChange={ ( v ) => setAttributes( { variant: v } ) } />
					<HeadingLevelControl value={ headingLevel } onChange={ ( v ) => setAttributes( { headingLevel: v } ) } />
				</PanelBody>
				<PanelBody title={ __( 'Button', 'trecova-companion' ) }>
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Button text', 'trecova-companion' ) } value={ buttonText } onChange={ ( v ) => setAttributes( { buttonText: v } ) } />
					<BaseControl __nextHasNoMarginBottom label={ __( 'Link URL', 'trecova-companion' ) } id="trecova-cta-url">
						<URLInput value={ buttonUrl } onChange={ ( v ) => setAttributes( { buttonUrl: v } ) } />
					</BaseControl>
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Count the click as a conversion (ads)', 'trecova-companion' ) } help={ __( 'Sends the “trecova_companion_lead” event and the Google Ads conversion if the visitor has accepted cookies.', 'trecova-companion' ) } checked={ trackConversion } onChange={ ( v ) => setAttributes( { trackConversion: v } ) } />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: `trecova-cta is-${ variant }` } ) }>
				<div className="trecova-cta__body">
					<RichText tagName={ Tag } className="trecova-cta__title" value={ title } allowedFormats={ [] } placeholder={ __( 'Title', 'trecova-companion' ) } onChange={ ( v ) => setAttributes( { title: v } ) } />
					<RichText tagName="p" className="trecova-cta__text" value={ text } allowedFormats={ [ 'core/bold', 'core/italic' ] } placeholder={ __( 'Text', 'trecova-companion' ) } onChange={ ( v ) => setAttributes( { text: v } ) } />
				</div>
				<span className="trecova-cta__btn">{ buttonText || __( 'Button text', 'trecova-companion' ) } →</span>
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
