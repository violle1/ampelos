<?php
/**
 * Hello Elementor Child - Ampelos Functions
 * Architettura editoriale della rivista Ampelos (ampelos.it)
 * Modello a sottoscrizione / Abbonamento esclusivo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

define('AMPELOS_VERSION', '1.2.6');
define('AMPELOS_THEME_DIR', get_stylesheet_directory());
define('AMPELOS_THEME_URI', get_stylesheet_directory_uri());

/**
 * 1. ENQUEUE SCRIPTS & STYLES
 */
add_action('wp_enqueue_scripts', 'ampelos_enqueue_theme_assets', 20);
function ampelos_enqueue_theme_assets() {
    // Parent theme style
    wp_enqueue_style('hello-elementor-parent-style', get_template_directory_uri() . '/style.css');

    // Child theme style
    wp_enqueue_style('ampelos-child-style', get_stylesheet_uri(), array('hello-elementor-parent-style'), AMPELOS_VERSION);

    // Google Fonts: Cormorant Garamond & Plus Jakarta Sans
    wp_enqueue_style('ampelos-google-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap', array(), null);

    // JavaScript Core
    wp_enqueue_script('ampelos-core-js', AMPELOS_THEME_URI . '/assets/js/ampelos.js', array('jquery'), AMPELOS_VERSION, true);

    // Localize Script for AJAX & User Status
    $current_user_id = get_current_user_id();
    $is_subscribed = ampelos_is_user_subscribed($current_user_id);

    wp_localize_script('ampelos-core-js', 'AmpelosSettings', array(
        'ajaxUrl'       => admin_url('admin-ajax.php'),
        'nonce'         => wp_create_nonce('ampelos_security_nonce'),
        'isLoggedIn'    => is_user_logged_in(),
        'isSubscribed'  => $is_subscribed,
        'stripeEnabled' => function_exists('ampelos_is_stripe_ready') ? ampelos_is_stripe_ready() : false,
        'userId'        => $current_user_id,
        'homeUrl'       => home_url('/'),
        'strings'       => array(
            'saved'         => __('Salvato nei tuoi articoli', 'hello-elementor-child-ampelos'),
            'removed'       => __('Rimosso dai tuoi articoli', 'hello-elementor-child-ampelos'),
            'loginRequired' => __('È necessario effettuare l\'accesso per salvare questo articolo.', 'hello-elementor-child-ampelos'),
        )
    ));
}

/**
 * 1.1 GESTIONE COLORI STRUTTURALI: SFONDO BIANCO ESCLUSIVO PER L'AREA DEI CONTENUTI
 * Preserva i colori originali di Header (topbar scura + vetro pergamena) e Footer (verde bosco)
 */
add_action('wp_head', 'ampelos_force_white_background_css', 999);
function ampelos_force_white_background_css() {
    ?>
    <style id="ampelos-theme-colors-enforce">
        /* Sfondo Bianco Assoluto su tutto il contenitore della pagina */
        html,
        body,
        #page,
        .site,
        .site-main,
        main#primary,
        .site-content,
        .site-main:not(.ampelos-elementor-page) > section,
        .ampelos-single-article,
        .ampelos-subscriber-feed,
        .ampelos-landing-page,
        .ampelos-page-content,
        .ampelos-dashboard,
        .entry-content,
        article.ampelos-article-card,
        .ampelos-article-body {
            background-color: #ffffff !important;
            background: #ffffff !important;
        }
        /* Permette alle sezioni e ai container di Elementor di usare sfondi personalizzati (es. Verde Bosco o Pergamena) */
        .ampelos-elementor-page .elementor-section,
        .ampelos-elementor-page .e-con,
        .ampelos-elementor-page .elementor-widget-wrap {
            background-color: revert;
        }

        /* Header e Topbar: Colori Originali Preservati */
        .ampelos-topbar {
            background: #12241a !important;
        }
        .ampelos-header {
            background-color: rgba(250, 247, 242, 0.94) !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
        }

        /* Footer: Colore Originale Verde Bosco Preservato */
        .ampelos-footer {
            background: #15271d !important;
        }

        /* Effetti Mouse Hover & Focus Coordinati alla Grafica Ampelos (Zero Fucsia / Rosa) */
        .ampelos-dash-tab {
            background: transparent !important;
            background-color: transparent !important;
            color: var(--ampelos-text-muted) !important;
            border: none !important;
            border-bottom: 2px solid transparent !important;
            border-radius: 4px 4px 0 0 !important;
            transition: all 0.2s ease !important;
        }
        .ampelos-dash-tab:hover,
        .ampelos-dash-tab:focus {
            background: rgba(26, 51, 37, 0.05) !important;
            background-color: rgba(26, 51, 37, 0.05) !important;
            color: var(--ampelos-primary) !important;
            border-bottom: 2px solid var(--ampelos-primary) !important;
            outline: none !important;
        }
        .ampelos-dash-tab.active {
            background: transparent !important;
            background-color: transparent !important;
            color: var(--ampelos-primary) !important;
            border-bottom: 2px solid var(--ampelos-primary) !important;
        }

        .ampelos-btn-primary:hover,
        .ampelos-btn-primary:focus {
            background-color: #2d4f3b !important;
            background: #2d4f3b !important;
            border-color: #2d4f3b !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(26, 51, 37, 0.22) !important;
        }
        .ampelos-btn-outline:hover,
        .ampelos-btn-outline:focus {
            background-color: #1a3325 !important;
            background: #1a3325 !important;
            border-color: #1a3325 !important;
            color: #ffffff !important;
        }
        .ampelos-btn-terracotta:hover,
        .ampelos-btn-terracotta:focus {
            background-color: #b0543a !important;
            background: #b0543a !important;
            border-color: #b0543a !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(196, 98, 71, 0.25) !important;
        }
        .ampelos-header-search-btn:hover,
        .ampelos-header-search-btn:focus {
            background-color: #1a3325 !important;
            background: #1a3325 !important;
            border-color: #1a3325 !important;
            color: #ffffff !important;
        }
        .ampelos-header-user-btn:hover,
        .ampelos-header-user-btn:focus {
            background-color: #2d4f3b !important;
            background: #2d4f3b !important;
            border-color: #2d4f3b !important;
            color: #ffffff !important;
        }
        .ampelos-modal-close:hover,
        .ampelos-modal-close:focus {
            background-color: #c46247 !important;
            background: #c46247 !important;
            color: #ffffff !important;
        }
        .ampelos-dropdown-item:hover,
        .ampelos-dropdown-item:focus {
            background: #f4eee3 !important;
            background-color: #f4eee3 !important;
        }
        .ampelos-article-card:hover {
            box-shadow: 0 10px 24px rgba(16, 33, 24, 0.08) !important;
        }
        .ampelos-article-card:hover .ampelos-article-title a {
            color: var(--ampelos-terracotta) !important;
        }
        a:hover, a:focus {
            color: var(--ampelos-terracotta);
        }
    </style>
    <?php
}

/**
 * 1.2 HELPER IMMAGINI CAMPIONE EDITORIALI PER GLI ARTICOLI
 * Restituisce l'URL dell'immagine campione associata allo slug del saggio se presente negli asset del tema
 */
function ampelos_get_article_sample_image_url($slug_or_id) {
    if (is_numeric($slug_or_id)) {
        $post = get_post($slug_or_id);
        $slug = $post ? $post->post_name : '';
    } else {
        $slug = $slug_or_id;
    }

    $map = array(
        'le-vigne-di-pietra-calcarea-nel-vallese' => 'valese-vigne-calcare.png',
        'la-nuova-mappa-dei-dazi'                 => 'geopolitica-dazi-dogane.png',
        'l-estetica-del-silenzio'                 => 'estetica-del-silenzio.png',
        'la-terra-non-ha-fretta'                  => 'terra-non-ha-fretta.png',
    );

    if (isset($map[$slug])) {
        $file_name = $map[$slug];
        if (file_exists(AMPELOS_THEME_DIR . '/assets/images/articles/' . $file_name)) {
            return AMPELOS_THEME_URI . '/assets/images/articles/' . $file_name;
        }
        $file_name_jpg = str_replace('.png', '.jpg', $file_name);
        if (file_exists(AMPELOS_THEME_DIR . '/assets/images/articles/' . $file_name_jpg)) {
            return AMPELOS_THEME_URI . '/assets/images/articles/' . $file_name_jpg;
        }
    }

    return '';
}

/**
 * 1.3 REGISTRAZIONE MENU WORDPRESS E WALKER PERSONALIZZATO
 */
add_action('after_setup_theme', 'ampelos_register_theme_menus');
function ampelos_register_theme_menus() {
    register_nav_menus(array(
        'primary' => __('Menu Principale (Abbonati / Loggati)', 'hello-elementor-child-ampelos'),
        'mobile'  => __('Menu Mobile Ampelos', 'hello-elementor-child-ampelos'),
    ));
}

/**
 * Custom Walker per Menu Principale Ampelos
 * Genera il markup DOM identico al design originale (<div class="ampelos-dropdown"> + <a class="ampelos-dropdown-item">)
 * prevenendo conflitti con gli stili .sub-menu del tema genitore Hello Elementor.
 */
class Ampelos_Nav_Walker extends Walker_Nav_Menu {
    public function display_element($element, &$children_elements, $max_depth, $depth, $args, &$output) {
        if (!$element) {
            return;
        }
        $id_field = $this->db_fields['id'];
        if (isset($args[0]) && is_object($args[0])) {
            $args[0]->has_children = !empty($children_elements[$element->$id_field]);
        }
        parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
    }

    public function start_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= "\n<div class=\"ampelos-dropdown\">\n";
        }
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= "</div>\n";
        }
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes, true) || !empty($args->has_children);

        $atts = array(
            'title'  => !empty($item->attr_title) ? $item->attr_title : '',
            'target' => !empty($item->target)     ? $item->target     : '',
            'rel'    => !empty($item->xfn)        ? $item->xfn        : '',
            'href'   => !empty($item->url)        ? $item->url        : '#',
        );

        $title = apply_filters('the_title', $item->title, $item->ID);

        // Voci di secondo livello: link diretti dentro <div class="ampelos-dropdown"> (senza <li>!)
        if ($depth > 0) {
            $atts['class'] = 'ampelos-dropdown-item';
            $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (!empty($value)) {
                    $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                    $attributes .= ' ' . $attr . '="' . $value . '"';
                }
            }

            $desc = !empty($item->description) ? $item->description : '';
            if (empty($desc)) {
                $slug = sanitize_title($item->title);
                if ($slug === 'tutti-gli-articoli') {
                    $desc = 'Tutta la produzione editoriale e archivio';
                } elseif ($slug === 'questioni') {
                    $desc = 'Fatti e cambiamenti nel settore vitivinicolo';
                } elseif ($slug === 'luoghi') {
                    $desc = 'Territori, comunità e paesaggi';
                } elseif ($slug === 'idee') {
                    $desc = 'Saggi, interpretazioni e pensiero critico';
                } elseif ($slug === 'voci') {
                    $desc = 'Interviste e ritratti ai protagonisti';
                }
            }

            $item_output  = '<a' . $attributes . '>';
            $item_output .= '<div class="ampelos-dropdown-title">' . esc_html($title) . '</div>';
            if (!empty($desc)) {
                $item_output .= '<div class="ampelos-dropdown-desc">' . esc_html($desc) . '</div>';
            }
            $item_output .= '</a>' . "\n";

            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
            return;
        }

        // Voci di primo livello: <li class="...">
        if ($has_children) {
            $classes[] = 'has-dropdown';
        }

        $uri = isset($_SERVER['REQUEST_URI']) ? trim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') : '';
        $item_slug = sanitize_title($item->title);
        if ($item_slug === 'home' && is_front_page()) {
            $classes[] = 'current-menu-item';
        } elseif ($item_slug === 'autori' && (is_page('autori') || $uri === 'autori')) {
            $classes[] = 'current-menu-item';
        } elseif ($item_slug === 'percorsi' && (is_page('percorsi') || $uri === 'percorsi')) {
            $classes[] = 'current-menu-item';
        } elseif ($item_slug === 'atlante' && (is_page('atlante') || $uri === 'atlante')) {
            $classes[] = 'current-menu-item';
        } elseif ($item_slug === 'volume' && (is_page('volume') || $uri === 'volume')) {
            $classes[] = 'current-menu-item';
        } elseif ($item_slug === 'chi-siamo' && (is_page('chi-siamo') || $uri === 'chi-siamo')) {
            $classes[] = 'current-menu-item';
        } elseif ($item_slug === 'contatti' && (is_page('contatti') || $uri === 'contatti')) {
            $classes[] = 'current-menu-item';
        } elseif ($item_slug === 'leggi' && (is_home() || is_singular('post') || is_tax('rubrica') || strpos($uri, 'tutti-gli-articoli') !== false || strpos($uri, 'rubrica') !== false)) {
            $classes[] = 'current-menu-item';
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter(array_unique($classes)), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= '<li' . $class_names . '>';

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);
        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $item_output  = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes . '>';
        $item_output .= esc_html($title);
        if ($has_children) {
            $item_output .= ' <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>';
        }
        if ($item_slug === 'percorsi' || $item_slug === 'atlante' || in_array('tag-future', $classes, true)) {
            $item_output .= ' <span class="ampelos-tag-future">In arrivo</span>';
        }
        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= "</li>\n";
        }
    }
}

/**
 * Custom Walker per Drawer Mobile
 */
class Ampelos_Drawer_Nav_Walker extends Walker_Nav_Menu {
    public function display_element($element, &$children_elements, $max_depth, $depth, $args, &$output) {
        if (!$element) return;
        $id_field = $this->db_fields['id'];
        if (isset($args[0]) && is_object($args[0])) {
            $args[0]->has_children = !empty($children_elements[$element->$id_field]);
        }
        parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
    }

    public function start_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= "\n<div class=\"ampelos-drawer-subnav\">\n";
        }
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= "</div>\n";
        }
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes, true) || !empty($args->has_children);
        $title = apply_filters('the_title', $item->title, $item->ID);
        $url = !empty($item->url) ? esc_url($item->url) : '#';

        if ($depth === 0) {
            $output .= '<li>';
            $output .= '<a href="' . $url . '">';
            $output .= '<strong>' . esc_html($title) . '</strong>';
            if ($has_children) {
                $output .= ' <span>→</span>';
            }
            $slug_check = sanitize_title($item->title);
            if ($slug_check === 'percorsi' || $slug_check === 'atlante' || in_array('tag-future', $classes, true)) {
                $output .= ' <span class="ampelos-tag-future">In arrivo</span>';
            }
            $output .= '</a>';
        } else {
            $output .= '<a href="' . $url . '">• ' . esc_html($title) . '</a>' . "\n";
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= "</li>\n";
        }
    }
}

/**
 * Fallback Menu Principale Desktop
 */
function ampelos_default_primary_menu() {
    ?>
    <ul class="ampelos-menu-primary">
        <li class="<?php echo is_front_page() ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        </li>
        <li class="has-dropdown <?php echo (is_home() || is_singular('post') || is_tax('rubrica') || (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'tutti-gli-articoli') !== false)) ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/tutti-gli-articoli/')); ?>">
                Leggi
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </a>
            <div class="ampelos-dropdown">
                <a href="<?php echo esc_url(home_url('/tutti-gli-articoli/')); ?>" class="ampelos-dropdown-item">
                    <div class="ampelos-dropdown-title">Tutti gli articoli</div>
                    <div class="ampelos-dropdown-desc">Tutta la produzione editoriale e archivio</div>
                </a>
                <a href="<?php echo esc_url(home_url('/rubrica/questioni/')); ?>" class="ampelos-dropdown-item">
                    <div class="ampelos-dropdown-title">Questioni</div>
                    <div class="ampelos-dropdown-desc">Fatti e cambiamenti nel settore vitivinicolo</div>
                </a>
                <a href="<?php echo esc_url(home_url('/rubrica/luoghi/')); ?>" class="ampelos-dropdown-item">
                    <div class="ampelos-dropdown-title">Luoghi</div>
                    <div class="ampelos-dropdown-desc">Territori, comunità e paesaggi</div>
                </a>
                <a href="<?php echo esc_url(home_url('/rubrica/idee/')); ?>" class="ampelos-dropdown-item">
                    <div class="ampelos-dropdown-title">Idee</div>
                    <div class="ampelos-dropdown-desc">Saggi, interpretazioni e pensiero critico</div>
                </a>
                <a href="<?php echo esc_url(home_url('/rubrica/voci/')); ?>" class="ampelos-dropdown-item">
                    <div class="ampelos-dropdown-title">Voci</div>
                    <div class="ampelos-dropdown-desc">Interviste e ritratti ai protagonisti</div>
                </a>
            </div>
        </li>
        <li class="<?php echo (is_page('percorsi') || (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'percorsi') !== false)) ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/percorsi/')); ?>">
                Percorsi
                <span class="ampelos-tag-future">In arrivo</span>
            </a>
        </li>
        <li class="<?php echo (is_page('atlante') || (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'atlante') !== false)) ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/atlante/')); ?>">
                Atlante
                <span class="ampelos-tag-future">In arrivo</span>
            </a>
        </li>
        <li class="<?php echo (is_page('autori') || (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'autori') !== false)) ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/autori/')); ?>">Autori</a>
        </li>
        <li class="<?php echo (is_page('volume') || (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'volume') !== false)) ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/volume/')); ?>">Volume</a>
        </li>
        <li class="<?php echo (is_page('chi-siamo') || (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'chi-siamo') !== false)) ? 'current-menu-item' : ''; ?>">
            <a href="<?php echo esc_url(home_url('/chi-siamo/')); ?>">Chi siamo</a>
        </li>
    </ul>
    <?php
}

/**
 * Fallback Menu Mobile Drawer
 */
function ampelos_default_drawer_menu() {
    ?>
    <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
    <li>
        <a href="<?php echo esc_url(home_url('/tutti-gli-articoli/')); ?>">
            <strong>Leggi (Tutti gli articoli)</strong> <span>→</span>
        </a>
        <div class="ampelos-drawer-subnav">
            <a href="<?php echo esc_url(home_url('/rubrica/questioni/')); ?>">• Questioni</a>
            <a href="<?php echo esc_url(home_url('/rubrica/luoghi/')); ?>">• Luoghi</a>
            <a href="<?php echo esc_url(home_url('/rubrica/idee/')); ?>">• Idee</a>
            <a href="<?php echo esc_url(home_url('/rubrica/voci/')); ?>">• Voci</a>
        </div>
    </li>
    <li><a href="<?php echo esc_url(home_url('/percorsi/')); ?>">Percorsi <span class="ampelos-tag-future">In arrivo</span></a></li>
    <li><a href="<?php echo esc_url(home_url('/atlante/')); ?>">Atlante <span class="ampelos-tag-future">In arrivo</span></a></li>
    <li><a href="<?php echo esc_url(home_url('/autori/')); ?>">Autori</a></li>
    <li><a href="<?php echo esc_url(home_url('/volume/')); ?>">Volume Monografico</a></li>
    <li><a href="<?php echo esc_url(home_url('/chi-siamo/')); ?>"><strong>Chi siamo</strong></a></li>
    <li><a href="<?php echo esc_url(home_url('/contatti/')); ?>"><strong>Contatti</strong></a></li>
    <?php
}

/**
 * Crea e assegna automaticamente il Menu WordPress "Menu Principale Ampelos" in Aspetto -> Menu
 */
function ampelos_create_default_wordpress_menu($force = false) {
    $menu_name = 'Menu Principale Ampelos';
    $menu_exists = wp_get_nav_menu_object($menu_name);

    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menu_name);
    } else {
        $menu_id = $menu_exists->term_id;
        if ($force) {
            $existing_items = wp_get_nav_menu_items($menu_id);
            if (!empty($existing_items)) {
                foreach ($existing_items as $item) {
                    wp_delete_post($item->ID, true);
                }
            }
        }
    }

    $current_items = wp_get_nav_menu_items($menu_id);
    if ((empty($current_items) || $force) && !is_wp_error($menu_id)) {
        // 1. Home
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'   => 'Home',
            'menu-item-url'     => home_url('/'),
            'menu-item-status'  => 'publish',
        ));

        // 2. Leggi
        $parent_leggi_id = wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'   => 'Leggi',
            'menu-item-url'     => home_url('/tutti-gli-articoli/'),
            'menu-item-status'  => 'publish',
        ));

        if ($parent_leggi_id && !is_wp_error($parent_leggi_id)) {
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title'       => 'Tutti gli articoli',
                'menu-item-url'         => home_url('/tutti-gli-articoli/'),
                'menu-item-description' => 'Tutta la produzione editoriale e archivio',
                'menu-item-parent-id'   => $parent_leggi_id,
                'menu-item-status'      => 'publish',
            ));
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title'       => 'Questioni',
                'menu-item-url'         => home_url('/rubrica/questioni/'),
                'menu-item-description' => 'Fatti e cambiamenti nel settore vitivinicolo',
                'menu-item-parent-id'   => $parent_leggi_id,
                'menu-item-status'      => 'publish',
            ));
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title'       => 'Luoghi',
                'menu-item-url'         => home_url('/rubrica/luoghi/'),
                'menu-item-description' => 'Territori, comunità e paesaggi',
                'menu-item-parent-id'   => $parent_leggi_id,
                'menu-item-status'      => 'publish',
            ));
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title'       => 'Idee',
                'menu-item-url'         => home_url('/rubrica/idee/'),
                'menu-item-description' => 'Saggi, interpretazioni e pensiero critico',
                'menu-item-parent-id'   => $parent_leggi_id,
                'menu-item-status'      => 'publish',
            ));
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title'       => 'Voci',
                'menu-item-url'         => home_url('/rubrica/voci/'),
                'menu-item-description' => 'Interviste e ritratti ai protagonisti',
                'menu-item-parent-id'   => $parent_leggi_id,
                'menu-item-status'      => 'publish',
            ));
        }

        // 3. Percorsi
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'   => 'Percorsi',
            'menu-item-url'     => home_url('/percorsi/'),
            'menu-item-classes' => 'tag-future',
            'menu-item-status'  => 'publish',
        ));

        // 4. Atlante
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'   => 'Atlante',
            'menu-item-url'     => home_url('/atlante/'),
            'menu-item-classes' => 'tag-future',
            'menu-item-status'  => 'publish',
        ));

        // 5. Autori
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'   => 'Autori',
            'menu-item-url'     => home_url('/autori/'),
            'menu-item-status'  => 'publish',
        ));

        // 6. Volume
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'   => 'Volume',
            'menu-item-url'     => home_url('/volume/'),
            'menu-item-status'  => 'publish',
        ));

        // 7. Chi siamo
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title'   => 'Chi siamo',
            'menu-item-url'     => home_url('/chi-siamo/'),
            'menu-item-status'  => 'publish',
        ));
    }

    // Assegna la posizione del tema 'primary' e 'mobile'
    $locations = get_theme_mod('nav_menu_locations');
    if (!is_array($locations)) {
        $locations = array();
    }
    $locations['primary'] = $menu_id;
    $locations['mobile']  = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

