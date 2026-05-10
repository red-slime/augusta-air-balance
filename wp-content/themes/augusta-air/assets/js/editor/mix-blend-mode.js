( function () {
	const { addFilter }                    = wp.hooks;
	const { createHigherOrderComponent }   = wp.compose;
	const { Fragment, createElement: el }  = wp.element;
	const { InspectorControls }            = wp.blockEditor;
	const { PanelBody, SelectControl }     = wp.components;

	const ATTRIBUTE = 'mixBlendMode';
	const NAMESPACE = 'augusta-air/mix-blend-mode';

	const options = [
		{ label: '— None —',     value: ''             },
		{ label: 'Normal',       value: 'normal'       },
		{ label: 'Multiply',     value: 'multiply'     },
		{ label: 'Screen',       value: 'screen'       },
		{ label: 'Overlay',      value: 'overlay'      },
		{ label: 'Darken',       value: 'darken'       },
		{ label: 'Lighten',      value: 'lighten'      },
		{ label: 'Color Dodge',  value: 'color-dodge'  },
		{ label: 'Color Burn',   value: 'color-burn'   },
		{ label: 'Hard Light',   value: 'hard-light'   },
		{ label: 'Soft Light',   value: 'soft-light'   },
		{ label: 'Difference',   value: 'difference'   },
		{ label: 'Exclusion',    value: 'exclusion'    },
		{ label: 'Hue',          value: 'hue'          },
		{ label: 'Saturation',   value: 'saturation'   },
		{ label: 'Color',        value: 'color'        },
		{ label: 'Luminosity',   value: 'luminosity'   },
		{ label: 'Plus Darker',  value: 'plus-darker'  },
		{ label: 'Plus Lighter', value: 'plus-lighter' },
	];

	// 1. Register attribute on every block type.
	addFilter(
		'blocks.registerBlockType',
		NAMESPACE + '-attribute',
		function ( settings ) {
			return Object.assign( {}, settings, {
				attributes: Object.assign( {}, settings.attributes, {
					[ ATTRIBUTE ]: { type: 'string', default: '' },
				} ),
			} );
		}
	);

	// 2. Add SelectControl in the block inspector.
	addFilter(
		'editor.BlockEdit',
		NAMESPACE + '-control',
		createHigherOrderComponent( function ( BlockEdit ) {
			return function ( props ) {
				const { attributes, setAttributes, isSelected } = props;
				const value = attributes[ ATTRIBUTE ] || '';

				return el(
					Fragment,
					null,
					el( BlockEdit, props ),
					isSelected &&
						el(
							InspectorControls,
							null,
							el(
								PanelBody,
								{ title: 'Mix Blend Mode', initialOpen: false },
								el( SelectControl, {
									label: 'Mix Blend Mode',
									value: value,
									options: options,
									onChange: function ( next ) {
										setAttributes( { [ ATTRIBUTE ]: next } );
									},
								} )
							)
						)
				);
			};
		}, 'withMixBlendModeControl' )
	);

	// 3. Reflect the value visually inside the editor canvas.
	addFilter(
		'editor.BlockListBlock',
		NAMESPACE + '-preview',
		createHigherOrderComponent( function ( BlockListBlock ) {
			return function ( props ) {
				const value = props.attributes[ ATTRIBUTE ];

				if ( ! value ) {
					return el( BlockListBlock, props );
				}

				const wrapperProps = Object.assign( {}, props.wrapperProps, {
					style: Object.assign(
						{},
						props.wrapperProps && props.wrapperProps.style,
						{ mixBlendMode: value }
					),
				} );

				return el( BlockListBlock, Object.assign( {}, props, { wrapperProps } ) );
			};
		}, 'withMixBlendModePreview' )
	);
} )();
