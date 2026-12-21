<?php
/**
 * Hooks for importer
 *
 * @package Theratio
 */


/**
 * Importer the demo content
 *
 * @since  1.0
 *
 */
function theratio_importer() {
	return array(
		array(
			'name'       => 'Main Home',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home1.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-light/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 1',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Main Home Dark',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home1-dark.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 1',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Interior Design',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home2.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-light/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 2',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Studio Home',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home3.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-light/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 3',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Studio Home Dark',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home3-dark.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 3',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Architecture Agency',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home4.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-light/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 4',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Architecture Agency Dark',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home4-dark.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 4',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Design Company',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home5.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-light/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 5',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Design Company Dark',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home5-dark.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 5',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Home Video',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home7.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-light/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 7',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Home Video Dark',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home7-dark.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home 7',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Home Full Screen',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home-full-screen.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-light/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home Full Screen',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Home One Page',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home-onepage.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-light/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-light/sliders.zip',
			'pages'      => array(
				'front_page' => 'One Page',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Home One Page Dark',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home-one-page-dark.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/widgets.wie',
			'sliders'    => 'https://theratio.s3.amazonaws.com/demo-content/main-dark/sliders.zip',
			'pages'      => array(
				'front_page' => 'Home One Page',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Side Navigation Light',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/theratio-sidenav-light.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/sidenav-light/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/sidenav-light/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/sidenav-light/widgets.wie',
			'pages'      => array(
				'front_page' => 'Home',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
		array(
			'name'       => 'Side Navigation Dark',
			'preview'    => 'https://theratio.s3.amazonaws.com/images/home6.jpg',
			'content'    => 'https://theratio.s3.amazonaws.com/demo-content/sidenav-dark/demo-content.xml',
			'customizer' => 'https://theratio.s3.amazonaws.com/demo-content/sidenav-dark/customizer.dat',
			'widgets'    => 'https://theratio.s3.amazonaws.com/demo-content/sidenav-dark/widgets.wie',
			'pages'      => array(
				'front_page' => 'Home',
				'blog'       => 'Blog',
				'shop'       => 'Shop',
				'cart'       => 'Cart',
				'checkout'   => 'Checkout',
				'my_account' => 'My Account',
			),
			'menus'      => array(
				'primary'   => 'main-menu',
			)
		),
	);
}

add_filter( 'soo_demo_packages', 'theratio_importer', 30 );