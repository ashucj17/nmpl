<!-- 
* Theme Functions.

* @package NMPL

  -->

<?php

/* echo get_stylesheet_uri();
echo filemtime(get_template_directory() . '/style.css') . "<br>";
echo get_template_directory_uri(). '/assets/scripts/main.js'; */


function theme_style()
{

  // register style
  wp_register_style(
    'stylesheet',
    get_stylesheet_uri(),
    [],
    filemtime(get_template_directory() . '/style.css'),
    'all'
  );

  // register script
  wp_register_script(
    'main-js',
    get_template_directory_uri() . '/assets/scripts/main.js',
    [],
    filemtime(get_template_directory() . '/style.css'),
    true
  );

// register bootstrap css
wp_register_style(
  'bootstrap-css',
  get_template_directory_uri() . '/assets/bootstrap/css/bootstrap.min.css',
  [],
  false,
  'all'
);

// register bootstrap js
wp_register_script(
  'bootstrap-js',
  get_template_directory_uri() . '/assets/bootstrap/js/bootstrap.min.js',
  ['jquery'],
  false,
  true
  );

  /* wp_enqueue_style(
    'stylesheet',
    get_stylesheet_uri(),
    [],
    filemtime(get_template_directory() . '/style.css'),
    'all'
  ); */

  // enqueue theme
  wp_enqueue_style('stylesheet');
  wp_enqueue_script('main-js');
  wp_enqueue_style('bootstrap-css');
  wp_enqueue_script('bootstrap-js');
};

add_action('wp_enqueue_scripts', 'theme_style');
?>