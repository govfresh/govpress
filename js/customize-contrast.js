/**
 * Customizer: warn under a color control when the picked color is too faint
 * to read easily (less than 7:1 contrast, WCAG AAA 1.4.6).
 *
 * Settings and text come from inc/accessibility.php (govpressContrast).
 */
( function( api, data ) {
	if ( ! api || ! data ) {
		return;
	}

	function luminance( hex ) {
		hex = String( hex || '' ).replace( '#', '' );
		if ( hex.length === 3 ) {
			hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
		}
		if ( ! /^[0-9a-f]{6}$/i.test( hex ) ) {
			return null;
		}
		var rgb = [ 0, 2, 4 ].map( function( i ) {
			var c = parseInt( hex.substr( i, 2 ), 16 ) / 255;
			return c <= 0.03928 ? c / 12.92 : Math.pow( ( c + 0.055 ) / 1.055, 2.4 );
		} );
		return 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2];
	}

	function ratio( a, b ) {
		var la = luminance( a ), lb = luminance( b );
		if ( la === null || lb === null ) {
			return null;
		}
		return ( Math.max( la, lb ) + 0.05 ) / ( Math.min( la, lb ) + 0.05 );
	}

	// Lowest contrast of the color against each background it sits on.
	function lowest( color, backgrounds ) {
		var low = null;
		backgrounds.forEach( function( bg ) {
			var r = ratio( color, bg );
			if ( r !== null && ( low === null || r < low ) ) {
				low = r;
			}
		} );
		return low;
	}

	function format( r ) {
		return ( Math.floor( r * 100 ) / 100 ).toString();
	}

	// Control id => setting id, and what the color is checked against.
	var checks = [
		{ control: 'primary_color', setting: 'govpress[primary_color]', against: [ '#ffffff' ], text: data.onWhite },
		{ control: 'primary_link_color', setting: 'govpress[primary_link_color]', against: data.backgrounds, text: data.onPage },
		{ control: 'primary_link_hover', setting: 'govpress[primary_link_hover]', against: data.backgrounds, text: data.onPage },
		{ control: 'header_tagline_color', setting: 'govpress[header_taglinecolor]', against: data.backgrounds, text: data.onPage },
		{ control: 'header_textcolor', setting: 'header_textcolor', against: data.backgrounds, text: data.onPage }
	];

	function aaaOn() {
		var s = api( 'govpress[aaa_contrast]' );
		return s ? !! s.get() : true;
	}

	function update( check ) {
		var control = api.control( check.control );
		var setting = api( check.setting );
		if ( ! control || ! setting ) {
			return;
		}
		control.notifications.remove( 'govpress_contrast' );

		var color = setting.get();
		if ( ! color || color === 'blank' ) {
			return;
		}
		if ( color.charAt( 0 ) !== '#' ) {
			color = '#' + color;
		}
		var r = lowest( color, check.against );
		if ( r === null || r >= data.min ) {
			return;
		}

		var message = check.text.replace( '%s', format( r ) ) + ' ' + data.needs;
		if ( r < 4.5 ) {
			message += ' ' + data.aaFail;
		}
		if ( aaaOn() ) {
			message += ' ' + data.fallback;
		}
		control.notifications.add( new api.Notification( 'govpress_contrast', {
			type: 'warning', // A warning, not an error, so it never blocks saving.
			message: message
		} ) );
	}

	function updateAll() {
		checks.forEach( update );
	}

	api.bind( 'ready', function() {
		checks.forEach( function( check ) {
			api( check.setting, function( setting ) {
				setting.bind( function() {
					update( check );
				} );
			} );
		} );
		api( 'govpress[aaa_contrast]', function( setting ) {
			setting.bind( updateAll );
		} );
		updateAll();
	} );
}( window.wp && window.wp.customize, window.govpressContrast ) );
