/**
 * Panneau « Référencement Trecova » dans la barre latérale du document.
 */
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel, store as editorStore } from '@wordpress/editor';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { TextControl, TextareaControl, ToggleControl, Button, BaseControl } from '@wordpress/components';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { __, sprintf } from '@wordpress/i18n';

const settings = window.trecovaSeo || {};

function Counter( { value, max } ) {
	const len = ( value || '' ).length;
	const over = len > max;
	return (
		<span style={ { color: over ? '#b32d2e' : '#50575e' } }>
			{ sprintf( /* translators: 1: longueur, 2: maximum */ __( '%1$d / %2$d characters', 'trecova-companion' ), len, max ) }
		</span>
	);
}

function SeoPanel() {
	const { postType, postTitle } = useSelect( ( select ) => ( {
		postType: select( editorStore ).getCurrentPostType(),
		postTitle: select( editorStore ).getEditedPostAttribute( 'title' ),
	} ), [] );
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );

	if ( ! meta || ! ( '_trecova_companion_seo_title' in meta ) ) {
		return null;
	}
	const update = ( key ) => ( value ) => setMeta( { ...meta, [ key ]: value } );
	const title = meta._trecova_companion_seo_title || '';
	const desc = meta._trecova_companion_seo_description || '';
	const previewTitle = title || `${ postTitle || '' } | ${ settings.siteName || '' }`;
	const previewDesc = desc || settings.defaultDescription || '';

	return (
		<PluginDocumentSettingPanel name="trecova-seo" title={ __( 'Trecova SEO', 'trecova-companion' ) }>
			<TextControl
				__nextHasNoMarginBottom
				label={ __( 'Title for Google', 'trecova-companion' ) }
				help={ <Counter value={ title } max={ 60 } /> }
				value={ title }
				placeholder={ previewTitle }
				onChange={ update( '_trecova_companion_seo_title' ) }
			/>
			<div style={ { height: 12 } } />
			<TextareaControl
				__nextHasNoMarginBottom
				label={ __( 'Description for Google', 'trecova-companion' ) }
				help={ <Counter value={ desc } max={ 160 } /> }
				value={ desc }
				onChange={ update( '_trecova_companion_seo_description' ) }
			/>
			<div style={ { height: 12 } } />
			<BaseControl __nextHasNoMarginBottom label={ __( 'Preview', 'trecova-companion' ) } id="trecova-seo-preview">
				<div id="trecova-seo-preview" style={ { border: '1px solid #ddd', borderRadius: 8, padding: 10, fontFamily: 'arial, sans-serif' } }>
					<div style={ { color: '#1a0dab', fontSize: 16, lineHeight: 1.3 } }>{ previewTitle }</div>
					<div style={ { color: '#4d5156', fontSize: 13, marginTop: 4 } }>{ previewDesc.slice( 0, 160 ) }</div>
				</div>
			</BaseControl>
			<div style={ { height: 12 } } />
			<MediaUploadCheck>
				<BaseControl __nextHasNoMarginBottom label={ __( 'Share image (social media)', 'trecova-companion' ) } id="trecova-seo-image" help={ __( 'Default: the featured image. Recommended size: 1200 × 630.', 'trecova-companion' ) }>
					<MediaUpload
						allowedTypes={ [ 'image' ] }
						value={ meta._trecova_companion_seo_image }
						onSelect={ ( media ) => update( '_trecova_companion_seo_image' )( media.id ) }
						render={ ( { open } ) => (
							<div style={ { display: 'flex', gap: 8 } }>
								<Button variant="secondary" onClick={ open } id="trecova-seo-image">
									{ meta._trecova_companion_seo_image ? __( 'Change image', 'trecova-companion' ) : __( 'Choose an image', 'trecova-companion' ) }
								</Button>
								{ !! meta._trecova_companion_seo_image && (
									<Button variant="tertiary" isDestructive onClick={ () => update( '_trecova_companion_seo_image' )( 0 ) }>
										{ __( 'Remove', 'trecova-companion' ) }
									</Button>
								) }
							</div>
						) }
					/>
				</BaseControl>
			</MediaUploadCheck>
			<div style={ { height: 12 } } />
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __( 'Hide this page from search engines', 'trecova-companion' ) }
				help={ __( 'Useful for ad landing pages or thank-you pages. The page is also removed from the sitemap.', 'trecova-companion' ) }
				checked={ !! meta._trecova_companion_seo_noindex }
				onChange={ update( '_trecova_companion_seo_noindex' ) }
			/>
		</PluginDocumentSettingPanel>
	);
}

registerPlugin( 'trecova-seo', { render: SeoPanel, icon: null } );
