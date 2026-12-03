import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, RichText, InspectorControls, URLInput } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, BaseControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { Icon, ICON_OPTIONS } from '../shared/icons';
import { HeadingLevelControl } from '../shared/controls';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const { icon, title, text, linkText, linkUrl, badge, variant, headingLevel } = attributes;
	const Tag = 'h' + headingLevel;
	const blockProps = useBlockProps( { className: `trecova-service is-${ variant }` } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Card', 'trecova-companion' ) }>
					<SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Icon', 'trecova-companion' ) } value={ icon } options={ ICON_OPTIONS } onChange={ ( v ) => setAttributes( { icon: v } ) } />
					<SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Appearance', 'trecova-companion' ) } value={ variant } options={ [ { value: 'light', label: __( 'Light', 'trecova-companion' ) }, { value: 'dark', label: __( 'Dark (highlighted)', 'trecova-companion' ) } ] } onChange={ ( v ) => setAttributes( { variant: v } ) } />
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Badge (optional)', 'trecova-companion' ) } help={ __( 'E.g. New', 'trecova-companion' ) } value={ badge } onChange={ ( v ) => setAttributes( { badge: v } ) } />
					<HeadingLevelControl value={ headingLevel } onChange={ ( v ) => setAttributes( { headingLevel: v } ) } />
				</PanelBody>
				<PanelBody title={ __( 'Link', 'trecova-companion' ) }>
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Link text', 'trecova-companion' ) } help={ __( 'The card title is added for screen readers (descriptive link).', 'trecova-companion' ) } value={ linkText } placeholder={ __( 'Learn more', 'trecova-companion' ) } onChange={ ( v ) => setAttributes( { linkText: v } ) } />
					<BaseControl __nextHasNoMarginBottom label={ __( 'Link URL', 'trecova-companion' ) } id="trecova-service-url">
						<URLInput value={ linkUrl } onChange={ ( v ) => setAttributes( { linkUrl: v } ) } />
					</BaseControl>
				</PanelBody>
			</InspectorControls>
			<article { ...blockProps }>
				{ badge && <span className="trecova-service__badge">{ badge }</span> }
				<span className="trecova-service__icon"><Icon name={ icon } /></span>
				<RichText tagName={ Tag } className="trecova-service__title" value={ title } allowedFormats={ [] } placeholder={ __( 'Service title', 'trecova-companion' ) } onChange={ ( v ) => setAttributes( { title: v } ) } />
				<RichText tagName="p" className="trecova-service__text" value={ text } allowedFormats={ [ 'core/bold', 'core/italic' ] } placeholder={ __( 'Short description…', 'trecova-companion' ) } onChange={ ( v ) => setAttributes( { text: v } ) } />
				{ linkUrl && <span className="trecova-service__link">{ linkText || __( 'Learn more', 'trecova-companion' ) } →</span> }
			</article>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
