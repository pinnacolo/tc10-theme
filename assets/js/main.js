/**
 * TC10 — mobile menu.
 */
( function () {
	const toggle = document.querySelector( '.site-header__toggle' );
	const nav = document.getElementById( 'site-nav' );
	if ( ! toggle || ! nav ) {
		return;
	}

	const setOpen = ( open ) => {
		document.body.classList.toggle( 'menu-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	};

	toggle.addEventListener( 'click', () => {
		setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
	} );

	// Close after choosing a link (most links point to sections of the page).
	nav.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( 'a' ) ) {
			setOpen( false );
		}
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' && document.body.classList.contains( 'menu-open' ) ) {
			setOpen( false );
			toggle.focus();
		}
	} );

	window.matchMedia( '(min-width: 900px)' ).addEventListener( 'change', ( event ) => {
		if ( event.matches ) {
			setOpen( false );
		}
	} );
}() );
