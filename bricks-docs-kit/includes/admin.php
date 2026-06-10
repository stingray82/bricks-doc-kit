<?php
if (!defined('ABSPATH')) exit;

final class BD_Docs_Admin {
    public static function init() {
        add_action('init', [__CLASS__, 'register_meta']);
        add_action('add_meta_boxes_docs', [__CLASS__, 'add_meta_boxes']);
        add_action('save_post_docs', [__CLASS__, 'save_doc_meta']);
        add_action('restrict_manage_posts', [__CLASS__, 'render_admin_filters']);
        add_action('pre_get_posts', [__CLASS__, 'apply_admin_filters']);
        add_action('pre_get_posts', [__CLASS__, 'apply_frontend_filters']);
        add_action('doc_product_add_form_fields', [__CLASS__, 'product_add_fields']);
        add_action('doc_product_edit_form_fields', [__CLASS__, 'product_edit_fields']);
        add_action('created_doc_product', [__CLASS__, 'save_product_fields']);
        add_action('edited_doc_product', [__CLASS__, 'save_product_fields']);
        add_action('admin_menu', [__CLASS__, 'admin_menu']);
        add_action('admin_post_bd_docs_export', [__CLASS__, 'export']);
        add_action('admin_post_bd_docs_import', [__CLASS__, 'import']);
        add_action('admin_post_bd_docs_setup', [__CLASS__, 'setup']);
    }

    public static function register_meta() {
        register_post_meta('docs', '_bd_docs_status', ['single' => true, 'type' => 'string', 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_key']);
    }

    public static function add_meta_boxes() {
        add_meta_box('bd-docs-meta', __('Documentation Meta', 'bricks-docs-kit'), [__CLASS__, 'render_doc_meta'], 'docs', 'side');
    }

    public static function render_doc_meta($post) {
        wp_nonce_field('bd_docs_meta', 'bd_docs_meta_nonce');
        $status = get_post_meta($post->ID, '_bd_docs_status', true);
        ?>
        <p>
            <label for="bd-docs-status"><strong><?php esc_html_e('Status label', 'bricks-docs-kit'); ?></strong></label>
            <select id="bd-docs-status" name="bd_docs_status" style="width:100%">
                <option value=""><?php esc_html_e('None', 'bricks-docs-kit'); ?></option>
                <?php foreach (bd_docs_status_options() as $key => $label) : ?>
                    <option value="<?php echo esc_attr($key); ?>" <?php selected($status, $key); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <?php
    }

    public static function save_doc_meta($post_id) {
        if (!isset($_POST['bd_docs_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bd_docs_meta_nonce'])), 'bd_docs_meta')) return;
        if (!current_user_can('edit_post', $post_id)) return;
        $status = isset($_POST['bd_docs_status']) ? sanitize_key(wp_unslash($_POST['bd_docs_status'])) : '';
        $allowed = array_keys(bd_docs_status_options());
        if ($status && in_array($status, $allowed, true)) update_post_meta($post_id, '_bd_docs_status', $status);
        else delete_post_meta($post_id, '_bd_docs_status');
    }

