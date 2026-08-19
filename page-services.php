<?php
/**
 * Services page.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/sections/page-hero' );
	get_template_part( 'template-parts/sections/feature-strip' );

	get_template_part(
		'template-parts/sections/service-group',
		null,
		array(
			'id'      => 'unlock-property-value',
			'heading' => __( 'Unlock Property Value', 'estatein' ),
			'lead'    => __( 'Selling your property should be a rewarding experience, and at Estatein, we make sure it is. Our Property Selling Service is designed to maximize the value of your property, ensuring you get the best deal possible. Explore the categories below to see how we can help you at every step of your selling journey', 'estatein' ),
			'items'   => array(
				array( 'icon' => 'chart', 'title' => __( 'Valuation Mastery', 'estatein' ), 'text' => __( 'Discover the true worth of your property with our expert valuation services.', 'estatein' ) ),
				array( 'icon' => 'pie', 'title' => __( 'Strategic Marketing', 'estatein' ), 'text' => __( 'Selling a property requires more than just a listing; it demands a strategic marketing approach.', 'estatein' ) ),
				array( 'icon' => 'coins', 'title' => __( 'Negotiation Wizardry', 'estatein' ), 'text' => __( 'Negotiating the best deal is an art, and our negotiation experts are masters of it.', 'estatein' ) ),
				array( 'icon' => 'megaphone', 'title' => __( 'Closing Success', 'estatein' ), 'text' => __( 'A successful sale is not complete until the closing. We guide you through the intricate closing process.', 'estatein' ) ),
			),
			'promo'   => array(
				'title'     => __( 'Unlock the Value of Your Property Today', 'estatein' ),
				'text'      => __( 'Ready to unlock the true value of your property? Explore our Property Selling Service categories and let us help you achieve the best deal possible for your valuable asset.', 'estatein' ),
				'cta_label' => __( 'Learn More', 'estatein' ),
				'cta_url'   => get_permalink(),
			),
		)
	);

	get_template_part(
		'template-parts/sections/service-group',
		null,
		array(
			'id'      => 'effortless-property-management',
			'heading' => __( 'Effortless Property Management', 'estatein' ),
			'lead'    => __( "Owning a property should be a pleasure, not a hassle. Estatein's Property Management Service takes the stress out of property ownership, offering comprehensive solutions tailored to your needs. Explore the categories below to see how we can make property management effortless for you", 'estatein' ),
			'items'   => array(
				array( 'icon' => 'grid', 'title' => __( 'Tenant Harmony', 'estatein' ), 'text' => __( 'Our Tenant Management services ensure that your tenants have a smooth and reducing vacancies.', 'estatein' ) ),
				array( 'icon' => 'wrench', 'title' => __( 'Maintenance Ease', 'estatein' ), 'text' => __( 'Say goodbye to property maintenance headaches. We handle all aspects of property upkeep.', 'estatein' ) ),
				array( 'icon' => 'sparkles', 'title' => __( 'Financial Peace of Mind', 'estatein' ), 'text' => __( 'Managing property finances can be complex. Our financial experts take care of rent collection.', 'estatein' ) ),
				array( 'icon' => 'sun', 'title' => __( 'Legal Guardian', 'estatein' ), 'text' => __( 'Stay compliant with property laws and regulations effortlessly.', 'estatein' ) ),
			),
			'promo'   => array(
				'title'     => __( 'Experience Effortless Property Management', 'estatein' ),
				'text'      => __( 'Ready to experience hassle-free property management? Explore our Property Management Service categories and let us handle the complexities while you enjoy the benefits of property ownership.', 'estatein' ),
				'cta_label' => __( 'Learn More', 'estatein' ),
				'cta_url'   => get_permalink(),
			),
		)
	);

	get_template_part(
		'template-parts/sections/service-group',
		null,
		array(
			'id'      => 'smart-investments',
			'layout'  => 'split',
			'heading' => __( 'Smart Investments, Informed Decisions', 'estatein' ),
			'lead'    => __( "Building a real estate portfolio requires a strategic approach. Estatein's Investment Advisory Service empowers you to make smart investments and informed decisions.", 'estatein' ),
			'items'   => array(
				array( 'icon' => 'chart', 'title' => __( 'Market Insight', 'estatein' ), 'text' => __( 'Stay ahead of market trends with our expert Market Analysis. We provide in-depth insights into real estate market conditions.', 'estatein' ) ),
				array( 'icon' => 'flame', 'title' => __( 'ROI Assessment', 'estatein' ), 'text' => __( 'Make investment decisions with confidence. Our ROI Assessment services evaluate the potential returns on your investments.', 'estatein' ) ),
				array( 'icon' => 'bulb', 'title' => __( 'Customized Strategies', 'estatein' ), 'text' => __( 'Every investor is unique, and so are their goals. We develop Customized Investment Strategies tailored to your specific needs.', 'estatein' ) ),
				array( 'icon' => 'sun', 'title' => __( 'Diversification Mastery', 'estatein' ), 'text' => __( 'Diversify your real estate portfolio effectively. Our experts guide you in spreading your investments across various property types and locations.', 'estatein' ) ),
			),
			'promo'   => array(
				'title'     => __( 'Unlock Your Investment Potential', 'estatein' ),
				'text'      => __( 'Explore our Property Management Service categories and let us handle the complexities while you enjoy the benefits of property ownership.', 'estatein' ),
				'cta_label' => __( 'Learn More', 'estatein' ),
				'cta_url'   => get_permalink(),
			),
		)
	);

endwhile;

get_footer();
