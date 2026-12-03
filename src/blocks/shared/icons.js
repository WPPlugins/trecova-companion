import { __ } from '@wordpress/i18n';

/**
 * Icônes partagées éditeur (miroir de trecova_companion_icons() en PHP).
 */
export const ICONS = {
	search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
	calendar: '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18M8 15h3"/>',
	users: '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.4-5.5 6.5-5.5s5.7 2 6.5 5.5"/><circle cx="17.5" cy="9" r="2.5"/><path d="M17 14.5c2.4.2 4 1.8 4.5 4.5"/>',
	code: '<path d="m8 7-5 5 5 5M16 7l5 5-5 5M13.5 4l-3 16"/>',
	tools: '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>',
	monitor: '<rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/>',
	shield: '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
	chart: '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
	cloud: '<path d="M7 18a5 5 0 1 1 .9-9.9A6 6 0 0 1 19 10a4 4 0 0 1 0 8z"/>',
	lock: '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
	phone: '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2"/>',
	mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
	pin: '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
	check: '<path d="m5 12 5 5L20 7"/>',
};

export const ICON_OPTIONS = [
	{ value: 'search', label: __( 'Magnifier (analysis)', 'trecova-companion' ) },
	{ value: 'calendar', label: __( 'Calendar (project)', 'trecova-companion' ) },
	{ value: 'users', label: __( 'People (team)', 'trecova-companion' ) },
	{ value: 'code', label: __( 'Code (development)', 'trecova-companion' ) },
	{ value: 'tools', label: __( 'Tool (maintenance)', 'trecova-companion' ) },
	{ value: 'monitor', label: __( 'Screen (hardware)', 'trecova-companion' ) },
	{ value: 'shield', label: __( 'Shield (security)', 'trecova-companion' ) },
	{ value: 'chart', label: __( 'Chart (performance)', 'trecova-companion' ) },
	{ value: 'cloud', label: __( 'Cloud (hosting)', 'trecova-companion' ) },
	{ value: 'lock', label: __( 'Padlock (privacy)', 'trecova-companion' ) },
	{ value: 'phone', label: __( 'Phone', 'trecova-companion' ) },
	{ value: 'mail', label: __( 'Email', 'trecova-companion' ) },
	{ value: 'pin', label: __( 'Pin (address)', 'trecova-companion' ) },
	{ value: 'check', label: __( 'Check mark', 'trecova-companion' ) },
];

export function Icon( { name, size = 24 } ) {
	if ( ! ICONS[ name ] ) {
		return null;
	}
	return (
		<svg
			className="trecova-svg"
			width={ size }
			height={ size }
			viewBox="0 0 24 24"
			fill="none"
			stroke="currentColor"
			strokeWidth="2"
			strokeLinecap="round"
			strokeLinejoin="round"
			aria-hidden="true"
			focusable="false"
			dangerouslySetInnerHTML={ { __html: ICONS[ name ] } }
		/>
	);
}