/**
 * 2. REGISTRAZIONE RUOLO "ABBONATO AMPELOS"
 */
add_action('init', 'ampelos_register_subscriber_role');
function ampelos_register_subscriber_role() {
    add_role(
        'abbonato_ampelos',
        __('Abbonato Ampelos', 'hello-elementor-child-ampelos'),
        array(
            'read'                     => true,
            'read_ampelos_articles'    => true,
            'access_ampelos_archive'   => true,
            'read_ampelos_volume'      => true,
        )
    );
}

/**
 * 3. HELPER: VERIFICA SE L'UTENTE HA UN ABBONAMENTO ATTIVO
 */
function ampelos_is_user_subscribed($user_id = null) {
    if (!$user_id) {
        $user_id = get_current_user_id();
    }
    if (!$user_id) {
        return false;
    }

    // Amministratori e redattori hanno sempre accesso illimitato
    if (user_can($user_id, 'manage_options') || user_can($user_id, 'edit_posts')) {
        return true;
    }

    $user = get_userdata($user_id);
    if (!$user) {
        return false;
    }

    // Verifica ruolo o meta di abbonamento
    $is_abbonato_role = in_array('abbonato_ampelos', (array) $user->roles);
    $status = get_user_meta($user_id, 'ampelos_subscription_status', true);

    // Se il ruolo è abbonato o lo status è 'active'
    $has_active_sub = ($is_abbonato_role || $status === 'active');

    return apply_filters('ampelos_is_user_subscribed', $has_active_sub, $user_id);
}

/**
 * 4. REGISTRAZIONE CUSTOM POST TYPES & TASSONOMIE
 * In base allo schema:
 * - Rubriche (Questioni, Luoghi, Idee, Voci)
 * - Autori
 * - Percorsi (Attivazione successiva)
 * - Atlante (Attivazione successiva)
 * - Volume (Presentazione, Edizione 2027)
 */
add_action('init', 'ampelos_register_editorial_structures');
function ampelos_register_editorial_structures() {
    
    // Tassonomia: Rubrica (per post standard o articoli)
    register_taxonomy('rubrica', array('post'), array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'              => __('Rubriche', 'hello-elementor-child-ampelos'),
            'singular_name'     => __('Rubrica', 'hello-elementor-child-ampelos'),
            'search_items'      => __('Cerca Rubriche', 'hello-elementor-child-ampelos'),
            'all_items'         => __('Tutte le Rubriche', 'hello-elementor-child-ampelos'),
            'edit_item'         => __('Modifica Rubrica', 'hello-elementor-child-ampelos'),
            'add_new_item'      => __('Aggiungi Nuova Rubrica', 'hello-elementor-child-ampelos'),
            'menu_name'         => __('Rubriche Ampelos', 'hello-elementor-child-ampelos'),
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'rubrica'),
        'show_in_rest'      => true,
    ));

    // Tassonomia: Territorio / Area Geografica
    register_taxonomy('area_geografica', array('post', 'ampelos_luogo'), array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'              => __('Aree Geografiche', 'hello-elementor-child-ampelos'),
            'singular_name'     => __('Area Geografica', 'hello-elementor-child-ampelos'),
            'search_items'      => __('Cerca Aree', 'hello-elementor-child-ampelos'),
            'all_items'         => __('Tutte le Aree', 'hello-elementor-child-ampelos'),
            'menu_name'         => __('Aree Geografiche', 'hello-elementor-child-ampelos'),
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
    ));

    // CPT: Autori
    register_post_type('ampelos_autore', array(
        'labels' => array(
            'name'               => __('Autori', 'hello-elementor-child-ampelos'),
            'singular_name'      => __('Autore', 'hello-elementor-child-ampelos'),
            'add_new'            => __('Aggiungi Autore', 'hello-elementor-child-ampelos'),
            'add_new_item'       => __('Nuovo Profilo Autore', 'hello-elementor-child-ampelos'),
            'edit_item'          => __('Modifica Autore', 'hello-elementor-child-ampelos'),
        ),
        'public'             => true,
        'has_archive'        => false,
        'rewrite'            => array('slug' => 'profilo-autore'),
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'          => 'dashicons-businessperson',
        'show_in_rest'       => true,
    ));

    // CPT: Percorsi (Attivazione successiva)
    register_post_type('ampelos_percorso', array(
        'labels' => array(
            'name'               => __('Percorsi', 'hello-elementor-child-ampelos'),
            'singular_name'      => __('Percorso', 'hello-elementor-child-ampelos'),
            'add_new'            => __('Aggiungi Percorso', 'hello-elementor-child-ampelos'),
            'add_new_item'       => __('Nuovo Percorso', 'hello-elementor-child-ampelos'),
        ),
        'public'             => true,
        'has_archive'        => false,
        'rewrite'            => array('slug' => 'scheda-percorso'),
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'          => 'dashicons-location-alt',
        'show_in_rest'       => true,
    ));

    // CPT: Atlante / Luoghi (Attivazione successiva)
    register_post_type('ampelos_luogo', array(
        'labels' => array(
            'name'               => __('Atlante dei Luoghi', 'hello-elementor-child-ampelos'),
            'singular_name'      => __('Luogo', 'hello-elementor-child-ampelos'),
            'add_new'            => __('Aggiungi Luogo', 'hello-elementor-child-ampelos'),
            'add_new_item'       => __('Nuovo Luogo dell\'Atlante', 'hello-elementor-child-ampelos'),
        ),
        'public'             => true,
        'has_archive'        => false,
        'rewrite'            => array('slug' => 'scheda-luogo'),
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'          => 'dashicons-admin-site',
        'show_in_rest'       => true,
    ));

    // CPT: Volumi
    register_post_type('ampelos_volume', array(
        'labels' => array(
            'name'               => __('Volumi & Edizioni', 'hello-elementor-child-ampelos'),
            'singular_name'      => __('Volume', 'hello-elementor-child-ampelos'),
            'add_new'            => __('Aggiungi Edizione', 'hello-elementor-child-ampelos'),
            'add_new_item'       => __('Nuova Edizione Annuale', 'hello-elementor-child-ampelos'),
        ),
        'public'             => true,
        'has_archive'        => false,
        'rewrite'            => array('slug' => 'scheda-volume'),
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'          => 'dashicons-book-alt',
        'show_in_rest'       => true,
    ));
}

/**
 * FILTRO PRIORITARIO TEMPLATE PERCORSI, ATLANTE, AUTORI, VOLUME, CHI SIAMO
 * Garantisce che le pagine carichino sempre i corrispettivi template dedicati indipendentemente dal routing rewrite
 */
add_filter('template_include', 'ampelos_force_custom_page_templates', 999);
function ampelos_force_custom_page_templates($template) {
    $uri = isset($_SERVER['REQUEST_URI']) ? trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') : '';

    if (is_page('autori') || is_post_type_archive('ampelos_autore') || $uri === 'autori' || preg_match('#(^|/)autori/?$#', $uri)) {
        $t = locate_template('page-autori.php');
        if ($t) return $t;
    }
    if (is_page('volume') || is_post_type_archive('ampelos_volume') || $uri === 'volume' || preg_match('#(^|/)volume/?$#', $uri)) {
        $t = locate_template('page-volume.php');
        if ($t) return $t;
    }
    if (is_page('percorsi') || is_post_type_archive('ampelos_percorso') || $uri === 'percorsi' || preg_match('#(^|/)percorsi/?$#', $uri)) {
        $t = locate_template('page-percorsi.php');
        if ($t) return $t;
    }
    if (is_page('atlante') || is_post_type_archive('ampelos_luogo') || $uri === 'atlante' || preg_match('#(^|/)atlante/?$#', $uri)) {
        $t = locate_template('page-atlante.php');
        if ($t) return $t;
    }
    if (is_page('chi-siamo') || $uri === 'chi-siamo' || preg_match('#(^|/)chi-siamo/?$#', $uri)) {
        $t = locate_template('page-chi-siamo.php');
        if ($t) return $t;
    }
    if (is_page('tutti-gli-articoli') || $uri === 'tutti-gli-articoli' || preg_match('#(^|/)tutti-gli-articoli/?$#', $uri)) {
        $t = locate_template('archive.php');
        if ($t) return $t;
    }
    return $template;
}

/**
 * 5. CREAZIONE AUTOMATICA RUBRICHE PREDEFINITE
 */
add_action('after_switch_theme', 'ampelos_populate_default_terms');
function ampelos_populate_default_terms() {
    $rubriche = array(
        'questioni' => array(
            'name'        => 'Questioni',
            'description' => 'Fatti e cambiamenti nel mondo del vino e della viticoltura.'
        ),
        'luoghi' => array(
            'name'        => 'Luoghi',
            'description' => 'Territori, comunità, geografie e paesaggi viticoli.'
        ),
        'idee' => array(
            'name'        => 'Idee',
            'description' => 'Saggi, interpretazioni, filosofia e cultura.'
        ),
        'voci' => array(
            'name'        => 'Voci',
            'description' => 'Interviste, ritratti e dialoghi con i protagonisti.'
        )
    );

    foreach ($rubriche as $slug => $data) {
        if (!term_exists($slug, 'rubrica')) {
            wp_insert_term($data['name'], 'rubrica', array(
                'slug'        => $slug,
                'description' => $data['description']
            ));
        }
    }
}

/**
 * 6. PAYWALL & CONTROLLO ACCESSO AI CONTENUTI
 * Mostra l'anteprima (primi paragrafi) + box elegante di abbonamento per i non iscritti
 */
add_filter('the_content', 'ampelos_filter_content_for_subscription', 10);
function ampelos_filter_content_for_subscription($content) {
    if (!is_singular('post') && !is_singular('ampelos_percorso') && !is_singular('ampelos_luogo')) {
        return $content;
    }

    // Se l'utente è abbonato, visualizza il contenuto completo
    if (ampelos_is_user_subscribed()) {
        return $content;
    }

    // Per utenti non abbonati: estrai i primi 2 paragrafi per teaser
    $paragraphs = explode('</p>', $content);
    $teaser = '';
    $teaser_count = min(2, count($paragraphs));

    for ($i = 0; $i < $teaser_count; $i++) {
        if (!empty(trim($paragraphs[$i]))) {
            $teaser .= $paragraphs[$i] . '</p>';
        }
    }

    if (empty($teaser)) {
        $teaser = wp_trim_words($content, 50, '...');
    }

    // HTML del paywall card
    $paywall_html = '
    <div class="ampelos-paywall-gate">
        <div class="ampelos-paywall-card">
            <span class="ampelos-paywall-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                Articolo riservato agli abbonati
            </span>
            <h3>Continua a leggere con l\'abbonamento Ampelos</h3>
            <p>Questo approfondimento fa parte dell\'edizione per i membri. Sostieni il nostro giornalismo indipendente e la ricerca culturale senza pubblicità per accedere all\'intero archivio e a tutte le edizioni.</p>
            <div class="ampelos-paywall-actions">
                <a href="' . esc_url(home_url('/abbonati/')) . '" class="ampelos-btn ampelos-btn-terracotta ampelos-btn-lg">
                    Sottoscrivi l\'abbonamento da 9€/mese
                </a>
                <button type="button" class="ampelos-btn ampelos-btn-outline ampelos-btn-lg" onclick="AmpelosUI.openModal(\'modal-login\')">
                    Hai già un account? Accedi
                </button>
            </div>
            <p class="ampelos-paywall-note">
                Nessun vincolo. Disdici in qualsiasi momento dall\'Area Personale con un semplice clic.
            </p>
        </div>
    </div>';

    return $teaser . $paywall_html;
}

/**
 * 7. GESTIONE TEMPLATE: HOME PUBBLICA (LANDING) VS HOME MEMBRI
 */
add_filter('template_include', 'ampelos_custom_front_page_template');
function ampelos_custom_front_page_template($template) {
    if (is_front_page() && !ampelos_is_user_subscribed()) {
        $landing_template = locate_template(array('templates/landing-page.php', 'front-page-landing.php'));
        if ($landing_template) {
            return $landing_template;
        }
    }
    return $template;
}

/**
 * 8. ENDPOINTS AJAX: LOGIN, REGISTRAZIONE & ABBONAMENTO
 */
add_action('wp_ajax_nopriv_ampelos_ajax_login', 'ampelos_handle_ajax_login');
add_action('wp_ajax_ampelos_ajax_login', 'ampelos_handle_ajax_login');
function ampelos_handle_ajax_login() {
    check_ajax_referer('ampelos_security_nonce', 'security');

    $creds = array(
        'user_login'    => sanitize_text_field($_POST['username']),
        'user_password' => $_POST['password'],
        'remember'      => isset($_POST['remember']) ? true : false,
    );

    $user = wp_signon($creds, is_ssl());

    if (is_wp_error($user)) {
        wp_send_json_error(array('message' => __('Credenziali non valide. Verifica username o password.', 'hello-elementor-child-ampelos')));
    } else {
        $is_sub = ampelos_is_user_subscribed($user->ID);
        wp_send_json_success(array(
            'message'      => __('Accesso effettuato con successo.', 'hello-elementor-child-ampelos'),
            'redirect'     => home_url('/'),
            'isSubscribed' => $is_sub,
        ));
    }
}

add_action('wp_ajax_nopriv_ampelos_ajax_register', 'ampelos_handle_ajax_register');
add_action('wp_ajax_ampelos_ajax_register', 'ampelos_handle_ajax_register');
function ampelos_handle_ajax_register() {
    check_ajax_referer('ampelos_security_nonce', 'security');

    $email = sanitize_email($_POST['email']);
    $name  = sanitize_text_field($_POST['name']);
    $plan  = sanitize_text_field($_POST['plan'] ?? 'annuale');
    $pass  = $_POST['password'];

    if (!is_email($email)) {
        wp_send_json_error(array('message' => __('Inserisci un indirizzo email valido.', 'hello-elementor-child-ampelos')));
    }

    if (email_exists($email)) {
        wp_send_json_error(array('message' => __('Questo indirizzo email è già registrato. Effettua il login.', 'hello-elementor-child-ampelos')));
    }

    $username = sanitize_user(current(explode('@', $email)));
    if (username_exists($username)) {
        $username = $username . '_' . wp_rand(100, 999);
    }

    $user_id = wp_create_user($username, $pass, $email);

    if (is_wp_error($user_id)) {
        wp_send_json_error(array('message' => $user_id->get_error_message()));
    }

    // Se Stripe è attivo e configurato: crea utente in attesa pagamento e reindirizza a Stripe Checkout
    if (function_exists('ampelos_is_stripe_ready') && ampelos_is_stripe_ready()) {
        wp_update_user(array(
            'ID'           => $user_id,
            'display_name' => $name,
            'first_name'   => $name,
            'role'         => 'subscriber',
        ));
        update_user_meta($user_id, 'ampelos_subscription_status', 'pending');
        update_user_meta($user_id, 'ampelos_subscription_plan', $plan);

        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id, true, is_ssl());

        $session = ampelos_stripe_create_checkout_session($user_id, $plan);
        if (is_wp_error($session)) {
            wp_send_json_error(array('message' => $session->get_error_message()));
        }

        wp_send_json_success(array(
            'message'  => __('Account creato! Reindirizzamento al pagamento sicuro Stripe...', 'hello-elementor-child-ampelos'),
            'redirect' => $session['url'],
        ));
    }

    // Modalità dimostrativa (Stripe non ancora attivo): attiva subito il ruolo Abbonato
    wp_update_user(array(
        'ID'           => $user_id,
        'display_name' => $name,
        'first_name'   => $name,
        'role'         => 'abbonato_ampelos'
    ));

    update_user_meta($user_id, 'ampelos_subscription_status', 'active');
    update_user_meta($user_id, 'ampelos_subscription_plan', $plan);
    update_user_meta($user_id, 'ampelos_subscription_started', current_time('mysql'));

    // Login automatico
    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true, is_ssl());

    wp_send_json_success(array(
        'message'  => __('Abbonamento attivato con successo! Benvenuto in Ampelos.', 'hello-elementor-child-ampelos'),
        'redirect' => home_url('/')
    ));
}

// AJAX: Salva / Rimuovi articolo nei preferiti
add_action('wp_ajax_ampelos_toggle_save_article', 'ampelos_handle_toggle_save_article');
function ampelos_handle_toggle_save_article() {
    check_ajax_referer('ampelos_security_nonce', 'security');

    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => __('Accedi per salvare gli articoli.', 'hello-elementor-child-ampelos')));
    }

    $post_id = intval($_POST['post_id']);
    $user_id = get_current_user_id();

    $saved = (array) get_user_meta($user_id, 'ampelos_saved_articles', true);
    if (!is_array($saved)) {
        $saved = array();
    }

    $action = '';
    if (in_array($post_id, $saved)) {
        $saved = array_diff($saved, array($post_id));
        $action = 'removed';
    } else {
        $saved[] = $post_id;
        $action = 'saved';
    }

    update_user_meta($user_id, 'ampelos_saved_articles', array_values($saved));

    wp_send_json_success(array(
        'action' => $action,
        'count'  => count($saved)
    ));
}

/**
 * 9. SHORTCODES EDITORIALI
 */
