<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Making a World of Difference' ),
			dd_f( 'text', 'text', 'Text', 'KSU is producing leaders and changing lives throu…' ),
			dd_f( 'link', 'link', 'Link', 'See what KSU is discovering' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Leading the Way in AI' ),
				dd_f( 'text', 'text', 'Text', 'From academic firsts to groundbreaking research.' ),
				dd_f( 'link', 'link', 'Link', 'Take a Look' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Leading the Way in AI' ),
				dd_f( 'attr', 'uk_slideshow_item', 'Uk Slideshow Item', '1' ),
				dd_f( 'textarea', 'text', 'Text', 'At KSU, AI doesn’t just live in labs or classroom…' ),
				dd_f( 'repeater', 'sub_buttons', 'Sub Buttons', array(
					dd_f( 'link', 'link', 'Link', 'Explore the KSU Impact' ),
					dd_f( 'attr', 'css_class', 'Css Class', 'uk-button uk-button-primary uk-visible@m' ),
				) ),
			) ),
			dd_f( 'link', 'link_2', 'Link 2', 'An MBA Program Second to None' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Our Executive MBA program helps professionals ach…' ),
			dd_f( 'repeater', 'buttons', 'Buttons', array(
				dd_f( 'link', 'link', 'Link', 'Explore the KSU Impact' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-button uk-button-primary uk-visible@m' ),
			) ),
		) ),
		'intro' => array( 'label' => 'Intro', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Producing Leaders and Changing Lives Through Rese…' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-1-1 uk-flex-first@s' ),
				dd_f( 'text', 'heading', 'Heading', 'First Masters in AI Officially Launched' ),
				dd_f( 'textarea', 'text', 'Text', 'Artificial intelligence is no longer just a buzzw…' ),
				dd_f( 'link', 'link', 'Link', 'Learn More' ),
			) ),
			dd_f( 'repeater', 'cards_2', 'Cards 2', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-1-1 uk-flex-first@s' ),
				dd_f( 'text', 'heading', 'Heading', 'How KSU Puts the Rhythm in Algorithm' ),
				dd_f( 'textarea', 'text', 'Text', 'KSU is no stranger to innovation, but LuminAI tak…' ),
				dd_f( 'link', 'link', 'Link', 'Learn More' ),
			) ),
			dd_f( 'repeater', 'cards_3', 'Cards 3', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-1-1 uk-flex-first@s' ),
				dd_f( 'text', 'heading', 'Heading', 'Measuring Blood Sugar Bloodlessly' ),
				dd_f( 'textarea', 'text', 'Text', 'GlucoCheck, a non-invasive glucometer developed b…' ),
				dd_f( 'link', 'link', 'Link', 'Learn More' ),
			) ),
			dd_f( 'repeater', 'cards_4', 'Cards 4', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-1-1 uk-flex-first@s' ),
				dd_f( 'text', 'heading', 'Heading', 'KSU’s Economic Impact' ),
				dd_f( 'text', 'text', 'Text', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
				dd_f( 'link', 'link', 'Link', 'Learn More' ),
			) ),
			dd_f( 'repeater', 'cards_5', 'Cards 5', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-1-1 uk-flex-first@s' ),
				dd_f( 'text', 'heading', 'Heading', 'Mars Rover' ),
				dd_f( 'text', 'text', 'Text', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
				dd_f( 'link', 'link', 'Link', 'Learn More' ),
			) ),
			dd_f( 'repeater', 'cards_6', 'Cards 6', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-1-1 uk-flex-first@s' ),
				dd_f( 'text', 'heading', 'Heading', 'Bioglass' ),
				dd_f( 'text', 'text', 'Text', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
				dd_f( 'link', 'link', 'Link', 'Learn More' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Nursing' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
			dd_f( 'link', 'link', 'Link', 'Learn More' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		) ),
		'content' => array( 'label' => 'Content', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Page Not Found' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'hero_2' => array( 'label' => 'Hero 2', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Bioglass' ),
			dd_f( 'textarea', 'text', 'Text', 'Lorem ipsum dolor sit amet.' ),
		) ),
		'content_2' => array( 'label' => 'Content 2', 'fields' => array(
			dd_f( 'textarea', 'text', 'Text', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'wysiwyg', 'text_4', 'Text 4' ),
			dd_f( 'text', 'name', 'Name', '[Name, Title]' ),
			dd_f( 'wysiwyg', 'text_5', 'Text 5' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'text_6', 'Text 6', 'Back to all stories' ),
		) ),
		'related' => array( 'label' => 'Related', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'aria_label', 'Aria Label', 'Fitness App' ),
				dd_f( 'text', 'heading', 'Heading', 'Related Topic' ),
				dd_f( 'text', 'link_url_2', 'Link Url 2' ),
				dd_f( 'text', 'text', 'Text', 'Read More' ),
				dd_f( 'link', 'link', 'Link', 'Fitness App' ),
			) ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'link', 'link', 'Link', 'See what KSU is discovering' ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: facebook' ),
			dd_f( 'attr', 'aria_label', 'Aria Label', 'Facebook' ),
		) ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: linkedin' ),
			dd_f( 'attr', 'aria_label', 'Aria Label', 'LinkedIn' ),
		) ),
		dd_f( 'repeater', 'items_3', 'Items 3', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
		) ),
		dd_f( 'text', 'text', 'Text', '2026' ),
		dd_f( 'text', 'text_2', 'Text 2', 'Kennesaw State University. All Rights Reserved.' ),
		dd_f( 'repeater', 'items_4', 'Items 4', array(
			dd_f( 'link', 'link', 'Link', 'Privacy Statement' ),
		) ),
	);
}
