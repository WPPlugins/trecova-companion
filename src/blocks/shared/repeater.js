/**
 * Répéteur générique (liste d'éléments éditables, ajout / suppression / ordre).
 */
import { Button, Flex } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { arrowUp, arrowDown, trash, plus } from '@wordpress/icons';
import { move } from './controls';
import './repeater.scss';

export function Repeater( { items, setItems, empty, renderItem, addLabel, itemLabel } ) {
	const update = ( i, patch ) => setItems( items.map( ( it, j ) => ( j === i ? { ...it, ...patch } : it ) ) );
	return (
		<>
			{ items.map( ( item, i ) => (
				<div className="trecova-repeater__item" key={ i }>
					{ renderItem( item, ( patch ) => update( i, patch ), i ) }
					<Flex className="trecova-repeater__tools" justify="flex-end" gap={ 1 }>
						<Button size="small" icon={ arrowUp } disabled={ i === 0 } label={ sprintf( __( 'Move %s up', 'trecova-companion' ), itemLabel( i ) ) } onClick={ () => setItems( move( items, i, i - 1 ) ) } />
						<Button size="small" icon={ arrowDown } disabled={ i === items.length - 1 } label={ sprintf( __( 'Move %s down', 'trecova-companion' ), itemLabel( i ) ) } onClick={ () => setItems( move( items, i, i + 1 ) ) } />
						<Button size="small" icon={ trash } isDestructive label={ sprintf( __( 'Delete %s', 'trecova-companion' ), itemLabel( i ) ) } onClick={ () => setItems( items.filter( ( _, j ) => j !== i ) ) } />
					</Flex>
				</div>
			) ) }
			<Button variant="secondary" icon={ plus } onClick={ () => setItems( [ ...items, { ...empty } ] ) }>
				{ addLabel }
			</Button>
		</>
	);
}