    public static function render_admin_filters($post_type) {
        if ($post_type !== 'docs') return;
        foreach (['doc_product' => __('All products', 'bricks-docs-kit'), 'doc_category' => __('All categories', 'bricks-docs-kit'), 'doc_version' => __('All versions', 'bricks-docs-kit')] as $taxonomy => $label) {
            wp_dropdown_categories([
                'show_option_all' => $label,
                'taxonomy' => $taxonomy,
                'name' => $taxonomy,
                'orderby' => 'name',
                'selected' => isset($_GET[$taxonomy]) ? absint($_GET[$taxonomy]) : 0,
                'hierarchical' => true,
                'depth' => 3,
                'show_count' => false,
                'hide_empty' => false,
            ]);
        }
        $selected_status = isset($_GET['bd_docs_status_filter']) ? sanitize_key(wp_unslash($_GET['bd_docs_status_filter'])) : '';
        echo '<select name="bd_docs_status_filter"><option value="">' . esc_html__('All status labels', 'bricks-docs-kit') . '</option>';
        foreach (bd_docs_status_options() as $key => $label) {
            echo '<option value="' . esc_attr($key) . '" ' . selected($selected_status, $key, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
    }

    public static function apply_admin_filters($query) {
        if (!is_admin() || !$query->is_main_query() || $query->get('post_type') !== 'docs') return;
        $tax_query = [];
        foreach (['doc_product', 'doc_category', 'doc_version'] as $taxonomy) {
            if (!empty($_GET[$taxonomy])) {
                $tax_query[] = ['taxonomy' => $taxonomy, 'field' => 'term_id', 'terms' => [absint($_GET[$taxonomy])]];
            }
        }
        if ($tax_query) $query->set('tax_query', $tax_query);
        if (!empty($_GET['bd_docs_status_filter'])) {
            $query->set('meta_query', [['key' => '_bd_docs_status', 'value' => sanitize_key(wp_unslash($_GET['bd_docs_status_filter']))]]);
        }
    }

    public static function apply_frontend_filters($query) {
        if (is_admin() || !$query->is_main_query()) return;
        $is_docs_search = $query->is_search() && ($query->get('post_type') === 'docs' || (isset($_GET['post_type']) && $_GET['post_type'] === 'docs'));
        if (!$is_docs_search) return;
        $query->set('post_type', 'docs');
        $tax_query = [];
        foreach (['doc_product', 'doc_category', 'doc_version'] as $taxonomy) {
            if (!empty($_GET[$taxonomy])) {
                $tax_query[] = ['taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => [sanitize_title(wp_unslash($_GET[$taxonomy]))]];
            }
        }
        if ($tax_query) $query->set('tax_query', $tax_query);
    }

    public static function product_add_fields() {
        ?>
        <div class="form-field"><label for="bd_docs_product_excerpt"><?php esc_html_e('Product card description', 'bricks-docs-kit'); ?></label><textarea name="bd_docs_product_excerpt" id="bd_docs_product_excerpt"></textarea></div>
        <div class="form-field"><label for="bd_docs_product_image"><?php esc_html_e('Product card image URL', 'bricks-docs-kit'); ?></label><input type="url" name="bd_docs_product_image" id="bd_docs_product_image"></div>
        <div class="form-field"><label for="bd_docs_product_accent"><?php esc_html_e('Product accent colour / variable', 'bricks-docs-kit'); ?></label><input type="text" name="bd_docs_product_accent" id="bd_docs_product_accent" placeholder="#155e75 or var(--primary)"></div>
        <?php
    }

    public static function product_edit_fields($term) {
        ?>
        <tr class="form-field"><th><label for="bd_docs_product_excerpt"><?php esc_html_e('Product card description', 'bricks-docs-kit'); ?></label></th><td><textarea name="bd_docs_product_excerpt" id="bd_docs_product_excerpt"><?php echo esc_textarea(get_term_meta($term->term_id, 'bd_docs_product_excerpt', true)); ?></textarea></td></tr>
        <tr class="form-field"><th><label for="bd_docs_product_image"><?php esc_html_e('Product card image URL', 'bricks-docs-kit'); ?></label></th><td><input type="url" name="bd_docs_product_image" id="bd_docs_product_image" value="<?php echo esc_attr(get_term_meta($term->term_id, 'bd_docs_product_image', true)); ?>"></td></tr>
        <tr class="form-field"><th><label for="bd_docs_product_accent"><?php esc_html_e('Product accent colour / variable', 'bricks-docs-kit'); ?></label></th><td><input type="text" name="bd_docs_product_accent" id="bd_docs_product_accent" value="<?php echo esc_attr(get_term_meta($term->term_id, 'bd_docs_product_accent', true)); ?>"></td></tr>
        <?php
    }

    public static function save_product_fields($term_id) {
        foreach (['bd_docs_product_excerpt', 'bd_docs_product_image', 'bd_docs_product_accent'] as $key) {
            if (isset($_POST[$key])) update_term_meta($term_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
    }

    public static function admin_menu() {
        add_submenu_page('edit.php?post_type=docs', __('Setup Wizard', 'bricks-docs-kit'), __('Setup Wizard', 'bricks-docs-kit'), 'manage_options', 'bd-docs-setup', [__CLASS__, 'render_setup']);
        add_submenu_page('edit.php?post_type=docs', __('Import / Export', 'bricks-docs-kit'), __('Import / Export', 'bricks-docs-kit'), 'manage_options', 'bd-docs-import-export', [__CLASS__, 'render_import_export']);
    }

    public static function render_setup() {
        $settings = BD_Docs_Settings::get_options();
        ?>
        <div class="wrap"><h1><?php esc_html_e('Bricks Docs Kit Setup', 'bricks-docs-kit'); ?></h1>
        <p><?php esc_html_e('Create demo content, choose a CSS mode/preset, and keep the Bricks templates ready for docs singles, product archives, search, navigation, TOC, previous/next, and sharing.', 'bricks-docs-kit'); ?></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('bd_docs_setup'); ?><input type="hidden" name="action" value="bd_docs_setup">
            <p><label><input type="checkbox" name="seed_demo" value="1"> <?php esc_html_e('Populate demo content', 'bricks-docs-kit'); ?></label></p>
            <p><label><input type="checkbox" name="create_templates" value="1" checked> <?php esc_html_e('Create or repair Bricks docs templates', 'bricks-docs-kit'); ?></label></p>
            <p><label><?php esc_html_e('CSS mode', 'bricks-docs-kit'); ?> <select name="css_mode"><option value="full" <?php selected($settings['css_mode'], 'full'); ?>>Full</option><option value="minimal" <?php selected($settings['css_mode'], 'minimal'); ?>>Minimal</option><option value="off" <?php selected($settings['css_mode'], 'off'); ?>>Off</option></select></label></p>
            <p><label><?php esc_html_e('Preset', 'bricks-docs-kit'); ?> <select name="preset"><option value="">No preset</option><?php foreach (BD_Docs_Settings::presets() as $key => $preset) echo '<option value="' . esc_attr($key) . '">' . esc_html($preset['label']) . '</option>'; ?></select></label></p>
            <p class="description"><?php esc_html_e('Repairing templates replaces the generated Docs Kit templates. Custom edits inside those templates should be backed up first.', 'bricks-docs-kit'); ?></p>
            <?php submit_button(__('Run setup', 'bricks-docs-kit')); ?>
        </form></div>
        <?php
    }

    public static function setup() {
        if (!current_user_can('manage_options') || !check_admin_referer('bd_docs_setup')) wp_die(__('Not allowed.', 'bricks-docs-kit'));
        $settings = BD_Docs_Settings::get_options();
        if (!empty($_POST['css_mode']) && in_array($_POST['css_mode'], ['full', 'minimal', 'off'], true)) $settings['css_mode'] = sanitize_key($_POST['css_mode']);
        $preset = isset($_POST['preset']) ? sanitize_key($_POST['preset']) : '';
        if ($preset && isset(BD_Docs_Settings::presets()[$preset])) $settings = array_merge($settings, BD_Docs_Settings::presets()[$preset]['values']);
        update_option(BD_Docs_Settings::OPTION, $settings, false);
        if (!empty($_POST['seed_demo'])) BD_Docs_Plugin::seed_demo_content();
        if (!empty($_POST['create_templates'])) self::ensure_bricks_templates();
        wp_safe_redirect(admin_url('edit.php?post_type=docs&page=bd-docs-setup&updated=1'));
        exit;
    }

    public static function ensure_bricks_templates() {
        if (!post_type_exists('bricks_template')) return;

        self::save_bricks_template(
            'Documentation',
            'content',
            [
                'templatePreviewType' => 'single',
                'templateConditions' => [['main' => 'postType', 'postType' => ['docs']]],
            ],
            self::single_template_elements()
        );

        self::save_bricks_template(
            'Documentation Archive',
            'archive',
            [
                'templateConditions' => [
                    ['main' => 'archiveType', 'archiveType' => ['postType'], 'archivePostTypes' => ['docs']],
                    ['main' => 'archiveType', 'archiveType' => ['term'], 'archiveTerms' => ['doc_product::all'], 'archiveTermsIncludeChildren' => true],
                ],
            ],
            self::archive_template_elements()
        );
    }

    private static function save_bricks_template($title, $type, $settings, $elements) {
        $existing = get_page_by_title($title, OBJECT, 'bricks_template');
        $post_id = $existing ? (int) $existing->ID : wp_insert_post([
            'post_type' => 'bricks_template',
            'post_status' => 'publish',
            'post_title' => $title,
        ]);

        if (!$post_id || is_wp_error($post_id)) return 0;

        update_post_meta($post_id, '_bricks_template_type', $type);
        update_post_meta($post_id, '_bricks_template_settings', $settings);
        update_post_meta($post_id, defined('BRICKS_DB_PAGE_CONTENT') ? BRICKS_DB_PAGE_CONTENT : '_bricks_page_content_2', $elements);
        update_post_meta($post_id, defined('BRICKS_DB_EDITOR_MODE') ? BRICKS_DB_EDITOR_MODE : '_bricks_editor_mode', 'bricks');
        return $post_id;
    }

    private static function archive_template_elements() {
        return [
            ['id' => 'archsec', 'name' => 'section', 'parent' => 0, 'settings' => ['_background' => ['color' => ['raw' => 'var(--bd-docs-color-subtle, #f8fafc)']]], 'children' => ['archctn']],
            ['id' => 'archctn', 'name' => 'container', 'parent' => 'archsec', 'settings' => ['_width' => '1280', '_width:tablet_portrait' => '100%'], 'children' => ['overview']],
            ['id' => 'overview', 'name' => 'bd-docs-overview', 'parent' => 'archctn', 'settings' => ['title' => 'Product Documentation', 'intro' => 'Browse documentation by product. Each product includes setup guides, configuration references, API notes, and troubleshooting articles.', 'eyebrow' => 'Docs hub', 'ctaText' => 'Open docs', 'limit' => 12, 'showDocs' => true, 'showSearch' => true, 'showImages' => true, 'cardLayout' => 'image-top', 'columns' => '3']],
        ];
    }

    private static function single_template_elements() {
        return [
            ['id' => 'docsroot', 'name' => 'section', 'parent' => 0, 'settings' => ['_padding' => ['top' => '64', 'bottom' => '64'], '_background' => ['color' => ['raw' => 'var(--bd-docs-color-surface, #ffffff)']]], 'children' => ['docsgrid']],
            ['id' => 'docsgrid', 'name' => 'container', 'parent' => 'docsroot', 'settings' => ['_display' => 'flex', '_direction' => 'row', '_columnGap' => '32', '_alignItems' => 'flex-start', '_width' => '1280', '_width:tablet_portrait' => '100%', '_direction:tablet_portrait' => 'column', '_rowGap:tablet_portrait' => '40'], 'children' => ['docmenuwrap', 'docarticle', 'doctocwrap']],
            ['id' => 'docmenuwrap', 'name' => 'div', 'parent' => 'docsgrid', 'settings' => ['_width' => '24%', '_width:tablet_portrait' => '100%', '_position' => 'sticky', '_top' => '48', '_position:tablet_portrait' => 'static'], 'children' => ['docmenu']],
            ['id' => 'docmenu', 'name' => 'bd-docs-menu', 'parent' => 'docmenuwrap', 'settings' => ['title' => 'Documentation', 'productMode' => 'current', 'maxDepth' => 4, 'showSearch' => true, 'showExcerpts' => false, 'includeRootDoc' => true]],
            ['id' => 'docarticle', 'name' => 'div', 'parent' => 'docsgrid', 'settings' => ['_width' => '52%', '_width:tablet_portrait' => '100%', '_display' => 'flex', '_direction' => 'column', '_rowGap' => '32', '_cssCustom' => '#brxe-docarticle .wp-block-heading { scroll-margin-top: 96px; }'], 'children' => ['dochdr', 'doccontent', 'docprevnext', 'docshare']],
            ['id' => 'dochdr', 'name' => 'block', 'parent' => 'docarticle', 'settings' => ['_display' => 'flex', '_direction' => 'column', '_rowGap' => '12', '_padding' => ['bottom' => '18'], '_border' => ['width' => ['bottom' => '1'], 'style' => 'solid', 'color' => ['raw' => 'var(--bd-docs-color-border, #e3e8ef)']]], 'children' => ['docbc', 'docver', 'doceye', 'doctitle', 'docexcerpt']],
            ['id' => 'docbc', 'name' => 'bd-docs-breadcrumbs', 'parent' => 'dochdr', 'settings' => ['homeLabel' => 'Docs', 'separator' => '/', 'showProduct' => true]],
            ['id' => 'docver', 'name' => 'bd-docs-version-switcher', 'parent' => 'dochdr', 'settings' => ['label' => 'Version', 'showEmpty' => false]],
            ['id' => 'doceye', 'name' => 'text-basic', 'parent' => 'dochdr', 'settings' => ['text' => 'Documentation', 'tag' => 'p', '_typography' => ['color' => ['raw' => 'var(--bd-docs-color-accent, #155e75)'], 'font-weight' => '800', 'font-size' => '13', 'text-transform' => 'uppercase']]],
            ['id' => 'doctitle', 'name' => 'heading', 'parent' => 'dochdr', 'settings' => ['text' => '{post_title}', 'tag' => 'h1']],
            ['id' => 'docexcerpt', 'name' => 'text-basic', 'parent' => 'dochdr', 'settings' => ['text' => '{post_excerpt}', 'tag' => 'p']],
            ['id' => 'doccontent', 'name' => 'post-content', 'parent' => 'docarticle', 'settings' => []],
            ['id' => 'docprevnext', 'name' => 'bd-docs-prev-next', 'parent' => 'docarticle', 'settings' => ['previousLabel' => 'Previous', 'nextLabel' => 'Next']],
            ['id' => 'docshare', 'name' => 'bd-docs-share', 'parent' => 'docarticle', 'settings' => self::share_template_settings()],
            ['id' => 'doctocwrap', 'name' => 'div', 'parent' => 'docsgrid', 'settings' => ['_width' => '24%', '_width:tablet_portrait' => '100%', '_position' => 'sticky', '_top' => '48', '_position:tablet_portrait' => 'static'], 'children' => ['doctoc']],
            ['id' => 'doctoc', 'name' => 'bd-docs-toc', 'parent' => 'doctocwrap', 'settings' => ['title' => 'On this page', 'contentSelector' => '#brxe-docarticle', 'headingSelectors' => 'h2,h3,h4', 'ignoreSelector' => '.skip-toc, .no-toc', 'minHeadings' => 2, 'autoId' => true, 'autoIdMode' => 'text', 'idPrefix' => 'doc-heading', 'smoothScroll' => true, 'smoothOffset' => 0, 'collapseDepth' => 0, 'listType' => 'text', 'wrapperTag' => 'nav']],
        ];
    }

    private static function share_template_settings() {
        return [
            'label' => 'Share this doc',
            'showLabel' => true,
            'layout' => 'row',
            'buttonStyle' => 'solid',
            'showText' => false,
            'showIcons' => true,
            'align' => 'left',
            'mobileFullWidth' => false,
            'copiedText' => 'Copied',
            'globalTarget' => '_blank',
            'relPreset' => 'noopener',
            'buttonBackground' => ['raw' => '#155e75'],
            'buttonColor' => ['raw' => '#ffffff'],
            'iconSize' => '18px',
            'itemMinWidth' => '44px',
            'itemMinHeight' => '40px',
            'itemRadius' => '6px',
            'items' => [
                ['type' => 'copy', 'label' => 'Copy link', 'background' => ['raw' => '#155e75'], 'color' => ['raw' => '#ffffff'], 'id' => 'sharecopy'],
                ['type' => 'x', 'label' => 'X', 'background' => ['raw' => '#111111'], 'color' => ['raw' => '#ffffff'], 'id' => 'sharex'],
                ['type' => 'facebook', 'label' => 'Facebook', 'background' => ['raw' => '#1877f2'], 'color' => ['raw' => '#ffffff'], 'id' => 'sharefb'],
                ['type' => 'linkedin', 'label' => 'LinkedIn', 'background' => ['raw' => '#0a66c2'], 'color' => ['raw' => '#ffffff'], 'id' => 'sharein'],
                ['type' => 'email', 'label' => 'Email', 'background' => ['raw' => '#475569'], 'color' => ['raw' => '#ffffff'], 'id' => 'sharemail'],
            ],
        ];
    }

    public static function render_import_export() {
        ?>
        <div class="wrap"><h1><?php esc_html_e('Docs Import / Export', 'bricks-docs-kit'); ?></h1>
        <p><a class="button button-primary" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=bd_docs_export'), 'bd_docs_export')); ?>"><?php esc_html_e('Export docs JSON', 'bricks-docs-kit'); ?></a></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('bd_docs_import'); ?><input type="hidden" name="action" value="bd_docs_import">
            <textarea name="payload" rows="12" class="large-text code" placeholder="<?php esc_attr_e('Paste exported Docs Kit JSON here', 'bricks-docs-kit'); ?>"></textarea>
            <?php submit_button(__('Import docs JSON', 'bricks-docs-kit')); ?>
        </form></div>
        <?php
    }

    public static function export() {
        if (!current_user_can('manage_options') || !check_admin_referer('bd_docs_export')) wp_die(__('Not allowed.', 'bricks-docs-kit'));
        $docs = get_posts(['post_type' => 'docs', 'post_status' => 'any', 'posts_per_page' => -1, 'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC']]);
        $payload = ['version' => BD_DOCS_VERSION, 'settings' => BD_Docs_Settings::get_options(), 'products' => [], 'docs' => []];
        foreach (get_terms(['taxonomy' => 'doc_product', 'hide_empty' => false]) as $term) {
            $payload['products'][] = ['name' => $term->name, 'slug' => $term->slug, 'description' => $term->description, 'meta' => array_map(fn($v) => $v[0] ?? '', get_term_meta($term->term_id))];
        }
        foreach ($docs as $doc) {
            $payload['docs'][] = [
                'title' => $doc->post_title,
                'slug' => $doc->post_name,
                'content' => $doc->post_content,
                'excerpt' => $doc->post_excerpt,
                'parent' => $doc->post_parent ? get_post_field('post_name', $doc->post_parent) : '',
                'order' => $doc->menu_order,
                'status' => get_post_meta($doc->ID, '_bd_docs_status', true),
                'terms' => [
                    'doc_product' => wp_get_object_terms($doc->ID, 'doc_product', ['fields' => 'slugs']),
                    'doc_category' => wp_get_object_terms($doc->ID, 'doc_category', ['fields' => 'slugs']),
                    'doc_version' => wp_get_object_terms($doc->ID, 'doc_version', ['fields' => 'slugs']),
                ],
            ];
        }
        nocache_headers();
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename=bricks-docs-kit-export.json');
        echo wp_json_encode($payload, JSON_PRETTY_PRINT);
        exit;
    }

    public static function import() {
        if (!current_user_can('manage_options') || !check_admin_referer('bd_docs_import')) wp_die(__('Not allowed.', 'bricks-docs-kit'));
        $payload = json_decode(wp_unslash($_POST['payload'] ?? ''), true);
        if (!is_array($payload)) wp_die(__('Invalid JSON.', 'bricks-docs-kit'));
        if (!empty($payload['settings']) && is_array($payload['settings'])) update_option(BD_Docs_Settings::OPTION, array_merge(BD_Docs_Settings::defaults(), $payload['settings']), false);
        if (!empty($payload['products']) && is_array($payload['products'])) {
            foreach ($payload['products'] as $product) {
                if (empty($product['slug']) || empty($product['name'])) continue;
                $term = get_term_by('slug', sanitize_title($product['slug']), 'doc_product');
                if (!$term) {
                    $created = wp_insert_term(sanitize_text_field($product['name']), 'doc_product', ['slug' => sanitize_title($product['slug']), 'description' => sanitize_textarea_field($product['description'] ?? '')]);
                    if (is_wp_error($created)) continue;
                    $term_id = (int) $created['term_id'];
                } else {
                    $term_id = (int) $term->term_id;
                    wp_update_term($term_id, 'doc_product', ['name' => sanitize_text_field($product['name']), 'description' => sanitize_textarea_field($product['description'] ?? '')]);
                }
                foreach (($product['meta'] ?? []) as $key => $value) {
                    if (strpos($key, 'bd_docs_product_') === 0) update_term_meta($term_id, sanitize_key($key), sanitize_text_field($value));
                }
            }
        }
        if (!empty($payload['docs']) && is_array($payload['docs'])) {
            $created_posts = [];
            foreach ($payload['docs'] as $doc) {
                if (empty($doc['slug']) || empty($doc['title'])) continue;
                $existing = get_page_by_path(sanitize_title($doc['slug']), OBJECT, 'docs');
                $post_id = $existing ? $existing->ID : 0;
                $postarr = [
                    'ID' => $post_id,
                    'post_type' => 'docs',
                    'post_status' => 'publish',
                    'post_title' => sanitize_text_field($doc['title']),
                    'post_name' => sanitize_title($doc['slug']),
                    'post_content' => wp_kses_post($doc['content'] ?? ''),
                    'post_excerpt' => sanitize_textarea_field($doc['excerpt'] ?? ''),
                    'menu_order' => intval($doc['order'] ?? 0),
                ];
                $new_id = $post_id ? wp_update_post($postarr) : wp_insert_post($postarr);
                if (!$new_id || is_wp_error($new_id)) continue;
                $created_posts[$doc['slug']] = (int) $new_id;
                if (!empty($doc['terms']) && is_array($doc['terms'])) {
                    foreach (['doc_product', 'doc_category', 'doc_version'] as $taxonomy) {
                        if (!empty($doc['terms'][$taxonomy])) wp_set_object_terms($new_id, array_map('sanitize_title', (array) $doc['terms'][$taxonomy]), $taxonomy);
                    }
                }
                if (!empty($doc['status'])) update_post_meta($new_id, '_bd_docs_status', sanitize_key($doc['status']));
            }
            foreach ($payload['docs'] as $doc) {
                if (!empty($doc['slug']) && !empty($doc['parent']) && isset($created_posts[$doc['slug']], $created_posts[$doc['parent']])) {
                    wp_update_post(['ID' => $created_posts[$doc['slug']], 'post_parent' => $created_posts[$doc['parent']]]);
                }
            }
        }
        wp_safe_redirect(admin_url('edit.php?post_type=docs&page=bd-docs-import-export&imported=1'));
        exit;
    }
}
