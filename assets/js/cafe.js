/* The café counter and the pirate's voyage. No dependencies. */
( function () {
	const root = document.documentElement;
	root.classList.add( 'cafe-js' );
	const words = window.bombaypirateCafe || { close: 'Close' };

	/* ---------- Counter: each .cafe-item is one drawing plus the slips it opens ---------- */
	let busy = false;
	let open = null;

	const ticketOf = ( item ) => item.closest( '.cafe-scene' )?.querySelector( '.cafe-ticket' );

	function close( refocus ) {
		if ( ! open ) {
			return;
		}
		const { item, button, art } = open;
		item.classList.remove( 'is-open' );
		art.classList.remove( 'is-brewing' );
		button.setAttribute( 'aria-expanded', 'false' );
		item.closest( '.cafe-scene' )?.classList.remove( 'has-open' );
		const ticket = ticketOf( item );
		if ( ticket ) {
			ticket.textContent = ticket.dataset.idle;
		}
		open = null;
		if ( refocus ) {
			button.focus();
		}
	}

	/* The crank is turned by script, so it answers a click even with reduced motion on. */
	function turnCrank( art, ms ) {
		const crank = art.querySelector( '.crank' );
		const start = performance.now();
		const step = ( now ) => {
			const k = Math.min( 1, Math.max( 0, ( now - start ) / ms ) );
			const a = 2 * Math.PI * 5 * ( k < 0.5 ? 2 * k * k : 1 - 2 * ( 1 - k ) * ( 1 - k ) );
			crank.setAttribute( 'transform', `translate(85 0) scale(${ Math.cos( a ).toFixed( 3 ) } 1) skewY(${ ( Math.sin( a ) * 9 ).toFixed( 2 ) }) translate(-85 0)` );
			if ( k < 1 ) {
				requestAnimationFrame( step );
			} else {
				crank.removeAttribute( 'transform' );
			}
		};
		requestAnimationFrame( step );
	}

	/* What each drawing does before its slips appear: [ time, start, end ] */
	const acts = {
		grinder: [ 2200, ( art ) => { art.classList.add( 'is-grinding' ); turnCrank( art, 2200 ); }, ( art ) => art.classList.remove( 'is-grinding' ) ],
		moka: [ 1500, ( art ) => {
			art.classList.add( 'is-rumbling' );
			setTimeout( () => { art.classList.remove( 'is-rumbling' ); art.classList.add( 'is-brewing' ); }, 600 );
		}, () => {} ],
		mugs: [ 900, ( art ) => art.classList.add( 'is-poured' ), () => {} ],
	};

	document.querySelectorAll( '.cafe-ticket' ).forEach( ( ticket ) => {
		ticket.dataset.idle = ticket.textContent;
		ticket.setAttribute( 'aria-live', 'polite' );
	} );

	document.querySelectorAll( '.cafe-item' ).forEach( ( item ) => {
		const art = item.querySelector( '.sfc-art' );
		const button = item.querySelector( 'button.sfc-art__face' );
		const slips = item.querySelector( '.cafe-slips' );
		if ( ! art || ! button || ! slips ) {
			return;
		}
		const kind = Object.keys( acts ).find( ( k ) => art.classList.contains( 'sfc-art--' + k ) );
		const [ ms, start, end ] = acts[ kind ] || [ 0, () => {}, () => {} ];
		button.setAttribute( 'aria-expanded', 'false' );

		const x = document.createElement( 'button' );
		x.type = 'button';
		x.className = 'cafe-slips__close';
		x.setAttribute( 'aria-label', words.close );
		x.textContent = '×';
		x.addEventListener( 'click', () => close( true ) );
		slips.prepend( x );

		button.addEventListener( 'click', () => {
			if ( busy ) {
				return;
			}
			if ( open ) {
				close();
				return;
			}
			busy = true;
			start( art );
			setTimeout( () => {
				busy = false;
				end( art );
				open = { item, button, art };
				item.classList.add( 'is-open' );
				button.setAttribute( 'aria-expanded', 'true' );
				item.closest( '.cafe-scene' )?.classList.add( 'has-open' );
				const ticket = ticketOf( item );
				const title = slips.querySelector( '.cafe-slips__title' );
				if ( ticket && title ) {
					ticket.textContent = title.textContent;
				}
			}, ms );
		} );
	} );

	document.querySelectorAll( '.cafe-scene .cafe-stage' ).forEach( ( stage ) => {
		const veil = document.createElement( 'div' );
		veil.className = 'cafe-veil';
		veil.addEventListener( 'click', () => close() );
		// inside the stage, so it sits under the open object; wide enough to cover the page
		veil.style.cssText = 'left:-100vw;right:-100vw;top:-100vh;bottom:-100vh';
		stage.append( veil );
	} );
	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' ) {
			close( true );
		}
	} );

	/* The wall boat keeps its sunflower up once clicked. */
	document.querySelectorAll( '.sfc-art--boat button' ).forEach( ( boat ) => {
		boat.setAttribute( 'aria-pressed', 'false' );
		boat.addEventListener( 'click', () => boat.setAttribute( 'aria-pressed', String( boat.getAttribute( 'aria-pressed' ) !== 'true' ) ) );
	} );

	/* ---------- Pirate: sails left to right, raises the flag at halfway ---------- */
	const sea = document.querySelector( '.sfc-art--pirate' );
	if ( ! sea ) {
		return;
	}
	const boat = sea.querySelector( '.sfc-sea__boat' );
	const say = sea.querySelector( '.sfc-sea__say' );
	const done = sea.querySelector( '.sfc-sea__done' );
	let frame = 0;
	function sail() {
		frame = 0;
		const max = root.scrollHeight - window.innerHeight;
		const p = max > 0 ? Math.min( 1, Math.max( 0, window.scrollY / max ) ) : 0;
		const width = root.clientWidth;
		const size = boat.offsetWidth;
		const x = p * ( width - size );
		const head = x + size * 0.26;
		const sayX = Math.max( 8, Math.min( width - say.offsetWidth - 8, head - 30 ) );
		boat.style.transform = `translateX(${ x }px)`;
		done.style.width = x + size / 2 + 'px';
		say.style.transform = `translateX(${ sayX }px)`;
		say.style.setProperty( '--tail', head - sayX - 6 + 'px' );
		sea.classList.toggle( 'is-halfway', p >= 0.5 );
		sea.classList.toggle( 'is-talking', p >= 0.5 && p < 0.75 );
	}
	const ask = () => {
		frame = frame || requestAnimationFrame( sail );
	};
	window.addEventListener( 'scroll', ask, { passive: true } );
	window.addEventListener( 'resize', ask );
	new ResizeObserver( ask ).observe( document.body );
	sail();
} )();
