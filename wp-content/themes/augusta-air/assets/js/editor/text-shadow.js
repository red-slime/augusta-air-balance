( function () {
	const { addFilter }                   = wp.hooks;
	const { createHigherOrderComponent }  = wp.compose;
	const { Fragment, createElement: el } = wp.element;
	const { InspectorControls }           = wp.blockEditor;
	const {
		PanelBody,
		RangeControl,
		ColorPicker,
		BaseControl,
		Button,
	} = wp.components;

	const BLOCK     = 'core/heading';
	const NAMESPACE = 'augusta-air/text-shadow';

	// 1. Register attributes on heading blocks only.
	addFilter(
		'blocks.registerBlockType',
		NAMESPACE + '-attribute',
		function ( settings, name ) {
			if ( name !== BLOCK ) return settings;
			return Object.assign( {}, settings, {
				attributes: Object.assign( {}, settings.attributes, {
					textShadowX:     { type: 'number', default: 2  },
					textShadowY:     { type: 'number', default: 2  },
					textShadowBlur:  { type: 'number', default: 4  },
					textShadowColor: { type: 'string', default: '' },
				} ),
			} );
		}
	);

	// 2. Inspector panel — only appears when a heading block is selected.
	addFilter(
		'editor.BlockEdit',
		NAMESPACE + '-control',
		createHigherOrderComponent( function ( BlockEdit ) {
			return function ( props ) {
				if ( props.name !== BLOCK ) return el( BlockEdit, props );

				const { attributes, setAttributes, isSelected } = props;
				const {
					textShadowX,
					textShadowY,
					textShadowBlur,
					textShadowColor,
				} = attributes;

				const hasTextShadow = !! textShadowColor;

				return el(
					Fragment,
					null,
					el( BlockEdit, props ),
					isSelected && el(
						InspectorControls,
						null,
						el(
							PanelBody,
							{ title: 'Text Shadow', initialOpen: false },
							el(
								BaseControl,
								{
									label: 'Color',
									__nextHasNoMarginBottom: true,
								},
								el( ColorPicker, {
									color:        textShadowColor || '#000000',
									enableAlpha:  true,
									defaultValue: '#000000',
									onChange: function ( color ) {
										setAttributes( { textShadowColor: color } );
									},
								} )
							),
							el( RangeControl, {
								label:                  'Offset X',
								value:                  textShadowX,
								min:                    -50,
								max:                    50,
								__nextHasNoMarginBottom: true,
								onChange: function ( val ) {
									setAttributes( { textShadowX: val } );
								},
							} ),
							el( RangeControl, {
								label:                  'Offset Y',
								value:                  textShadowY,
								min:                    -50,
								max:                    50,
								__nextHasNoMarginBottom: true,
								onChange: function ( val ) {
									setAttributes( { textShadowY: val } );
								},
							} ),
							el( RangeControl, {
								label:                  'Blur Radius',
								value:                  textShadowBlur,
								min:                    0,
								max:                    100,
								__nextHasNoMarginBottom: true,
								onChange: function ( val ) {
									setAttributes( { textShadowBlur: val } );
								},
							} ),
							hasTextShadow && el(
								Button,
								{
									variant:     'secondary',
									isDestructive: true,
									style:       { marginTop: '12px', width: '100%' },
									onClick: function () {
										setAttributes( { textShadowColor: '' } );
									},
								},
								'Remove Shadow'
							)
						)
					)
				);
			};
		}, 'withTextShadowControl' )
	);

	// 3. Live preview inside the editor canvas.
	// text-shadow is an inherited property so applying it to the block wrapper
	// cascades down to the <h1>–<h6> element inside.
	addFilter(
		'editor.BlockListBlock',
		NAMESPACE + '-preview',
		createHigherOrderComponent( function ( BlockListBlock ) {
			return function ( props ) {
				if ( props.name !== BLOCK || ! props.attributes.textShadowColor ) {
					return el( BlockListBlock, props );
				}

				const { textShadowX, textShadowY, textShadowBlur, textShadowColor } = props.attributes;
				const textShadow =
					textShadowX + 'px ' +
					textShadowY + 'px ' +
					textShadowBlur + 'px ' +
					textShadowColor;

				const wrapperProps = Object.assign( {}, props.wrapperProps, {
					style: Object.assign(
						{},
						props.wrapperProps && props.wrapperProps.style,
						{ textShadow: textShadow }
					),
				} );

				return el( BlockListBlock, Object.assign( {}, props, { wrapperProps: wrapperProps } ) );
			};
		}, 'withTextShadowPreview' )
	);
} )();
