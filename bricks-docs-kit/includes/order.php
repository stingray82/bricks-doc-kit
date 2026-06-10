<?php
if (!defined('ABSPATH')) exit;

final class BD_Docs_Order {
    public static function init() {
        add_action('admin_menu', [__CLASS__, 'admin_menu']);
        add_action('admin_post_bd_docs_save_order', [__CLASS__, 'handle_save']);
    }

    public static function admin_menu() {
        add_submenu_page('edit.php?post_type=docs', __('Docs Order', 'bricks-docs-kit'), __('Docs Order', 'bricks-docs-kit'), 'edit_posts', 'bd-docs-order', [__CLASS__, 'render_page']);
    }

    public static function render_page() {
        $products = get_terms(['taxonomy' => 'doc_product', 'hide_empty' => false]);
        $product_id = isset($_GET['product']) ? absint($_GET['product']) : 0;
        if (!$product_id && !is_wp_error($products) && $products) {
            $product_id = (int) $products[0]->term_id;
        }
        $docs = self::get_docs($product_id);
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Documentation Order', 'bricks-docs-kit'); ?></h1>
            <p><?php esc_html_e('Set manual order and parent relationships. Documentation menus and previous/next links follow this order.', 'bricks-docs-kit'); ?></p>
            <form method="get" style="margin-bottom:16px;">
                <input type="hidden" name="post_type" value="docs">
                <input type="hidden" name="page" value="bd-docs-order">
                <label for="bd-docs-product-filter"><?php esc_html_e('Product', 'bricks-docs-kit'); ?></label>
                <select id="bd-docs-product-filter" name="product" onchange="this.form.submit()">
                    <?php if (!is_wp_error($products)) foreach ($products as $product) : ?>
                        <option value="<?php echo esc_attr($product->term_id); ?>" <?php selected($product_id, $product->term_id); ?>><?php echo esc_html($product->name); ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('bd_docs_save_order'); ?>
                <input type="hidden" name="action" value="bd_docs_save_order">
                <input type="hidden" name="product" value="<?php echo esc_attr($product_id); ?>">
                <table class="widefat striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Doc', 'bricks-docs-kit'); ?></th>
                            <th style="width:120px"><?php esc_html_e('Order', 'bricks-docs-kit'); ?></th>
                            <th style="width:280px"><?php esc_html_e('Parent', 'bricks-docs-kit'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($docs as $doc) : ?>
                        <tr>
                            <td>
                                <strong><?php echo esc_html(get_the_title($doc)); ?></strong><br>
                                <a href="<?php echo esc_url(get_permalink($doc)); ?>" target="_blank"><?php echo esc_html(get_permalink($doc)); ?></a>
                            </td>
                            <td><input type="number" name="docs[<?php echo esc_attr($doc->ID); ?>][menu_order]" value="<?php echo esc_attr($doc->menu_order); ?>" class="small-text"></td>
                            <td>
                                <select name="docs[<?php echo esc_attr($doc->ID); ?>][post_parent]">
                                    <option value="0"><?php esc_html_e('No parent', 'bricks-docs-kit'); ?></option>
                                    <?php foreach ($docs as $candidate) : if ($candidate->ID === $doc->ID) continue; ?>
                                        <option value="<?php echo esc_attr($candidate->ID); ?>" <?php selected($doc->post_parent, $candidate->ID); ?>><?php echo esc_html(get_the_title($candidate)); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php submit_button(__('Save documentation order', 'bricks-docs-kit')); ?>
            </form>
        </div>
        <?php
    }

    private static function get_docs($product_id) {
        $args = [
            'post_type' => 'docs',
            'post_status' => ['publish', 'draft', 'private'],
            'posts_per_page' => -1,
            'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
            'order' => 'ASC',
        ];
        if ($product_id) {
            $args['tax_query'] = [['taxonomy' => 'doc_product', 'field' => 'term_id', 'terms' => [$product_id]]];
        }
        return get_posts($args);
    }

    public static function handle_save() {
        if (!current_user_can('edit_posts') || !check_admin_referer('bd_docs_save_order')) {
            wp_die(__('Not allowed.', 'bricks-docs-kit'));
        }
        $product = isset($_POST['product']) ? absint($_POST['product']) : 0;
        $docs = isset($_POST['docs']) && is_array($_POST['docs']) ? wp_unslash($_POST['docs']) : [];
        foreach ($docs as $post_id => $payload) {
            $post_id = absint($post_id);
            if (!$post_id || !current_user_can('edit_post', $post_id)) continue;
            $parent = isset($payload['post_parent']) ? absint($payload['post_parent']) : 0;
            if ($parent === $post_id || ($parent && in_array($post_id, get_post_ancestors($parent), true))) {
                $parent = 0;
            }
            wp_update_post([
                'ID' => $post_id,
                'menu_order' => isset($payload['menu_order']) ? intval($payload['menu_order']) : 0,
                'post_parent' => $parent,
            ]);
        }
        wp_safe_redirect(admin_url('edit.php?post_type=docs&page=bd-docs-order&product=' . $product . '&updated=1'));
        exit;
    }
}
