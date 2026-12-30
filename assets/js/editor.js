
wp.domReady( () => {
	wp.blocks.registerBlockVariation( 'core/group', [
		{
			name: 'group-horizontal-scroll',
			title: 'Horizontal scroll group',
			icon: 'leftright',
			description: 'Items in Horizontal scroll',
			isDefault: false,
			attributes: {
				className: 'is-style-group-horizontal-scroll',
			},
		},
	] );
	wp.blocks.registerBlockVariation( 'core/group', [
		{
			name: 'group-horizontal-scroll-btns',
			title: 'Horizontal scroll group with buttons',
			icon: 'sort',
			description: 'Items in Horizontal scroll with buttons',
			isDefault: false,
			attributes: {
				className: 'is-style-group-horizontal-scroll-btns',
			},
		},
	] );
} );

/* ADD data space height to wp-block-spacer in gutenberg */
wp.data.subscribe( function() {
	setTimeout( function() {
		const spacerBlocks = document.querySelectorAll( '.wp-block.wp-block-spacer' );

		for ( let item = 0; item < spacerBlocks.length; item++ ) {
			const block = spacerBlocks[ item ];

			const style = getComputedStyle( block ),
				height = parseInt( style.height ) || 0;

			block.querySelector( '.components-resizable-box__container' ).setAttribute( 'data-spaceheight', height + 'px' );
		}
	}, 1 );
} );

/* ADD data-hidden-class attribute to elements with hidden-* classes in the editor */
wp.data.subscribe(function() {
	setTimeout(function() {
		const hiddenBlocks = document.querySelectorAll('[class*="hidden-"]');
		hiddenBlocks.forEach(function(block) {
			const hiddenClasses = Array.from(block.classList).filter(function(cls) {
				return cls.startsWith('hidden-');
			});
			if (hiddenClasses.length > 0) {
				block.setAttribute('data-hidden-class', hiddenClasses.join(' '));
			}
		});
	}, 1);
});


/*
 * CTA final (patrón 267): el titular y la entradilla están enlazados a la fuente
 * «aldakin/cta», que en la web los cambia por el texto de cada contenido. En el
 * editor se ve y se edita el texto del propio bloque (el texto por defecto).
 */
wp.domReady( () => {
	if ( ! wp.blocks.registerBlockBindingsSource ) {
		return;
	}
	const own = ( select, clientId, bindings ) => {
		const attrs = select( 'core/block-editor' ).getBlockAttributes( clientId ) || {};
		const values = {};
		Object.keys( bindings ).forEach( ( name ) => {
			const v = attrs[ name ];
			values[ name ] = v && typeof v !== 'string' ? v.toString() : v;
		} );
		return values;
	};
	wp.blocks.registerBlockBindingsSource( {
		name: 'aldakin/cta',
		getValues: ( { select, clientId, bindings } ) => own( select, clientId, bindings ),
		setValues: ( { dispatch, clientId, bindings } ) => {
			const values = {};
			Object.keys( bindings ).forEach( ( name ) => {
				values[ name ] = bindings[ name ].newValue;
			} );
			dispatch( 'core/block-editor' ).updateBlockAttributes( clientId, values );
		},
		canUserEditValue: () => true,
	} );
} );
