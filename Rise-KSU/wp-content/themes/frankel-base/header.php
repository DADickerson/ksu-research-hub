<!DOCTYPE html>
<!--[if lt IE 7 ]><html class="ie ie6" lang="en"> <![endif]-->
<!--[if IE 7 ]><html class="ie ie7" lang="en"> <![endif]-->
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->
<head>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-W3R7V7BM');</script>
	<!-- End Google Tag Manager -->

	<!-- Basic Page Needs
	================================================== -->
	<meta charset="utf-8">
	<title><?php wp_title(''); ?><?php if(wp_title('', false)) { echo ' '; } ?> <?php bloginfo('name'); ?></title>

	<!-- Mobile Specific Metas
	================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Favicons
	================================================== -->
	<link rel="shortcut icon" href="images/favicon.png">
	<link rel="apple-touch-icon" href="images/apple-touch-icon.png">
	<link rel="apple-touch-icon" sizes="72x72" href="images/apple-touch-icon-72x72.png">
	<link rel="apple-touch-icon" sizes="114x114" href="images/apple-touch-icon-114x114.png">

	<!-- CSS & Scripts
	================================================== -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.13.0/css/all.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/uikit.min.css" /> 
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/layout.css?v=4.2" />
	
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.js"></script>
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit.min.js"></script>
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit-icons.min.js"></script>
	
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W3R7V7BM"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
	
<!-- Header
================================================== -->
<div class="header uk-section uk-section-xsmall uk-section-default" id="top">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>

			<div class="uk-width-expand">
				<a href="<?php echo home_url(); ?>"><img src="https://www.kennesaw.edu/webstatic/_resources/images/template/ksu_horizontal.svg" class="logo" /></a>
			</div>

			<div class="uk-width-auto">
				<?php /*
				<a href="<?php echo home_url(); ?>#stories" class="uk-button uk-button-primary" uk-scroll>See what KSU is discovering</a>
				*/ ?>
			</div>

		</div>

	</div><!-- container -->
</div>