// Shortcode: Piani di Abbonamento
add_shortcode('ampelos_piani', 'ampelos_shortcode_plans');
function ampelos_shortcode_plans($atts) {
    ob_start();
    ?>
    <section class="ampelos-plans-section" id="piani">
        <div class="ampelos-container">
            <div class="ampelos-section-heading">
                <span class="ampelos-section-tag">Iscrizione e Sottoscrizione</span>
                <h2>Scegli il tuo piano di lettura</h2>
                <p>Nessun banner promozionale, nessun contenuto sponsorizzato. Solo saggistica, reportage territoriali e critica indipendente.</p>
            </div>

            <div class="ampelos-plans-grid">
                <!-- Piano Mensile -->
                <div class="ampelos-plan-card">
                    <h3 class="ampelos-plan-name">Digitale Mensile</h3>
                    <p class="ampelos-plan-desc">Accesso flessibile per scoprire la rivista mese per mese.</p>
                    <div class="ampelos-plan-price">€ 9</div>
                    <div class="ampelos-plan-cycle">al mese, disdici quando vuoi</div>
                    <ul class="ampelos-plan-features">
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Tutti gli articoli di tutte le Rubriche
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Accesso completo all'archivio storico
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Newsletter settimanale della Redazione
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Area personale con segnalibri e salvati
                        </li>
                    </ul>
                    <button type="button" class="ampelos-btn ampelos-btn-outline" onclick="AmpelosUI.openRegisterPlan('mensile')">
                        Attiva Mensile
                    </button>
                </div>

                <!-- Piano Annuale (Consigliato) -->
                <div class="ampelos-plan-card featured">
                    <span class="ampelos-plan-badge-featured">Il più scelto • 2 mesi in omaggio</span>
                    <h3 class="ampelos-plan-name">Digitale Annuale</h3>
                    <p class="ampelos-plan-desc">La formula ideale per seguire l'intero anno editoriale.</p>
                    <div class="ampelos-plan-price">€ 89</div>
                    <div class="ampelos-plan-cycle">all'anno (pari a 7,40€/mese)</div>
                    <ul class="ampelos-plan-features">
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Tutti i vantaggi del piano Mensile
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Accesso a <strong>Percorsi</strong> e <strong>Atlante</strong>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Sconto del 20% sul Volume Monografico cartaceo
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Inviti prioritari agli incontri con gli Autori
                        </li>
                    </ul>
                    <button type="button" class="ampelos-btn ampelos-btn-primary" onclick="AmpelosUI.openRegisterPlan('annuale')">
                        Sottoscrivi Annuale
                    </button>
                </div>

                <!-- Piano Sostenitore + Volume 2027 -->
                <div class="ampelos-plan-card">
                    <h3 class="ampelos-plan-name">Sostenitore + Volume 2027</h3>
                    <p class="ampelos-plan-desc">Per chi desidera sostenere il progetto e collezionare il volume fisico.</p>
                    <div class="ampelos-plan-price">€ 160</div>
                    <div class="ampelos-plan-cycle">all'anno con libro stampato incluso</div>
                    <ul class="ampelos-plan-features">
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Tutto il piano Annuale digitale
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <strong>Copia numerata del Volume Edizione 2027</strong> rilegata in tela Fedrigoni, spedita a domicilio
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Menzione del tuo nome nel Colophon dei sostenitori
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Accesso diretto alla corrispondenza con la Redazione
                        </li>
                    </ul>
                    <button type="button" class="ampelos-btn ampelos-btn-terracotta" onclick="AmpelosUI.openRegisterPlan('sostenitore')">
                        Diventa Sostenitore
                    </button>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * 9.1 SUPPORTO ELEMENTOR FREE (DETECTION, RENDERING & COMPATIBILITÀ)
 * Se una pagina viene aperta o salvata con Elementor, il tema passa automaticamente
 * il controllo a the_content() a piena larghezza tra Header e Footer Ampelos.
 * Se non è costruita con Elementor, resta attivo il fallback PHP originale (zero rotture).
 */
function ampelos_should_render_elementor($post_id = null) {
    if (!$post_id) {
        $post_id = get_queried_object_id();
    }
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    // Dentro l'editor o anteprima live di Elementor, attiva sempre the_content()
    if (isset($_GET['elementor-preview'])) {
        return true;
    }

    if (class_exists('\Elementor\Plugin')) {
        $plugin = \Elementor\Plugin::$instance;

        if (isset($plugin->editor) && method_exists($plugin->editor, 'is_edit_mode') && $plugin->editor->is_edit_mode()) {
            return true;
        }
        if (isset($plugin->preview) && method_exists($plugin->preview, 'is_preview_mode') && $plugin->preview->is_preview_mode()) {
            return true;
        }

        if ($post_id && isset($plugin->documents)) {
            $document = $plugin->documents->get($post_id);
            if ($document && method_exists($document, 'is_built_with_elementor') && $document->is_built_with_elementor()) {
                $elements_data = get_post_meta($post_id, '_elementor_data', true);
                if (!empty($elements_data) && $elements_data !== '[]') {
                    return true;
                }
            }
        }
    }

    return false;
}

function ampelos_render_elementor_page() {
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
}

function ampelos_get_elementor_page_content($post_id) {
    if (!$post_id || !class_exists('\Elementor\Plugin')) {
        return '';
    }
    $plugin = \Elementor\Plugin::$instance;
    if (isset($plugin->frontend) && method_exists($plugin->frontend, 'get_builder_content_for_display')) {
        return $plugin->frontend->get_builder_content_for_display($post_id, true);
    }
    return '';
}

/**
 * 9.2 AJAX FORM CONTATTI REALE (wp_mail)
 */
add_action('wp_ajax_nopriv_ampelos_ajax_contact', 'ampelos_handle_ajax_contact');
add_action('wp_ajax_ampelos_ajax_contact', 'ampelos_handle_ajax_contact');
function ampelos_handle_ajax_contact() {
    check_ajax_referer('ampelos_security_nonce', 'security');

    // Honeypot anti-spam
    if (!empty($_POST['website_url'])) {
        wp_send_json_success(array(
            'message' => '<strong>Grazie!</strong> Abbiamo ricevuto la tua richiesta.'
        ));
    }

    $name       = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email      = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $department = isset($_POST['department']) ? sanitize_text_field(wp_unslash($_POST['department'])) : 'altro';
    $subject    = isset($_POST['subject']) ? sanitize_text_field(wp_unslash($_POST['subject'])) : '';
    $message    = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if (empty($name) || !is_email($email) || empty($subject) || empty($message)) {
        wp_send_json_error(array(
            'message' => __('Compila correttamente tutti i campi obbligatori e inserisci un indirizzo email valido.', 'hello-elementor-child-ampelos')
        ));
    }

    $dept_labels = array(
        'abbonamenti' => 'Abbonamenti & Area Personale',
        'volume'      => 'Volume Cartaceo 2027',
        'saggi'       => 'Proposta Editoriale / Saggio',
        'stampa'      => 'Ufficio Stampa e Diritti',
        'altro'       => 'Corrispondenza Generale',
    );
    $dept_label = isset($dept_labels[$department]) ? $dept_labels[$department] : 'Corrispondenza Generale';

    $to = apply_filters('ampelos_contact_recipient_email', get_option('admin_email'), $department);
    $mail_subject = sprintf('[Ampelos • %s] %s', $dept_label, $subject);
    $mail_body = sprintf(
        "Nuovo messaggio dal modulo Contatti di Ampelos:\n\nNome: %s\nEmail: %s\nArea: %s\nOggetto: %s\n\nMessaggio:\n%s\n\n---\nInviato da %s",
        $name,
        $email,
        $dept_label,
        $subject,
        $message,
        home_url('/')
    );
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );

    wp_mail($to, $mail_subject, $mail_body, $headers);

    wp_send_json_success(array(
        'message' => sprintf(
            '<strong>Grazie %s!</strong> Abbiamo ricevuto la tua richiesta (%s). Un membro della nostra Redazione ti risponderà all\'indirizzo <strong>%s</strong> entro 24-48 ore lavorative.',
            esc_html($name),
            esc_html($dept_label),
            esc_html($email)
        )
    ));
}

/**
 * 9.3 SHORTCODES DINAMICI PER ELEMENTOR FREE
 * Permettono a qualsiasi collaboratore di inserire blocchi dinamici Ampelos
 * tramite il widget nativo "Shortcode" di Elementor Free.
 */

// A) Barra Benvenuto Abbonato: [ampelos_barra_benvenuto]
add_shortcode('ampelos_barra_benvenuto', 'ampelos_shortcode_welcome_bar');
function ampelos_shortcode_welcome_bar() {
    if (!ampelos_is_user_subscribed()) {
        return '';
    }
    $current_user = wp_get_current_user();
    ob_start();
    ?>
    <section class="ampelos-welcome-bar" style="background: #ffffff; border-bottom: 1px solid var(--ampelos-border); padding: 14px 0;">
        <div class="ampelos-container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 13.5px;">
            <div>
                <strong>Bentornato, <?php echo esc_html($current_user->display_name); ?></strong> •
                <span style="color: var(--ampelos-primary); font-weight: 600;">Abbonamento Ampelos Attivo</span>
            </div>
            <div style="display: flex; gap: 16px;">
                <a href="<?php echo esc_url(home_url('/area-personale/')); ?>" style="color: var(--ampelos-primary); font-weight: 600;">
                    I tuoi articoli salvati →
                </a>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

// B) Articolo In Primo Piano (Cover Story): [ampelos_in_primo_piano id="" rubrica=""]
add_shortcode('ampelos_in_primo_piano', 'ampelos_shortcode_featured_article');
function ampelos_shortcode_featured_article($atts) {
    $atts = shortcode_atts(array(
        'id'      => '',
        'rubrica' => '',
    ), $atts, 'ampelos_in_primo_piano');

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
    );
    if (!empty($atts['id'])) {
        $args['p'] = intval($atts['id']);
    }
    if (!empty($atts['rubrica'])) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'rubrica',
                'field'    => 'slug',
                'terms'    => sanitize_title($atts['rubrica']),
            ),
        );
    }

    $q = new WP_Query($args);
    ob_start();
    if ($q->have_posts()) :
        while ($q->have_posts()) : $q->the_post();
            $featured_id   = get_the_ID();
            $r_terms       = get_the_terms($featured_id, 'rubrica');
            $rubrica_badge = (!empty($r_terms) && !is_wp_error($r_terms)) ? $r_terms[0]->name : 'Luoghi';
            $read_time     = get_post_meta($featured_id, '_ampelos_read_time', true) ?: '16 Min';
            $hero_text     = get_post_meta($featured_id, '_ampelos_hero_caption', true) ?: get_the_title();
            $hero_gradient = get_post_meta($featured_id, '_ampelos_hero_gradient', true) ?: '#253d2f';
            $f_sample      = ampelos_get_article_sample_image_url($featured_id);
            ?>
            <div class="ampelos-hero-featured-grid">
                <div>
                    <span class="ampelos-rubrica-badge" style="position: static; margin-bottom: 16px; display: inline-block;">
                        In Primo Piano • Rubrica <?php echo esc_html($rubrica_badge); ?>
                    </span>
                    <h2 style="font-size: clamp(2.1rem, 3.8vw, 3.2rem); line-height: 1.15; margin-bottom: 18px; margin-top: 0;">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <p style="font-size: 19px; font-family: var(--font-serif); font-style: italic; color: var(--ampelos-text-muted); line-height: 1.5; margin-bottom: 24px;">
                        <?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?>
                    </p>
                    <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap; font-size: 13px; color: var(--ampelos-text-muted);">
                        <span><strong>Di <?php the_author(); ?></strong></span>
                        <span>•</span>
                        <span><?php echo esc_html($read_time); ?> di lettura</span>
                        <span>•</span>
                        <span><?php echo esc_html(get_the_date('j F Y')); ?></span>
                    </div>
                    <div style="margin-top: 24px; display: flex; gap: 14px; flex-wrap: wrap;">
                        <a href="<?php the_permalink(); ?>" class="ampelos-btn ampelos-btn-primary">
                            Leggi il saggio integrale
                        </a>
                        <button type="button" class="ampelos-btn ampelos-btn-outline" onclick="AmpelosUI.toggleSaveArticle(<?php echo intval($featured_id); ?>, this)">
                            <span class="ampelos-save-label">Salva per dopo</span>
                        </button>
                    </div>
                </div>
                <div>
                    <?php if (has_post_thumbnail()) : ?>
                        <div style="border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-lg); aspect-ratio: 4/3;">
                            <?php the_post_thumbnail('large', array('style' => 'width:100%;height:100%;object-fit:cover;display:block;')); ?>
                        </div>
                    <?php elseif (!empty($f_sample)) : ?>
                        <div style="border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-lg); aspect-ratio: 4/3;">
                            <img src="<?php echo esc_url($f_sample); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                        </div>
                    <?php else : ?>
                        <div style="border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-lg); aspect-ratio: 4/3; background: <?php echo esc_attr($hero_gradient); ?>; display: flex; align-items: center; justify-content: center; color: #fff; font-family: var(--font-serif); font-size: 30px; font-style: italic; text-align: center; padding: 24px;">
                            <?php echo esc_html($hero_text); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php
        endwhile;
        wp_reset_postdata();
    endif;
    return ob_get_clean();
}

// C) Griglia Ultimi Articoli: [ampelos_ultimi_articoli numero="3" rubrica="" escludi_primo="si" titolo="" mostra_link="si" solo_abbonati_badge="no"]
add_shortcode('ampelos_ultimi_articoli', 'ampelos_shortcode_recent_articles');
function ampelos_shortcode_recent_articles($atts) {
    $atts = shortcode_atts(array(
        'numero'              => 3,
        'rubrica'             => '',
        'escludi_primo'       => 'si',
        'titolo'              => '',
        'etichetta'           => 'Archivio Membri',
        'mostra_link'         => 'si',
        'solo_abbonati_badge' => 'no',
    ), $atts, 'ampelos_ultimi_articoli');

    $exclude_ids = array();
    if ($atts['escludi_primo'] === 'si' && empty($atts['rubrica'])) {
        $latest = get_posts(array('post_type' => 'post', 'posts_per_page' => 1, 'fields' => 'ids', 'post_status' => 'publish'));
        if (!empty($latest)) {
            $exclude_ids = $latest;
        }
    }

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => max(1, intval($atts['numero'])),
        'post_status'    => 'publish',
    );
    if (!empty($exclude_ids)) {
        $args['post__not_in'] = $exclude_ids;
    }
    if (!empty($atts['rubrica'])) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'rubrica',
                'field'    => 'slug',
                'terms'    => sanitize_title($atts['rubrica']),
            ),
        );
    }

    $q = new WP_Query($args);
    $show_lock = ($atts['solo_abbonati_badge'] === 'si' && !ampelos_is_user_subscribed());

    ob_start();
    if (!empty($atts['titolo'])) : ?>
        <div class="ampelos-subscriber-section-header">
            <div>
                <span class="ampelos-section-tag"><?php echo esc_html($atts['etichetta']); ?></span>
                <h2 style="margin: 0; font-size: 28px;"><?php echo esc_html($atts['titolo']); ?></h2>
            </div>
            <?php if ($atts['mostra_link'] === 'si') : ?>
                <div style="display: flex; gap: 12px;">
                    <a href="<?php echo esc_url(home_url('/tutti-gli-articoli/')); ?>" class="ampelos-btn ampelos-btn-outline ampelos-btn-sm">
                        Visualizza tutto l'archivio →
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="ampelos-grid-3">
        <?php
        if ($q->have_posts()) :
            while ($q->have_posts()) : $q->the_post();
                $post_id       = get_the_ID();
                $r_terms       = get_the_terms($post_id, 'rubrica');
                $rubrica_badge = (!empty($r_terms) && !is_wp_error($r_terms)) ? $r_terms[0]->name : 'Saggio';
                $read_time     = get_post_meta($post_id, '_ampelos_read_time', true) ?: '14 Min';
                $hero_text     = get_post_meta($post_id, '_ampelos_hero_caption', true) ?: get_the_title();
                $hero_gradient = get_post_meta($post_id, '_ampelos_hero_gradient', true) ?: '#1e3527';
                $card_sample   = ampelos_get_article_sample_image_url($post_id);
                ?>
                <article class="ampelos-article-card" style="background: #ffffff;">
                    <div class="ampelos-article-thumb">
                        <div class="ampelos-rubrica-badge"><?php echo esc_html($rubrica_badge); ?></div>
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium_large'); ?>
                        <?php elseif (!empty($card_sample)) : ?>
                            <img src="<?php echo esc_url($card_sample); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                        <?php else : ?>
                            <div style="background: <?php echo esc_attr($hero_gradient); ?>; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #fff; font-family: var(--font-serif); font-size: 22px; text-align: center; padding: 20px;">
                                <?php echo esc_html($hero_text); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="ampelos-article-content">
                        <div class="ampelos-article-meta">
                            <span><?php echo esc_html($read_time); ?> lettura</span> • <span><?php echo esc_html($rubrica_badge); ?></span>
                        </div>
                        <h3 class="ampelos-article-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <p class="ampelos-article-excerpt">
                            <?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?>
                        </p>
                        <div class="ampelos-article-footer">
                            <span class="ampelos-author-name">Di <?php the_author(); ?></span>
                            <?php if ($show_lock) : ?>
                                <span style="color: var(--ampelos-terracotta); font-weight: 600; font-size: 12px; display: flex; align-items: center; gap: 4px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                    Solo abbonati
                                </span>
                            <?php else : ?>
                                <a href="<?php the_permalink(); ?>" style="font-weight: 600;">Leggi →</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p style="color: var(--ampelos-text-muted);">Nessun articolo pubblicato al momento.</p>';
        endif;
        ?>
    </div>
    <?php
    return ob_get_clean();
}

// D) Modulo di Contatto Editoriale: [ampelos_form_contatti]
add_shortcode('ampelos_form_contatti', 'ampelos_shortcode_contact_form');
function ampelos_shortcode_contact_form() {
    ob_start();
    ?>
    <div class="ampelos-contact-form-wrapper" style="background: #fff; border: 1px solid var(--ampelos-border); border-radius: var(--radius-md); padding: 36px 32px; box-shadow: var(--shadow-sm);">
        <h2 style="font-size: 26px; margin-top: 0; margin-bottom: 10px;">Scrivi un messaggio</h2>
        <p style="font-size: 14px; color: var(--ampelos-text-muted); margin-bottom: 24px;">
            Compila i campi sottostanti indicando l'oggetto della tua richiesta. Ti risponderemo direttamente all'indirizzo email fornito.
        </p>

        <div class="ampelos-contact-feedback" style="display: none; padding: 14px 18px; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 14px; line-height: 1.5; background: #eaf3ed; color: #174826; border: 1px solid #c2decb;"></div>

        <form class="ampelos-ajax-contact-form" method="post">
            <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true">
            <div class="ampelos-contact-form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="ampelos-form-group">
                    <label>Nome e Cognome *</label>
                    <input type="text" name="name" class="ampelos-form-input" placeholder="Es. Marco Rossi" required>
                </div>
                <div class="ampelos-form-group">
                    <label>Indirizzo Email *</label>
                    <input type="email" name="email" class="ampelos-form-input" placeholder="latua@email.it" required>
                </div>
            </div>

            <div class="ampelos-form-group">
                <label>Motivo del contatto *</label>
                <select name="department" class="ampelos-form-select" required>
                    <option value="" disabled selected>Seleziona un'area di competenza...</option>
                    <option value="abbonamenti">Abbonamento, Area Personale o Pagamenti</option>
                    <option value="volume">Informazioni o Spedizione Volume Cartaceo 2027</option>
                    <option value="saggi">Candidatura Saggio o Proposta Editoriale</option>
                    <option value="stampa">Ufficio Stampa, Media e Diritti</option>
                    <option value="altro">Altra Richiesta / Corrispondenza Generale</option>
                </select>
            </div>

            <div class="ampelos-form-group">
                <label>Oggetto *</label>
                <input type="text" name="subject" class="ampelos-form-input" placeholder="Oggetto della tua richiesta..." required>
            </div>

            <div class="ampelos-form-group">
                <label>Messaggio *</label>
                <textarea name="message" class="ampelos-form-textarea" placeholder="Scrivi qui il tuo messaggio in dettaglio..." required></textarea>
            </div>

            <div class="ampelos-form-group" style="margin-top: 14px;">
                <label style="display: flex; align-items: flex-start; gap: 10px; font-weight: 400; font-size: 13px; color: var(--ampelos-text-muted); cursor: pointer;">
                    <input type="checkbox" required style="margin-top: 3px; accent-color: var(--ampelos-primary);">
                    <span>Ho letto e accetto l'<a href="<?php echo esc_url(home_url('/privacy/')); ?>" target="_blank" style="color: var(--ampelos-primary); text-decoration: underline;">Informativa sulla Privacy</a>. I dati comunicati saranno trattati unicamente per rispondere alla richiesta.</span>
                </label>
            </div>

            <button type="submit" class="ampelos-btn ampelos-btn-primary" style="margin-top: 10px; padding: 13px 28px; width: 100%; justify-content: center;">
                <span>Invia Messaggio alla Redazione</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
        </form>
    </div>
    <?php
    return ob_get_clean();
}

// E) Griglia Autori Dinamica: [ampelos_autori]
add_shortcode('ampelos_autori', 'ampelos_shortcode_authors');
function ampelos_shortcode_authors() {
    $authors = array(
        array(
            'initials' => 'AF',
            'bg'       => '#243e30',
            'name'     => 'Andrea Fattizzo',
            'role'     => 'Direttore • Viticoltura Alpina',
            'bio'      => 'Docente e ricercatore agrario. Indaga le risposte delle vigne d\'alta quota all\'instabilità climatica.',
            'count'    => '14 Saggi pubblicati',
        ),
        array(
            'initials' => 'EM',
            'bg'       => '#3b2a22',
            'name'     => 'Elena Moretti',
            'role'     => 'Geografia dei Suoli & Atlante',
            'bio'      => 'Geografa e cartografa. Ha svolto ampi rilievi sui terreni vulcanici etnei e sui basalti europei.',
            'count'    => '11 Saggi pubblicati',
        ),
        array(
            'initials' => 'CF',
            'bg'       => '#1c2b38',
            'name'     => 'Carlo Ferrini',
            'role'     => 'Filosofia dell\'Assaggio & Idee',
            'bio'      => 'Filosofo e saggista. Esplora l\'etica del gusto, il tempo lento e l\'antropologia del vino.',
            'count'    => '9 Saggi pubblicati',
        ),
    );
    ob_start();
    ?>
    <div class="ampelos-grid-3">
        <?php foreach ($authors as $a) : ?>
            <div style="background: #fff; border: 1px solid var(--ampelos-border); border-radius: var(--radius-md); padding: 32px; text-align: center; box-shadow: var(--shadow-sm); transition: var(--transition);">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: <?php echo esc_attr($a['bg']); ?>; color: #fff; font-family: var(--font-serif); font-size: 30px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <?php echo esc_html($a['initials']); ?>
                </div>
                <h3 style="font-size: 21px; margin-bottom: 4px;"><?php echo esc_html($a['name']); ?></h3>
                <div style="font-size: 12.5px; font-weight: 700; color: var(--ampelos-terracotta); text-transform: uppercase; margin-bottom: 12px; letter-spacing: 0.05em;">
                    <?php echo esc_html($a['role']); ?>
                </div>
                <p style="font-size: 14px; color: var(--ampelos-text-muted); line-height: 1.6; margin-bottom: 18px;">
                    <?php echo esc_html($a['bio']); ?>
                </p>
                <a href="<?php echo esc_url(home_url('/tutti-gli-articoli/')); ?>" class="ampelos-btn ampelos-btn-outline ampelos-btn-sm">
                    <?php echo esc_html($a['count']); ?> →
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}

// F) Pulsante Modale Accedi / Registrati per Elementor Free: [ampelos_pulsante_accedi testo="Sei già abbonato? Accedi" stile="outline"]
add_shortcode('ampelos_pulsante_accedi', 'ampelos_shortcode_login_button');
function ampelos_shortcode_login_button($atts) {
    $atts = shortcode_atts(array(
        'testo'  => 'Sei già abbonato? Accedi',
        'stile'  => 'outline', // outline | primary | terracotta
        'azione' => 'login',   // login | register | search
    ), $atts, 'ampelos_pulsante_accedi');

    $btn_class = 'ampelos-btn ampelos-btn-lg ';
    if ($atts['stile'] === 'primary') {
        $btn_class .= 'ampelos-btn-primary';
    } elseif ($atts['stile'] === 'terracotta') {
        $btn_class .= 'ampelos-btn-terracotta';
    } else {
        $btn_class .= 'ampelos-btn-outline';
    }

    $modal_id = 'modal-login';
    if ($atts['azione'] === 'register') {
        $modal_id = 'modal-register';
    } elseif ($atts['azione'] === 'search') {
        $modal_id = 'modal-search';
    }

    return sprintf(
        '<button type="button" class="%s" onclick="AmpelosUI.openModal(\'%s\')">%s</button>',
        esc_attr($btn_class),
        esc_attr($modal_id),
        esc_html($atts['testo'])
    );
}

