/**
 * Trecova Companion — gestion des cookies (sans dépendance).
 *
 * Blocage préalable : aucun script de suivi n'est chargé tant que l'internaute n'a pas
 * accepté la finalité correspondante.
 *   - audience  → Google Analytics 4 (et Google Tag Manager)
 *   - publicite → Google Ads, Pixel Meta (et Google Tag Manager)
 *   - social    → vidéos / cartes / boutons de partage (voir embed.js)
 * Scripts ajoutés à la main : <script type="text/plain" data-trecova-purpose="publicite">…</script>
 * ils ne sont exécutés qu'après accord pour leur finalité.
 */
( function () {
	'use strict';

	var cfg = window.trecovaConsent || {};
	var COOKIE = 'trecova_companion_consent';
	var PURPOSES = cfg.purposes || [ 'audience', 'publicite' ];
	var state = null; // { audience: bool, publicite: bool, social: bool }
	var loaded = {};
	var banner, dialog, status, lastFocus;

	/* ---------- Stockage du choix ---------- */

	function readState() {
		var m = document.cookie.match( new RegExp( '(?:^|; )' + COOKIE + '=([^;]*)' ) );
		if ( ! m ) {
			return null;
		}
		var params = {};
		decodeURIComponent( m[ 1 ] ).split( '&' ).forEach( function ( pair ) {
			var kv = pair.split( '=' );
			params[ kv[ 0 ] ] = kv[ 1 ];
		} );
		if ( params.v !== cfg.version ) {
			return null; // Finalités ou partenaires modifiés : on redemande.
		}
		var s = {};
		PURPOSES.forEach( function ( p ) {
			s[ p ] = params[ p ] === '1';
		} );
		return s;
	}

	function writeState( s ) {
		var parts = [ 'v=' + cfg.version ];
		PURPOSES.forEach( function ( p ) {
			parts.push( p + '=' + ( s[ p ] ? '1' : '0' ) );
		} );
		parts.push( 't=' + Math.floor( Date.now() / 1000 ) );
		document.cookie = COOKIE + '=' + encodeURIComponent( parts.join( '&' ) ) +
			'; Max-Age=' + ( ( cfg.days || 182 ) * 86400 ) + '; Path=/; SameSite=Lax' + ( cfg.secure ? '; Secure' : '' );
	}

	function has( p ) {
		return !! ( state && state[ p ] );
	}

	/* ---------- Chargement des traceurs (après consentement uniquement) ---------- */

	function addScript( src ) {
		var s = document.createElement( 'script' );
		s.async = true;
		s.src = src;
		document.head.appendChild( s );
	}

	function consentMode() {
		return {
			analytics_storage: has( 'audience' ) ? 'granted' : 'denied',
			ad_storage: has( 'publicite' ) ? 'granted' : 'denied',
			ad_user_data: has( 'publicite' ) ? 'granted' : 'denied',
			ad_personalization: has( 'publicite' ) ? 'granted' : 'denied',
		};
	}

	function gtagReady() {
		if ( loaded.gtagBase ) {
			return;
		}
		loaded.gtagBase = true;
		window.dataLayer = window.dataLayer || [];
		window.gtag = function () {
			window.dataLayer.push( arguments );
		};
		window.gtag( 'consent', 'default', consentMode() );
		window.gtag( 'js', new Date() );
	}

	function gtagConfig( id ) {
		window.gtag( 'config', id, { cookie_expires: ( cfg.cookieMonths || 13 ) * 30 * 86400 } );
	}

	function applyState() {
		var audience = has( 'audience' );
		var pub = has( 'publicite' );

		if ( ( audience || pub ) ) {
			gtagReady();
			window.gtag( 'consent', 'update', consentMode() );
			window.dataLayer.push( { event: 'trecova_companion_consent', trecova_companion_audience: audience, trecova_companion_publicite: pub, trecova_companion_social: has( 'social' ) } );
		}
		if ( cfg.gtm && ( audience || pub ) && ! loaded.gtm ) {
			loaded.gtm = true;
			window.dataLayer.push( { 'gtm.start': Date.now(), event: 'gtm.js' } );
			addScript( 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent( cfg.gtm ) );
		}
		if ( cfg.ga4 && audience && ! loaded.ga4 ) {
			loaded.ga4 = true;
			addScript( 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent( cfg.ga4 ) );
			gtagConfig( cfg.ga4 );
		}
		if ( cfg.ads && pub && ! loaded.ads ) {
			loaded.ads = true;
			if ( ! loaded.ga4 ) {
				addScript( 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent( cfg.ads ) );
			}
			gtagConfig( cfg.ads );
		}
		if ( cfg.metaPixel && pub && ! loaded.meta ) {
			loaded.meta = true;
			var f = ( window.fbq = function () {
				f.callMethod ? f.callMethod.apply( f, arguments ) : f.queue.push( arguments );
			} );
			if ( ! window._fbq ) {
				window._fbq = f;
			}
			f.push = f;
			f.loaded = true;
			f.version = '2.0';
			f.queue = [];
			addScript( 'https://connect.facebook.net/fr_FR/fbevents.js' );
			window.fbq( 'init', cfg.metaPixel );
			window.fbq( 'track', 'PageView' );
		}

		// Scripts bloqués ajoutés manuellement (type="text/plain" data-trecova-purpose="…").
		document.querySelectorAll( 'script[type="text/plain"][data-trecova-purpose]' ).forEach( function ( old ) {
			if ( ! has( old.getAttribute( 'data-trecova-purpose' ) ) ) {
				return;
			}
			var s = document.createElement( 'script' );
			Array.prototype.forEach.call( old.attributes, function ( a ) {
				if ( a.name !== 'type' && a.name !== 'data-trecova-purpose' ) {
					s.setAttribute( a.name, a.value );
				}
			} );
			s.text = old.text;
			old.parentNode.replaceChild( s, old );
		} );

		document.dispatchEvent( new CustomEvent( 'trecova:consent', { detail: Object.assign( {}, state ) } ) );
	}

	/* ---------- Retrait du consentement ---------- */

	var PURPOSE_COOKIES = {
		audience: /^(_ga|_gid|_gat)/,
		publicite: /^(_gcl|_fbp|_fbc|IDE|test_cookie)/,
	};

	function deleteCookies( purpose ) {
		var re = PURPOSE_COOKIES[ purpose ];
		if ( ! re ) {
			return;
		}
		var parts = location.hostname.split( '.' );
		var domains = [ location.hostname ];
		for ( var i = 1; i < parts.length - 1; i++ ) {
			domains.push( parts.slice( i ).join( '.' ) );
		}
		document.cookie.split( '; ' ).forEach( function ( c ) {
			var name = c.split( '=' )[ 0 ];
			if ( ! re.test( name ) ) {
				return;
			}
			document.cookie = name + '=; Max-Age=0; Path=/';
			domains.forEach( function ( d ) {
				document.cookie = name + '=; Max-Age=0; Path=/; Domain=' + d;
				document.cookie = name + '=; Max-Age=0; Path=/; Domain=.' + d;
			} );
		} );
	}

	/* ---------- Enregistrement d'un choix ---------- */

	function decide( next, message ) {
		var previous = state;
		state = next;
		writeState( next );
		announce( message );
		closeDialog( false );
		hideBanner();

		var withdrawn = previous && PURPOSES.some( function ( p ) {
			return previous[ p ] && ! next[ p ];
		} );
		if ( withdrawn ) {
			PURPOSES.forEach( function ( p ) {
				if ( previous[ p ] && ! next[ p ] ) {
					deleteCookies( p );
				}
			} );
			// Les scripts déjà exécutés ne peuvent pas être déchargés : rechargement.
			window.setTimeout( function () {
				window.location.reload();
			}, 400 );
			return;
		}
		applyState();
	}

	function all( value ) {
		var s = {};
		PURPOSES.forEach( function ( p ) {
			s[ p ] = value;
		} );
		return s;
	}

	function fromSwitches() {
		var s = {};
		PURPOSES.forEach( function ( p ) {
			var el = dialog.querySelector( '[data-trecova-purpose="' + p + '"]' );
			s[ p ] = !! ( el && el.checked );
		} );
		return s;
	}

	function announce( message ) {
		if ( status && message ) {
			status.textContent = '';
			window.setTimeout( function () {
				status.textContent = message;
			}, 50 );
		}
	}

	/* ---------- Premier écran ---------- */

	function showBanner() {
		banner.hidden = false;
	}

	function hideBanner() {
		banner.hidden = true;
	}

	/* ---------- Second niveau (boîte de dialogue modale) ---------- */

	function focusables() {
		return Array.prototype.filter.call(
			dialog.querySelectorAll( 'button, [href], input, summary, [tabindex]:not([tabindex="-1"])' ),
			function ( el ) {
				return ! el.disabled && el.offsetParent !== null;
			}
		);
	}

	function openDialog() {
		lastFocus = document.activeElement;
		PURPOSES.forEach( function ( p ) {
			var el = dialog.querySelector( '[data-trecova-purpose="' + p + '"]' );
			if ( el ) {
				el.checked = has( p ); // Décoché par défaut tant qu'aucun accord n'a été donné.
			}
		} );
		hideBanner();
		dialog.hidden = false;
		document.documentElement.classList.add( 'trecova-consent-open' );
		var first = dialog.querySelector( '[data-trecova-purpose]' ) || focusables()[ 0 ];
		if ( first ) {
			first.focus();
		}
	}

	function closeDialog( restore ) {
		if ( dialog.hidden ) {
			return;
		}
		dialog.hidden = true;
		document.documentElement.classList.remove( 'trecova-consent-open' );
		if ( ! state ) {
			showBanner(); // Aucun choix encore : le premier écran reste affiché.
			var back = banner.querySelector( '[data-trecova-consent-action="customize"][aria-haspopup]' );
			if ( back ) {
				back.focus();
			}
		} else if ( restore !== false && lastFocus && document.contains( lastFocus ) ) {
			lastFocus.focus();
		}
	}

	/* ---------- Initialisation ---------- */

	function init() {
		banner = document.getElementById( 'trecova-consent' );
		dialog = document.getElementById( 'trecova-consent-prefs' );
		status = document.getElementById( 'trecova-consent-status' );
		if ( ! banner || ! dialog ) {
			return;
		}

		state = readState();
		if ( state ) {
			applyState();
		} else {
			showBanner();
		}

		document.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '[data-trecova-consent-action]' );
			if ( btn ) {
				var action = btn.getAttribute( 'data-trecova-consent-action' );
				if ( 'accept' === action ) {
					decide( all( true ), cfg.i18n && cfg.i18n.all );
				} else if ( 'deny' === action ) {
					decide( all( false ), cfg.i18n && cfg.i18n.refused );
				} else if ( 'save' === action ) {
					decide( fromSwitches(), cfg.i18n && cfg.i18n.saved );
				} else if ( 'customize' === action ) {
					openDialog();
				} else if ( 'close' === action ) {
					closeDialog();
				}
				return;
			}
			if ( e.target.closest( 'a[href$="#gerer-cookies"], a[href$="#manage-cookies"]' ) ) {
				e.preventDefault();
				openDialog();
				return;
			}
			if ( e.target === dialog ) {
				closeDialog(); // Clic sur le voile.
				return;
			}
			var link = e.target.closest( 'a[href^="tel:"], a[href^="mailto:"], [data-trecova-conversion]' );
			if ( link ) {
				var href = link.getAttribute( 'href' ) || '';
				conversion( link.getAttribute( 'data-trecova-conversion' ) || ( href.indexOf( 'tel:' ) === 0 ? 'telephone' : 'email' ) );
			}
		} );

		dialog.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key ) {
				e.preventDefault();
				closeDialog();
				return;
			}
			if ( 'Tab' !== e.key ) {
				return;
			}
			var f = focusables();
			if ( ! f.length ) {
				return;
			}
			if ( e.shiftKey && document.activeElement === f[ 0 ] ) {
				e.preventDefault();
				f[ f.length - 1 ].focus();
			} else if ( ! e.shiftKey && document.activeElement === f[ f.length - 1 ] ) {
				e.preventDefault();
				f[ 0 ].focus();
			}
		} );

		// Conversions sur formulaires.
		[ 'wpcf7mailsent', 'fluentform_submission_success', 'wpformsAjaxSubmitSuccess' ].forEach( function ( ev ) {
			document.addEventListener( ev, function () {
				conversion( 'formulaire' );
			} );
		} );
		if ( window.jQuery ) {
			window.jQuery( document ).on( 'fluentform_submission_success wpformsAjaxSubmitSuccess', function () {
				conversion( 'formulaire' );
			} );
		}
	}

	function conversion( method ) {
		if ( has( 'audience' ) || has( 'publicite' ) ) {
			window.dataLayer.push( { event: 'trecova_companion_lead', trecova_companion_method: method } );
		}
		if ( has( 'publicite' ) ) {
			if ( cfg.ads && cfg.adsLabel && window.gtag ) {
				window.gtag( 'event', 'conversion', { send_to: cfg.ads + '/' + cfg.adsLabel } );
			}
			if ( window.fbq ) {
				window.fbq( 'track', 'Lead' );
			}
		}
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}

	// API publique (thème enfant, autres scripts).
	window.trecovaConsentApi = {
		open: function () {
			openDialog();
		},
		has: has,
		state: function () {
			return state ? Object.assign( {}, state ) : null;
		},
		conversion: conversion,
	};
}() );
