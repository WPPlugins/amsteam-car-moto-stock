(function (blocks, element, blockEditor, components, serverSideRender) {
	"use strict";

	if (
		!blocks ||
		!element ||
		!blockEditor ||
		!components ||
		!serverSideRender
	) {
		return;
	}

	var el = element.createElement;
	var Fragment = element.Fragment;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var RangeControl = components.RangeControl;
	var ToggleControl = components.ToggleControl;
	var ServerSideRender = serverSideRender;

	var vars = typeof amsteam_blocks_vars !== "undefined" ? amsteam_blocks_vars : {};
	var L = vars.labels || {};

	function makeCarFilterControls(attrs, setAttributes) {
		return [
			el(SelectControl, {
				key: "car_type",
				label: L.car_type || "Vehicle Type",
				value: attrs.car_type || "",
				options: vars.car_types || [],
				onChange: function (val) {
					setAttributes({ car_type: val });
				},
			}),
			el(SelectControl, {
				key: "car_make",
				label: L.car_make || "Make / Brand",
				value: attrs.car_make || "",
				options: vars.car_makes || [],
				onChange: function (val) {
					setAttributes({ car_make: val });
				},
			}),
			el(SelectControl, {
				key: "car_status",
				label: L.car_status || "Vehicle Status",
				value: attrs.car_status || "",
				options: vars.car_statuses || [],
				onChange: function (val) {
					setAttributes({ car_status: val });
				},
			}),
			el(SelectControl, {
				key: "dealer",
				label: L.dealer || "Dealership",
				value: attrs.dealer || "",
				options: vars.dealers || [],
				onChange: function (val) {
					setAttributes({ dealer: val });
				},
			}),
			el(SelectControl, {
				key: "orderby",
				label: L.orderby || "Order By",
				value: attrs.orderby || "date",
				options: [
					{ label: L.date || "Date", value: "date" },
					{ label: L.price || "Price", value: "price" },
					{ label: L.year || "Year", value: "year" },
					{ label: L.mileage || "Mileage", value: "mileage" },
					{ label: L.rand || "Random", value: "rand" },
				],
				onChange: function (val) {
					setAttributes({ orderby: val });
				},
			}),
			el(SelectControl, {
				key: "order",
				label: L.order || "Sort Direction",
				value: attrs.order || "DESC",
				options: [
					{ label: L.desc || "Descending (DESC)", value: "DESC" },
					{ label: L.asc || "Ascending (ASC)", value: "ASC" },
				],
				onChange: function (val) {
					setAttributes({ order: val });
				},
			}),
		];
	}

	function registerAmsBlock(name, title, icon, getControls) {
		blocks.registerBlockType("amsteam-car-moto-stock/" + name, {
			title: title,
			icon: icon,
			category: " amsteam-car-moto-stock",
			edit: function (props) {
				var attrs = props.attributes;
				var setAttributes = props.setAttributes;
				var controls = getControls
					? getControls(attrs, setAttributes)
					: [];

				return el(
					Fragment,
					null,
					controls.length > 0 &&
						el(
							InspectorControls,
							null,
							el(
								PanelBody,
								{
									title: L.settings || "Block Settings",
									initialOpen: true,
								},
								controls,
							),
						),
					el(ServerSideRender, {
						block: "amsteam-car-moto-stock/" + name,
						attributes: attrs,
					}),
				);
			},
			save: function () {
				return null;
			},
		});
	}

	registerAmsBlock(
		"cars",
		"Vehicles List",
		"car",
		function (attrs, setAttributes) {
			return [
				el(SelectControl, {
					key: "layout",
					label: L.layout || "Layout",
					value: attrs.layout || "grid",
					options: [
						{ label: L.grid || "Grid View", value: "grid" },
						{ label: L.list || "List View", value: "list" },
					],
					onChange: function (val) {
						setAttributes({ layout: val });
					},
				}),
				el(RangeControl, {
					key: "columns",
					label: L.columns || "Columns",
					value: attrs.columns || 3,
					min: 2,
					max: 4,
					onChange: function (val) {
						setAttributes({ columns: val });
					},
				}),
				el(RangeControl, {
					key: "per_page",
					label: L.per_page || "Items Per Page / Limit",
					value: attrs.per_page || 12,
					min: 1,
					max: 60,
					onChange: function (val) {
						setAttributes({ per_page: val });
					},
				}),
				el(ToggleControl, {
					key: "pagination",
					label: L.pagination || "Show Pagination",
					checked: !!attrs.pagination,
					onChange: function (val) {
						setAttributes({ pagination: val });
					},
				}),
			].concat(makeCarFilterControls(attrs, setAttributes));
		},
	);

	registerAmsBlock(
		"featured-cars",
		"Featured Vehicles",
		"star-filled",
		function (attrs, setAttributes) {
			return [
				el(SelectControl, {
					key: "layout",
					label: L.layout || "Layout",
					value: attrs.layout || "grid",
					options: [
						{ label: L.grid || "Grid View", value: "grid" },
						{ label: L.list || "List View", value: "list" },
					],
					onChange: function (val) {
						setAttributes({ layout: val });
					},
				}),
				el(RangeControl, {
					key: "columns",
					label: L.columns || "Columns",
					value: attrs.columns || 3,
					min: 2,
					max: 4,
					onChange: function (val) {
						setAttributes({ columns: val });
					},
				}),
				el(RangeControl, {
					key: "per_page",
					label: L.per_page || "Items Per Page / Limit",
					value: attrs.per_page || 6,
					min: 1,
					max: 30,
					onChange: function (val) {
						setAttributes({ per_page: val });
					},
				}),
				el(ToggleControl, {
					key: "pagination",
					label: L.pagination || "Show Pagination",
					checked: !!attrs.pagination,
					onChange: function (val) {
						setAttributes({ pagination: val });
					},
				}),
			].concat(makeCarFilterControls(attrs, setAttributes));
		},
	);

	registerAmsBlock(
		"car-carousel",
		"Vehicles Carousel",
		"slides",
		function (attrs, setAttributes) {
			return [
				el(RangeControl, {
					key: "per_page",
					label: L.per_page || "Items Per Page / Limit",
					value: attrs.per_page || 9,
					min: 1,
					max: 30,
					onChange: function (val) {
						setAttributes({ per_page: val });
					},
				}),
			].concat(makeCarFilterControls(attrs, setAttributes));
		},
	);

	registerAmsBlock(
		"search",
		"Search Form",
		"search",
		function (attrs, setAttributes) {
			return [
				el(SelectControl, {
					key: "style",
					label: L.style || "Search Form Style",
					value: attrs.style || "compact",
					options: [
						{ label: L.compact || "Compact", value: "compact" },
						{ label: L.expanded || "Expanded", value: "expanded" },
					],
					onChange: function (val) {
						setAttributes({ style: val });
					},
				}),
			];
		},
	);

	registerAmsBlock(
		"advanced-search",
		"Advanced Search",
		"filter",
		function (attrs, setAttributes) {
			return [
				el(SelectControl, {
					key: "layout",
					label: L.layout || "Layout",
					value: attrs.layout || "grid",
					options: [
						{ label: L.grid || "Grid View", value: "grid" },
						{ label: L.list || "List View", value: "list" },
					],
					onChange: function (val) {
						setAttributes({ layout: val });
					},
				}),
				el(RangeControl, {
					key: "columns",
					label: L.columns || "Columns",
					value: attrs.columns || 3,
					min: 2,
					max: 4,
					onChange: function (val) {
						setAttributes({ columns: val });
					},
				}),
				el(RangeControl, {
					key: "per_page",
					label: L.per_page || "Items Per Page / Limit",
					value: attrs.per_page || 12,
					min: 1,
					max: 60,
					onChange: function (val) {
						setAttributes({ per_page: val });
					},
				}),
			];
		},
	);

	registerAmsBlock("compare", "Compare Vehicles", "columns", null);

	registerAmsBlock(
		"managers",
		"Managers Directory",
		"businessman",
		function (attrs, setAttributes) {
			return [
				el(SelectControl, {
					key: "layout",
					label: L.layout || "Layout",
					value: attrs.layout || "grid",
					options: [
						{ label: L.grid || "Grid View", value: "grid" },
						{ label: L.list || "List View", value: "list" },
						{
							label: L.carousel || "Carousel Slider",
							value: "carousel",
						},
					],
					onChange: function (val) {
						setAttributes({ layout: val });
					},
				}),
				el(RangeControl, {
					key: "columns",
					label: L.columns || "Columns",
					value: attrs.columns || 3,
					min: 2,
					max: 4,
					onChange: function (val) {
						setAttributes({ columns: val });
					},
				}),
				el(RangeControl, {
					key: "per_page",
					label: L.per_page || "Items Per Page / Limit",
					value: attrs.per_page || 12,
					min: 1,
					max: 60,
					onChange: function (val) {
						setAttributes({ per_page: val });
					},
				}),
				el(SelectControl, {
					key: "dealer",
					label: L.dealer || "Dealership",
					value: attrs.dealer || "",
					options: vars.dealers || [],
					onChange: function (val) {
						setAttributes({ dealer: val });
					},
				}),
			];
		},
	);

	registerAmsBlock(
		"dealers",
		"Dealerships Directory",
		"building",
		function (attrs, setAttributes) {
			return [
				el(RangeControl, {
					key: "columns",
					label: L.columns || "Columns",
					value: attrs.columns || 3,
					min: 2,
					max: 4,
					onChange: function (val) {
						setAttributes({ columns: val });
					},
				}),
				el(RangeControl, {
					key: "number",
					label: L.number || "Number of Dealerships",
					value: attrs.number || 12,
					min: 1,
					max: 60,
					onChange: function (val) {
						setAttributes({ number: val });
					},
				}),
				el(ToggleControl, {
					key: "hide_empty",
					label: L.hide_empty || "Hide Empty Dealerships",
					checked: !!attrs.hide_empty,
					onChange: function (val) {
						setAttributes({ hide_empty: val });
					},
				}),
			];
		},
	);

	registerAmsBlock(
		"account",
		"Account",
		"admin-users",
		function (attrs, setAttributes) {
			return [
				el(SelectControl, {
					key: "tab",
					label: L.default_tab || "Default Tab",
					value: attrs.tab || "dashboard",
					options: [
						{
							label: L.tab_dashboard || "Dashboard",
							value: "dashboard",
						},
						{
							label: L.tab_submit_car || "Submit Vehicle",
							value: "submit_car",
						},
						{
							label: L.tab_my_cars || "My Vehicles",
							value: "my_cars",
						},
						{
							label: L.tab_my_profile || "My Profile",
							value: "my_profile",
						},
						{
							label: L.tab_my_favorites || "My Favorites",
							value: "my_favorites",
						},
						{
							label: L.tab_my_save_search || "Saved Searches",
							value: "my_save_search",
						},
						{
							label: L.tab_packages || "Membership Packages",
							value: "packages",
						},
						{
							label: L.tab_my_invoices || "My Invoices",
							value: "my_invoices",
						},
					],
					onChange: function (val) {
						setAttributes({ tab: val });
					},
				}),
			];
		},
	);
})(
	window.wp && window.wp.blocks,
	window.wp && window.wp.element,
	window.wp && window.wp.blockEditor,
	window.wp && window.wp.components,
	window.wp && window.wp.serverSideRender,
);
