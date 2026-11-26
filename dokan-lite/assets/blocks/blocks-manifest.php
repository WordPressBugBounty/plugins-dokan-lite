<?php
// This file is generated. Do not modify it manually.
return array(
	'store-avatar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-avatar',
		'version' => '1.0.0',
		'title' => 'Store Profile Picture',
		'category' => 'dokan',
		'description' => 'The store\'s profile picture.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'avatar',
			'profile',
			'picture',
			'logo'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'shape' => array(
				'type' => 'string',
				'default' => 'circle'
			),
			'size' => array(
				'type' => 'number',
				'default' => 150
			),
			'isLink' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'left',
				'center',
				'right'
			),
			'shadow' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'style' => true,
				'width' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-banner' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-banner',
		'version' => '1.0.0',
		'title' => 'Store Banner',
		'category' => 'dokan',
		'description' => 'The store\'s banner image.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'banner',
			'cover'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'height' => array(
				'type' => 'number',
				'default' => 0
			),
			'isLink' => array(
				'type' => 'boolean',
				'default' => false
			),
			'focalX' => array(
				'type' => 'number',
				'default' => 50
			),
			'focalY' => array(
				'type' => 'number',
				'default' => 50
			),
			'overlayColor' => array(
				'type' => 'string',
				'default' => ''
			),
			'overlayOpacity' => array(
				'type' => 'number',
				'default' => 40
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'shadow' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true,
				'__experimentalDefaultControls' => array(
					'radius' => true
				)
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-category-menu' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-category-menu',
		'version' => '1.0.0',
		'title' => 'Store Categories',
		'category' => 'dokan',
		'description' => 'Categories this store sells in.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'categories',
			'menu',
			'navigation'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true,
				'heading' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true
				),
				'textAlign' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-contact-form' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-contact-form',
		'version' => '1.0.0',
		'title' => 'Store Contact Form',
		'category' => 'dokan',
		'description' => 'Lets customers message the store.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'contact',
			'form',
			'message'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true
			),
			'buttonText' => array(
				'type' => 'string',
				'default' => ''
			),
			'namePlaceholder' => array(
				'type' => 'string',
				'default' => ''
			),
			'emailPlaceholder' => array(
				'type' => 'string',
				'default' => ''
			),
			'messagePlaceholder' => array(
				'type' => 'string',
				'default' => ''
			),
			'buttonColor' => array(
				'type' => 'string',
				'default' => ''
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true,
				'heading' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true
				),
				'textAlign' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-filter-bar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-filter-bar',
		'version' => '1.0.0',
		'title' => 'Store Filter Bar',
		'category' => 'dokan',
		'description' => 'Search, sort and view options for the store list.',
		'keywords' => array(
			'vendor',
			'store',
			'filter',
			'search',
			'dokan'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'showStoreCount' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showSearch' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showSort' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showViewToggle' => array(
				'type' => 'boolean',
				'default' => true
			),
			'storeCountText' => array(
				'type' => 'string',
				'default' => ''
			),
			'filterButtonText' => array(
				'type' => 'string',
				'default' => ''
			),
			'sortLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'hiddenSortOptions' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'searchPlaceholder' => array(
				'type' => 'string',
				'default' => ''
			),
			'applyText' => array(
				'type' => 'string',
				'default' => ''
			),
			'cancelText' => array(
				'type' => 'string',
				'default' => ''
			),
			'buttonColor' => array(
				'type' => 'string',
				'default' => ''
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => ''
			),
			'filterLabels' => array(
				'type' => 'object',
				'default' => array(
					
				)
			)
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true
				)
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'html' => false
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScript' => array(
			'dokan-blocks-store-listing',
			'file:./view.js'
		),
		'render' => 'file:./render.php'
	),
	'store-header' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-header',
		'version' => '1.0.0',
		'title' => 'Store Header',
		'category' => 'dokan',
		'description' => 'The store\'s header, in your chosen layout.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'header',
			'layout',
			'banner'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'headerLayout' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true,
				'gradients' => true,
				'__experimentalDefaultControls' => array(
					'text' => true,
					'background' => true
				)
			),
			'typography' => array(
				'textAlign' => true,
				'__experimentalDefaultControls' => array(
					'textAlign' => true
				)
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-info' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-info',
		'version' => '1.0.0',
		'title' => 'Store Info',
		'category' => 'dokan',
		'description' => 'Address, phone, email, rating and hours.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'address',
			'phone',
			'rating',
			'hours'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'showAddress' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showPhone' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showEmail' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showRating' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showOpenClose' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showIcons' => array(
				'type' => 'boolean',
				'default' => true
			),
			'infoLayout' => array(
				'type' => 'string',
				'default' => 'list'
			),
			'addressIcon' => array(
				'type' => 'string',
				'default' => ''
			),
			'phoneIcon' => array(
				'type' => 'string',
				'default' => ''
			),
			'emailIcon' => array(
				'type' => 'string',
				'default' => ''
			),
			'ratingIcon' => array(
				'type' => 'string',
				'default' => ''
			),
			'openCloseIcon' => array(
				'type' => 'string',
				'default' => ''
			),
			'addressLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'phoneLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'emailLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'ratingLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'openCloseLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'openText' => array(
				'type' => 'string',
				'default' => ''
			),
			'closedText' => array(
				'type' => 'string',
				'default' => ''
			),
			'iconColor' => array(
				'type' => 'string',
				'default' => ''
			),
			'iconSize' => array(
				'type' => 'string',
				'default' => 'medium'
			),
			'boldLabels' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true,
					'textAlign' => true
				),
				'textAlign' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-list',
		'version' => '1.0.0',
		'title' => 'Store List',
		'category' => 'dokan',
		'description' => 'A grid of stores.',
		'keywords' => array(
			'vendor',
			'store',
			'stores',
			'marketplace',
			'dokan'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'perPage' => array(
				'type' => 'number',
				'default' => 10
			),
			'columns' => array(
				'type' => 'number',
				'default' => 3
			),
			'featured' => array(
				'type' => 'boolean',
				'default' => false
			),
			'category' => array(
				'type' => 'string',
				'default' => ''
			),
			'storeIds' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'withProductsOnly' => array(
				'type' => 'boolean',
				'default' => false
			),
			'orderby' => array(
				'type' => 'string',
				'default' => ''
			),
			'order' => array(
				'type' => 'string',
				'default' => ''
			),
			'showAvatar' => array(
				'type' => 'boolean',
				'default' => true
			),
			'defaultStoreName' => array(
				'type' => 'string',
				'default' => ''
			),
			'showFeatured' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showOpenClose' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showRating' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showAddress' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showPhone' => array(
				'type' => 'boolean',
				'default' => true
			),
			'featuredText' => array(
				'type' => 'string',
				'default' => ''
			),
			'openText' => array(
				'type' => 'string',
				'default' => ''
			),
			'closedText' => array(
				'type' => 'string',
				'default' => ''
			),
			'visitStoreText' => array(
				'type' => 'string',
				'default' => ''
			),
			'noVendorText' => array(
				'type' => 'string',
				'default' => ''
			),
			'prevText' => array(
				'type' => 'string',
				'default' => ''
			),
			'nextText' => array(
				'type' => 'string',
				'default' => ''
			),
			'phoneIcon' => array(
				'type' => 'string',
				'default' => ''
			),
			'addressIcon' => array(
				'type' => 'string',
				'default' => ''
			),
			'addressLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'avatarShape' => array(
				'type' => 'string',
				'default' => 'circle'
			),
			'avatarPosition' => array(
				'type' => 'string',
				'default' => ''
			),
			'cardAlign' => array(
				'type' => 'string',
				'default' => ''
			),
			'cardBackgroundColor' => array(
				'type' => 'string',
				'default' => ''
			),
			'storeNameColor' => array(
				'type' => 'string',
				'default' => ''
			),
			'storeDetailsColor' => array(
				'type' => 'string',
				'default' => ''
			),
			'storeNameSize' => array(
				'type' => 'string',
				'default' => ''
			),
			'storeDetailsSize' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true
				)
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'html' => false
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default',
				'isDefault' => true
			),
			array(
				'name' => 'shadow',
				'label' => 'Shadow'
			),
			array(
				'name' => 'bordered',
				'label' => 'Bordered'
			),
			array(
				'name' => 'flat',
				'label' => 'Flat'
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-location-map' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-location-map',
		'version' => '1.0.0',
		'title' => 'Store Location',
		'category' => 'dokan',
		'description' => 'Map of where the store is.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'location',
			'map',
			'address'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true
			),
			'mapHeight' => array(
				'type' => 'number',
				'default' => 0
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true,
				'heading' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true
				),
				'textAlign' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-name' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-name',
		'version' => '1.0.0',
		'title' => 'Store Name',
		'category' => 'dokan',
		'description' => 'The store\'s name.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'name',
			'heading'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'level' => array(
				'type' => 'number',
				'default' => 1
			),
			'isLink' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true,
				'__experimentalFontFamily' => true,
				'__experimentalFontWeight' => true,
				'__experimentalTextTransform' => true,
				'__experimentalLetterSpacing' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true,
					'textAlign' => true
				)
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-open-close-hours' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-open-close-hours',
		'version' => '1.0.0',
		'title' => 'Store Opening Hours',
		'category' => 'dokan',
		'description' => 'The store\'s weekly hours.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'hours',
			'opening',
			'time',
			'schedule'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true
			),
			'offDayText' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true,
				'heading' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true
				),
				'textAlign' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-product-section' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-product-section',
		'version' => '1.0.0',
		'title' => 'Store Product Section',
		'category' => 'dokan',
		'description' => 'Featured, latest, best selling or top rated products.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'products',
			'featured',
			'latest',
			'best selling',
			'top rated'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'sectionId' => array(
				'type' => 'string',
				'default' => 'featured'
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'emptyText' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true,
				'heading' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true,
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true
				)
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-sidebar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-sidebar',
		'version' => '1.0.0',
		'title' => 'Store Sidebar',
		'category' => 'dokan',
		'description' => 'Holds store widgets on block themes.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'sidebar',
			'widgets',
			'aside'
		),
		'textdomain' => 'dokan-lite',
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true,
				'__experimentalDefaultControls' => array(
					'color' => true,
					'radius' => true,
					'style' => true,
					'width' => true
				)
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'attributes' => array(
			'isSticky' => array(
				'type' => 'boolean',
				'default' => false
			)
		)
	),
	'store-social' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-social',
		'version' => '1.0.0',
		'title' => 'Store Social Icons',
		'category' => 'dokan',
		'description' => 'Links to the store\'s social profiles.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'social',
			'profile',
			'links'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'iconSize' => array(
				'type' => 'number',
				'default' => 24
			),
			'showLabels' => array(
				'type' => 'boolean',
				'default' => false
			),
			'openInNewTab' => array(
				'type' => 'boolean',
				'default' => true
			),
			'iconBackgroundColor' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => false,
				'gradients' => false
			),
			'typography' => array(
				'textAlign' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Plain',
				'isDefault' => true
			),
			array(
				'name' => 'circle',
				'label' => 'Circle'
			),
			array(
				'name' => 'square',
				'label' => 'Square'
			)
		)
	),
	'store-tab-content' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-tab-content',
		'version' => '1.0.0',
		'title' => 'Store Tab Content',
		'category' => 'dokan',
		'description' => 'Shows the content of the open tab.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'products',
			'tab',
			'content'
		),
		'textdomain' => 'dokan-lite',
		'attributes' => array(
			'columns' => array(
				'type' => 'number',
				'default' => 0
			),
			'showPagination' => array(
				'type' => 'boolean',
				'default' => true
			),
			'previewTab' => array(
				'type' => 'string',
				'default' => 'products'
			),
			'noProductsText' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true,
				'heading' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true
				)
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true,
				'__experimentalDefaultControls' => array(
					'radius' => true
				)
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'store-tabs' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'dokan/store-tabs',
		'version' => '1.0.0',
		'title' => 'Store Tabs',
		'category' => 'dokan',
		'description' => 'Links to the store\'s tabs, like Products and Terms.',
		'keywords' => array(
			'dokan',
			'store',
			'vendor',
			'tabs',
			'navigation',
			'menu'
		),
		'textdomain' => 'dokan-lite',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true,
				'__experimentalDefaultControls' => array(
					'text' => true,
					'background' => true
				)
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalFontFamily' => true,
				'__experimentalFontWeight' => true,
				'__experimentalTextTransform' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => true
				),
				'textAlign' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'attributes' => array(
			'tabLabels' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'tabIcons' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'activeColor' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Underline',
				'isDefault' => true
			),
			array(
				'name' => 'pills',
				'label' => 'Pills'
			),
			array(
				'name' => 'boxed',
				'label' => 'Boxed'
			)
		)
	)
);
