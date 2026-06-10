<?php
if (!defined('ABSPATH')) exit;

class BD_Docs_Search extends \Bricks\Element {
    public $category = 'docs-kit';
    public $name = 'bd-docs-search';
    public $icon = 'ti-search';

    public function get_label() {
        return esc_html__('Documentation Search', 'bricks-docs-kit');
    }

    public function set_controls() {
        $this->controls['placeholder'] = ['tab' => 'content', 'label' => esc_html__('Placeholder', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Search documentation...', 'bricks-docs-kit')];
        $this->controls['scope'] = ['tab' => 'content', 'label' => esc_html__('Scope', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['current' => 'Current product', 'global' => 'Global docs'], 'default' => 'current'];
        $this->controls['showProductFilter'] = ['tab' => 'content', 'label' => esc_html__('Show product filter', 'bricks-docs-kit'), 'type' => 'checkbox'];
        $this->controls['showCategoryFilter'] = ['tab' => 'content', 'label' => esc_html__('Show category filter', 'bricks-docs-kit'), 'type' => 'checkbox'];
        $this->controls['buttonText'] = ['tab' => 'content', 'label' => esc_html__('Button text', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Search', 'bricks-docs-kit')];
    }

    public function render() {
        $settings = wp_parse_args($this->settings, ['placeholder' => 'Search documentation...', 'scope' => 'current', 'showProductFilter' => false, 'showCategoryFilter' => false, 'buttonText' => 'Search']);
        $this->set_attribute('_root', 'class', ['bd-docs-search']);
        echo '<form ' . $this->render_attributes('_root') . ' role="search" method="get" action="' . esc_url(home_url('/')) . '">';
        echo '<input type="hidden" name="post_type" value="docs">';
        if ($settings['scope'] === 'current') {
            if (is_singular('docs')) {
                $terms = wp_get_post_terms(get_the_ID(), 'doc_product');
                if (!is_wp_error($terms) && $terms) echo '<input type="hidden" name="doc_product" value="' . esc_attr($terms[0]->slug) . '">';
            } elseif (is_tax('doc_product')) {
                $term = get_queried_object();
                if ($term && !is_wp_error($term)) echo '<input type="hidden" name="doc_product" value="' . esc_attr($term->slug) . '">';
            }
        }
        echo '<input class="bd-docs-search__input" type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr($settings['placeholder']) . '">';
        if (!empty($settings['showProductFilter'])) $this->dropdown('doc_product', __('All products', 'bricks-docs-kit'));
        if (!empty($settings['showCategoryFilter'])) $this->dropdown('doc_category', __('All categories', 'bricks-docs-kit'));
        echo '<button class="bd-docs-search__button" type="submit">' . esc_html($settings['buttonText']) . '</button>';
        echo '</form>';
    }

    private function dropdown($taxonomy, $label) {
        $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
        if (is_wp_error($terms) || !$terms) return;
        echo '<select class="bd-docs-search__select" name="' . esc_attr($taxonomy) . '"><option value="">' . esc_html($label) . '</option>';
        foreach ($terms as $term) echo '<option value="' . esc_attr($term->slug) . '">' . esc_html($term->name) . '</option>';
        echo '</select>';
    }
}
