/**
 * Contrôles partagés.
 */
import { SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * Choix du niveau de titre : indispensable pour respecter la hiérarchie
 * des titres de la page (RGAA, critère 9.1).
 */
export function HeadingLevelControl( { value, onChange, label } ) {
	return (
		<SelectControl
			__nextHasNoMarginBottom
			__next40pxDefaultSize
			label={ label || __( 'Heading level', 'trecova-companion' ) }
			help={ __( 'Choose the level that follows the section heading (e.g. H3 under an H2).', 'trecova-companion' ) }
			value={ String( value ) }
			options={ [ 2, 3, 4, 5, 6 ].map( ( n ) => ( { value: String( n ), label: 'H' + n } ) ) }
			onChange={ ( v ) => onChange( parseInt( v, 10 ) ) }
		/>
	);
}

/**
 * Déplace un élément dans un tableau (répéteurs).
 */
export function move( items, from, to ) {
	const copy = [ ...items ];
	const [ item ] = copy.splice( from, 1 );
	copy.splice( to, 0, item );
	return copy;
}
