<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header>
    <nav>
        <a href="<?php echo esc_url(home_url('/')); ?>">
        <img class="logo" src="<?php echo get_template_directory_uri(); ?>/assets/logo_salarium.svg" alt="Salarium Logo">
            <div>
                <span class="title">Salarium</span>
                <span class="title-extension">.fr</span>
            </div>        
        </a>
        <button class= "btn-burger">
            <span class="fa-solid fa-bars"></span>
        </button>
        <ul class="nav-links">
            <li class="menu-item active"><a href="<?php echo esc_url(home_url('/outils')); ?>">Outils</a></li>
            <li class="menu-item"><a href="<?php echo esc_url(home_url('/guide')); ?>">Guide</a></li>
            <li class="menu-item"><a href="<?php echo esc_url(home_url('/tarifs')); ?>">Tarifs</a></li>
            <li class="menu-item"><a href="<?php echo esc_url(home_url('/a-propos')); ?>">À propos</a></li>
            <li class="menu-item contact"><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
        </ul>
    </nav>     
</header>


