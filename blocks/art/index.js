/* Editor side of the Cafe art block. Plain JavaScript: there is no build step. */
( function ( wp ) {
	const el = wp.element.createElement;
	const { __ } = wp.i18n;
	const { useBlockProps, InspectorControls } = wp.blockEditor;
	const { PanelBody, SelectControl, TextControl, TextareaControl, ToggleControl } = wp.components;

	const arts = [
		[ 'grinder', __( 'Hand grinder', 'sunflower-cafe' ) ],
		[ 'menu', __( 'Menu card', 'sunflower-cafe' ) ],
		[ 'mugs', __( 'Three mugs', 'sunflower-cafe' ) ],
		[ 'moka', __( 'Moka pot', 'sunflower-cafe' ) ],
		[ 'board', __( 'Photo board', 'sunflower-cafe' ) ],
		[ 'boat', __( 'Cafe boat', 'sunflower-cafe' ) ],
		[ 'espresso', __( 'Broken espresso machine', 'sunflower-cafe' ) ],
		[ 'pirate', __( 'Pirate scroll boat', 'sunflower-cafe' ) ],
	];

	wp.blocks.registerBlockType( 'sunflower-cafe/art', {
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
						{ title: __( 'Drawing', 'sunflower-cafe' ) },
						el( SelectControl, {
							label: __( 'Drawing', 'sunflower-cafe' ),
							options: arts.map( ( [ value, label ] ) => ( { value, label } ) ),
							...field( 'art' ),
						} ),
						el( TextareaControl, {
							label: __( 'Lettering', 'sunflower-cafe' ),
							help: __( 'One line of the drawing per line here. Leave empty for the original words.', 'sunflower-cafe' ),
							value: attributes.lettering,
							onChange: ( lettering ) => setAttributes( { lettering } ),
							__nextHasNoMarginBottom: true,
						} ),
						el( TextControl, {
							label: __( 'Link', 'sunflower-cafe' ),
							help: __( 'Makes the whole drawing a link. Leave it empty for the grinder, mugs and moka pot, which open their own boxes.', 'sunflower-cafe' ),
							...field( 'url' ),
						} ),
						el( TextControl, {
							label: __( 'Description for screen readers', 'sunflower-cafe' ),
							...field( 'label' ),
						} ),
						el( ToggleControl, {
							label: __( 'Just a picture', 'sunflower-cafe' ),
							help: __( 'Turns off clicking.', 'sunflower-cafe' ),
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
