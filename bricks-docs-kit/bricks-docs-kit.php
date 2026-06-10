<?php
/**
 * Plugin Name: Bricks Docs Kit
 * Description: Portable documentation content model, demo content, and Bricks-native documentation elements for plugin sellers and SaaS products.
 * Version: 0.4.0
 * Author: Stingray82
 * Text Domain: bricks-docs-kit
 */

if (!defined('ABSPATH')) exit;

define('BD_DOCS_VERSION', '0.4.0');
define('BD_DOCS_PLUGIN_FILE', __FILE__);
define('BD_DOCS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('BD_DOCS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('BD_DOCS_DEMO_OPTION', 'bd_docs_demo_content');
require_once BD_DOCS_PLUGIN_DIR . 'includes/settings.php';
require_once BD_DOCS_PLUGIN_DIR . 'includes/order.php';
require_once BD_DOCS_PLUGIN_DIR . 'includes/admin.php';
require_once BD_DOCS_PLUGIN_DIR . 'includes/bricks-integration.php';

final class BD_Docs_Plugin {
    public static function init() {
        add_action('init', [__CLASS__, 'register_content_model'], 5);
        add_action('init', [__CLASS__, 'register_bricks_elements'], 20);
        add_action('init', [__CLASS__, 'maybe_flush_rewrites'], 99);
        add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_assets']);
        add_filter('bricks/elements/categories', [__CLASS__, 'register_bricks_category']);
        add_filter('template_include', [__CLASS__, 'template_include']);
        add_filter('render_block', [__CLASS__, 'render_embed_block'], 20, 2);
        add_shortcode('bd_docs_callout', [__CLASS__, 'render_callout_shortcode']);
        add_action('admin_menu', [__CLASS__, 'admin_menu']);
        add_action('admin_post_bd_docs_seed_demo', [__CLASS__, 'handle_seed_demo']);
        add_action('admin_post_bd_docs_remove_demo', [__CLASS__, 'handle_remove_demo']);
        BD_Docs_Settings::init();
        BD_Docs_Order::init();
        BD_Docs_Admin::init();
        BD_Docs_Bricks_Integration::init();
    }

    public static function register_content_model() {
        register_post_type('docs', [
            'labels' => [
                'name' => __('Docs', 'bricks-docs-kit'),
                'singular_name' => __('Doc', 'bricks-docs-kit'),
                'add_new_item' => __('Add New Doc', 'bricks-docs-kit'),
                'edit_item' => __('Edit Doc', 'bricks-docs-kit'),
                'new_item' => __('New Doc', 'bricks-docs-kit'),
                'view_item' => __('View Doc', 'bricks-docs-kit'),
                'search_items' => __('Search Docs', 'bricks-docs-kit'),
            ],
            'public' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'hierarchical' => true,
            'menu_icon' => 'dashicons-book-alt',
            'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions', 'custom-fields'],
            'taxonomies' => ['doc_product', 'doc_category', 'doc_version'],
            'rewrite' => ['slug' => 'docs', 'with_front' => false],
            'has_archive' => 'docs',
        ]);

        self::register_taxonomy('doc_product', __('Doc Products', 'bricks-docs-kit'), __('Doc Product', 'bricks-docs-kit'), true, 'docs/product');
        self::register_taxonomy('doc_category', __('Doc Categories', 'bricks-docs-kit'), __('Doc Category', 'bricks-docs-kit'), true, 'docs/category');
        self::register_taxonomy('doc_version', __('Doc Versions', 'bricks-docs-kit'), __('Doc Version', 'bricks-docs-kit'), false, 'docs/version');

        add_rewrite_rule('^docs/product/([^/]+)/page/?([0-9]{1,})/?$', 'index.php?doc_product=$matches[1]&paged=$matches[2]', 'top');
        add_rewrite_rule('^docs/product/([^/]+)/?$', 'index.php?doc_product=$matches[1]', 'top');
        add_rewrite_rule('^docs/category/([^/]+)/page/?([0-9]{1,})/?$', 'index.php?doc_category=$matches[1]&paged=$matches[2]', 'top');
        add_rewrite_rule('^docs/category/([^/]+)/?$', 'index.php?doc_category=$matches[1]', 'top');
        add_rewrite_rule('^docs/version/([^/]+)/page/?([0-9]{1,})/?$', 'index.php?doc_version=$matches[1]&paged=$matches[2]', 'top');
        add_rewrite_rule('^docs/version/([^/]+)/?$', 'index.php?doc_version=$matches[1]', 'top');
    }

    public static function maybe_flush_rewrites() {
        if (get_option('bd_docs_rewrite_version') === BD_DOCS_VERSION) {
            return;
        }

        flush_rewrite_rules(false);
        update_option('bd_docs_rewrite_version', BD_DOCS_VERSION, false);
    }

    private static function register_taxonomy($slug, $plural, $singular, $hierarchical, $rewrite_slug) {
        register_taxonomy($slug, ['docs'], [
            'labels' => ['name' => $plural, 'singular_name' => $singular],
            'public' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'hierarchical' => $hierarchical,
            'rewrite' => ['slug' => $rewrite_slug, 'with_front' => false],
        ]);
    }

    public static function register_bricks_elements() {
        if (class_exists('\\Bricks\\Elements')) {
            \Bricks\Elements::register_element(BD_DOCS_PLUGIN_DIR . 'includes/bricks/documentation-menu.php');
            \Bricks\Elements::register_element(BD_DOCS_PLUGIN_DIR . 'includes/bricks/documentation-overview.php');
            \Bricks\Elements::register_element(BD_DOCS_PLUGIN_DIR . 'includes/bricks/documentation-breadcrumbs.php');
            \Bricks\Elements::register_element(BD_DOCS_PLUGIN_DIR . 'includes/bricks/documentation-prev-next.php');
            \Bricks\Elements::register_element(BD_DOCS_PLUGIN_DIR . 'includes/bricks/documentation-toc.php');
            \Bricks\Elements::register_element(BD_DOCS_PLUGIN_DIR . 'includes/bricks/documentation-search.php');
            \Bricks\Elements::register_element(BD_DOCS_PLUGIN_DIR . 'includes/bricks/documentation-version-switcher.php');
            \Bricks\Elements::register_element(BD_DOCS_PLUGIN_DIR . 'includes/bricks/documentation-callout.php');
            \Bricks\Elements::register_element(BD_DOCS_PLUGIN_DIR . 'includes/bricks/documentation-share.php');
        }
    }

    public static function register_bricks_category($categories) {
        if (is_array($categories)) {
            $categories['docs-kit'] = [
                'title' => __('Docs Kit', 'bricks-docs-kit'),
                'label' => __('Docs Kit', 'bricks-docs-kit'),
            ];
        }

        return $categories;
    }

    public static function enqueue_assets() {
        if (is_singular('docs') || is_post_type_archive('docs') || is_tax(['doc_product', 'doc_category', 'doc_version']) || (function_exists('bricks_is_builder') && bricks_is_builder())) {
            $settings = BD_Docs_Settings::get_options();
            if ($settings['css_mode'] !== 'off') {
                $stylesheet = $settings['css_mode'] === 'minimal' ? 'docs-kit-minimal.css' : 'docs-kit.css';
                wp_enqueue_style('bd-docs-kit', BD_DOCS_PLUGIN_URL . 'assets/' . $stylesheet, [], BD_DOCS_VERSION);
                wp_add_inline_style('bd-docs-kit', BD_Docs_Settings::css_variables());
            }
            wp_enqueue_script('bd-docs-kit', BD_DOCS_PLUGIN_URL . 'assets/docs-kit.js', [], BD_DOCS_VERSION, true);
        }
    }

    public static function template_include($template) {
        if (is_tax('doc_product')) {
            $fallback = BD_DOCS_PLUGIN_DIR . 'templates/taxonomy-doc_product.php';
            if (is_readable($fallback)) return $fallback;
        }
        return $template;
    }

    public static function render_callout_shortcode($atts, $content = '') {
        $atts = shortcode_atts([
            'type' => 'note',
            'title' => '',
            'icon' => '!',
        ], $atts, 'bd_docs_callout');

        $allowed = ['note', 'tip', 'warning', 'deprecated', 'api'];
        $type = in_array($atts['type'], $allowed, true) ? $atts['type'] : 'note';
        $title = $atts['title'] !== '' ? $atts['title'] : ucfirst($type);

        ob_start();
        ?>
        <aside class="bd-docs-callout bd-docs-callout--<?php echo esc_attr($type); ?>">
            <span class="bd-docs-callout__icon" aria-hidden="true"><?php echo esc_html($atts['icon']); ?></span>
            <div class="bd-docs-callout__body">
                <strong class="bd-docs-callout__title"><?php echo esc_html($title); ?></strong>
                <div class="bd-docs-callout__content"><?php echo wp_kses_post(wpautop(do_shortcode($content))); ?></div>
            </div>
        </aside>
        <?php
        return ob_get_clean();
    }

    public static function render_embed_block($block_content, $block) {
        if (($block['blockName'] ?? '') !== 'core/embed') {
            return $block_content;
        }

        $post_id = get_the_ID();
        if (!$post_id || get_post_type($post_id) !== 'docs' || strpos($block_content, '<iframe') !== false) {
            return $block_content;
        }

        $url = $block['attrs']['url'] ?? '';
        if (!$url && preg_match('#<div class="wp-block-embed__wrapper">\s*(https?://[^<\s]+)\s*</div>#', $block_content, $matches)) {
            $url = $matches[1];
        }

        if (!$url) {
            return $block_content;
        }

        $iframe = self::embed_iframe_for_url($url);
        if (!$iframe) {
            return $block_content;
        }

        return preg_replace('#<div class="wp-block-embed__wrapper">.*?</div>#s', '<div class="wp-block-embed__wrapper">' . $iframe . '</div>', $block_content);
    }

    private static function embed_iframe_for_url($url) {
        $url = esc_url_raw($url);
        $host = wp_parse_url($url, PHP_URL_HOST);
        $path = trim((string) wp_parse_url($url, PHP_URL_PATH), '/');
        $query = [];
        parse_str((string) wp_parse_url($url, PHP_URL_QUERY), $query);

        $src = '';
        if ($host && preg_match('/(^|\.)youtu\.be$/i', $host)) {
            $video_id = self::sanitize_video_id($path);
            if ($video_id) $src = 'https://www.youtube-nocookie.com/embed/' . $video_id;
        } elseif ($host && preg_match('/(^|\.)youtube\.com$/i', $host)) {
            $video_id = !empty($query['v']) ? self::sanitize_video_id($query['v']) : '';
            if (!$video_id && strpos($path, 'embed/') === 0) $video_id = self::sanitize_video_id(substr($path, 6));
            if ($video_id) $src = 'https://www.youtube-nocookie.com/embed/' . $video_id;
        } elseif ($host && preg_match('/(^|\.)vimeo\.com$/i', $host)) {
            $video_id = self::sanitize_video_id(basename($path));
            if ($video_id) $src = 'https://player.vimeo.com/video/' . $video_id;
        }

        if (!$src) {
            $embed = wp_oembed_get($url);
            return $embed ?: '';
        }

        return '<iframe src="' . esc_url($src) . '" title="' . esc_attr__('Documentation video', 'bricks-docs-kit') . '" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>';
    }

    private static function sanitize_video_id($value) {
        return preg_replace('/[^A-Za-z0-9_-]/', '', (string) $value);
    }

    public static function admin_menu() {
        add_submenu_page('edit.php?post_type=docs', __('Demo Content', 'bricks-docs-kit'), __('Demo Content', 'bricks-docs-kit'), 'manage_options', 'bd-docs-demo', [__CLASS__, 'render_demo_page']);
    }

    public static function render_demo_page() {
        $demo = self::get_demo_index();
        $post_count = count(array_filter($demo['posts'], 'get_post'));
        $attachment_count = count(array_filter($demo['attachments'], 'get_post'));
        $product_count = count(get_terms(['taxonomy' => 'doc_product', 'hide_empty' => false, 'meta_key' => '_bd_docs_demo', 'meta_value' => 1]));
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Bricks Docs Kit Demo Content', 'bricks-docs-kit'); ?></h1>
            <p><?php esc_html_e('Populate multi-product documentation with realistic Gutenberg content: headings, images, embeds, tables, quotes, code, settings references, and troubleshooting articles.', 'bricks-docs-kit'); ?></p>
            <p><strong><?php echo esc_html($product_count); ?></strong> products, <strong><?php echo esc_html($post_count); ?></strong> docs, and <strong><?php echo esc_html($attachment_count); ?></strong> media items are currently tracked as demo content.</p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:inline-block;margin-right:12px;">
                <?php wp_nonce_field('bd_docs_seed_demo'); ?><input type="hidden" name="action" value="bd_docs_seed_demo">
                <?php submit_button(__('Populate dummy content', 'bricks-docs-kit'), 'primary', 'submit', false); ?>
            </form>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:inline-block;">
                <?php wp_nonce_field('bd_docs_remove_demo'); ?><input type="hidden" name="action" value="bd_docs_remove_demo">
                <?php submit_button(__('Remove dummy content', 'bricks-docs-kit'), 'delete', 'submit', false); ?>
            </form>
        </div>
        <?php
    }

    public static function handle_seed_demo() {
        if (!current_user_can('manage_options') || !check_admin_referer('bd_docs_seed_demo')) wp_die(__('Not allowed.', 'bricks-docs-kit'));
        self::seed_demo_content();
        wp_safe_redirect(admin_url('edit.php?post_type=docs&page=bd-docs-demo&seeded=1'));
        exit;
    }

    public static function handle_remove_demo() {
        if (!current_user_can('manage_options') || !check_admin_referer('bd_docs_remove_demo')) wp_die(__('Not allowed.', 'bricks-docs-kit'));
        self::remove_demo_content();
        wp_safe_redirect(admin_url('edit.php?post_type=docs&page=bd-docs-demo&removed=1'));
        exit;
    }

    public static function get_demo_index() {
        return wp_parse_args(get_option(BD_DOCS_DEMO_OPTION, []), ['posts' => [], 'attachments' => [], 'terms' => []]);
    }

    public static function seed_demo_content() {
        self::register_content_model();
        self::remove_demo_content();
        $demo = self::get_demo_index();
        $version = self::ensure_term('doc_version', 'v2.4', 'v2-4', $demo);
        $cats = [];
        foreach ([
            'start' => ['Getting Started', 'getting-started'],
            'licensing' => ['Licensing & Updates', 'licensing-updates'],
            'config' => ['Configuration', 'configuration'],
            'api' => ['API & Webhooks', 'api-webhooks'],
            'support' => ['Troubleshooting', 'troubleshooting'],
            'billing' => ['Billing', 'billing'],
        ] as $key => $term) {
            $cats[$key] = self::ensure_term('doc_category', $term[0], $term[1], $demo);
        }

        $products = [
            [
                'name' => 'Demo Plugin Suite', 'slug' => 'demo-plugin-suite', 'accent' => '#155e75', 'soft' => '#eef7ff',
                'excerpt' => 'A WordPress plugin seller documentation set covering licensing, updates, settings, and support.',
                'docs' => [
                    ['Getting Started', 'getting-started', 0, 'start', 'Start here when setting up the plugin for the first time.', 'overview'],
                    ['Installation', 'installation', 'Getting Started', 'start', 'Install, activate, and confirm the plugin is ready.', 'install'],
                    ['Your First Project', 'your-first-project', 'Getting Started', 'start', 'Create a first working setup without touching code.', 'project'],
                    ['Licensing & Updates', 'licensing-updates', 0, 'licensing', 'Understand license keys, automatic updates, and staging sites.', 'license'],
                    ['Activate a License', 'activate-a-license', 'Licensing & Updates', 'licensing', 'Connect a license key and verify it is active.', 'license-form'],
                    ['Automatic Updates', 'automatic-updates', 'Licensing & Updates', 'licensing', 'Keep production sites current without breaking workflows.', 'updates'],
                    ['Configuration', 'configuration', 0, 'config', 'Review each main setting and when to use it.', 'config'],
                    ['Settings Reference', 'settings-reference', 'Configuration', 'config', 'A compact reference for common setup options.', 'settings'],
                    ['API and Webhooks', 'api-and-webhooks', 'Configuration', 'api', 'Send events to external systems and SaaS workflows.', 'api'],
                    ['Troubleshooting', 'troubleshooting', 0, 'support', 'Common fixes for licensing, updates, and integrations.', 'support'],
                    ['Common Fixes', 'common-fixes', 'Troubleshooting', 'support', 'A quick checklist for the issues support teams see most.', 'fixes'],
                ],
            ],
            [
                'name' => 'SaaS Connector Pro', 'slug' => 'saas-connector-pro', 'accent' => '#6d28d9', 'soft' => '#f7f2ff',
                'excerpt' => 'A SaaS integration knowledge base covering accounts, API keys, sync rules, and team onboarding.',
                'docs' => [
                    ['SaaS Connector Overview', 'saas-connector-overview', 0, 'start', 'Understand how WordPress connects to the SaaS workspace.', 'overview'],
                    ['Connect Your Account', 'connect-your-account', 'SaaS Connector Overview', 'start', 'Authenticate and choose the default workspace.', 'install'],
                    ['Sync Rules', 'sync-rules', 'SaaS Connector Overview', 'config', 'Map events and fields between WordPress and the SaaS app.', 'settings'],
                    ['API Keys', 'api-keys', 0, 'api', 'Create, rotate, and safely store API credentials.', 'api'],
                    ['Webhook Events', 'webhook-events', 'API Keys', 'api', 'Subscribe external systems to important SaaS events.', 'webhooks'],
                    ['Team Permissions', 'team-permissions', 0, 'config', 'Control who can change integration settings.', 'config'],
                    ['Billing Questions', 'billing-questions', 0, 'billing', 'Handle plan limits, invoices, and failed renewals.', 'billing'],
                    ['Connection Troubleshooting', 'connection-troubleshooting', 0, 'support', 'Diagnose failed syncs and disconnected accounts.', 'support'],
                ],
            ],
            [
                'name' => 'Checkout Analytics', 'slug' => 'checkout-analytics', 'accent' => '#047857', 'soft' => '#ecfdf5',
                'excerpt' => 'A commerce analytics documentation set for tracking checkout events, funnels, and customer journeys.',
                'docs' => [
                    ['Analytics Overview', 'analytics-overview', 0, 'start', 'Learn what the analytics layer tracks and where reports appear.', 'overview'],
                    ['Tracking Installation', 'tracking-installation', 'Analytics Overview', 'start', 'Install tracking safely on production checkout pages.', 'install'],
                    ['Event Catalogue', 'event-catalogue', 0, 'api', 'Review the standard checkout events and payload fields.', 'api'],
                    ['Funnel Reports', 'funnel-reports', 0, 'config', 'Configure reports for conversion and abandonment analysis.', 'settings'],
                    ['Exporting Data', 'exporting-data', 'Funnel Reports', 'config', 'Export CSV and webhook data for BI tools.', 'webhooks'],
                    ['Privacy Controls', 'privacy-controls', 0, 'config', 'Respect consent, anonymisation, and retention settings.', 'config'],
                    ['Missing Events', 'missing-events', 0, 'support', 'Troubleshoot gaps in checkout analytics data.', 'support'],
                ],
            ],
        ];

        foreach ($products as $product_data) {
            $product = self::ensure_term('doc_product', $product_data['name'], $product_data['slug'], $demo);
            wp_update_term($product, 'doc_product', ['description' => $product_data['excerpt']]);
            update_term_meta($product, 'bd_docs_product_excerpt', $product_data['excerpt']);
            update_term_meta($product, 'bd_docs_product_accent', $product_data['accent']);
            $image = self::create_demo_image($product_data['slug'] . '-dashboard', $product_data['name'], $product_data['soft'], $product_data['accent'], $demo);
            update_term_meta($product, 'bd_docs_product_image', $image);
            $parents = [];
            $order = 10;
            foreach ($product_data['docs'] as $doc) {
                [$title, $slug, $parent_title, $cat_key, $excerpt, $kind] = $doc;
                $parent = $parent_title ? ($parents[$parent_title] ?? 0) : 0;
                $content = self::demo_content($title, $kind, $image, $product_data['name']);
                $id = self::create_doc($title, $slug, $parent, $order, $product, $version, $cats[$cat_key], $content, $demo, $excerpt);
                if (!$parent_title) $parents[$title] = $id;
                $order += 10;
            }
        }

        update_option(BD_DOCS_DEMO_OPTION, $demo, false);
        flush_rewrite_rules(false);
        return $demo;
    }

    private static function ensure_term($taxonomy, $name, $slug, &$demo) {
        $term = get_term_by('slug', $slug, $taxonomy);
        if (!$term) {
            $created = wp_insert_term($name, $taxonomy, ['slug' => $slug]);
            if (is_wp_error($created)) return 0;
            $term_id = (int) $created['term_id'];
        } else {
            $term_id = (int) $term->term_id;
        }
        update_term_meta($term_id, '_bd_docs_demo', 1);
        $demo['terms'][] = $term_id;
        $demo['terms'] = array_values(array_unique(array_map('intval', $demo['terms'])));
        return $term_id;
    }

    private static function create_doc($title, $slug, $parent, $order, $product, $version, $category, $content, &$demo, $excerpt = '') {
        $post_id = wp_insert_post([
            'post_type' => 'docs', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug,
            'post_parent' => $parent, 'menu_order' => $order, 'post_excerpt' => $excerpt, 'post_content' => $content,
        ], true);
        if (is_wp_error($post_id)) return 0;
        wp_set_object_terms($post_id, [$product], 'doc_product');
        wp_set_object_terms($post_id, [$version], 'doc_version');
        wp_set_object_terms($post_id, [$category], 'doc_category');
        update_post_meta($post_id, '_bd_docs_demo', 1);
        $demo['posts'][] = (int) $post_id;
        return (int) $post_id;
    }

    private static function create_demo_image($slug, $title, $bg, $fg, &$demo) {
        $upload = wp_upload_dir();
        $dir = trailingslashit($upload['basedir']) . 'bricks-docs-kit-demo';
        wp_mkdir_p($dir);
        $file = trailingslashit($dir) . $slug . '.svg';
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="1280" height="720" viewBox="0 0 1280 720"><rect width="1280" height="720" rx="34" fill="' . esc_attr($bg) . '"/><rect x="92" y="88" width="1096" height="528" rx="24" fill="#fff" opacity=".94"/><rect x="142" y="140" width="332" height="44" rx="10" fill="' . esc_attr($fg) . '" opacity=".18"/><rect x="142" y="228" width="984" height="38" rx="9" fill="' . esc_attr($fg) . '" opacity=".12"/><rect x="142" y="292" width="742" height="38" rx="9" fill="' . esc_attr($fg) . '" opacity=".12"/><rect x="142" y="378" width="292" height="142" rx="18" fill="' . esc_attr($fg) . '" opacity=".16"/><rect x="474" y="378" width="292" height="142" rx="18" fill="' . esc_attr($fg) . '" opacity=".1"/><rect x="806" y="378" width="292" height="142" rx="18" fill="' . esc_attr($fg) . '" opacity=".16"/><text x="142" y="590" font-family="Arial, sans-serif" font-size="34" font-weight="700" fill="' . esc_attr($fg) . '">' . esc_html($title) . '</text></svg>';
        file_put_contents($file, $svg);
        $attachment_id = wp_insert_attachment(['post_mime_type' => 'image/svg+xml', 'post_title' => $title, 'post_status' => 'inherit'], $file);
        if ($attachment_id && !is_wp_error($attachment_id)) {
            update_post_meta($attachment_id, '_bd_docs_demo', 1);
            $demo['attachments'][] = (int) $attachment_id;
            return wp_get_attachment_url($attachment_id);
        }
        return trailingslashit($upload['baseurl']) . 'bricks-docs-kit-demo/' . $slug . '.svg';
    }

    public static function remove_demo_content() {
        $demo = self::get_demo_index();
        $post_ids = array_unique(array_merge($demo['posts'], get_posts(['post_type' => 'docs', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_bd_docs_demo', 'meta_value' => 1])));
        foreach ($post_ids as $post_id) wp_delete_post((int) $post_id, true);
        $attachment_ids = array_unique(array_merge($demo['attachments'], get_posts(['post_type' => 'attachment', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_bd_docs_demo', 'meta_value' => 1])));
        foreach ($attachment_ids as $attachment_id) wp_delete_attachment((int) $attachment_id, true);
        foreach (['doc_product', 'doc_category', 'doc_version'] as $taxonomy) {
            $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false, 'meta_key' => '_bd_docs_demo', 'meta_value' => 1]);
            if (!is_wp_error($terms)) foreach ($terms as $term) wp_delete_term($term->term_id, $taxonomy);
        }
        delete_option(BD_DOCS_DEMO_OPTION);
        flush_rewrite_rules(false);
    }

    private static function image_block($url, $alt) {
        return '<!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="' . esc_url($url) . '" alt="' . esc_attr($alt) . '"/><figcaption>' . esc_html($alt) . '</figcaption></figure><!-- /wp:image -->';
    }

    private static function demo_content($title, $kind, $image, $product) {
        $intro = '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html($title) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>This article is sample documentation for <strong>' . esc_html($product) . '</strong>. It is written as Gutenberg content so the Bricks template can style real editor output and the on-page TOC can read genuine headings.</p><!-- /wp:paragraph -->' . self::image_block($image, $product . ' interface preview');
        $common = '<!-- wp:heading --><h2 class="wp-block-heading">Before you begin</h2><!-- /wp:heading --><!-- wp:list --><ul><li>Confirm the site meets the minimum requirements.</li><li>Use a staging environment for first-time setup.</li><li>Keep a copy of your license and account email nearby.</li></ul><!-- /wp:list -->';
        $callout = '<!-- wp:quote --><blockquote class="wp-block-quote"><p>Tip: document the smallest repeatable workflow first, then add advanced options once the baseline works.</p></blockquote><!-- /wp:quote -->';
        $table = '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Reference table</h3><!-- /wp:heading --><!-- wp:table --><figure class="wp-block-table"><table><tbody><tr><td>Setting</td><td>Recommended default</td></tr><tr><td>Mode</td><td>Test until verified, then production</td></tr><tr><td>Logging</td><td>Enabled during setup</td></tr><tr><td>Notifications</td><td>Send failures to an admin inbox</td></tr></tbody></table></figure><!-- /wp:table -->';
        $code = '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Example payload</h3><!-- /wp:heading --><!-- wp:code --><pre class="wp-block-code"><code>{\n  "event": "example.completed",\n  "source": "wordpress",\n  "product": "' . esc_html($product) . '"\n}</code></pre><!-- /wp:code -->';
        $video = '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Video walkthrough</h3><!-- /wp:heading --><!-- wp:embed {"url":"https://www.youtube.com/watch?v=dQw4w9WgXcQ","type":"video","providerNameSlug":"youtube","responsive":true} --><figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube"><div class="wp-block-embed__wrapper">https://www.youtube.com/watch?v=dQw4w9WgXcQ</div></figure><!-- /wp:embed -->';
        $finish = '<!-- wp:heading --><h2 class="wp-block-heading">Next steps</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Save the settings, run a test, and review the result before inviting customers or team members into the workflow.</p><!-- /wp:paragraph -->';
        if (in_array($kind, ['api', 'webhooks'], true)) return $intro . $common . $code . $table . $finish;
        if (in_array($kind, ['overview', 'install'], true)) return $intro . $common . $video . $callout . $finish;
        return $intro . $common . $table . $callout . $finish;
    }
}

BD_Docs_Plugin::init();

function bd_docs_get_menu_tree($settings = []) {
    $settings = wp_parse_args($settings, ['productMode' => 'current', 'productSlug' => '', 'categorySlug' => '', 'rootDoc' => '', 'includeRootDoc' => true, 'maxDepth' => 4]);
    $tax_query = [];
    $current_id = get_the_ID();
    if ($settings['productMode'] === 'specific' && $settings['productSlug']) {
        $tax_query[] = ['taxonomy' => 'doc_product', 'field' => 'slug', 'terms' => sanitize_title($settings['productSlug'])];
    } elseif ($settings['productMode'] === 'current' && $current_id) {
        $terms = wp_get_post_terms($current_id, 'doc_product');
        if (!is_wp_error($terms) && !empty($terms)) $tax_query[] = ['taxonomy' => 'doc_product', 'field' => 'term_id', 'terms' => [(int) $terms[0]->term_id]];
    }
    if (!empty($settings['categorySlug'])) $tax_query[] = ['taxonomy' => 'doc_category', 'field' => 'slug', 'terms' => sanitize_title($settings['categorySlug'])];
    $args = ['post_type' => 'docs', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'], 'order' => 'ASC'];
    if ($tax_query) $args['tax_query'] = count($tax_query) > 1 ? array_merge(['relation' => 'AND'], $tax_query) : $tax_query;
    $root_id = bd_docs_resolve_doc_id($settings['rootDoc']);
    if ($root_id) {
        $ids = bd_docs_get_doc_descendant_ids($root_id);
        if (!empty($settings['includeRootDoc'])) array_unshift($ids, $root_id);
        $args['post__in'] = array_values(array_unique(array_map('intval', $ids)));
        if (!$args['post__in']) $args['post__in'] = [0];
    }
    $posts = get_posts($args);
    $by_parent = [];
    foreach ($posts as $post) {
        $parent = (int) $post->post_parent;
        if ($root_id && (int) $post->ID === $root_id) $parent = 0;
        if ($root_id && empty($settings['includeRootDoc']) && $parent === $root_id) $parent = 0;
        $by_parent[$parent][] = $post;
    }
    return ['posts' => $posts, 'by_parent' => $by_parent, 'current_id' => (int) $current_id, 'root_id' => $root_id, 'max_depth' => max(1, min(6, (int) $settings['maxDepth']))];
}

function bd_docs_resolve_doc_id($value) {
    if (!$value) return 0;
    if (is_numeric($value)) {
        $post = get_post((int) $value);
        return $post && $post->post_type === 'docs' ? (int) $post->ID : 0;
    }
    $post = get_page_by_path(sanitize_title($value), OBJECT, 'docs');
    return $post ? (int) $post->ID : 0;
}

function bd_docs_get_doc_descendant_ids($root_id) {
    $children = get_children(['post_type' => 'docs', 'post_status' => 'publish', 'post_parent' => (int) $root_id, 'fields' => 'ids', 'orderby' => 'menu_order', 'order' => 'ASC']);
    $ids = [];
    foreach ($children as $child_id) {
        $ids[] = (int) $child_id;
        $ids = array_merge($ids, bd_docs_get_doc_descendant_ids((int) $child_id));
    }
    return $ids;
}

function bd_docs_get_products_overview($limit = 12) {
    if (is_tax('doc_product')) {
        $queried = get_queried_object();
        $terms = $queried && !is_wp_error($queried) ? [$queried] : [];
    } else {
        $terms = get_terms(['taxonomy' => 'doc_product', 'hide_empty' => false, 'number' => max(1, (int) $limit)]);
    }
    if (is_wp_error($terms)) return [];
    return array_map(function($term) {
        $docs = get_posts(['post_type' => 'docs', 'posts_per_page' => 4, 'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'], 'tax_query' => [['taxonomy' => 'doc_product', 'field' => 'term_id', 'terms' => [$term->term_id]]]]);
        $first = $docs ? get_permalink($docs[0]) : get_term_link($term);
        $excerpt = get_term_meta($term->term_id, 'bd_docs_product_excerpt', true);
        if (!$excerpt) $excerpt = $term->description;
        return ['term' => $term, 'docs' => $docs, 'first_url' => is_wp_error($first) ? '' : $first, 'excerpt' => $excerpt, 'image' => get_term_meta($term->term_id, 'bd_docs_product_image', true), 'accent' => get_term_meta($term->term_id, 'bd_docs_product_accent', true) ?: '#155e75'];
    }, $terms);
}

function bd_docs_get_status_label($post_id = 0) {
    $post_id = $post_id ?: get_the_ID();
    $status = get_post_meta($post_id, '_bd_docs_status', true);
    $labels = bd_docs_status_options();
    return $status && isset($labels[$status]) ? $labels[$status] : '';
}

function bd_docs_status_options() {
    return class_exists('BD_Docs_Settings') ? BD_Docs_Settings::status_labels() : [
        'new' => __('New', 'bricks-docs-kit'),
        'updated' => __('Updated', 'bricks-docs-kit'),
        'deprecated' => __('Deprecated', 'bricks-docs-kit'),
        'advanced' => __('Advanced', 'bricks-docs-kit'),
    ];
}

function bd_docs_status_style_attr($status_key) {
    return class_exists('BD_Docs_Settings') ? BD_Docs_Settings::status_style(sanitize_key($status_key)) : '';
}

function bd_docs_get_adjacent_docs($post_id) {
    $post_id = (int) $post_id;
    $terms = wp_get_post_terms($post_id, 'doc_product');
    if (is_wp_error($terms) || !$terms) {
        return ['previous' => null, 'next' => null];
    }

    $tree = bd_docs_get_menu_tree([
        'productMode' => 'specific',
        'productSlug' => $terms[0]->slug,
        'maxDepth' => 6,
    ]);
    $ordered = [];
    $walk = function($parent_id) use (&$walk, &$ordered, $tree) {
        if (empty($tree['by_parent'][$parent_id])) return;
        foreach ($tree['by_parent'][$parent_id] as $post) {
            $ordered[] = $post;
            $walk((int) $post->ID);
        }
    };
    $walk(0);

    $ids = array_map(fn($post) => (int) $post->ID, $ordered);
    $index = array_search($post_id, $ids, true);
    if ($index === false) {
        return ['previous' => null, 'next' => null];
    }

    return [
        'previous' => $ordered[$index - 1] ?? null,
        'next' => $ordered[$index + 1] ?? null,
    ];
}

register_activation_hook(__FILE__, function() { BD_Docs_Plugin::register_content_model(); flush_rewrite_rules(false); });
register_deactivation_hook(__FILE__, function() { flush_rewrite_rules(false); });
