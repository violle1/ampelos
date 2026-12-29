<?php
/**
 * Template Name: Ampelos – Pagina Elementor (Piena Larghezza)
 * Template pulito per creare e modificare pagine con Elementor Free
 * preservando automaticamente Header, Footer, Modali e Design System Ampelos.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main ampelos-elementor-page" style="background: #ffffff; padding: 0;">
    <div class="ampelos-elementor-content">
        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                the_content();
            endwhile;
        endif;
        ?>
    </div>
</main>

<?php
get_footer();
