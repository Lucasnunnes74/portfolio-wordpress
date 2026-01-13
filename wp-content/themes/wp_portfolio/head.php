<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#000000">

    <!-- SEO -->
    <meta name="description" content="<?php
                                        if (is_front_page()) {
                                            echo 'Portfólio de Lucas Santos, desenvolvedor front-end especializado em interfaces modernas.';
                                        } elseif (is_singular()) {
                                            echo wp_strip_all_tags(get_the_excerpt());
                                        }
                                        ?>">
    <meta name="robots" content="index, follow">

    <!-- CANONICAL -->
    <link rel="canonical" href="<?php echo esc_url(get_permalink()); ?>">

    <!-- OPEN GRAPH -->
    <meta property="og:title" content="<?php wp_title('|', true, 'right');
                                        bloginfo('name'); ?>">
    <meta property="og:description" content="<?php
                                                if (is_front_page()) {
                                                    echo 'Portfólio com projetos, experiências e contato.';
                                                } elseif (is_singular()) {
                                                    echo wp_strip_all_tags(get_the_excerpt());
                                                }
                                                ?>">
    <meta property="og:image" content="https://lucassantos1766433219004.1842105.meusitehostgator.com.br/og-image.png">
    <meta property="og:url" content="<?php echo esc_url(get_permalink()); ?>">
    <meta property="og:type" content="website">

    <!-- PERFORMANCE -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- FAVICON -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon-32x32.png">

    <?php wp_head(); ?>