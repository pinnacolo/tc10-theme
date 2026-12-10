/**
 * TC10 — scroll reveal.
 *
 * Elements that are below the screen when the page loads fade and rise into place as
 * they scroll into view; elements entering together are staggered. The top of each
 * page is animated by CSS instead (see main.css, "Motion").
 */
( function () {
	const root = document.documentElement;
	if ( ! root.classList.contains( 'has-reveal' ) || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	const SELECTOR = [
		'.split__aside',
		'.argument',
		'.expertise__aside > *',
		'.tile',
		'.statement .container > *',
		'.about__intl-media',
		'.about__intl-text > *',
		'.about__team-text > *',
		'.about__team-media',
		'.about__pair > *',
		'.clients .h2',
		'.clients__item',
		'.faq .h2',
		'.faq__item',
		'.insights .h2',
		'.insight-card',
		'.insights .center',
		'.contact__inner > *',
		'.case-card',
		'.case-text .container > *',
		'.media-pair > *',
		'.case-highlight .container > *',
		'.case-results .container > .h3',
		'.metric',
		'.metrics__note',
		'.next-up .h3',
		'.page-narrative .container > *',
		'.scope__aside',
		'.scope__item',
		'.featured-work__text > *',
		'.featured-work__media > .media',
		'.media-row > *',
		'.connected .h2',
		'.connected__item',
		'.connected__back',
		'.team__head > *',
		'.profile',
		'.together__grid > *',
		'.site-footer__brand',
		'.site-footer__col',
	].join( ',' );

	const STAGGER = 90; // ms between elements revealed together.
	const MAX_STEPS = 6;
	const DURATION = 1700; // Longest transition (images), plus margin.

	const reveal = ( el, delay ) => {
		el.style.setProperty( '--reveal-delay', delay + 'ms' );
		el.classList.add( 'is-revealed' );
		// Once in place, hand the element back to its normal styles (hover effects etc.).
		window.setTimeout( () => {
			el.removeAttribute( 'data-reveal' );
			el.classList.remove( 'is-revealed' );
			el.style.removeProperty( '--reveal-delay' );
		}, delay + DURATION );
	};

	const observer = new IntersectionObserver(
		( entries ) => {
			const entering = entries
				.filter( ( entry ) => entry.isIntersecting )
				.map( ( entry ) => entry.target )
				.sort( ( a, b ) => ( a.compareDocumentPosition( b ) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1 ) );
			entering.forEach( ( el, i ) => {
				observer.unobserve( el );
				reveal( el, Math.min( i, MAX_STEPS ) * STAGGER );
			} );
		},
		{ rootMargin: '0px 0px -10% 0px', threshold: 0 }
	);

	const fold = window.innerHeight;
	document.querySelectorAll( SELECTOR ).forEach( ( el ) => {
		// Leave what is already on screen alone, so nothing visible blinks out.
		if ( el.getBoundingClientRect().top < fold ) {
			return;
		}
		el.setAttribute( 'data-reveal', '' );
		observer.observe( el );
	} );
}() );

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
