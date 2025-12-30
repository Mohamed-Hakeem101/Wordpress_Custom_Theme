<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>


<header class="site-header">
  <div class="logo">
    <a href="<?php echo home_url(); ?>">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.png" alt="Logo">
    </a>
  </div>

  <button class="menu-toggle" aria-label="Toggle Menu">
    ☰
  </button>

  <nav class="site-nav">
    <ul class="menu">
      <li><a href="#progress">About us</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#case">Use Cases</a></li>
      <li><a href="#">Pricing</a></li>
      <li><a href="#">Blog</a></li>
      <li><a href="#contact" class="btn">Book a consultation</a></li>
      
    </ul>
  </nav>
</header>

