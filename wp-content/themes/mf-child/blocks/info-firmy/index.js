( function ( blocks, element, blockEditor, serverSideRender, components, i18n ) {
	const el = element.createElement;
	const { useBlockProps, InspectorControls } = blockEditor;
	const { PanelBody, ToggleControl } = components;
	const ServerSideRender = serverSideRender;
	const { __ } = i18n;

	blocks.registerBlockType( 'mf-child/info-firmy', {
		edit: function ( props ) {
			const { attributes, setAttributes } = props;
			const { pokazTelefon } = attributes;
			const blockProps = useBlockProps();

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
					el( ServerSideRender, {
						block: 'mf-child/info-firmy',
						attributes: attributes,
					} )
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
	window.wp.serverSideRender,
	window.wp.components,
	window.wp.i18n
);
