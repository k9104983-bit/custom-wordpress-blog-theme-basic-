<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="site-header">
  <div class="header-container">

    <!-- Logo or Site Title -->
    <div class="site-logo">
      <?php if ( has_custom_logo() ) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <h1 class="site-title"><?php bloginfo('name'); ?></h1>
      <?php endif; ?>
    </div>

    <!-- Navigation Menu -->
    <nav class="main-navigation">
      <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'menu'
        ]);
      ?>
    </nav>

  </div>
</header>