// Creazione non-distruttiva delle nuove pagine Contatti e Landing Pubblica se non presenti
add_action('admin_init', 'ampelos_ensure_elementor_ready_pages');
function ampelos_ensure_elementor_ready_pages() {
    if (!current_user_can('manage_options') || get_option('ampelos_elementor_pages_v120')) {
        return;
    }

    $new_pages = array(
        'contatti' => array(
            'title'    => 'Contatti',
            'template' => 'page-contatti.php',
        ),
        'landing-pubblica' => array(
            'title'    => 'Landing Pubblica (Non Abbonati)',
            'template' => 'templates/landing-page.php',
        ),
    );

    foreach ($new_pages as $slug => $info) {
        $existing = get_page_by_path($slug);
        if (!$existing) {
            $page_id = wp_insert_post(array(
                'post_title'     => $info['title'],
                'post_name'      => $slug,
                'post_content'   => '',
                'post_status'    => 'publish',
                'post_type'      => 'page',
                'comment_status' => 'closed',
            ));
            if ($page_id && !is_wp_error($page_id)) {
                update_post_meta($page_id, '_wp_page_template', $info['template']);
            }
        }
    }

    update_option('ampelos_elementor_pages_v120', 1);
}

/**
 * 9.4 IMPORTATORE 1-CLIC TEMPLATE ELEMENTOR FREE & CONFIGURAZIONE KIT GLOBALE
 * Permette di importare i 9 template JSON inclusi nel tema, applicarli alle pagine
 * e configurare automaticamente Colori/Font Globali e permessi sicuri per i collaboratori.
 */
function ampelos_get_elementor_template_map() {
    return array(
        '01-landing-pubblica' => array(
            'file'     => '01-landing-pubblica.json',
            'slug'     => 'landing-pubblica',
            'title'    => 'Landing Pubblica (Non Abbonati)',
            'template' => 'templates/landing-page.php',
        ),
        '02-home-abbonati' => array(
            'file'     => '02-home-abbonati.json',
            'slug'     => 'home',
            'title'    => 'Home',
            'template' => 'front-page.php',
        ),
        '03-chi-siamo' => array(
            'file'     => '03-chi-siamo.json',
            'slug'     => 'chi-siamo',
            'title'    => 'Chi siamo',
            'template' => 'page-chi-siamo.php',
        ),
        '04-volume-2027' => array(
            'file'     => '04-volume-2027.json',
            'slug'     => 'volume',
            'title'    => 'Volume',
            'template' => 'page-volume.php',
        ),
        '05-autori' => array(
            'file'     => '05-autori.json',
            'slug'     => 'autori',
            'title'    => 'Autori',
            'template' => 'page-autori.php',
        ),
        '06-abbonati' => array(
            'file'     => '06-abbonati.json',
            'slug'     => 'abbonati',
            'title'    => 'Abbonati',
            'template' => 'page-abbonati.php',
        ),
        '07-contatti' => array(
            'file'     => '07-contatti.json',
            'slug'     => 'contatti',
            'title'    => 'Contatti',
            'template' => 'page-contatti.php',
        ),
        '08-percorsi' => array(
            'file'     => '08-percorsi.json',
            'slug'     => 'percorsi',
            'title'    => 'Percorsi',
            'template' => 'page-percorsi.php',
        ),
        '09-atlante' => array(
            'file'     => '09-atlante.json',
            'slug'     => 'atlante',
            'title'    => 'Atlante',
            'template' => 'page-atlante.php',
        ),
    );
}

function ampelos_clear_elementor_cache() {
    if (class_exists('\Elementor\Plugin')) {
        $plugin = \Elementor\Plugin::$instance;
        if (isset($plugin->files_manager) && method_exists($plugin->files_manager, 'clear_cache')) {
            $plugin->files_manager->clear_cache();
        }
    }
}

function ampelos_configure_elementor_global_kit() {
    // Abilita Elementor solo su Pagine (gli Articoli restano su Gutenberg pulito con paywall automatico)
    update_option('elementor_cpt_support', array('page'));

    $kit_id = intval(get_option('elementor_active_kit'));
    if (!$kit_id && class_exists('\Elementor\Plugin')) {
        $plugin = \Elementor\Plugin::$instance;
        if (isset($plugin->kits_manager) && method_exists($plugin->kits_manager, 'get_active_id')) {
            $kit_id = intval($plugin->kits_manager->get_active_id());
        }
    }

    if (!$kit_id) {
        return false;
    }

    $settings = get_post_meta($kit_id, '_elementor_page_settings', true);
    if (!is_array($settings)) {
        $settings = array();
    }

    $settings['system_colors'] = array(
        array('_id' => 'primary',   'title' => 'Verde Bosco Ampelos', 'color' => '#1a3325'),
        array('_id' => 'secondary', 'title' => 'Salvia',              'color' => '#587563'),
        array('_id' => 'text',      'title' => 'Inchiostro',          'color' => '#1d211e'),
        array('_id' => 'accent',    'title' => 'Terracotta',          'color' => '#c46247'),
    );

    $settings['custom_colors'] = array(
        array('_id' => 'ampelos_bg',     'title' => 'Pergamena',     'color' => '#faf7f2'),
        array('_id' => 'ampelos_paper',  'title' => 'Carta',         'color' => '#f4eee3'),
        array('_id' => 'ampelos_dark',   'title' => 'Verde Scuro',   'color' => '#15271d'),
        array('_id' => 'ampelos_muted',  'title' => 'Testo Tenue',   'color' => '#5f6b64'),
    );

    $settings['system_typography'] = array(
        array(
            '_id'                    => 'primary',
            'title'                  => 'Titoli Editoriali',
            'typography_typography'  => 'custom',
            'typography_font_family' => 'Cormorant Garamond',
            'typography_font_weight' => '700',
        ),
        array(
            '_id'                    => 'secondary',
            'title'                  => 'Sottotitoli Serif',
            'typography_typography'  => 'custom',
            'typography_font_family' => 'Cormorant Garamond',
            'typography_font_weight' => '600',
        ),
        array(
            '_id'                    => 'text',
            'title'                  => 'Testo Corpo',
            'typography_typography'  => 'custom',
            'typography_font_family' => 'Plus Jakarta Sans',
            'typography_font_weight' => '400',
        ),
        array(
            '_id'                    => 'accent',
            'title'                  => 'Pulsanti & Etichette',
            'typography_typography'  => 'custom',
            'typography_font_family' => 'Plus Jakarta Sans',
            'typography_font_weight' => '600',
        ),
    );

    $settings['container_width'] = array(
        'unit'  => 'px',
        'size'  => 1200,
        'sizes' => array(),
    );

    update_post_meta($kit_id, '_elementor_page_settings', $settings);
    delete_post_meta($kit_id, '_elementor_css');
    ampelos_clear_elementor_cache();

    return true;
}

function ampelos_import_elementor_templates($apply_to_pages = false) {
    $map        = ampelos_get_elementor_template_map();
    $dir        = AMPELOS_THEME_DIR . '/elementor-templates/';
    $el_version = defined('ELEMENTOR_VERSION') ? ELEMENTOR_VERSION : '3.25.0';
    $imported   = 0;
    $applied    = 0;

    foreach ($map as $key => $info) {
        $file_path = $dir . $info['file'];
        if (!file_exists($file_path)) {
            continue;
        }
        $raw     = file_get_contents($file_path);
        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || empty($decoded['content'])) {
            continue;
        }

        $tpl_title    = !empty($decoded['title']) ? $decoded['title'] : ('Ampelos – ' . $info['title']);
        $encoded_data = wp_json_encode($decoded['content']);

        // 1. Upsert nella Libreria Template di Elementor (evita duplicati)
        $existing_tpl = get_posts(array(
            'post_type'   => 'elementor_library',
            'post_status' => array('publish', 'draft', 'private'),
            'meta_key'    => '_ampelos_template_key',
            'meta_value'  => $key,
            'numberposts' => 1,
            'fields'      => 'ids',
        ));

        if (!empty($existing_tpl)) {
            $tpl_id = intval($existing_tpl[0]);
            wp_update_post(array(
                'ID'          => $tpl_id,
                'post_title'  => $tpl_title,
                'post_status' => 'publish',
            ));
        } else {
            $tpl_id = wp_insert_post(array(
                'post_title'  => $tpl_title,
                'post_type'   => 'elementor_library',
                'post_status' => 'publish',
            ));
        }

        if ($tpl_id && !is_wp_error($tpl_id)) {
            wp_set_object_terms($tpl_id, 'page', 'elementor_library_type');
            update_post_meta($tpl_id, '_elementor_edit_mode', 'builder');
            update_post_meta($tpl_id, '_elementor_template_type', 'page');
            update_post_meta($tpl_id, '_elementor_version', $el_version);
            update_post_meta($tpl_id, '_elementor_data', wp_slash($encoded_data));
            update_post_meta($tpl_id, '_elementor_page_settings', array());
            update_post_meta($tpl_id, '_ampelos_template_key', $key);
            delete_post_meta($tpl_id, '_elementor_css');
            $imported++;
        }

        // 2. Opzionale: applica direttamente il template alle pagine editoriali WordPress
        // (esclude Home e Landing Pubblica per preservare intatta la grafica originale della Homepage)
        if ($apply_to_pages && !in_array($info['slug'], array('home', 'landing-pubblica'), true)) {
            $page_id = 0;
            if ($info['slug'] === 'home') {
                $front_id = intval(get_option('page_on_front'));
                if ($front_id > 0) {
                    $page_id = $front_id;
                }
            }
            if (!$page_id) {
                $page_obj = get_page_by_path($info['slug']);
                if ($page_obj) {
                    $page_id = intval($page_obj->ID);
                }
            }
            if (!$page_id) {
                $created_id = wp_insert_post(array(
                    'post_title'     => $info['title'],
                    'post_name'      => $info['slug'],
                    'post_content'   => '',
                    'post_status'    => 'publish',
                    'post_type'      => 'page',
                    'comment_status' => 'closed',
                ));
                if ($created_id && !is_wp_error($created_id)) {
                    $page_id = intval($created_id);
                    if (!empty($info['template'])) {
                        update_post_meta($page_id, '_wp_page_template', $info['template']);
                    }
                }
            }

            if ($page_id) {
                update_post_meta($page_id, '_elementor_edit_mode', 'builder');
                update_post_meta($page_id, '_elementor_template_type', 'wp-page');
                update_post_meta($page_id, '_elementor_version', $el_version);
                update_post_meta($page_id, '_elementor_data', wp_slash($encoded_data));
                delete_post_meta($page_id, '_elementor_css');
                $applied++;
            }
        }
    }

    ampelos_clear_elementor_cache();
    update_option('ampelos_elementor_imported_at', current_time('mysql'));

    return array(
        'imported' => $imported,
        'applied'  => $applied,
    );
}

function ampelos_revert_elementor_pages_to_php() {
    $map      = ampelos_get_elementor_template_map();
    $reverted = 0;

    foreach ($map as $info) {
        $page_id = 0;
        if ($info['slug'] === 'home') {
            $page_id = intval(get_option('page_on_front'));
        }
        if (!$page_id) {
            $page_obj = get_page_by_path($info['slug']);
            if ($page_obj) {
                $page_id = intval($page_obj->ID);
            }
        }
        if ($page_id && get_post_meta($page_id, '_elementor_edit_mode', true) === 'builder') {
            delete_post_meta($page_id, '_elementor_edit_mode');
            delete_post_meta($page_id, '_elementor_css');
            $reverted++;
        }
    }

    ampelos_clear_elementor_cache();
    return $reverted;
}

add_action('admin_init', 'ampelos_handle_elementor_admin_actions');
function ampelos_handle_elementor_admin_actions() {
    if (!current_user_can('manage_options') || empty($_GET['ampelos_action'])) {
        return;
    }

    $action = sanitize_key($_GET['ampelos_action']);
    $redirect_base = admin_url('admin.php?page=ampelos-stato-sito');

    if ($action === 'setup_elementor_all' && check_admin_referer('ampelos_el_setup_nonce')) {
        $kit_ok = ampelos_configure_elementor_global_kit();
        $res    = ampelos_import_elementor_templates(true);
        wp_safe_redirect(add_query_arg(array(
            'ampelos_el_notice' => 'all',
            'el_imp'            => $res['imported'],
            'el_app'            => $res['applied'],
            'el_kit'            => $kit_ok ? '1' : '0',
        ), $redirect_base));
        exit;
    }

    if ($action === 'import_elementor_only' && check_admin_referer('ampelos_el_setup_nonce')) {
        $res = ampelos_import_elementor_templates(false);
        wp_safe_redirect(add_query_arg(array(
            'ampelos_el_notice' => 'library',
            'el_imp'            => $res['imported'],
        ), $redirect_base));
        exit;
    }

    if ($action === 'setup_elementor_kit' && check_admin_referer('ampelos_el_setup_nonce')) {
        $kit_ok = ampelos_configure_elementor_global_kit();
        wp_safe_redirect(add_query_arg(array(
            'ampelos_el_notice' => $kit_ok ? 'kit' : 'kit_missing',
        ), $redirect_base));
        exit;
    }

    if ($action === 'revert_elementor_pages' && check_admin_referer('ampelos_el_setup_nonce')) {
        $rev = ampelos_revert_elementor_pages_to_php();
        wp_safe_redirect(add_query_arg(array(
            'ampelos_el_notice' => 'reverted',
            'el_rev'            => $rev,
        ), $redirect_base));
        exit;
    }

    if ($action === 'export_newsletter_csv' && check_admin_referer('ampelos_export_nl_nonce')) {
        ampelos_output_newsletter_csv();
        exit;
    }
}

/**
 * 9.5 GESTIONE REALE NEWSLETTER, PROFILO, RINNOVO & RICEVUTA ABBONATI (DATABASE WP)
 */

// 9.5.1 Iscrizione Newsletter Footer (salvata in wp_options senza duplicati)
add_action('wp_ajax_nopriv_ampelos_newsletter_subscribe', 'ampelos_handle_newsletter_subscribe');
add_action('wp_ajax_ampelos_newsletter_subscribe', 'ampelos_handle_newsletter_subscribe');
function ampelos_handle_newsletter_subscribe() {
    check_ajax_referer('ampelos_security_nonce', 'security');

    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    if (!is_email($email)) {
        wp_send_json_error(array('message' => __('Inserisci un indirizzo email valido.', 'hello-elementor-child-ampelos')));
    }

    $key         = strtolower($email);
    $subscribers = get_option('ampelos_newsletter_subscribers', array());
    if (!is_array($subscribers)) {
        $subscribers = array();
    }

    $already = isset($subscribers[$key]);
    $subscribers[$key] = array(
        'email'         => $email,
        'subscribed_at' => $already && !empty($subscribers[$key]['subscribed_at']) ? $subscribers[$key]['subscribed_at'] : current_time('mysql'),
        'source'        => 'footer',
        'status'        => 'active',
    );
    update_option('ampelos_newsletter_subscribers', $subscribers, false);

    if ($already) {
        wp_send_json_success(array('message' => __('Questo indirizzo risulta già iscritto alla Lettera del Giovedì.', 'hello-elementor-child-ampelos')));
    }

    wp_send_json_success(array('message' => __('Iscrizione confermata! Riceverai la prossima Lettera del Giovedì.', 'hello-elementor-child-ampelos')));
}

// 9.5.2 Preferenze Newsletter Area Personale (user_meta reali)
add_action('wp_ajax_ampelos_save_newsletter_prefs', 'ampelos_handle_save_newsletter_prefs');
function ampelos_handle_save_newsletter_prefs() {
    check_ajax_referer('ampelos_security_nonce', 'security');
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => __('Devi effettuare l\'accesso.', 'hello-elementor-child-ampelos')));
    }

    $user_id   = get_current_user_id();
    $lettera   = !empty($_POST['nl_lettera']) ? '1' : '0';
    $territori = !empty($_POST['nl_territori']) ? '1' : '0';
    $volume    = !empty($_POST['nl_volume']) ? '1' : '0';

    update_user_meta($user_id, 'ampelos_nl_lettera', $lettera);
    update_user_meta($user_id, 'ampelos_nl_territori', $territori);
    update_user_meta($user_id, 'ampelos_nl_volume', $volume);

    wp_send_json_success(array('message' => __('Preferenze newsletter salvate correttamente nel tuo profilo.', 'hello-elementor-child-ampelos')));
}

// 9.5.3 Aggiornamento Profilo & Password Reale (Area Personale)
add_action('wp_ajax_ampelos_update_profile', 'ampelos_handle_update_profile');
function ampelos_handle_update_profile() {
    check_ajax_referer('ampelos_security_nonce', 'security');
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => __('Devi effettuare l\'accesso.', 'hello-elementor-child-ampelos')));
    }

    $user_id      = get_current_user_id();
    $current_user = wp_get_current_user();
    $display_name = isset($_POST['display_name']) ? sanitize_text_field(wp_unslash($_POST['display_name'])) : '';
    $user_email   = isset($_POST['user_email']) ? sanitize_email(wp_unslash($_POST['user_email'])) : '';
    $new_password = isset($_POST['new_password']) ? (string) wp_unslash($_POST['new_password']) : '';

    if (empty($display_name)) {
        wp_send_json_error(array('message' => __('Inserisci un nome visualizzato valido.', 'hello-elementor-child-ampelos')));
    }
    if (!is_email($user_email)) {
        wp_send_json_error(array('message' => __('Inserisci un indirizzo email valido.', 'hello-elementor-child-ampelos')));
    }

    $existing_email_owner = email_exists($user_email);
    if ($existing_email_owner && intval($existing_email_owner) !== intval($user_id)) {
        wp_send_json_error(array('message' => __('Questo indirizzo email è già utilizzato da un altro account.', 'hello-elementor-child-ampelos')));
    }

    $update_data = array(
        'ID'           => $user_id,
        'display_name' => $display_name,
        'user_email'   => $user_email,
    );

    $pass_changed = false;
    if ($new_password !== '') {
        if (strlen($new_password) < 8) {
            wp_send_json_error(array('message' => __('La nuova password deve contenere almeno 8 caratteri.', 'hello-elementor-child-ampelos')));
        }
        $update_data['user_pass'] = $new_password;
        $pass_changed = true;
    }

    $res = wp_update_user($update_data);
    if (is_wp_error($res)) {
        wp_send_json_error(array('message' => $res->get_error_message()));
    }

    // Se la password è cambiata, rinnova subito il cookie di sessione per evitare disconnessioni improvvise
    if ($pass_changed) {
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id, true, is_ssl());
    }

    wp_send_json_success(array(
        'message'      => $pass_changed
            ? __('Profilo e nuova password salvati con successo.', 'hello-elementor-child-ampelos')
            : __('Dati del profilo aggiornati con successo.', 'hello-elementor-child-ampelos'),
        'display_name' => $display_name,
    ));
}

// 9.5.4 Gestione Rinnovo Automatico Abbonamento (salvato su user_meta)
add_action('wp_ajax_ampelos_toggle_auto_renew', 'ampelos_handle_toggle_auto_renew');
function ampelos_handle_toggle_auto_renew() {
    check_ajax_referer('ampelos_security_nonce', 'security');
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => __('Devi effettuare l\'accesso.', 'hello-elementor-child-ampelos')));
    }

    $user_id = get_current_user_id();
    $current = get_user_meta($user_id, 'ampelos_auto_renew', true);
    $is_on   = ($current !== 'paused');
    $next    = $is_on ? 'paused' : 'active';

    update_user_meta($user_id, 'ampelos_auto_renew', $next);

    wp_send_json_success(array(
        'status'  => $next,
        'message' => ($next === 'paused')
            ? __('Rinnovo automatico disattivato. Manterrai l\'accesso completo fino alla scadenza del periodo attivo.', 'hello-elementor-child-ampelos')
            : __('Rinnovo automatico riattivato correttamente.', 'hello-elementor-child-ampelos'),
    ));
}

