<?php
if (!defined('ABSPATH')) exit;

class BD_Docs_Breadcrumbs extends \Bricks\Element {
    public $category = 'docs-kit';
    public $name = 'bd-docs-breadcrumbs';
    public $icon = 'ti-angle-right';

    public function get_label() {
        return esc_html__('Documentation Breadcrumbs', 'bricks-docs-kit');
    }

    public function set_controls() {
        $this->controls['homeLabel'] = ['tab' => 'content', 'label' => esc_html__('Docs hub label', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Docs', 'bricks-docs-kit')];
        $this->controls['separator'] = ['tab' => 'content', 'label' => esc_html__('Separator', 'bricks-docs-kit'), 'type' => 'text', 'default' => '/'];
        $this->controls['showProduct'] = ['tab' => 'content', 'label' => esc_html__('Show product', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
    }

    public function render() {
        if (!is_singular('docs')) return;
        $settings = wp_parse_args($this->settings, ['homeLabel' => 'Docs', 'separator' => '/', 'showProduct' => true]);
        $items = [];
        $archive = get_post_type_archive_link('docs');
        if ($archive) $items[] = ['label' => $settings['homeLabel'], 'url' => $archive];
        if (!empty($settings['showProduct'])) {
            $products = wp_get_post_terms(get_the_ID(), 'doc_product');
            if (!is_wp_error($products) && $products) {
                $items[] = ['label' => $products[0]->name, 'url' => get_term_link($products[0])];
            }
        }
        $ancestors = array_reverse(get_post_ancestors(get_the_ID()));
        foreach ($ancestors as $ancestor_id) {
            $items[] = ['label' => get_the_title($ancestor_id), 'url' => get_permalink($ancestor_id)];
        }
        $items[] = ['label' => get_the_title(), 'url' => ''];

        $this->set_attribute('_root', 'class', ['bd-docs-breadcrumbs']);
        echo '<nav ' . $this->render_attributes('_root') . ' aria-label="' . esc_attr__('Documentation breadcrumbs', 'bricks-docs-kit') . '">';
        foreach ($items as $index => $item) {
            if ($index > 0) echo '<span class="bd-docs-breadcrumbs__separator">' . esc_html($settings['separator']) . '</span>';
            if ($item['url']) {
                echo '<a href="' . esc_url($item['url']) . '">' . esc_html($item['label']) . '</a>';
            } else {
                echo '<span aria-current="page">' . esc_html($item['label']) . '</span>';
            }
        }
        echo '</nav>';
    }
}
