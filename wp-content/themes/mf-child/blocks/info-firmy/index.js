( function ( blocks, element, blockEditor, components, i18n ) {
	const el = element.createElement;
	const { useBlockProps, InspectorControls } = blockEditor;
	const { PanelBody, ToggleControl } = components;
	const { __ } = i18n;

	blocks.registerBlockType( 'mf-child/info-firmy', {
		edit: function ( props ) {
			const { attributes, setAttributes } = props;
			const { pokazTelefon } = attributes;
			const blockProps = useBlockProps( {
				className: 'mf-info-firmy',
			} );

			return el(
				element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{
							title: __( 'Ustawienia wizytówki', 'mf-child' ),
							initialOpen: true,
						},
						el( ToggleControl, {
							label: __( 'Pokaż numer telefonu', 'mf-child' ),
							checked: !! pokazTelefon,
							onChange: function ( value ) {
								setAttributes( { pokazTelefon: value } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'p',
						{ className: 'mf-info-firmy__nazwa' },
						el( 'strong', null, __( 'MojaFirma Serwis Komputerowy', 'mf-child' ) )
					),
					pokazTelefon
						? el(
								'p',
								{ className: 'mf-info-firmy__tel' },
								__( 'Tel.: ', 'mf-child' ),
								el(
									'a',
									{ href: 'tel:+48500000000' },
									'+48 500 000 000'
								)
						  )
						: null
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n
);