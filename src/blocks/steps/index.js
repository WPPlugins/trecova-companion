import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, TextareaControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { HeadingLevelControl } from '../shared/controls';
import { Repeater } from '../shared/repeater';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const { items, headingLevel, layout } = attributes;
	const Tag = 'h' + headingLevel;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'trecova-companion' ) }>
					<SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ __( 'Layout', 'trecova-companion' ) } value={ layout } options={ [ { value: 'horizontal', label: __( 'Horizontal', 'trecova-companion' ) }, { value: 'vertical', label: __( 'Vertical', 'trecova-companion' ) } ] } onChange={ ( v ) => setAttributes( { layout: v } ) } />
					<HeadingLevelControl value={ headingLevel } onChange={ ( v ) => setAttributes( { headingLevel: v } ) } />
				</PanelBody>
				<PanelBody title={ __( 'Steps', 'trecova-companion' ) }>
					<Repeater
						items={ items }
						setItems={ ( v ) => setAttributes( { items: v } ) }
						empty={ { title: '', text: '' } }
						addLabel={ __( 'Add a step', 'trecova-companion' ) }
						itemLabel={ ( i ) => sprintf( __( 'step %d', 'trecova-companion' ), i + 1 ) }
						renderItem={ ( item, set, i ) => (
							<>
								<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ sprintf( __( 'Step %d — title', 'trecova-companion' ), i + 1 ) } value={ item.title } onChange={ ( v ) => set( { title: v } ) } />
								<TextareaControl __nextHasNoMarginBottom label={ __( 'Text', 'trecova-companion' ) } value={ item.text } onChange={ ( v ) => set( { text: v } ) } />
							</>
						) }
					/>
				</PanelBody>
			</InspectorControls>
			{ ! items.length && (
				<p { ...useBlockProps( { className: 'trecova-steps__empty' } ) }>{ __( 'Add steps in the block settings panel.', 'trecova-companion' ) }</p>
			) }
			{ !! items.length && <ol { ...useBlockProps( { className: `trecova-steps is-${ layout }` } ) }>
				{ items.map( ( item, i ) => (
					<li className="trecova-steps__item" key={ i }>
						<span className="trecova-steps__num" aria-hidden="true">{ String( i + 1 ).padStart( 2, '0' ) }</span>
						<Tag className="trecova-steps__title">{ item.title || __( '(title)', 'trecova-companion' ) }</Tag>
						<p className="trecova-steps__text">{ item.text }</p>
					</li>
				) ) }
			</ol> }
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
