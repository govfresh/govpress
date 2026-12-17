/**
 * Primary menu: small-screen toggle and keyboard focus for submenus.
 * Plain JavaScript, no jQuery.
 */
( function() {
	var nav = document.querySelector( '.main-navigation' );
	if ( ! nav ) {
		return;
	}

	var button = nav.querySelector( '.menu-toggle' );
	var menu = nav.querySelector( '.nav-menu' );

	// Toggle the menu on small screens. Hide the button if the menu is missing or empty.
	if ( button ) {
		if ( ! menu || ! menu.children.length ) {
			button.style.display = 'none';
		} else {
			button.addEventListener( 'click', function() {
				var open = nav.classList.toggle( 'toggled-on' );
				button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			} );
		}
	}

	// Mark every menu item that holds keyboard focus, so its submenu stays open.
	function updateFocus() {
		var active = document.activeElement;
		var items = nav.querySelectorAll( 'li.focus' );
		for ( var i = 0; i < items.length; i++ ) {
			items[ i ].classList.remove( 'focus' );
		}
		if ( ! active || ! nav.contains( active ) ) {
			return;
		}
		for ( var el = active.parentElement; el && el !== nav; el = el.parentElement ) {
			if ( 'LI' === el.tagName ) {
				el.classList.add( 'focus' );
			}
		}
	}

	nav.addEventListener( 'focusin', updateFocus );
	nav.addEventListener( 'focusout', function() {
		// Wait until focus has landed on the next element.
		setTimeout( updateFocus, 0 );
	} );
} )();
