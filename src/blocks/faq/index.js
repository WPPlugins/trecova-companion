import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, TextControl, TextareaControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { Repeater } from '../shared/repeater';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const { items, schema, openFirst } = attributes;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'trecova-companion' ) }>
					<ToggleControl __nextHasNoMarginBottom label={ __( 'FAQ structured data (Google)', 'trecova-companion' ) } checked={ schema } onChange={ ( v ) => setAttributes( { schema: v } ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'First question open', 'trecova-companion' ) } checked={ openFirst } onChange={ ( v ) => setAttributes( { openFirst: v } ) } />
				</PanelBody>
				<PanelBody title={ __( 'Questions', 'trecova-companion' ) }>
					<Repeater
						items={ items }
						setItems={ ( v ) => setAttributes( { items: v } ) }
						empty={ { question: '', answer: '' } }
						addLabel={ __( 'Add a question', 'trecova-companion' ) }
						itemLabel={ ( i ) => sprintf( __( 'question %d', 'trecova-companion' ), i + 1 ) }
						renderItem={ ( item, set, i ) => (
							<>
								<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ sprintf( __( 'Question %d', 'trecova-companion' ), i + 1 ) } value={ item.question } onChange={ ( v ) => set( { question: v } ) } />
								<TextareaControl __nextHasNoMarginBottom label={ __( 'Answer', 'trecova-companion' ) } value={ item.answer } onChange={ ( v ) => set( { answer: v } ) } />
							</>
						) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: 'trecova-faq' } ) }>
				{ items.map( ( item, i ) => (
					<details className="trecova-faq__item" key={ i } open>
						<summary className="trecova-faq__q">{ item.question || __( '(question)', 'trecova-companion' ) }</summary>
						<div className="trecova-faq__a"><p>{ item.answer }</p></div>
					</details>
				) ) }
				<p className="trecova-faq__hint">{ __( 'Edit the questions in the right-hand panel.', 'trecova-companion' ) }</p>
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
