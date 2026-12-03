/* Trecova Companion — chargement des contenus externes : au clic, ou automatiquement si la
   finalité « Réseaux sociaux et contenus externes » a été acceptée. */
( function () {
	'use strict';

	function load( box, autoplay ) {
		if ( box.classList.contains( 'is-loaded' ) ) {
			return null;
		}
		var src = box.getAttribute( 'data-trecova-embed-src' );
		var iframe = document.createElement( 'iframe' );
		iframe.src = src + ( autoplay && src.indexOf( 'youtube' ) > -1 ? ( src.indexOf( '?' ) > -1 ? '&' : '?' ) + 'autoplay=1' : '' );
		iframe.title = box.getAttribute( 'data-trecova-embed-title' );
		iframe.setAttribute( 'allow', 'autoplay; encrypted-media; fullscreen; picture-in-picture' );
		iframe.setAttribute( 'allowfullscreen', '' );
		iframe.setAttribute( 'loading', 'lazy' );
		iframe.setAttribute( 'referrerpolicy', 'strict-origin-when-cross-origin' );
		box.innerHTML = '';
		box.appendChild( iframe );
		box.classList.add( 'is-loaded' );
		return iframe;
	}

	function loadAll() {
		document.querySelectorAll( '.trecova-embed' ).forEach( function ( box ) {
			load( box, false );
		} );
	}

	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest( '.trecova-embed__btn' );
		if ( ! btn ) {
			return;
		}
		var iframe = load( btn.closest( '.trecova-embed' ), true );
		if ( iframe ) {
			iframe.focus();
		}
	} );

	document.addEventListener( 'trecova:consent', function ( e ) {
		if ( e.detail && e.detail.social ) {
			loadAll();
		}
	} );

	function init() {
		if ( window.trecovaConsentApi && window.trecovaConsentApi.has( 'social' ) ) {
			loadAll();
		}
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
