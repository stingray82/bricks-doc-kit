<?php
if (!defined('ABSPATH')) exit;

class BD_Docs_Overview extends \Bricks\Element {
    public $category = 'docs-kit';
    public $name = 'bd-docs-overview';
    public $icon = 'ti-layout-grid3';
    public $keywords = ['docs', 'documentation', 'products', 'archive'];

    public function get_label() { return esc_html__('Documentation Overview', 'bricks-docs-kit'); }

    public function set_control_groups() {
        $this->control_groups['display'] = ['title' => esc_html__('Display', 'bricks-docs-kit')];
        $this->control_groups['cards'] = ['title' => esc_html__('Cards', 'bricks-docs-kit')];
    }

    public function set_controls() {
        $this->controls['title'] = ['tab' => 'content', 'label' => esc_html__('Title', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Documentation', 'bricks-docs-kit')];
        $this->controls['intro'] = ['tab' => 'content', 'label' => esc_html__('Intro', 'bricks-docs-kit'), 'type' => 'textarea', 'default' => esc_html__('Choose a product to view setup guides, API references, release help, and troubleshooting notes.', 'bricks-docs-kit')];
        $this->controls['eyebrow'] = ['tab' => 'content', 'label' => esc_html__('Eyebrow', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Docs hub', 'bricks-docs-kit')];
        $this->controls['ctaText'] = ['tab' => 'content', 'label' => esc_html__('CTA text', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Open docs', 'bricks-docs-kit')];
        $this->controls['limit'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Product limit', 'bricks-docs-kit'), 'type' => 'number', 'min' => 1, 'max' => 24, 'default' => 12, 'inline' => true];
        $this->controls['showDocs'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Show starter links', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
        $this->controls['showSearch'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Show search', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
        $this->controls['showImages'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Show product images', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
        $this->controls['cardLayout'] = ['tab' => 'content', 'group' => 'cards', 'label' => esc_html__('Card layout', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['image-top' => 'Image top', 'compact' => 'Compact'], 'default' => 'image-top'];
        $this->controls['columns'] = ['tab' => 'content', 'group' => 'cards', 'label' => esc_html__('Columns', 'bricks-docs-kit'), 'type' => 'number', 'min' => 1, 'max' => 4, 'default' => 3, 'inline' => true, 'css' => [['property' => '--bd-docs-overview-columns', 'selector' => '.bd-docs-overview__grid']]];
        $this->controls['cardBackground'] = ['tab' => 'content', 'group' => 'cards', 'label' => esc_html__('Card background', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => 'background-color', 'selector' => '.bd-docs-product-card']]];
        $this->controls['cardBorder'] = ['tab' => 'content', 'group' => 'cards', 'label' => esc_html__('Card border', 'bricks-docs-kit'), 'type' => 'border', 'css' => [['property' => 'border', 'selector' => '.bd-docs-product-card']]];
        $this->controls['titleTypography'] = ['tab' => 'content', 'group' => 'cards', 'label' => esc_html__('Card title typography', 'bricks-docs-kit'), 'type' => 'typography', 'css' => [['property' => 'font', 'selector' => '.bd-docs-product-card__title']]];
    }

    public function render() {
        $settings = wp_parse_args($this->settings, ['title' => 'Documentation', 'intro' => '', 'eyebrow' => 'Docs hub', 'ctaText' => 'Open docs', 'limit' => 12, 'showDocs' => true, 'showSearch' => true, 'showImages' => true, 'cardLayout' => 'image-top']);
        $is_filtered = $this->is_filtered_request();
        $products = function_exists('bd_docs_get_products_overview') ? bd_docs_get_products_overview((int) $settings['limit']) : [];
        $this->set_attribute('_root', 'class', ['bd-docs-overview', 'bd-docs-overview--' . sanitize_html_class($settings['cardLayout'])]);
        $output = '<section ' . $this->render_attributes('_root') . '>';
        $output .= '<div class="bd-docs-overview__header">';
        if (!empty($settings['eyebrow'])) $output .= '<p class="bd-docs-overview__eyebrow">' . esc_html($settings['eyebrow']) . '</p>';
        $output .= '<h1>' . esc_html($settings['title']) . '</h1>';
        if (!empty($settings['intro'])) $output .= '<p>' . esc_html($settings['intro']) . '</p>';
        if (!empty($settings['showSearch'])) {
            $output .= '<form class="bd-docs-search bd-docs-overview__search" role="search" method="get" action="' . esc_url(home_url('/')) . '">';
            $output .= '<input type="hidden" name="post_type" value="docs">';
            if (is_tax('doc_product')) {
                $queried = get_queried_object();
                if ($queried && !is_wp_error($queried)) $output .= '<input type="hidden" name="doc_product" value="' . esc_attr($queried->slug) . '">';
            }
            $output .= '<input class="bd-docs-search__input" type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr__('Search documentation...', 'bricks-docs-kit') . '">';
            if (!is_tax('doc_product')) $output .= $this->render_dropdown('doc_product', __('All products', 'bricks-docs-kit'), isset($_GET['doc_product']) ? sanitize_title(wp_unslash($_GET['doc_product'])) : '');
            $output .= $this->render_dropdown('doc_category', __('All categories', 'bricks-docs-kit'), isset($_GET['doc_category']) ? sanitize_title(wp_unslash($_GET['doc_category'])) : '');
            $output .= $this->render_dropdown('doc_version', __('All versions', 'bricks-docs-kit'), isset($_GET['doc_version']) ? sanitize_title(wp_unslash($_GET['doc_version'])) : '');
            $output .= '<button class="bd-docs-search__button" type="submit">' . esc_html__('Search', 'bricks-docs-kit') . '</button></form>';
        }
        $output .= '</div><div class="bd-docs-overview__grid">';
        if ($is_filtered) {
            $output .= $this->render_doc_results();
            $output .= '</div></section>';
            echo $output;
            return;
        }
        if (!$products) {
            $output .= '<p class="bd-docs-menu__empty">' . esc_html__('No documentation products found yet.', 'bricks-docs-kit') . '</p>';
        }
        foreach ($products as $product) {
            $term = $product['term'];
            $style = $product['accent'] ? ' style="--bd-docs-product-accent:' . esc_attr($product['accent']) . '"' : '';
            $output .= '<article class="bd-docs-product-card"' . $style . '>';
            if (!empty($settings['showImages']) && $product['image']) $output .= '<a class="bd-docs-product-card__media" href="' . esc_url($product['first_url']) . '"><img src="' . esc_url($product['image']) . '" alt="' . esc_attr($term->name) . '"></a>';
            $output .= '<div class="bd-docs-product-card__body"><div class="bd-docs-product-card__meta"><span>' . esc_html($term->count) . ' docs</span></div>';
            $output .= '<h2 class="bd-docs-product-card__title"><a href="' . esc_url($product['first_url']) . '">' . esc_html($term->name) . '</a></h2>';
            if ($product['excerpt']) $output .= '<p class="bd-docs-product-card__excerpt">' . esc_html($product['excerpt']) . '</p>';
            if (!empty($settings['showDocs']) && $product['docs']) {
                $output .= '<ul class="bd-docs-product-card__links">';
                foreach ($product['docs'] as $doc) {
                    $status = function_exists('bd_docs_get_status_label') ? bd_docs_get_status_label($doc->ID) : '';
                    $status_key = get_post_meta($doc->ID, '_bd_docs_status', true);
                    $status_style = function_exists('bd_docs_status_style_attr') ? bd_docs_status_style_attr($status_key) : '';
                    $output .= '<li><a href="' . esc_url(get_permalink($doc)) . '">' . esc_html(get_the_title($doc));
                    if ($status) $output .= '<em class="bd-docs-status bd-docs-status--' . esc_attr($status_key) . '"' . $status_style . '>' . esc_html($status) . '</em>';
                    $output .= '</a></li>';
                }
                $output .= '</ul>';
            }
            $output .= '<a class="bd-docs-product-card__cta" href="' . esc_url($product['first_url']) . '">' . esc_html($settings['ctaText']) . '</a>';
            $output .= '</div></article>';
        }
        $output .= '</div></section>';
        echo $output;
    }

    private function render_dropdown($taxonomy, $label, $selected = '') {
        $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
        if (is_wp_error($terms) || !$terms) return '';
        $output = '<select class="bd-docs-search__select" name="' . esc_attr($taxonomy) . '"><option value="">' . esc_html($label) . '</option>';
        foreach ($terms as $term) $output .= '<option value="' . esc_attr($term->slug) . '" ' . selected($selected, $term->slug, false) . '>' . esc_html($term->name) . '</option>';
        return $output . '</select>';
    }

    private function is_filtered_request() {
        return is_search() || !empty($_GET['s']) || !empty($_GET['doc_product']) || !empty($_GET['doc_category']) || !empty($_GET['doc_version']);
    }

    private function render_doc_results() {
        $tax_query = [];
        foreach (['doc_product', 'doc_category', 'doc_version'] as $taxonomy) {
            if (!empty($_GET[$taxonomy])) {
                $tax_query[] = ['taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => [sanitize_title(wp_unslash($_GET[$taxonomy]))]];
            }
        }
        $args = [
            'post_type' => 'docs',
            'post_status' => 'publish',
            'posts_per_page' => 24,
            'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
        ];
        if (get_search_query()) $args['s'] = get_search_query();
        if ($tax_query) $args['tax_query'] = count($tax_query) > 1 ? array_merge(['relation' => 'AND'], $tax_query) : $tax_query;
        $docs = get_posts($args);
        if (!$docs) return '<p class="bd-docs-menu__empty">' . esc_html__('No matching docs found.', 'bricks-docs-kit') . '</p>';
        $output = '';
        foreach ($docs as $doc) {
            $status = function_exists('bd_docs_get_status_label') ? bd_docs_get_status_label($doc->ID) : '';
            $status_key = get_post_meta($doc->ID, '_bd_docs_status', true);
            $status_style = function_exists('bd_docs_status_style_attr') ? bd_docs_status_style_attr($status_key) : '';
            $product = wp_get_post_terms($doc->ID, 'doc_product');
            $output .= '<article class="bd-docs-product-card bd-docs-result-card"><div class="bd-docs-product-card__body">';
            if (!is_wp_error($product) && $product) $output .= '<div class="bd-docs-product-card__meta"><span>' . esc_html($product[0]->name) . '</span></div>';
            $output .= '<h2 class="bd-docs-product-card__title"><a href="' . esc_url(get_permalink($doc)) . '">' . esc_html(get_the_title($doc)) . '</a>';
            if ($status) $output .= '<em class="bd-docs-status bd-docs-status--' . esc_attr($status_key) . '"' . $status_style . '>' . esc_html($status) . '</em>';
            $output .= '</h2>';
            if (has_excerpt($doc)) $output .= '<p class="bd-docs-product-card__excerpt">' . esc_html(get_the_excerpt($doc)) . '</p>';
            $output .= '<a class="bd-docs-product-card__cta" href="' . esc_url(get_permalink($doc)) . '">' . esc_html__('Read article', 'bricks-docs-kit') . '</a></div></article>';
        }
        return $output;
    }
}
