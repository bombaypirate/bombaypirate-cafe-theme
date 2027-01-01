/* Editor side of the Cafe art block. Plain JavaScript: there is no build step. */
( function ( wp ) {
	const el = wp.element.createElement;
	const { __ } = wp.i18n;
	const { useBlockProps, InspectorControls } = wp.blockEditor;
	const { PanelBody, SelectControl, TextControl, TextareaControl, ToggleControl } = wp.components;

	const arts = [
		[ 'grinder', __( 'Hand grinder', 'bombaypirate-cafe-theme' ) ],
		[ 'menu', __( 'Menu card', 'bombaypirate-cafe-theme' ) ],
		[ 'mugs', __( 'Three mugs', 'bombaypirate-cafe-theme' ) ],
		[ 'moka', __( 'Moka pot', 'bombaypirate-cafe-theme' ) ],
		[ 'board', __( 'Photo board', 'bombaypirate-cafe-theme' ) ],
		[ 'boat', __( 'Cafe boat', 'bombaypirate-cafe-theme' ) ],
		[ 'espresso', __( 'Broken espresso machine', 'bombaypirate-cafe-theme' ) ],
		[ 'pirate', __( 'Pirate scroll boat', 'bombaypirate-cafe-theme' ) ],
	];

	wp.blocks.registerBlockType( 'bombaypirate-cafe-theme/art', {
		edit( { attributes, setAttributes, name } ) {
			const field = ( key ) => ( {
				value: attributes[ key ],
				onChange: ( value ) => setAttributes( { [ key ]: value } ),
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
			} );
			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Drawing', 'bombaypirate-cafe-theme' ) },
						el( SelectControl, {
							label: __( 'Drawing', 'bombaypirate-cafe-theme' ),
							options: arts.map( ( [ value, label ] ) => ( { value, label } ) ),
							...field( 'art' ),
						} ),
						el( TextareaControl, {
							label: __( 'Lettering', 'bombaypirate-cafe-theme' ),
							help: __( 'One line of the drawing per line here. Leave empty for the original words.', 'bombaypirate-cafe-theme' ),
							value: attributes.lettering,
							onChange: ( lettering ) => setAttributes( { lettering } ),
							__nextHasNoMarginBottom: true,
						} ),
						el( TextControl, {
							label: __( 'Link', 'bombaypirate-cafe-theme' ),
							help: __( 'Makes the whole drawing a link. Leave it empty for the grinder, mugs and moka pot, which open their own boxes.', 'bombaypirate-cafe-theme' ),
							...field( 'url' ),
						} ),
						el( TextControl, {
							label: __( 'Description for screen readers', 'bombaypirate-cafe-theme' ),
							...field( 'label' ),
						} ),
						el( ToggleControl, {
							label: __( 'Just a picture', 'bombaypirate-cafe-theme' ),
							help: __( 'Turns off clicking.', 'bombaypirate-cafe-theme' ),
							checked: attributes.decorative,
							onChange: ( decorative ) => setAttributes( { decorative } ),
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					useBlockProps( { className: 'sfc-art sfc-art--' + attributes.art } ),
					el( wp.serverSideRender.ServerSideRender || wp.serverSideRender.default || wp.serverSideRender, { block: name, attributes } )
				)
			);
		},
		save: () => null,
	} );
} )( window.wp );
