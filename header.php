<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php wp_title( '' ); ?></title>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
  <a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
  <nav>
    <a href="<?php echo esc_url( home_url( '/about' ) ); ?>">about</a>
    <a href="<?php echo esc_url( home_url( '/archive' ) ); ?>">archive</a>
  </nav>
</header>