// 9.5.5 Ricevuta Fiscale Stampabile / PDF per Abbonati
add_action('template_redirect', 'ampelos_render_printable_receipt');
function ampelos_render_printable_receipt() {
    if (empty($_GET['ampelos_receipt']) || !is_user_logged_in()) {
        return;
    }
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'ampelos_receipt_nonce')) {
        wp_die(esc_html__('Link ricevuta non valido o scaduto.', 'hello-elementor-child-ampelos'));
    }

    $user     = wp_get_current_user();
    $user_id  = $user->ID;
    $sub_plan = get_user_meta($user_id, 'ampelos_subscription_plan', true) ?: 'annuale';
    $started  = get_user_meta($user_id, 'ampelos_subscription_started', true) ?: current_time('mysql');

    $plan_map = array(
        'mensile'     => array('label' => 'Abbonamento Digitale Mensile', 'price' => '€ 9,00'),
        'annuale'     => array('label' => 'Abbonamento Digitale Annuale', 'price' => '€ 89,00'),
        'sostenitore' => array('label' => 'Abbonamento Sostenitore + Volume 2027', 'price' => '€ 160,00'),
    );
    $p = isset($plan_map[$sub_plan]) ? $plan_map[$sub_plan] : $plan_map['annuale'];
    $receipt_no = 'AMP-' . date('Y') . '-' . str_pad($user_id, 5, '0', STR_PAD_LEFT);

    nocache_headers();
    header('Content-Type: text/html; charset=UTF-8');
    ?>
    <!DOCTYPE html>
    <html lang="it">
    <head>
        <meta charset="UTF-8">
        <title>Ricevuta <?php echo esc_html($receipt_no); ?> – Ampelos</title>
        <style>
            body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #1d211e; background: #f6f4ef; margin: 0; padding: 32px 16px; }
            .receipt { max-width: 720px; margin: 0 auto; background: #fff; border: 1px solid #d9dfd9; border-radius: 10px; padding: 40px; }
            .top { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #1a3325; padding-bottom: 20px; margin-bottom: 28px; }
            h1 { font-family: Georgia, serif; color: #1a3325; margin: 0 0 6px; font-size: 28px; }
            .muted { color: #5f6b64; font-size: 13px; line-height: 1.6; }
            table { width: 100%; border-collapse: collapse; margin: 24px 0; }
            th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #e6eae7; font-size: 14px; }
            th { color: #587563; font-size: 12px; text-transform: uppercase; letter-spacing: 0.06em; }
            .total { font-size: 18px; font-weight: 700; color: #1a3325; }
            .actions { margin-top: 28px; display: flex; gap: 12px; }
            .btn { background: #1a3325; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: 600; text-decoration: none; font-size: 14px; }
            .btn-out { background: #fff; color: #1a3325; border: 1px solid #1a3325; }
            @media print { body { background: #fff; padding: 0; } .receipt { border: none; padding: 0; } .actions { display: none; } }
        </style>
    </head>
    <body>
        <div class="receipt">
            <div class="top">
                <div>
                    <h1>ἄμπελος • AMPELOS</h1>
                    <div class="muted">
                        Ampelos Edizioni S.r.l.<br>
                        Via della Vigna Antica 14, 00186 Roma<br>
                        P.IVA / C.F. 09849120584 • abbonamenti@ampelos.it
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-weight: 700; color: #1a3325;">RICEVUTA ABBONAMENTO</div>
                    <div class="muted">
                        N. <strong><?php echo esc_html($receipt_no); ?></strong><br>
                        Data: <?php echo esc_html(date_i18n('d/m/Y', strtotime($started))); ?>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <div style="font-size: 12px; text-transform: uppercase; color: #587563; font-weight: 700; margin-bottom: 4px;">Intestata a</div>
                <strong><?php echo esc_html($user->display_name); ?></strong><br>
                <span class="muted"><?php echo esc_html($user->user_email); ?> • ID Membro #AMP-<?php echo esc_html(str_pad($user_id, 5, '0', STR_PAD_LEFT)); ?></span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Descrizione</th>
                        <th>Stato</th>
                        <th style="text-align: right;">Importo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo esc_html($p['label']); ?></td>
                        <td>Attivo</td>
                        <td style="text-align: right;"><?php echo esc_html($p['price']); ?></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="total">Totale corrisposto (IVA assolta dall'editore)</td>
                        <td style="text-align: right;" class="total"><?php echo esc_html($p['price']); ?></td>
                    </tr>
                </tbody>
            </table>

            <p class="muted">Documento riepilogativo generato dall'Area Personale di Ampelos. Puoi salvarlo come PDF utilizzando la funzione di stampa del browser.</p>

            <div class="actions">
                <button type="button" class="btn" onclick="window.print()">Stampa / Salva come PDF</button>
                <a href="<?php echo esc_url(home_url('/area-personale/')); ?>" class="btn btn-out">Torna all'Area Personale</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// 9.5.6 Raccolta ed Esportazione CSV di tutti gli iscritti Newsletter
function ampelos_get_all_newsletter_rows() {
    $rows = array();

    // 1. Iscritti dal modulo Footer
    $footer_subs = get_option('ampelos_newsletter_subscribers', array());
    if (is_array($footer_subs)) {
        foreach ($footer_subs as $entry) {
            if (empty($entry['email'])) continue;
            $key = strtolower($entry['email']);
            $rows[$key] = array(
                'email'        => $entry['email'],
                'nome'         => '',
                'origine'      => !empty($entry['source']) ? $entry['source'] : 'footer',
                'lettera'      => 'SI',
                'territori'    => 'SI',
                'volume'       => 'SI',
                'data'         => !empty($entry['subscribed_at']) ? $entry['subscribed_at'] : '',
            );
        }
    }

    // 2. Utenti registrati/abbonati con preferenze newsletter attive
    $users = get_users(array('fields' => array('ID', 'user_email', 'display_name', 'user_registered')));
    foreach ($users as $u) {
        $l = get_user_meta($u->ID, 'ampelos_nl_lettera', true);
        $t = get_user_meta($u->ID, 'ampelos_nl_territori', true);
        $v = get_user_meta($u->ID, 'ampelos_nl_volume', true);
        $l_on = ($l === '' || $l === '1');
        $t_on = ($t === '' || $t === '1');
        $v_on = ($v === '' || $v === '1');

        if ($l_on || $t_on || $v_on) {
            $key = strtolower($u->user_email);
            $rows[$key] = array(
                'email'     => $u->user_email,
                'nome'      => $u->display_name,
                'origine'   => 'account_utente',
                'lettera'   => $l_on ? 'SI' : 'NO',
                'territori' => $t_on ? 'SI' : 'NO',
                'volume'    => $v_on ? 'SI' : 'NO',
                'data'      => $u->user_registered,
            );
        }
    }

    return array_values($rows);
}

function ampelos_output_newsletter_csv() {
    $rows = ampelos_get_all_newsletter_rows();
    nocache_headers();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="ampelos-newsletter-iscritti-' . date('Y-m-d') . '.csv"');

    $out = fopen('php://output', 'w');
    // UTF-8 BOM per apertura corretta in Excel
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, array('Email', 'Nome', 'Origine', 'Lettera Giovedi', 'Note Territori', 'Aggiornamenti Volume', 'Data Iscrizione'), ';');
    foreach ($rows as $r) {
        fputcsv($out, array($r['email'], $r['nome'], $r['origine'], $r['lettera'], $r['territori'], $r['volume'], $r['data']), ';');
    }
    fclose($out);
}

/**
 * 9.6 INTEGRAZIONE NATIVA STRIPE (CHECKOUT, CUSTOMER PORTAL & WEBHOOK SICURO)
 * Zero plugin esterni: utilizza la WordPress HTTP API su https://api.stripe.com/v1/
 */
function ampelos_is_stripe_ready() {
    $enabled = (bool) get_option('ampelos_stripe_enabled', 0);
    $secret  = trim((string) get_option('ampelos_stripe_secret_key', ''));
    return ($enabled && strpos($secret, 'sk_') === 0);
}

function ampelos_stripe_get_price_id($plan) {
    $plan = sanitize_key($plan);
    $map  = array(
        'mensile'     => trim((string) get_option('ampelos_stripe_price_mensile', '')),
        'annuale'     => trim((string) get_option('ampelos_stripe_price_annuale', '')),
        'sostenitore' => trim((string) get_option('ampelos_stripe_price_sostenitore', '')),
    );
    return isset($map[$plan]) ? $map[$plan] : '';
}

function ampelos_stripe_api_request($endpoint, $method = 'POST', $body = array()) {
    $secret = trim((string) get_option('ampelos_stripe_secret_key', ''));
    if (empty($secret)) {
        return new WP_Error('stripe_no_key', __('Chiave segreta Stripe non configurata.', 'hello-elementor-child-ampelos'));
    }

    $args = array(
        'method'  => $method,
        'timeout' => 25,
        'headers' => array(
            'Authorization' => 'Bearer ' . $secret,
            'Stripe-Version'=> '2024-06-20',
        ),
    );
    if ($method === 'POST' && !empty($body)) {
        $args['body'] = $body;
    }

    $response = wp_remote_request('https://api.stripe.com/v1/' . ltrim($endpoint, '/'), $args);
    if (is_wp_error($response)) {
        return $response;
    }

    $code = wp_remote_retrieve_response_code($response);
    $data = json_decode(wp_remote_retrieve_body($response), true);
    if ($code < 200 || $code >= 300 || !is_array($data)) {
        $err_msg = isset($data['error']['message']) ? $data['error']['message'] : ('Errore Stripe HTTP ' . $code);
        return new WP_Error('stripe_api_error', $err_msg);
    }

    return $data;
}

function ampelos_stripe_create_checkout_session($user_id, $plan) {
    $user = get_userdata($user_id);
    if (!$user) {
        return new WP_Error('invalid_user', __('Utente non valido.', 'hello-elementor-child-ampelos'));
    }

    $price_id = ampelos_stripe_get_price_id($plan);
    if (empty($price_id)) {
        return new WP_Error('missing_price', sprintf(__('Price ID Stripe non configurato per il piano "%s". Inseriscilo in Stato Sito → Stripe.', 'hello-elementor-child-ampelos'), $plan));
    }

    $params = array(
        'mode'                                 => 'subscription',
        'line_items[0][price]'                 => $price_id,
        'line_items[0][quantity]'              => 1,
        'client_reference_id'                  => (string) $user_id,
        'allow_promotion_codes'                => 'true',
        'billing_address_collection'           => 'required',
        'locale'                               => 'it',
        'metadata[wp_user_id]'                 => (string) $user_id,
        'metadata[ampelos_plan]'               => $plan,
        'subscription_data[metadata][wp_user_id]'   => (string) $user_id,
        'subscription_data[metadata][ampelos_plan]' => $plan,
        'success_url'                          => add_query_arg(array(
            'ampelos_checkout' => 'success',
            'session_id'       => '{CHECKOUT_SESSION_ID}',
        ), home_url('/area-personale/')),
        'cancel_url'                           => add_query_arg('ampelos_checkout', 'cancelled', home_url('/abbonati/')),
    );

    $existing_customer = get_user_meta($user_id, 'ampelos_stripe_customer_id', true);
    if (!empty($existing_customer)) {
        $params['customer'] = $existing_customer;
    } else {
        $params['customer_email'] = $user->user_email;
    }

    // Per il piano Sostenitore (include Volume cartaceo 2027), richiedi anche indirizzo di spedizione
    if ($plan === 'sostenitore') {
        $countries = array('IT', 'CH', 'FR', 'DE', 'AT', 'ES', 'GB', 'BE', 'NL', 'US');
        foreach ($countries as $idx => $cc) {
            $params["shipping_address_collection[allowed_countries][$idx]"] = $cc;
        }
    }

    return ampelos_stripe_api_request('checkout/sessions', 'POST', $params);
}

function ampelos_activate_user_subscription($user_id, $plan, $customer_id = '', $subscription_id = '', $period_end = 0) {
    $user = get_userdata($user_id);
    if (!$user) {
        return;
    }
    if (!in_array('administrator', (array) $user->roles, true) && !in_array('editor', (array) $user->roles, true)) {
        $user->set_role('abbonato_ampelos');
    }
    update_user_meta($user_id, 'ampelos_subscription_status', 'active');
    if (!empty($plan)) {
        update_user_meta($user_id, 'ampelos_subscription_plan', sanitize_key($plan));
    }
    if (!get_user_meta($user_id, 'ampelos_subscription_started', true)) {
        update_user_meta($user_id, 'ampelos_subscription_started', current_time('mysql'));
    }
    update_user_meta($user_id, 'ampelos_auto_renew', 'active');
    if (!empty($customer_id)) {
        update_user_meta($user_id, 'ampelos_stripe_customer_id', sanitize_text_field($customer_id));
    }
    if (!empty($subscription_id)) {
        update_user_meta($user_id, 'ampelos_stripe_subscription_id', sanitize_text_field($subscription_id));
    }
    if ($period_end > 0) {
        update_user_meta($user_id, 'ampelos_subscription_end', intval($period_end));
    }
}

// AJAX: Utente già loggato avvia Stripe Checkout per un piano
add_action('wp_ajax_ampelos_stripe_checkout', 'ampelos_handle_ajax_stripe_checkout');
function ampelos_handle_ajax_stripe_checkout() {
    check_ajax_referer('ampelos_security_nonce', 'security');
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => __('Accedi per sottoscrivere un piano.', 'hello-elementor-child-ampelos')));
    }
    if (!ampelos_is_stripe_ready()) {
        wp_send_json_error(array('message' => __('I pagamenti Stripe non sono ancora attivati.', 'hello-elementor-child-ampelos')));
    }

    $plan    = isset($_POST['plan']) ? sanitize_key($_POST['plan']) : 'annuale';
    $session = ampelos_stripe_create_checkout_session(get_current_user_id(), $plan);
    if (is_wp_error($session)) {
        wp_send_json_error(array('message' => $session->get_error_message()));
    }

    wp_send_json_success(array('url' => $session['url']));
}

// AJAX: Apre il Portale Clienti Stripe (fatture, carte, disdetta/upgrade)
add_action('wp_ajax_ampelos_stripe_portal', 'ampelos_handle_ajax_stripe_portal');
function ampelos_handle_ajax_stripe_portal() {
    check_ajax_referer('ampelos_security_nonce', 'security');
    if (!is_user_logged_in() || !ampelos_is_stripe_ready()) {
        wp_send_json_error(array('message' => __('Portale Stripe non disponibile.', 'hello-elementor-child-ampelos')));
    }

    $customer_id = get_user_meta(get_current_user_id(), 'ampelos_stripe_customer_id', true);
    if (empty($customer_id)) {
        wp_send_json_error(array('message' => __('Nessun profilo di fatturazione Stripe collegato a questo account.', 'hello-elementor-child-ampelos')));
    }

    $portal = ampelos_stripe_api_request('billing_portal/sessions', 'POST', array(
        'customer'   => $customer_id,
        'return_url' => home_url('/area-personale/'),
    ));
    if (is_wp_error($portal)) {
        wp_send_json_error(array('message' => $portal->get_error_message()));
    }

    wp_send_json_success(array('url' => $portal['url']));
}

// Verifica immediata al rientro da Stripe Checkout (?ampelos_checkout=success&session_id=cs_...)
add_action('template_redirect', 'ampelos_verify_stripe_checkout_return');
function ampelos_verify_stripe_checkout_return() {
    if (empty($_GET['ampelos_checkout']) || $_GET['ampelos_checkout'] !== 'success' || empty($_GET['session_id'])) {
        return;
    }
    if (!ampelos_is_stripe_ready()) {
        return;
    }

    $session_id = sanitize_text_field(wp_unslash($_GET['session_id']));
    if (strpos($session_id, 'cs_') !== 0) {
        return;
    }

    $session = ampelos_stripe_api_request('checkout/sessions/' . rawurlencode($session_id) . '?expand[]=subscription', 'GET');
    if (is_wp_error($session)) {
        return;
    }

    $paid = (!empty($session['payment_status']) && $session['payment_status'] === 'paid') || (!empty($session['status']) && $session['status'] === 'complete');
    if (!$paid) {
        return;
    }

    $user_id = !empty($session['metadata']['wp_user_id']) ? intval($session['metadata']['wp_user_id']) : intval($session['client_reference_id'] ?? 0);
    if (!$user_id && is_user_logged_in()) {
        $user_id = get_current_user_id();
    }
    if (!$user_id) {
        return;
    }

    $plan       = !empty($session['metadata']['ampelos_plan']) ? sanitize_key($session['metadata']['ampelos_plan']) : 'annuale';
    $cust_id    = is_string($session['customer'] ?? null) ? $session['customer'] : '';
    $sub_obj    = is_array($session['subscription'] ?? null) ? $session['subscription'] : array();
    $sub_id     = !empty($sub_obj['id']) ? $sub_obj['id'] : (is_string($session['subscription'] ?? null) ? $session['subscription'] : '');
    $period_end = !empty($sub_obj['current_period_end']) ? intval($sub_obj['current_period_end']) : 0;

    ampelos_activate_user_subscription($user_id, $plan, $cust_id, $sub_id, $period_end);
}

// Endpoint Webhook REST API: POST /wp-json/ampelos/v1/stripe-webhook
add_action('rest_api_init', 'ampelos_register_stripe_webhook_route');
function ampelos_register_stripe_webhook_route() {
    register_rest_route('ampelos/v1', '/stripe-webhook', array(
        'methods'             => 'POST',
        'callback'            => 'ampelos_handle_stripe_webhook',
        'permission_callback' => '__return_true',
    ));
}

function ampelos_verify_stripe_signature($payload, $sig_header, $secret) {
    if (empty($sig_header) || empty($secret)) {
        return false;
    }
    $timestamp  = '';
    $signatures = array();
    foreach (explode(',', $sig_header) as $part) {
        $kv = explode('=', trim($part), 2);
        if (count($kv) === 2) {
            if ($kv[0] === 't') {
                $timestamp = $kv[1];
            } elseif ($kv[0] === 'v1') {
                $signatures[] = $kv[1];
            }
        }
    }
    if (empty($timestamp) || empty($signatures)) {
        return false;
    }
    // Tolleranza anti-replay: 5 minuti
    if (abs(time() - intval($timestamp)) > 300) {
        return false;
    }
    $expected = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);
    foreach ($signatures as $sig) {
        if (hash_equals($expected, $sig)) {
            return true;
        }
    }
    return false;
}

function ampelos_find_user_by_stripe_customer($customer_id) {
    if (empty($customer_id)) {
        return 0;
    }
    $users = get_users(array(
        'meta_key'   => 'ampelos_stripe_customer_id',
        'meta_value' => sanitize_text_field($customer_id),
        'number'     => 1,
        'fields'     => 'ID',
    ));
    return !empty($users) ? intval($users[0]) : 0;
}

function ampelos_handle_stripe_webhook(WP_REST_Request $request) {
    $payload    = $request->get_body();
    $sig_header = $request->get_header('stripe-signature');
    $secret     = trim((string) get_option('ampelos_stripe_webhook_secret', ''));

    if (!ampelos_verify_stripe_signature($payload, $sig_header, $secret)) {
        return new WP_REST_Response(array('error' => 'Firma Webhook non valida'), 400);
    }

    $event = json_decode($payload, true);
    if (!is_array($event) || empty($event['type']) || empty($event['data']['object'])) {
        return new WP_REST_Response(array('error' => 'Payload non valido'), 400);
    }

    $type = $event['type'];
    $obj  = $event['data']['object'];

    if ($type === 'checkout.session.completed') {
        $user_id = !empty($obj['metadata']['wp_user_id']) ? intval($obj['metadata']['wp_user_id']) : intval($obj['client_reference_id'] ?? 0);
        if ($user_id) {
            $plan = !empty($obj['metadata']['ampelos_plan']) ? sanitize_key($obj['metadata']['ampelos_plan']) : 'annuale';
            ampelos_activate_user_subscription($user_id, $plan, $obj['customer'] ?? '', $obj['subscription'] ?? '', 0);
        }
    } elseif ($type === 'customer.subscription.updated') {
        $user_id = !empty($obj['metadata']['wp_user_id']) ? intval($obj['metadata']['wp_user_id']) : ampelos_find_user_by_stripe_customer($obj['customer'] ?? '');
        if ($user_id) {
            $st = $obj['status'] ?? '';
            if (in_array($st, array('active', 'trialing'), true)) {
                $plan = !empty($obj['metadata']['ampelos_plan']) ? sanitize_key($obj['metadata']['ampelos_plan']) : '';
                ampelos_activate_user_subscription($user_id, $plan, $obj['customer'] ?? '', $obj['id'] ?? '', intval($obj['current_period_end'] ?? 0));
                update_user_meta($user_id, 'ampelos_auto_renew', !empty($obj['cancel_at_period_end']) ? 'paused' : 'active');
            } else {
                update_user_meta($user_id, 'ampelos_subscription_status', sanitize_key($st ?: 'inactive'));
            }
        }
    } elseif ($type === 'customer.subscription.deleted') {
        $user_id = !empty($obj['metadata']['wp_user_id']) ? intval($obj['metadata']['wp_user_id']) : ampelos_find_user_by_stripe_customer($obj['customer'] ?? '');
        if ($user_id) {
            update_user_meta($user_id, 'ampelos_subscription_status', 'cancelled');
            update_user_meta($user_id, 'ampelos_auto_renew', 'paused');
            $u = get_userdata($user_id);
            if ($u && in_array('abbonato_ampelos', (array) $u->roles, true)) {
                $u->set_role('subscriber');
            }
        }
    } elseif ($type === 'invoice.payment_failed') {
        $user_id = ampelos_find_user_by_stripe_customer($obj['customer'] ?? '');
        if ($user_id) {
            update_user_meta($user_id, 'ampelos_subscription_status', 'past_due');
        }
    }

    return new WP_REST_Response(array('received' => true), 200);
}

/**
 * 9.7 SMTP AUTENTICATO NATIVO (ARUBA / QUALSIASI PROVIDER)
 * Zero plugin esterni: configura PHPMailer nativo di WordPress per consegne affidabili
 * (modulo Contatti, recupero password, notifiche) con parametri precompilati per Aruba.
 */
function ampelos_is_smtp_ready() {
    $enabled = (bool) get_option('ampelos_smtp_enabled', 0);
    $host    = trim((string) get_option('ampelos_smtp_host', ''));
    $user    = trim((string) get_option('ampelos_smtp_user', ''));
    $pass    = (string) get_option('ampelos_smtp_pass', '');
    return ($enabled && !empty($host) && !empty($user) && !empty($pass));
}

add_action('phpmailer_init', 'ampelos_configure_phpmailer_smtp');
function ampelos_configure_phpmailer_smtp($phpmailer) {
    if (!ampelos_is_smtp_ready()) {
        return;
    }

    $host       = trim((string) get_option('ampelos_smtp_host', 'smtps.aruba.it'));
    $port       = intval(get_option('ampelos_smtp_port', 465));
    $encryption = sanitize_key((string) get_option('ampelos_smtp_encryption', 'ssl'));
    $user       = trim((string) get_option('ampelos_smtp_user', ''));
    $pass       = (string) get_option('ampelos_smtp_pass', '');
    $from_email = sanitize_email((string) get_option('ampelos_smtp_from_email', $user));
    $from_name  = sanitize_text_field((string) get_option('ampelos_smtp_from_name', 'Ampelos • Rivista di Cultura del Vino'));

    $phpmailer->isSMTP();
    $phpmailer->Host       = $host;
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = ($port > 0) ? $port : 465;
    $phpmailer->Username   = $user;
    $phpmailer->Password   = $pass;
    $phpmailer->SMTPSecure = in_array($encryption, array('ssl', 'tls'), true) ? $encryption : 'ssl';
    $phpmailer->CharSet    = 'UTF-8';

    if (is_email($from_email)) {
        $phpmailer->From = $from_email;
    }
    if (!empty($from_name)) {
        $phpmailer->FromName = $from_name;
    }
}

add_filter('wp_mail_from', 'ampelos_filter_wp_mail_from');
function ampelos_filter_wp_mail_from($original) {
    if (ampelos_is_smtp_ready()) {
        $from = sanitize_email((string) get_option('ampelos_smtp_from_email', get_option('ampelos_smtp_user', '')));
        if (is_email($from)) {
            return $from;
        }
    }
    return $original;
}

add_filter('wp_mail_from_name', 'ampelos_filter_wp_mail_from_name');
function ampelos_filter_wp_mail_from_name($original) {
    if (ampelos_is_smtp_ready()) {
        $name = sanitize_text_field((string) get_option('ampelos_smtp_from_name', ''));
        if (!empty($name)) {
            return $name;
        }
    }
    return $original;
}

/**
 * 10. SETUP AUTOMATICO E POPOLAMENTO CONTENUTI DEMO (INTEGRALE)
 * Popola tassonomie, articoli demo, profili autori e pagine di servizio
 */
add_action('init', 'ampelos_check_and_ensure_demo_content', 25);
function ampelos_check_and_ensure_demo_content() {
    $count = wp_count_posts('post');
    $published_posts = (!empty($count->publish)) ? intval($count->publish) : 0;
    if ($published_posts < 4 || !get_option('ampelos_demo_content_seeded_v9')) {
        ampelos_populate_all_demo_content(true);
        ampelos_create_default_wordpress_menu(true);
        update_option('ampelos_demo_content_seeded_v9', 1);
        update_option('ampelos_pages_initialized', 1);
    }
}

add_action('admin_init', 'ampelos_auto_seed_demo_content');
function ampelos_auto_seed_demo_content() {
    if (!current_user_can('manage_options')) {
        return;
    }

    // Gestione trigger manuale con nonce o query param per admin
    if ((isset($_GET['ampelos_action']) && $_GET['ampelos_action'] === 'seed_demo' && check_admin_referer('ampelos_seed_demo_nonce')) ||
        (isset($_GET['ampelos_seed']) && current_user_can('manage_options'))) {
        ampelos_populate_all_demo_content(true);
        ampelos_create_default_wordpress_menu(true);
        flush_rewrite_rules(false);
        wp_safe_redirect(add_query_arg(array('page' => 'ampelos-stato-sito', 'ampelos_seeded' => '1'), admin_url('admin.php')));
        exit;
    }

    // Esegui automaticamente al primo avvio della nuova versione
    if (!get_option('ampelos_demo_content_seeded_v9')) {
        ampelos_populate_all_demo_content(true);
        ampelos_create_default_wordpress_menu(true);
        flush_rewrite_rules(false);
        update_option('ampelos_demo_content_seeded_v9', 1);
        update_option('ampelos_pages_initialized', 1);
    }
}

function ampelos_populate_all_demo_content($force = false) {
    // 1. Tassonomia Rubrica
    ampelos_populate_default_terms();

    // 2. Autori Dimostrativi: aggiorna Matteo Rives ad Andrea Fattizzo se già presente
    $old_user = get_user_by('login', 'matteo_rives');
    if (!$old_user) {
        $old_user = get_user_by('login', 'matteo.rives');
    }
    if ($old_user) {
        wp_update_user(array(
            'ID'           => $old_user->ID,
            'display_name' => 'Andrea Fattizzo',
            'first_name'   => 'Andrea',
            'last_name'    => 'Fattizzo',
            'user_email'   => 'andrea.fattizzo@ampelos.it',
        ));
    }

    $authors_data = array(
        'andrea_fattizzo' => array(
            'user_login'   => 'andrea_fattizzo',
            'user_email'   => 'andrea.fattizzo@ampelos.it',
            'display_name' => 'Andrea Fattizzo',
            'first_name'   => 'Andrea',
            'last_name'    => 'Fattizzo',
            'description'  => 'Docente e ricercatore agrario. Indaga le risposte delle vigne d\'alta quota all\'instabilità climatica.',
            'role'         => 'author',
        ),
        'elena_moretti' => array(
            'user_login'   => 'elena_moretti',
            'user_email'   => 'elena.moretti@ampelos.it',
            'display_name' => 'Elena Moretti',
            'first_name'   => 'Elena',
            'last_name'    => 'Moretti',
            'description'  => 'Geografa e cartografa. Ha svolto ampi rilievi sui terreni vulcanici etnei e sui basalti europei.',
            'role'         => 'author',
        ),
        'carlo_ferrini' => array(
            'user_login'   => 'carlo_ferrini',
            'user_email'   => 'carlo.ferrini@ampelos.it',
            'display_name' => 'Carlo Ferrini',
            'first_name'   => 'Carlo',
            'last_name'    => 'Ferrini',
            'description'  => 'Filosofo e saggista. Esplora l\'etica del gusto, il tempo lento e l\'antropologia del vino.',
            'role'         => 'author',
        ),
    );

    $author_ids = array();
    $current_admin_id = get_current_user_id();
    if (!$current_admin_id) {
        $admins = get_users(array('role' => 'administrator', 'number' => 1));
        $current_admin_id = (!empty($admins)) ? $admins[0]->ID : 1;
    }

    foreach ($authors_data as $login => $a) {
        $u = get_user_by('login', $login);
        if (!$u) {
            $u = get_user_by('email', $a['user_email']);
        }

        if (!$u) {
            $user_id = wp_insert_user(array(
                'user_login'   => $a['user_login'],
                'user_pass'    => wp_generate_password(24),
                'user_email'   => $a['user_email'],
                'display_name' => $a['display_name'],
                'first_name'   => $a['first_name'],
                'last_name'    => $a['last_name'],
                'description'  => $a['description'],
                'role'         => $a['role'],
            ));
            if (!is_wp_error($user_id)) {
                $author_ids[$login] = $user_id;
            } else {
                $author_ids[$login] = $current_admin_id;
            }
        } else {
            wp_update_user(array(
                'ID'           => $u->ID,
                'display_name' => $a['display_name'],
                'description'  => $a['description'],
            ));
            $author_ids[$login] = $u->ID;
        }
    }

    // 3. Pagine Istituzionali e di Servizio con contenuti completi da index.html
    $pages = array(
        'home'                  => array('title' => 'Home', 'template' => 'front-page.php', 'content' => ''),
        'tutti-gli-articoli'    => array('title' => 'Tutti gli articoli', 'template' => 'archive.php', 'content' => ''),
        'percorsi'              => array('title' => 'Percorsi', 'template' => 'page-percorsi.php', 'content' => ''),
        'atlante'               => array('title' => 'Atlante', 'template' => 'page-atlante.php', 'content' => ''),
        'autori'                => array('title' => 'Autori', 'template' => 'page-autori.php', 'content' => ''),
        'volume'                => array('title' => 'Volume', 'template' => 'page-volume.php', 'content' => ''),
        'chi-siamo'             => array('title' => 'Chi siamo', 'template' => 'page-chi-siamo.php', 'content' => ''),
        'contatti'              => array('title' => 'Contatti', 'template' => 'page-contatti.php', 'content' => ''),
        'abbonati'              => array('title' => 'Abbonati', 'template' => 'page-abbonati.php', 'content' => '[ampelos_piani]'),
        'area-personale'        => array('title' => 'Area Personale', 'template' => 'page-area-personale.php', 'content' => ''),
        'newsletter'            => array(
            'title'    => 'La Newsletter di Ampelos',
            'template' => 'page.php',
            'content'  => '<p>La newsletter di Ampelos è uno strumento editoriale autonomo curato ogni settimana dal Direttore e dai collaboratori della rivista. Offre approfondimenti inediti, segnalazioni bibliografiche ed estratti delle inchieste in corso. Puoi gestire o cancellare la tua iscrizione in qualsiasi momento dall\'Area Personale.</p>',
        ),
        'informazioni-testata'  => array(
            'title'    => 'Informazioni sulla testata',
            'template' => 'page.php',
            'content'  => '<p><strong>Ampelos</strong> – Rivista di Cultura del Vino e Territori.<br>Pubblicazione periodica trimestrale registrata presso il Registro della Stampa del Tribunale di Roma al n. 42/2026. Iscrizione ROC n. 39182.<br>Editore: Ampelos Edizioni S.r.l., Via della Vigna Antica 14, 00186 Roma. P.IVA e C.F. 09849120584.<br>Direttore Responsabile: Andrea Fattizzo.</p>',
        ),
        'privacy'               => array(
            'title'    => 'Informativa sulla Privacy (GDPR)',
            'template' => 'page.php',
            'content'  => '<p>La presente Privacy Policy descrive le modalità di trattamento dei dati personali degli utenti ai sensi del Regolamento UE 2016/679 (GDPR). Ampelos tratta unicamente i dati necessari per la gestione degli abbonamenti e delle comunicazioni della rivista, senza alcuna cessione a terze parti a scopi commerciali o profilazione pubblicitaria.</p>',
        ),
        'cookie'                => array(
            'title'    => 'Cookie Policy',
            'template' => 'page.php',
            'content'  => '<p>Ampelos adotta esclusivamente cookie tecnici strettamente necessari al funzionamento della navigazione, all\'autenticazione delle sessioni e alla sicurezza del portale. Nessun cookie pubblicitario o tracciante commerciale di profilazione è presente nelle nostre pagine.</p>',
        ),
        'accessibilita'         => array(
            'title'    => 'Dichiarazione di Accessibilità',
            'template' => 'page.php',
            'content'  => '<p>Ampelos garantisce la conformità alle linee guida WCAG 2.1 livello AA per consentire una fruizione fluida e confortevole a tutti i lettori, supportando la navigazione completa da tastiera, contrasti cromatici ottimali e compatibilità con lettori di schermo.</p>',
        ),
        'condizioni-di-utilizzo'=> array(
            'title'    => 'Condizioni di utilizzo',
            'template' => 'page.php',
            'content'  => '<p>I contenuti pubblicati su ampelos.it sono protetti dalla legge sul diritto d\'autore. È vietata qualsiasi riproduzione sistematica, scraping o redistribuzione non autorizzata di saggi, cartografie e fotografie senza previo consenso scritto dell\'editore.</p>',
        ),
        'condizioni-abbonamento'=> array(
            'title'    => 'Condizioni di abbonamento',
            'template' => 'page.php',
            'content'  => '<p>L\'abbonamento decorre dal momento del pagamento e si rinnova tacitamente alla scadenza prescelta (mensile o annuale). È possibile disattivare il rinnovo in ogni momento dall\'Area Personale con un semplice clic. Il diritto di recesso è garantito entro 14 giorni dall\'acquisto.</p>',
        ),
    );

    foreach ($pages as $slug => $data) {
        $existing = get_page_by_path($slug);
        if (!$existing) {
            $page_id = wp_insert_post(array(
                'post_title'     => $data['title'],
                'post_name'      => $slug,
                'post_content'   => $data['content'],
                'post_status'    => 'publish',
                'post_type'      => 'page',
                'comment_status' => 'closed',
            ));
            if ($page_id && !empty($data['template'])) {
                update_post_meta($page_id, '_wp_page_template', $data['template']);
            }
        } else {
            if (!empty($data['content']) && ($force || empty($existing->post_content))) {
                wp_update_post(array(
                    'ID'           => $existing->ID,
                    'post_content' => $data['content'],
                ));
            }
            if (!empty($data['template'])) {
                update_post_meta($existing->ID, '_wp_page_template', $data['template']);
            }
        }
    }

    // 4. I 4 Articoli dimostrativi completi (identici alla versione di sviluppo index.html)
    $articles = array(
        array(
            'slug'          => 'le-vigne-di-pietra-calcarea-nel-vallese',
            'title'         => 'Le vigne di pietra calcarea nel Vallese: una memoria geologica millenaria',
            'excerpt'       => 'Reportage lungo le pareti della valle del Rodano, dove i terrazzamenti sfidano la gravità e i vitigni autoctoni conservano una purezza minerale inviolata.',
            'rubrica'       => 'luoghi',
            'author_login'  => 'andrea_fattizzo',
            'author_name'   => 'Andrea Fattizzo',
            'date'          => '2026-10-22 10:00:00',
            'read_time'     => '16 Min',
            'hero_caption'  => 'I muri a secco del Vallese',
            'hero_gradient' => 'linear-gradient(135deg, #1b3527, #2f523d)',
            'content'       => '<p>Salendo lungo i pendii scoscesi che costeggiano il corso alto del Rodano, il paesaggio si trasforma in una vertigine minerale. Qui la viticoltura non è semplicemente una pratica agricola, ma un patto di resistenza stretto tra l\'uomo e la roccia friabile dei contrafforti alpini.</p><p>I muri a secco, eretti con blocchi di calcare compatto e scisto metamorfico, sostengono terrazze microscopiche dove il Petite Arvine e l\'Humagne Rouge affondano radici che non hanno mai conosciuto terreni soffici. In queste condizioni estreme, ogni millimetro di linfa è un prodigio di tensione osmotica.</p><div class="ampelos-quote-callout">"Coltivare la vite su pendenze superiori al 50% significa rifiutare qualsiasi scorciatoia meccanica. Ogni gesto è calcolato sulla scala del passo umano."</div><p>Durante il nostro soggiorno a Fully e Sion, abbiamo seguito i rilievi pedologici condotti dall\'Università di Losanna: i campionamenti confermano come la straordinaria acidità salina di questi vini non derivi unicamente dal clima continentale freddo, ma da una complessa interazione radicale con le vene gessose del sottosuolo.</p><p>In un\'epoca segnata dall\'omologazione del gusto, i vini del Vallese ci ricordano che il terroir non è un\'invenzione commerciale, ma l\'impronta indelebile che la geologia imprime nella coscienza sensoriale di una comunità.</p>',
        ),
        array(
            'slug'          => 'la-nuova-mappa-dei-dazi',
            'title'         => 'La nuova mappa dei dazi: come la geopolitica ridefinisce le rotte del vino europeo',
            'excerpt'       => 'Analisi degli equilibri commerciali fra Nord America e mercati asiatici emergenti, tra flessione dei volumi e riscoperta delle produzioni di nicchia.',
            'rubrica'       => 'questioni',
            'author_login'  => 'elena_moretti',
            'author_name'   => 'Elena Moretti',
            'date'          => '2026-10-18 10:00:00',
            'read_time'     => '14 Min',
            'hero_caption'  => 'Geopolitica delle dogane',
            'hero_gradient' => 'linear-gradient(135deg, #1e3527, #375341)',
            'content'       => '<p>L\'introduzione delle nuove tariffe doganali e le tensioni protezionistiche internazionali stanno ridisegnando in profondità le economie dei grandi distretti vinicoli europei. Dalle storiche maison di Bordeaux ai colli toscani, la dipendenza dai mercati d\'oltreoceano si è trasformata in una vulnerabilità strutturale.</p><p>La nostra inchiesta analizza i dati doganali degli ultimi ventiquattro mesi: mentre i prodotti di largo consumo soffrono una contrazione sensibile nei volumi, i vini ad alta identità territoriale e tiratura limitata mantengono quotazioni stabili.</p><div class="ampelos-quote-callout">"Il mercato globale sta penalizzando la standardizzazione industriale, premiando l\'unicità e la veridicità delle piccole denominazioni."</div><p>Resta aperto l\'interrogativo cruciale su come i consorzi di tutela e le piccole cantine familiari sapranno orientarsi nei mercati asiatici emergenti, dove la cultura dell\'assaggio richiede un lavoro di alfabetizzazione culturale prima ancora che distributivo.</p>',
        ),
        array(
            'slug'          => 'l-estetica-del-silenzio',
            'title'         => 'L\'estetica del silenzio: perché abbiamo smesso di ascoltare il vino prima di giudicarlo?',
            'excerpt'       => 'Un saggio contro la fretta delle schede di punteggio e il vocabolario standardizzato dei descrittori sintetici. Verso un\'antropologia del tempo lungo.',
            'rubrica'       => 'idee',
            'author_login'  => 'carlo_ferrini',
            'author_name'   => 'Carlo Ferrini',
            'date'          => '2026-10-14 10:00:00',
            'read_time'     => '12 Min',
            'hero_caption'  => 'Estetica del silenzio',
            'hero_gradient' => 'linear-gradient(135deg, #2a2c35, #3f4350)',
            'content'       => '<p>Nella società contemporanea dell\'iper-comunicazione visiva, anche l\'atto dell\'assaggio ha subito una progressiva accelerazione consumistica. I campioni vengono degustati in serie asfissianti, catalogati con tabelle a punti e liquidati in giudizi sintetici destinati ai social media.</p><p>Abbiamo dimenticato che il vino necessita di respiro, di attesa e di silenzio. Un grande saggio enologico non si concede al primo sorso: muta nel bicchiere, svela reticenze, racconta la pioggia dell\'annata e le esitazioni di chi l\'ha accompagnato in cantina.</p><div class="ampelos-quote-callout">"Misurare un vino con una scala da 1 a 100 è come valutare una poesia calcolando il numero di sillabe per pagina."</div><p>Recuperare una dimensione meditativa dell\'assaggio significa riappropriarsi del proprio tempo interiore e restituire dignità all\'intelligenza sensoriale dell\'uomo.</p>',
        ),
        array(
            'slug'          => 'la-terra-non-ha-fretta',
            'title'         => '«La terra non ha fretta»: quarant\'anni di riflessioni tra macerazioni, argille e libertà',
            'excerpt'       => 'Lungo dialogo a ruota libera sulle colline di confine del Collio: la ricerca della verità del grappolo oltre qualsiasi etichetta e ideologia commerciale.',
            'rubrica'       => 'voci',
            'author_login'  => 'andrea_fattizzo',
            'author_name'   => 'Andrea Fattizzo',
            'date'          => '2026-10-09 10:00:00',
            'read_time'     => '20 Min',
            'hero_caption'  => 'Conversazione con Josko',
            'hero_gradient' => 'linear-gradient(135deg, #3c2a23, #573e33)',
            'content'       => '<p>Seduti attorno al grande tavolo di legno grezzo nella cantina scavata nella ponca, il rumore del vento sulle vigne di Oslavia accompagna un dialogo intimo e radicale. Qui non si parla di mercati o tendenze enologiche effimere, ma di fedeltà biologica alla buccia dell\'uva.</p><p>La tecnica del contatto prolungato con le bucce in anfore interrate non è stata una moda passeggera, ma un ritorno filologico alle origini caucasiche della civiltà del vino. Un cammino di quarant\'anni costellato di incomprensioni iniziali, rifiuti e infine universale riconoscimento critico.</p><div class="ampelos-quote-callout">"L\'uva sana ha già in sé tutto quello che serve per farsi vino. Il nostro unico compito è non rovinarla con la paura."</div><p>In questo ritratto a tutto tondo, emerge la figura di un uomo che ha saputo ascoltare la terra quando tutti guardavano alle chimiche di sintesi, tracciando una via che ha ispirato generazioni di giovani vignaioli in tutta Europa.</p>',
        ),
    );

    foreach ($articles as $art) {
        $existing = get_page_by_path($art['slug'], OBJECT, 'post');
        if (!$existing) {
            $found_posts = get_posts(array(
                'name'        => $art['slug'],
                'post_type'   => 'post',
                'post_status' => 'any',
                'numberposts' => 1,
            ));
            if (!empty($found_posts)) {
                $existing = $found_posts[0];
            }
        }
        $author_id = isset($author_ids[$art['author_login']]) ? $author_ids[$art['author_login']] : $current_admin_id;

        $post_args = array(
            'post_title'     => $art['title'],
            'post_name'      => $art['slug'],
            'post_excerpt'   => $art['excerpt'],
            'post_content'   => $art['content'],
            'post_status'    => 'publish',
            'post_type'      => 'post',
            'post_author'    => $author_id,
            'post_date'      => $art['date'],
            'comment_status' => 'closed',
        );

        if (!$existing) {
            $post_id = wp_insert_post($post_args);
        } else {
            $post_id = $existing->ID;
            $post_args['ID'] = $post_id;
            wp_update_post($post_args);
        }

        if ($post_id && !is_wp_error($post_id)) {
            wp_set_object_terms($post_id, $art['rubrica'], 'rubrica');
            update_post_meta($post_id, '_ampelos_read_time', $art['read_time']);
            update_post_meta($post_id, '_ampelos_author_name', $art['author_name']);
            update_post_meta($post_id, '_ampelos_hero_caption', $art['hero_caption']);
            update_post_meta($post_id, '_ampelos_hero_gradient', $art['hero_gradient']);
        }
    }

    // Aggiorna le regole di riscrittura URL di WordPress
    flush_rewrite_rules(false);
}

/**
 * 11. PAYWALL SELETTIVO (GLI ARTICOLI INTEGRALI SONO RISERVATI AGLI ABBONATI)
 * La navigazione delle sezioni pubbliche (Home, Autori, Volume, Percorsi, Atlante, Chi siamo, Archivio)
 * è accessibile a tutti per presentare il progetto editoriale, mentre la lettura integrale dei singoli
 * saggi è gestita con anteprima e paywall sartoriale tramite il filtro 'the_content'.
 */

/**
 * 12. SISTEMA VISIVO: MODALITÀ "SITO IN ALLESTIMENTO" SARTORIALE
 * Permette di attivare/disattivare con un interruttore visivo la schermata di cortesia.
 * I visitatori non loggati vedono il template elegante coming-soon.php;
 * gli utenti autenticati navigano e lavorano normalmente su tutto il sito.
 */

// 12.1 Intercettazione Template
add_action('template_redirect', 'ampelos_coming_soon_interceptor', 1);
function ampelos_coming_soon_interceptor() {
    $is_active = (bool) get_option('ampelos_coming_soon_active', 1);

    // Se l'opzione è disattivata, il sito è aperto a tutti
    if (!$is_active && !isset($_GET['ampelos_preview'])) {
        return;
    }

    // Modalità Anteprima per l'amministratore (anche se loggato)
    if (isset($_GET['ampelos_preview']) && current_user_can('manage_options')) {
        nocache_headers();
        include AMPELOS_THEME_DIR . '/templates/coming-soon.php';
        exit;
    }

    // Se l'utente è loggato, naviga liberamente
    if (is_user_logged_in()) {
        return;
    }

    // Non bloccare la pagina di login e l'area admin
    if (is_admin() || (isset($GLOBALS['pagenow']) && $GLOBALS['pagenow'] === 'wp-login.php')) {
        return;
    }

    // Per i visitatori esterni: invia header anti-cache e mostra il template sartoriale
    nocache_headers();
    include AMPELOS_THEME_DIR . '/templates/coming-soon.php';
    exit;
}

// 12.2 Pagina di Gestione Visiva nel Menu Admin
add_action('admin_menu', 'ampelos_register_coming_soon_menu');
function ampelos_register_coming_soon_menu() {
    add_menu_page(
        __('Stato Sito Ampelos', 'hello-elementor-child-ampelos'),
        __('Stato Sito', 'hello-elementor-child-ampelos'),
        'manage_options',
        'ampelos-stato-sito',
        'ampelos_render_coming_soon_admin_page',
        'dashicons-hammer',
        2
    );
}

function ampelos_render_coming_soon_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    // Feedback avvenuta sincronizzazione contenuti demo
    if (isset($_GET['ampelos_seeded'])) {
        echo '<div class="notice notice-success is-dismissible" style="border-left-color: #1a3325;"><p><strong>' . esc_html__('✓ Contenuti Demo sincronizzati con successo: 4 articoli completi con quote callout, 4 rubriche, 3 profili autori (Andrea Fattizzo, Elena Moretti, Carlo Ferrini) e tutte le pagine istituzionali e legali sono ora popolate!', 'hello-elementor-child-ampelos') . '</strong></p></div>';
    }

    // Feedback azioni Elementor Free 1-clic
    if (isset($_GET['ampelos_el_notice'])) {
        $n = sanitize_key($_GET['ampelos_el_notice']);
        if ($n === 'all') {
            $imp = isset($_GET['el_imp']) ? intval($_GET['el_imp']) : 0;
            $app = isset($_GET['el_app']) ? intval($_GET['el_app']) : 0;
            $kit = !empty($_GET['el_kit']) ? 'Palette Colori e Font Globali Ampelos configurati sul Kit di Elementor (Elementor attivo solo su Pagine).' : 'Attiva il plugin Elementor per completare anche il Kit Globale.';
            echo '<div class="notice notice-success is-dismissible" style="border-left-color: #1a3325;"><p><strong>✓ Elementor Free configurato!</strong> Importati ' . $imp . ' template in libreria, applicati a ' . $app . ' pagine WordPress. ' . esc_html($kit) . '</p></div>';
        } elseif ($n === 'library') {
            $imp = isset($_GET['el_imp']) ? intval($_GET['el_imp']) : 0;
            echo '<div class="notice notice-success is-dismissible" style="border-left-color: #1a3325;"><p><strong>✓ Importati ' . $imp . ' template Ampelos nella libreria di Elementor</strong> (<em>Template → Template salvati</em>).</p></div>';
        } elseif ($n === 'kit') {
            echo '<div class="notice notice-success is-dismissible" style="border-left-color: #1a3325;"><p><strong>✓ Palette Colori Globali, Font Globali (Cormorant Garamond / Plus Jakarta Sans) e restrizione Elementor solo su Pagine configurati!</strong></p></div>';
        } elseif ($n === 'kit_missing') {
            echo '<div class="notice notice-warning is-dismissible"><p><strong>Attenzione:</strong> il Kit attivo di Elementor non è stato trovato. Verifica che il plugin gratuito <strong>Elementor</strong> sia installato e attivo.</p></div>';
        } elseif ($n === 'reverted') {
            $rev = isset($_GET['el_rev']) ? intval($_GET['el_rev']) : 0;
            echo '<div class="notice notice-info is-dismissible"><p><strong>↺ Ripristinate ' . $rev . ' pagine</strong> al layout PHP originale del tema (i template restano comunque salvati nella libreria di Elementor).</p></div>';
        }
    }

    // Salvataggio impostazioni
    if (isset($_POST['ampelos_save_cs']) && check_admin_referer('ampelos_cs_action', 'ampelos_cs_nonce')) {
        $status = isset($_POST['ampelos_coming_soon_active']) ? 1 : 0;
        update_option('ampelos_coming_soon_active', $status);

        if (isset($_POST['ampelos_cs_title'])) {
            update_option('ampelos_cs_title', sanitize_text_field($_POST['ampelos_cs_title']));
        }
        if (isset($_POST['ampelos_cs_subtitle'])) {
            update_option('ampelos_cs_subtitle', sanitize_textarea_field($_POST['ampelos_cs_subtitle']));
        }
        if (isset($_POST['ampelos_cs_badge'])) {
            update_option('ampelos_cs_badge', sanitize_text_field($_POST['ampelos_cs_badge']));
        }

        echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__('Impostazioni aggiornate con successo!', 'hello-elementor-child-ampelos') . '</strong></p></div>';
    }

    // Salvataggio impostazioni Stripe
    if (isset($_POST['ampelos_save_stripe']) && check_admin_referer('ampelos_stripe_action', 'ampelos_stripe_nonce')) {
        update_option('ampelos_stripe_enabled', isset($_POST['ampelos_stripe_enabled']) ? 1 : 0);

        $new_secret = isset($_POST['ampelos_stripe_secret_key']) ? trim(sanitize_text_field(wp_unslash($_POST['ampelos_stripe_secret_key']))) : '';
        if ($new_secret !== '') {
            update_option('ampelos_stripe_secret_key', $new_secret, false);
        }
        $new_whsec = isset($_POST['ampelos_stripe_webhook_secret']) ? trim(sanitize_text_field(wp_unslash($_POST['ampelos_stripe_webhook_secret']))) : '';
        if ($new_whsec !== '') {
            update_option('ampelos_stripe_webhook_secret', $new_whsec, false);
        }

        update_option('ampelos_stripe_price_mensile', isset($_POST['ampelos_stripe_price_mensile']) ? trim(sanitize_text_field(wp_unslash($_POST['ampelos_stripe_price_mensile']))) : '');
        update_option('ampelos_stripe_price_annuale', isset($_POST['ampelos_stripe_price_annuale']) ? trim(sanitize_text_field(wp_unslash($_POST['ampelos_stripe_price_annuale']))) : '');
        update_option('ampelos_stripe_price_sostenitore', isset($_POST['ampelos_stripe_price_sostenitore']) ? trim(sanitize_text_field(wp_unslash($_POST['ampelos_stripe_price_sostenitore']))) : '');

        echo '<div class="notice notice-success is-dismissible" style="border-left-color: #1a3325;"><p><strong>✓ Impostazioni Stripe salvate con successo!</strong></p></div>';
    }

    // Test connessione API Stripe
    if (isset($_POST['ampelos_test_stripe']) && check_admin_referer('ampelos_stripe_action', 'ampelos_stripe_nonce')) {
        $test = ampelos_stripe_api_request('account', 'GET');
        if (is_wp_error($test)) {
            echo '<div class="notice notice-error is-dismissible"><p><strong>✕ Connessione Stripe fallita:</strong> ' . esc_html($test->get_error_message()) . '</p></div>';
        } else {
            $acc_label = !empty($test['settings']['dashboard']['display_name']) ? $test['settings']['dashboard']['display_name'] : ($test['id'] ?? 'Account Stripe');
            $mode_label = (strpos((string) get_option('ampelos_stripe_secret_key', ''), 'sk_live_') === 0) ? 'PRODUZIONE (Live)' : 'TEST (Sandbox)';
            echo '<div class="notice notice-success is-dismissible" style="border-left-color: #1a3325;"><p><strong>✓ Connessione Stripe riuscita!</strong> Account: <code>' . esc_html($acc_label) . '</code> • Modalità: <strong>' . esc_html($mode_label) . '</strong>.</p></div>';
        }
    }

    // Salvataggio impostazioni SMTP Aruba
    if (isset($_POST['ampelos_save_smtp']) && check_admin_referer('ampelos_smtp_action', 'ampelos_smtp_nonce')) {
        update_option('ampelos_smtp_enabled', isset($_POST['ampelos_smtp_enabled']) ? 1 : 0);
        update_option('ampelos_smtp_host', isset($_POST['ampelos_smtp_host']) ? trim(sanitize_text_field(wp_unslash($_POST['ampelos_smtp_host']))) : 'smtps.aruba.it');
        update_option('ampelos_smtp_port', isset($_POST['ampelos_smtp_port']) ? intval($_POST['ampelos_smtp_port']) : 465);
        $enc = isset($_POST['ampelos_smtp_encryption']) ? sanitize_key($_POST['ampelos_smtp_encryption']) : 'ssl';
        update_option('ampelos_smtp_encryption', in_array($enc, array('ssl', 'tls'), true) ? $enc : 'ssl');
        update_option('ampelos_smtp_user', isset($_POST['ampelos_smtp_user']) ? trim(sanitize_text_field(wp_unslash($_POST['ampelos_smtp_user']))) : '');
        update_option('ampelos_smtp_from_email', isset($_POST['ampelos_smtp_from_email']) ? sanitize_email(wp_unslash($_POST['ampelos_smtp_from_email'])) : '');
        update_option('ampelos_smtp_from_name', isset($_POST['ampelos_smtp_from_name']) ? sanitize_text_field(wp_unslash($_POST['ampelos_smtp_from_name'])) : 'Ampelos • Rivista di Cultura del Vino');

        $new_smtp_pass = isset($_POST['ampelos_smtp_pass']) ? (string) wp_unslash($_POST['ampelos_smtp_pass']) : '';
        if ($new_smtp_pass !== '') {
            update_option('ampelos_smtp_pass', $new_smtp_pass, false);
        }

        echo '<div class="notice notice-success is-dismissible" style="border-left-color: #1a3325;"><p><strong>✓ Configurazione Email SMTP salvata con successo!</strong></p></div>';
    }

    // Invio Email di Test SMTP
    if (isset($_POST['ampelos_send_test_email']) && check_admin_referer('ampelos_smtp_action', 'ampelos_smtp_nonce')) {
        $test_to = isset($_POST['ampelos_smtp_test_to']) ? sanitize_email(wp_unslash($_POST['ampelos_smtp_test_to'])) : get_option('admin_email');
        if (!is_email($test_to)) {
            echo '<div class="notice notice-error is-dismissible"><p><strong>✕ Inserisci un indirizzo email destinatario valido per il test.</strong></p></div>';
        } else {
            $mail_error_msg = '';
            $capture_error  = function ($wp_error) use (&$mail_error_msg) {
                if (is_wp_error($wp_error)) {
                    $mail_error_msg = $wp_error->get_error_message();
                }
            };
            add_action('wp_mail_failed', $capture_error);
            $sent = wp_mail(
                $test_to,
                '[Ampelos] Test invio email SMTP (' . date_i18n('d/m/Y H:i') . ')',
                "Questa è un'email di verifica inviata dal pannello Stato Sito di Ampelos (" . home_url('/') . ").\n\nModalità attiva: " . (ampelos_is_smtp_ready() ? 'SMTP Autenticato (' . get_option('ampelos_smtp_host', 'smtps.aruba.it') . ')' : 'PHP mail() standard') . ".\n\nSe leggi questo messaggio nella posta in arrivo, la configurazione funziona correttamente!"
            );
            remove_action('wp_mail_failed', $capture_error);

            if ($sent) {
                echo '<div class="notice notice-success is-dismissible" style="border-left-color: #1a3325;"><p><strong>✓ Email di test inviata con successo a <code>' . esc_html($test_to) . '</code>!</strong> Controlla la casella di posta (e la cartella spam per sicurezza).</p></div>';
            } else {
                echo '<div class="notice notice-error is-dismissible"><p><strong>✕ Invio email fallito:</strong> ' . esc_html($mail_error_msg ?: 'Verifica host, porta, username e password della casella email.') . '</p></div>';
            }
        }
    }

    $is_active = (bool) get_option('ampelos_coming_soon_active', 1);
    $title = get_option('ampelos_cs_title', 'La cultura del vino, nei tempi lenti del pensiero.');
    $subtitle = get_option('ampelos_cs_subtitle', 'Ampelos è una rivista trimestrale indipendente di cultura del vino, geografie e pensiero critico. Stiamo allestendo la piattaforma editoriale e l\'accesso per gli abbonati.');
    $badge = get_option('ampelos_cs_badge', 'Edizione 2027 • In preparazione');
    $preview_url = add_query_arg('ampelos_preview', '1', home_url('/'));
    ?>
    <div class="wrap" style="max-width: 820px; margin-top: 24px;">
        <h1 style="font-size: 26px; font-weight: 600; color: #1a3325; margin-bottom: 8px;">
            Ampelos • Stato del Sito (Modalità In Allestimento)
        </h1>
        <p style="color: #646970; font-size: 14px; margin-bottom: 24px;">
            Attiva o disattiva con un clic la schermata sartoriale di benvenuto per i visitatori esterni. Quando la modalità è attiva, tu e la redazione continuate a navigare e lavorare normalmente su tutte le pagine.
        </p>

        <form method="post" action="" style="background: #ffffff; padding: 28px 32px; border-radius: 8px; border: 1px solid #c3c4c7; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <?php wp_nonce_field('ampelos_cs_action', 'ampelos_cs_nonce'); ?>

            <!-- STATUS BOX -->
            <div style="background: <?php echo $is_active ? '#edf5ef' : '#f0f0f1'; ?>; border: 1px solid <?php echo $is_active ? '#9dc4a6' : '#dcdcde'; ?>; padding: 20px 24px; border-radius: 6px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px;">
                <div>
                    <strong style="font-size: 16px; display: block; color: <?php echo $is_active ? '#1a3325' : '#3c434a'; ?>; margin-bottom: 4px;">
                        <?php echo $is_active ? '🟢 Modalità In Allestimento ATTIVA' : '🌐 Sito PUBBLICO e Aperto a Tutti'; ?>
                    </strong>
                    <span style="font-size: 13px; color: #646970;">
                        <?php echo $is_active ? 'I visitatori esterni vedono la schermata di cortesia Ampelos. Tu navighi regolarmente.' : 'Tutti i visitatori possono accedere e consultare il sito liberamente.'; ?>
                    </span>
                </div>
                <div>
                    <label style="position: relative; display: inline-block; width: 54px; height: 28px; vertical-align: middle;">
                        <input type="checkbox" name="ampelos_coming_soon_active" value="1" <?php checked($is_active, true); ?> style="opacity: 0; width: 0; height: 0;" onchange="this.form.submit();">
                        <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: <?php echo $is_active ? '#1a3325' : '#ccc'; ?>; transition: .3s; border-radius: 34px;">
                            <span style="position: absolute; content: ''; height: 20px; width: 20px; left: <?php echo $is_active ? '28px' : '4px'; ?>; bottom: 4px; background-color: white; transition: .3s; border-radius: 50%;"></span>
                        </span>
                    </label>
                </div>
            </div>

            <!-- CAMPI TESTO -->
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="ampelos_cs_badge">Etichetta / Badge</label></th>
                    <td>
                        <input name="ampelos_cs_badge" type="text" id="ampelos_cs_badge" value="<?php echo esc_attr($badge); ?>" class="regular-text" style="width: 100%; max-width: 480px;">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="ampelos_cs_title">Titolo Principale</label></th>
                    <td>
                        <input name="ampelos_cs_title" type="text" id="ampelos_cs_title" value="<?php echo esc_attr($title); ?>" class="large-text" style="width: 100%;">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="ampelos_cs_subtitle">Messaggio Editoriale</label></th>
                    <td>
                        <textarea name="ampelos_cs_subtitle" id="ampelos_cs_subtitle" rows="3" class="large-text" style="width: 100%;"><?php echo esc_textarea($subtitle); ?></textarea>
                    </td>
                </tr>
            </table>

            <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #f0f0f1; display: flex; align-items: center; gap: 14px;">
                <button type="submit" name="ampelos_save_cs" class="button button-primary button-large" style="background: #1a3325; border-color: #1a3325;">
                    Salva Modifiche
                </button>
                <a href="<?php echo esc_url($preview_url); ?>" target="_blank" class="button button-secondary button-large">
                    👁️ Vedi Anteprima Schermata
                </a>
            </div>
        </form>

        <!-- SEZIONE POPOLAMENTO CONTENUTI DEMO -->
        <div style="margin-top: 36px; background: #ffffff; padding: 28px 32px; border-radius: 8px; border: 1px solid #c3c4c7; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 24px; flex-wrap: wrap;">
                <div style="max-width: 540px;">
                    <h2 style="font-size: 19px; color: #1a3325; margin-top: 0; margin-bottom: 8px;">
                        📚 Contenuti Demo della Rivista (Ripristino &amp; Allineamento)
                    </h2>
                    <p style="color: #646970; font-size: 13.5px; line-height: 1.6; margin-bottom: 12px;">
                        Allinea e ripristina istantaneamente l'intero database di contenuti dimostrativi impiegati nella versione di sviluppo:
                    </p>
                    <ul style="font-size: 13px; color: #3c434a; line-height: 1.8; margin-left: 18px; list-style-type: disc;">
                        <li><strong>4 Rubriche:</strong> <em>Questioni</em>, <em>Luoghi</em>, <em>Idee</em>, <em>Voci</em>.</li>
                        <li><strong>4 Articoli completi:</strong> testi integrali, estratti, tempi di lettura, quote callout e gradienti editoriali.</li>
                        <li><strong>3 Profili Autori:</strong> <em>Andrea Fattizzo</em>, <em>Elena Moretti</em>, <em>Carlo Ferrini</em> con bio e saggistica.</li>
                        <li><strong>16 Pagine:</strong> Home, Archivio, Chi siamo (Manifesto/Redazione), Volume 2027, Percorsi, Atlante, Piani, Privacy, Cookie, Condizioni, Info Testata, ecc.</li>
                    </ul>
                </div>
                <div>
                    <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=ampelos-stato-sito&ampelos_action=seed_demo'), 'ampelos_seed_demo_nonce')); ?>" class="button button-primary button-large" style="background: #1a3325; border-color: #1a3325; font-weight: 600; padding: 6px 18px;" onclick="return confirm('Vuoi sincronizzare e ripristinare i contenuti demo di Ampelos?');">
                        ⚡ Popola / Sincronizza Ora
                    </a>
                </div>
            </div>
        </div>

        <!-- SEZIONE GUIDA ELEMENTOR FREE & SHORTCODE -->
        <?php
        $elementor_active = defined('ELEMENTOR_VERSION');
        $el_setup_all_url = wp_nonce_url(admin_url('admin.php?page=ampelos-stato-sito&ampelos_action=setup_elementor_all'), 'ampelos_el_setup_nonce');
        $el_import_url    = wp_nonce_url(admin_url('admin.php?page=ampelos-stato-sito&ampelos_action=import_elementor_only'), 'ampelos_el_setup_nonce');
        $el_kit_url       = wp_nonce_url(admin_url('admin.php?page=ampelos-stato-sito&ampelos_action=setup_elementor_kit'), 'ampelos_el_setup_nonce');
        $el_revert_url    = wp_nonce_url(admin_url('admin.php?page=ampelos-stato-sito&ampelos_action=revert_elementor_pages'), 'ampelos_el_setup_nonce');
        $el_last_import   = get_option('ampelos_elementor_imported_at', '');
        ?>
        <div style="margin-top: 28px; background: #ffffff; padding: 28px 32px; border-radius: 8px; border: 1px solid #c3c4c7; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <h2 style="font-size: 19px; color: #1a3325; margin-top: 0; margin-bottom: 8px;">
                🧩 Gestione con Elementor Free • Setup 1-Clic, Template &amp; Shortcode
            </h2>

            <?php if (!$elementor_active) : ?>
                <div style="background: #fff8e5; border: 1px solid #f0c36d; border-radius: 6px; padding: 14px 16px; margin-bottom: 18px; font-size: 13.5px; color: #664d03;">
                    ⚠️ <strong>Elementor non risulta ancora attivo.</strong> Vai su <a href="<?php echo esc_url(admin_url('plugin-install.php?s=elementor&tab=search&type=term')); ?>"><strong>Plugin → Aggiungi nuovo</strong></a>, installa/attiva <strong>Elementor Website Builder (gratuito)</strong> e poi clicca sul pulsante qui sotto.
                </div>
            <?php else : ?>
                <div style="background: #edf5ef; border: 1px solid #9dc4a6; border-radius: 6px; padding: 16px 20px; margin-bottom: 20px;">
                    <div style="font-size: 14px; color: #1a3325; margin-bottom: 10px;">
                        <strong>🟢 Elementor v<?php echo esc_html(ELEMENTOR_VERSION); ?> attivo!</strong>
                        <?php if (!empty($el_last_import)) : ?>
                            <span style="font-size: 12px; color: #587563; margin-left: 8px;">(Ultimo setup: <?php echo esc_html($el_last_import); ?>)</span>
                        <?php endif; ?>
                    </div>
                    <p style="font-size: 13px; color: #3c434a; margin: 0 0 14px; line-height: 1.55;">
                        Con un solo clic configuri <strong>Colori &amp; Font Globali Ampelos</strong> (Cormorant Garamond, Plus Jakarta Sans, Verde Bosco, Terracotta), blocchi Elementor alle sole <strong>Pagine</strong> (proteggendo gli Articoli su Gutenberg), importi tutti i <strong>9 template</strong> in libreria e li attivi sulle rispettive pagine del sito.
                    </p>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                        <a href="<?php echo esc_url($el_setup_all_url); ?>" class="button button-primary button-large" style="background: #1a3325; border-color: #1a3325; font-weight: 600;" onclick="return confirm('Vuoi configurare Colori/Font Globali, importare i 9 template in Elementor e applicarli alle pagine (Home, Landing Pubblica, Chi siamo, Volume, Autori, Abbonati, Contatti, Percorsi, Atlante)?');">
                            ⚡ Configura Tutto per Elementor Free (1 Clic)
                        </a>
                        <a href="<?php echo esc_url($el_import_url); ?>" class="button button-secondary">
                            📥 Solo importa i 9 Template in Libreria
                        </a>
                        <a href="<?php echo esc_url($el_kit_url); ?>" class="button button-secondary">
                            🎨 Solo Palette &amp; Font Globali
                        </a>
                        <a href="<?php echo esc_url($el_revert_url); ?>" class="button button-link-delete" style="margin-left: auto;" onclick="return confirm('Vuoi tornare al layout PHP originale sulle 9 pagine (i template restano comunque salvati nella libreria di Elementor)?');">
                            ↺ Ripristina fallback PHP
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <p style="color: #646970; font-size: 13.5px; line-height: 1.6; margin-bottom: 16px;">
                Tutte le pagine del tema supportano <strong>Elementor Free</strong> con passaggio automatico: finché una pagina non viene salvata con Elementor, resta visibile il design originale del tema. Usa questi shortcode nel widget <em>Shortcode</em> di Elementor per inserire i blocchi dinamici:
            </p>
            <table class="widefat striped" style="font-size: 13px; margin-bottom: 16px;">
                <thead>
                    <tr>
                        <th style="width: 38%;">Shortcode / Link URL</th>
                        <th>Funzione</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><code>[ampelos_piani]</code></td><td>Tabella dei 3 piani di abbonamento con pulsanti di registrazione.</td></tr>
                    <tr><td><code>[ampelos_in_primo_piano]</code></td><td>Articolo Cover Story più recente (opzionale: <code>rubrica="luoghi"</code> o <code>id="123"</code>).</td></tr>
                    <tr><td><code>[ampelos_ultimi_articoli numero="3" titolo="Ultimi Saggi"]</code></td><td>Griglia dinamica articoli (opzionali: <code>rubrica="idee"</code>, <code>escludi_primo="no"</code>, <code>solo_abbonati_badge="si"</code>).</td></tr>
                    <tr><td><code>[ampelos_barra_benvenuto]</code></td><td>Barra di benvenuto in alto visibile solo agli abbonati loggati.</td></tr>
                    <tr><td><code>[ampelos_form_contatti]</code></td><td>Modulo contatti completo con invio email reale via WordPress.</td></tr>
                    <tr><td><code>[ampelos_autori]</code></td><td>Griglia dei profili autori della rivista.</td></tr>
                    <tr><td><code>#ampelos-login</code> / <code>#ampelos-register</code> / <code>#ampelos-search</code></td><td>Inserisci questi link nell'URL di qualsiasi <strong>Pulsante Elementor</strong> per aprire le finestre Accedi, Registrati o Cerca.</td></tr>
                    <tr><td><code>#ampelos-plan-mensile</code> / <code>#ampelos-plan-annuale</code> / <code>#ampelos-plan-sostenitore</code></td><td>Apre direttamente la finestra di registrazione con il piano già selezionato.</td></tr>
                </tbody>
            </table>
            <p style="color: #646970; font-size: 12.5px; margin: 0;">
                💡 <strong>Suggerimento:</strong> Per modificare visivamente la Landing Pubblica (mostrata ai visitatori non abbonati), apri con Elementor la pagina <strong>Landing Pubblica (Non Abbonati)</strong> (slug: <code>landing-pubblica</code>).
            </p>
        </div>

        <!-- SEZIONE NEWSLETTER & EXPORT CSV ISCRITTI -->
        <?php
        $nl_rows       = function_exists('ampelos_get_all_newsletter_rows') ? ampelos_get_all_newsletter_rows() : array();
        $nl_footer_raw = get_option('ampelos_newsletter_subscribers', array());
        $nl_footer_cnt = is_array($nl_footer_raw) ? count($nl_footer_raw) : 0;
        $nl_export_url = wp_nonce_url(admin_url('admin.php?page=ampelos-stato-sito&ampelos_action=export_newsletter_csv'), 'ampelos_export_nl_nonce');
        ?>
        <div style="margin-top: 28px; background: #ffffff; padding: 28px 32px; border-radius: 8px; border: 1px solid #c3c4c7; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
                <div>
                    <h2 style="font-size: 19px; color: #1a3325; margin-top: 0; margin-bottom: 6px;">
                        ✉️ Iscritti Newsletter &amp; Preferenze Membri
                    </h2>
                    <p style="color: #646970; font-size: 13.5px; margin: 0;">
                        Contatti attivi totali: <strong><?php echo intval(count($nl_rows)); ?></strong>
                        (di cui <strong><?php echo intval($nl_footer_cnt); ?></strong> dal modulo nel Footer e gli altri dagli account membri). Esporta l'elenco in CSV pronto per Brevo, MailerLite o Mailchimp.
                    </p>
                </div>
                <div>
                    <a href="<?php echo esc_url($nl_export_url); ?>" class="button button-primary button-large" style="background: #1a3325; border-color: #1a3325;">
                        ⬇️ Esporta Iscritti CSV
                    </a>
                </div>
            </div>
        </div>

        <!-- SEZIONE PAGAMENTI STRIPE -->
        <?php
        $stripe_enabled = (bool) get_option('ampelos_stripe_enabled', 0);
        $has_secret     = !empty(get_option('ampelos_stripe_secret_key', ''));
        $has_whsec      = !empty(get_option('ampelos_stripe_webhook_secret', ''));
        $price_m        = (string) get_option('ampelos_stripe_price_mensile', '');
        $price_a        = (string) get_option('ampelos_stripe_price_annuale', '');
        $price_s        = (string) get_option('ampelos_stripe_price_sostenitore', '');
        $webhook_url    = rest_url('ampelos/v1/stripe-webhook');
        $stripe_ready   = function_exists('ampelos_is_stripe_ready') && ampelos_is_stripe_ready();
        ?>
        <div style="margin-top: 28px; background: #ffffff; padding: 28px 32px; border-radius: 8px; border: 1px solid #c3c4c7; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 12px;">
                <h2 style="font-size: 19px; color: #1a3325; margin: 0;">
                    💳 Pagamenti &amp; Abbonamenti Stripe (Nativo)
                </h2>
                <span style="padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; background: <?php echo $stripe_ready ? '#e2f0e6' : '#f0f0f1'; ?>; color: <?php echo $stripe_ready ? '#1e6939' : '#50575e'; ?>;">
                    <?php echo $stripe_ready ? '● Stripe Attivo' : '○ Modalità Demo (senza addebito)'; ?>
                </span>
            </div>
            <p style="color: #646970; font-size: 13.5px; line-height: 1.6; margin-bottom: 18px;">
                Finché lo switch è disattivato, la registrazione funziona in <strong>modalità dimostrativa</strong>. Quando inserisci le chiavi API di Stripe (Test o Live) e i 3 <code>Price ID</code> dei piani, i nuovi iscritti vengono portati su <strong>Stripe Checkout</strong> e sincronizzati automaticamente via Webhook.
            </p>

            <form method="post" action="">
                <?php wp_nonce_field('ampelos_stripe_action', 'ampelos_stripe_nonce'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">Attiva Pagamenti Stripe</th>
                        <td>
                            <label>
                                <input type="checkbox" name="ampelos_stripe_enabled" value="1" <?php checked($stripe_enabled, true); ?>>
                                Abilita Stripe Checkout per tutti i piani (Mensile, Annuale, Sostenitore)
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_stripe_secret_key">Secret Key (<code>sk_test_</code> / <code>sk_live_</code>)</label></th>
                        <td>
                            <input type="password" name="ampelos_stripe_secret_key" id="ampelos_stripe_secret_key" value="" class="regular-text" style="width: 100%; max-width: 460px;" autocomplete="off" placeholder="<?php echo $has_secret ? '•••••••• configurata (lascia vuoto per mantenere)' : 'sk_test_... oppure sk_live_...'; ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_stripe_webhook_secret">Webhook Secret (<code>whsec_</code>)</label></th>
                        <td>
                            <input type="password" name="ampelos_stripe_webhook_secret" id="ampelos_stripe_webhook_secret" value="" class="regular-text" style="width: 100%; max-width: 460px;" autocomplete="off" placeholder="<?php echo $has_whsec ? '•••••••• configurato (lascia vuoto per mantenere)' : 'whsec_...'; ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_stripe_price_mensile">Price ID – Mensile (€9/mese)</label></th>
                        <td><input type="text" name="ampelos_stripe_price_mensile" id="ampelos_stripe_price_mensile" value="<?php echo esc_attr($price_m); ?>" class="regular-text" placeholder="price_..."></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_stripe_price_annuale">Price ID – Annuale (€89/anno)</label></th>
                        <td><input type="text" name="ampelos_stripe_price_annuale" id="ampelos_stripe_price_annuale" value="<?php echo esc_attr($price_a); ?>" class="regular-text" placeholder="price_..."></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_stripe_price_sostenitore">Price ID – Sostenitore (€160/anno)</label></th>
                        <td><input type="text" name="ampelos_stripe_price_sostenitore" id="ampelos_stripe_price_sostenitore" value="<?php echo esc_attr($price_s); ?>" class="regular-text" placeholder="price_..."></td>
                    </tr>
                    <tr>
                        <th scope="row">URL Webhook da inserire su Stripe</th>
                        <td>
                            <code style="display: inline-block; padding: 6px 10px; background: #f6f7f7; border: 1px solid #dcdcde; border-radius: 4px; user-select: all;"><?php echo esc_html($webhook_url); ?></code>
                            <p class="description">Eventi da attivare su Stripe → Sviluppatori → Webhook: <code>checkout.session.completed</code>, <code>customer.subscription.updated</code>, <code>customer.subscription.deleted</code>, <code>invoice.payment_failed</code>.</p>
                        </td>
                    </tr>
                </table>
                <div style="margin-top: 16px; display: flex; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" name="ampelos_save_stripe" class="button button-primary button-large" style="background: #1a3325; border-color: #1a3325;">
                        Salva Configurazione Stripe
                    </button>
                    <?php if ($has_secret) : ?>
                        <button type="submit" name="ampelos_test_stripe" class="button button-secondary button-large">
                            🔌 Testa Connessione Stripe
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- SEZIONE EMAIL SMTP ARUBA NATIVO -->
        <?php
        $smtp_enabled    = (bool) get_option('ampelos_smtp_enabled', 0);
        $smtp_host       = (string) get_option('ampelos_smtp_host', 'smtps.aruba.it');
        $smtp_port       = intval(get_option('ampelos_smtp_port', 465));
        $smtp_encryption = (string) get_option('ampelos_smtp_encryption', 'ssl');
        $smtp_user       = (string) get_option('ampelos_smtp_user', '');
        $smtp_has_pass   = !empty(get_option('ampelos_smtp_pass', ''));
        $smtp_from_email = (string) get_option('ampelos_smtp_from_email', 'redazione@ampelos.it');
        $smtp_from_name  = (string) get_option('ampelos_smtp_from_name', 'Ampelos • Rivista di Cultura del Vino');
        $smtp_ready      = function_exists('ampelos_is_smtp_ready') && ampelos_is_smtp_ready();
        ?>
        <div style="margin-top: 28px; background: #ffffff; padding: 28px 32px; border-radius: 8px; border: 1px solid #c3c4c7; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 12px;">
                <h2 style="font-size: 19px; color: #1a3325; margin: 0;">
                    📧 Email SMTP Autenticato (Aruba)
                </h2>
                <span style="padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; background: <?php echo $smtp_ready ? '#e2f0e6' : '#f0f0f1'; ?>; color: <?php echo $smtp_ready ? '#1e6939' : '#50575e'; ?>;">
                    <?php echo $smtp_ready ? '● SMTP Attivo' : '○ Invio PHP standard'; ?>
                </span>
            </div>
            <p style="color: #646970; font-size: 13.5px; line-height: 1.6; margin-bottom: 18px;">
                Configura la casella email <code>@ampelos.it</code> su Aruba (precompilata con <code>smtps.aruba.it</code> porta <code>465 SSL</code>) per garantire che i messaggi del modulo Contatti e il recupero password arrivino sempre in posta in arrivo senza finire nello spam.
            </p>

            <form method="post" action="">
                <?php wp_nonce_field('ampelos_smtp_action', 'ampelos_smtp_nonce'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">Attiva Invio SMTP</th>
                        <td>
                            <label>
                                <input type="checkbox" name="ampelos_smtp_enabled" value="1" <?php checked($smtp_enabled, true); ?>>
                                Usa server SMTP autenticato per tutte le email inviate da WordPress
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_smtp_host">Server SMTP (Host)</label></th>
                        <td>
                            <input type="text" name="ampelos_smtp_host" id="ampelos_smtp_host" value="<?php echo esc_attr($smtp_host); ?>" class="regular-text">
                            <span class="description" style="margin-left: 8px;">Aruba: <code>smtps.aruba.it</code></span>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_smtp_port">Porta &amp; Sicurezza</label></th>
                        <td style="display: flex; gap: 10px; align-items: center;">
                            <input type="number" name="ampelos_smtp_port" id="ampelos_smtp_port" value="<?php echo intval($smtp_port); ?>" style="width: 90px;">
                            <select name="ampelos_smtp_encryption">
                                <option value="ssl" <?php selected($smtp_encryption, 'ssl'); ?>>SSL (Consigliato • Porta 465)</option>
                                <option value="tls" <?php selected($smtp_encryption, 'tls'); ?>>STARTTLS (Porta 587)</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_smtp_user">Username Casella Email</label></th>
                        <td><input type="text" name="ampelos_smtp_user" id="ampelos_smtp_user" value="<?php echo esc_attr($smtp_user); ?>" class="regular-text" placeholder="redazione@ampelos.it"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_smtp_pass">Password Casella Email</label></th>
                        <td><input type="password" name="ampelos_smtp_pass" id="ampelos_smtp_pass" value="" class="regular-text" autocomplete="off" placeholder="<?php echo $smtp_has_pass ? '•••••••• salvata (lascia vuoto per mantenere)' : 'Password della casella Aruba'; ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ampelos_smtp_from_email">Email &amp; Nome Mittente</label></th>
                        <td>
                            <input type="email" name="ampelos_smtp_from_email" id="ampelos_smtp_from_email" value="<?php echo esc_attr($smtp_from_email); ?>" class="regular-text" placeholder="redazione@ampelos.it" style="margin-bottom: 6px; display: block;">
                            <input type="text" name="ampelos_smtp_from_name" value="<?php echo esc_attr($smtp_from_name); ?>" class="regular-text" placeholder="Ampelos • Rivista di Cultura del Vino">
                        </td>
                    </tr>
                </table>

                <div style="margin-top: 14px; padding-top: 16px; border-top: 1px solid #f0f0f1; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                    <button type="submit" name="ampelos_save_smtp" class="button button-primary button-large" style="background: #1a3325; border-color: #1a3325;">
                        Salva Configurazione SMTP
                    </button>
                    <input type="email" name="ampelos_smtp_test_to" value="<?php echo esc_attr(get_option('admin_email')); ?>" placeholder="email@destinatario.it" style="height: 36px; min-width: 220px;">
                    <button type="submit" name="ampelos_send_test_email" class="button button-secondary button-large">
                        ✉️ Invia Email di Test
                    </button>
                </div>
            </form>
        </div>

        <!-- CHECKLIST FINALE PRE-LANCIO IN TEMPO REALE -->
        <?php
        $php_ok       = version_compare(PHP_VERSION, '8.2.0', '>=') && version_compare(PHP_VERSION, '8.4.0', '<');
        $ssl_ok       = is_ssl();
        $menu_ok      = has_nav_menu('primary');
        $el_ok        = defined('ELEMENTOR_VERSION');
        $live_public  = !$is_active;
        $checks       = array(
            array('ok' => $php_ok,      'label' => 'Versione PHP consigliata (8.2 / 8.3)', 'detail' => 'Attuale sul server: PHP ' . PHP_VERSION),
            array('ok' => $ssl_ok,      'label' => 'Certificato HTTPS / SSL attivo',       'detail' => $ssl_ok ? 'Connessione cifrata attiva' : 'Verifica HTTPS su Aruba'),
            array('ok' => $el_ok,       'label' => 'Elementor Free attivo',                'detail' => $el_ok ? 'Elementor v' . ELEMENTOR_VERSION : 'Installa Elementor Free da Plugin'),
            array('ok' => $menu_ok,     'label' => 'Menu WordPress assegnato',             'detail' => $menu_ok ? 'Gestibile da Aspetto → Menu (solo abbonati)' : 'Assegna un menu in Aspetto → Menu'),
            array('ok' => $smtp_ready,  'label' => 'Email SMTP Aruba autenticate',         'detail' => $smtp_ready ? 'Attivo (' . $smtp_host . ')' : 'Da configurare sopra con casella @ampelos.it'),
            array('ok' => $stripe_ready,'label' => 'Pagamenti Stripe reali',               'detail' => $stripe_ready ? 'Attivo con Checkout + Webhook' : 'In modalità demo (inserisci chiavi Stripe sopra)'),
            array('ok' => $live_public, 'label' => 'Visibilità pubblica del sito',         'detail' => $live_public ? 'Sito aperto al pubblico' : 'In Allestimento (spegni lo switch in alto al lancio)'),
        );
        ?>
        <div style="margin-top: 28px; background: #ffffff; padding: 28px 32px; border-radius: 8px; border: 1px solid #c3c4c7; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <h2 style="font-size: 19px; color: #1a3325; margin-top: 0; margin-bottom: 12px;">
                🚀 Checklist Finale Pre-Lancio (Stato Live)
            </h2>
            <table class="widefat striped" style="font-size: 13px;">
                <tbody>
                    <?php foreach ($checks as $c) : ?>
                        <tr>
                            <td style="width: 34px; text-align: center; font-size: 15px;"><?php echo $c['ok'] ? '🟢' : '🟡'; ?></td>
                            <td style="width: 44%;"><strong><?php echo esc_html($c['label']); ?></strong></td>
                            <td style="color: #50575e;"><?php echo esc_html($c['detail']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}

// 12.3 Indicatore Visivo nella Admin Bar Superiore
add_action('admin_bar_menu', 'ampelos_coming_soon_admin_bar', 100);
function ampelos_coming_soon_admin_bar($admin_bar) {
    if (!current_user_can('manage_options')) {
        return;
    }

    $is_active = (bool) get_option('ampelos_coming_soon_active', 1);
    $text = $is_active ? '● Sito in Allestimento (ON)' : '○ Sito Pubblico (OFF)';
    $class = $is_active ? 'ampelos-bar-on' : 'ampelos-bar-off';

    $admin_bar->add_menu(array(
        'id'    => 'ampelos-coming-soon-status',
        'title' => '<span style="' . ($is_active ? 'color: #ffbc85; font-weight: 600;' : 'color: #c4d4c9;') . '">' . $text . '</span>',
        'href'  => admin_url('admin.php?page=ampelos-stato-sito'),
        'meta'  => array('title' => 'Gestisci lo stato del sito Ampelos')
    ));
}

/**
 * 13. HARDENING E SICUREZZA NATIVA (FIRST-PRINCIPLES)
 * Protezione strutturale da attacchi malware, brute-force e discovery automatici.
 */

// 13.1 Disabilitazione totale di XML-RPC (vettore primario di attacchi brute-force amplificati)
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', '__return_empty_array');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');

// 13.2 Blocco dell'enumerazione degli autori/utenti (previene la scoperta degli username admin via ?author=1)
if (!is_admin()) {
    add_action('init', 'ampelos_block_user_enumeration');
}
function ampelos_block_user_enumeration() {
    if (isset($_REQUEST['author']) && is_numeric($_REQUEST['author'])) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}

// 13.3 Protezione REST API contro lo scraping della lista utenti (/wp-json/wp/v2/users)
add_filter('rest_endpoints', 'ampelos_secure_rest_user_endpoints');
function ampelos_secure_rest_user_endpoints($endpoints) {
    if (!is_user_logged_in()) {
        if (isset($endpoints['/wp/v2/users'])) {
            unset($endpoints['/wp/v2/users']);
        }
        if (isset($endpoints['/wp/v2/users/(?P<id>[\d]+)'])) {
            unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
        }
    }
    return $endpoints;
}

// 13.4 Rimozione della versione di WordPress da HTML, feed e header
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');

// 13.5 Intestazioni di Sicurezza HTTP (Security Headers)
add_action('send_headers', 'ampelos_send_security_headers');
function ampelos_send_security_headers() {
    if (!headers_sent()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), camera=(), microphone=()');
    }
}


