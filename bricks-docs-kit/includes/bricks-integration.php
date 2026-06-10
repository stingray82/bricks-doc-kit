<?php
if (!defined('ABSPATH')) exit;

final class BD_Docs_Bricks_Integration {
    public static function init() {
        add_filter('bricks/dynamic_tags_list', [__CLASS__, 'dynamic_tags']);
        add_filter('bricks/dynamic_data/render_tag', [__CLASS__, 'render_dynamic_tag'], 20, 3);
        add_filter('bricks/dynamic_data/render_content', [__CLASS__, 'render_dynamic_content'], 20, 3);
        add_filter('bricks/frontend/render_data', [__CLASS__, 'render_dynamic_content'], 20, 2);
        add_filter('bricks/conditions/groups', [__CLASS__, 'condition_groups']);
        add_filter('bricks/conditions/options', [__CLASS__, 'condition_options']);
        add_filter('bricks/conditions/result', [__CLASS__, 'condition_result'], 10, 3);
    }

    public static function dynamic_tags($tags) {
        $group = esc_html__('Docs Kit', 'bricks-docs-kit');
        $docs_tags = [
            ['name' => '{bd_doc_product}', 'label' => esc_html__('Doc product', 'bricks-docs-kit'), 'group' => $group],
            ['name' => '{bd_doc_product_slug}', 'label' => esc_html__('Doc product slug', 'bricks-docs-kit'), 'group' => $group],
            ['name' => '{bd_doc_category}', 'label' => esc_html__('Doc category', 'bricks-docs-kit'), 'group' => $group],
            ['name' => '{bd_doc_category_slug}', 'label' => esc_html__('Doc category slug', 'bricks-docs-kit'), 'group' => $group],
            ['name' => '{bd_doc_version}', 'label' => esc_html__('Doc version', 'bricks-docs-kit'), 'group' => $group],
            ['name' => '{bd_doc_status}', 'label' => esc_html__('Doc status label', 'bricks-docs-kit'), 'group' => $group],
            ['name' => '{bd_doc_status_key}', 'label' => esc_html__('Doc status key', 'bricks-docs-kit'), 'group' => $group],
            ['name' => '{bd_doc_parent}', 'label' => esc_html__('Doc parent title', 'bricks-docs-kit'), 'group' => $group],
        ];

        return array_merge($tags, $docs_tags);
    }

    public static function render_dynamic_tag($tag, $post, $context = 'text') {
        if (!is_string($tag) || strpos($tag, 'bd_doc_') === false) return $tag;
        $clean = trim($tag, '{}');
        $post_id = is_object($post) && !empty($post->ID) ? (int) $post->ID : get_the_ID();
        if (!$post_id || get_post_type($post_id) !== 'docs') return '';

        switch ($clean) {
            case 'bd_doc_product':
                return self::term_value($post_id, 'doc_product', 'name');
            case 'bd_doc_product_slug':
                return self::term_value($post_id, 'doc_product', 'slug');
            case 'bd_doc_category':
                return self::term_value($post_id, 'doc_category', 'name');
            case 'bd_doc_category_slug':
                return self::term_value($post_id, 'doc_category', 'slug');
            case 'bd_doc_version':
                return self::term_value($post_id, 'doc_version', 'name');
            case 'bd_doc_status':
                return function_exists('bd_docs_get_status_label') ? bd_docs_get_status_label($post_id) : '';
            case 'bd_doc_status_key':
                return get_post_meta($post_id, '_bd_docs_status', true);
            case 'bd_doc_parent':
                $parent = wp_get_post_parent_id($post_id);
                return $parent ? get_the_title($parent) : '';
        }

        return $tag;
    }

    public static function render_dynamic_content($content, $post, $context = 'text') {
        if (!is_string($content) || strpos($content, '{bd_doc_') === false) return $content;
        return preg_replace_callback('/\{bd_doc_[a-z_]+\}/', function($matches) use ($post, $context) {
            return self::render_dynamic_tag($matches[0], $post, $context);
        }, $content);
    }

    public static function condition_groups($groups) {
        $groups[] = ['name' => 'docs-kit', 'label' => esc_html__('Docs Kit', 'bricks-docs-kit')];
        return $groups;
    }

    public static function condition_options($options) {
        $is_options = ['==' => esc_html__('is', 'bricks-docs-kit'), '!=' => esc_html__('is not', 'bricks-docs-kit')];
        $options[] = ['key' => 'bd_doc_product', 'group' => 'docs-kit', 'label' => esc_html__('Doc product', 'bricks-docs-kit'), 'compare' => ['type' => 'select', 'options' => $is_options], 'value' => ['type' => 'select', 'options' => self::term_options('doc_product'), 'multiple' => true]];
        $options[] = ['key' => 'bd_doc_category', 'group' => 'docs-kit', 'label' => esc_html__('Doc category', 'bricks-docs-kit'), 'compare' => ['type' => 'select', 'options' => $is_options], 'value' => ['type' => 'select', 'options' => self::term_options('doc_category'), 'multiple' => true]];
        $options[] = ['key' => 'bd_doc_version', 'group' => 'docs-kit', 'label' => esc_html__('Doc version', 'bricks-docs-kit'), 'compare' => ['type' => 'select', 'options' => $is_options], 'value' => ['type' => 'select', 'options' => self::term_options('doc_version'), 'multiple' => true]];
        $options[] = ['key' => 'bd_doc_status', 'group' => 'docs-kit', 'label' => esc_html__('Doc status', 'bricks-docs-kit'), 'compare' => ['type' => 'select', 'options' => $is_options], 'value' => ['type' => 'select', 'options' => function_exists('bd_docs_status_options') ? bd_docs_status_options() : [], 'multiple' => true]];
        $options[] = ['key' => 'bd_is_docs_context', 'group' => 'docs-kit', 'label' => esc_html__('Is docs context', 'bricks-docs-kit'), 'compare' => ['type' => 'select', 'options' => $is_options], 'value' => ['type' => 'select', 'options' => ['1' => esc_html__('Yes', 'bricks-docs-kit'), '0' => esc_html__('No', 'bricks-docs-kit')]]];
        return $options;
    }

    public static function condition_result($render_set, $key, $condition) {
        if (strpos((string) $key, 'bd_') !== 0) return $render_set;
        $compare = $condition['compare'] ?? '==';
        $required = (array) ($condition['value'] ?? []);
        $post_id = get_the_ID();

        if ($key === 'bd_is_docs_context') {
            $actual = (is_singular('docs') || is_post_type_archive('docs') || is_tax(['doc_product', 'doc_category', 'doc_version'])) ? '1' : '0';
            return $compare === '!=' ? $actual !== (string) ($required[0] ?? '1') : $actual === (string) ($required[0] ?? '1');
        }

        if (!$post_id || get_post_type($post_id) !== 'docs') return $compare === '!=';
        $actual = [];
        if ($key === 'bd_doc_product') $actual = wp_get_post_terms($post_id, 'doc_product', ['fields' => 'slugs']);
        if ($key === 'bd_doc_category') $actual = wp_get_post_terms($post_id, 'doc_category', ['fields' => 'slugs']);
        if ($key === 'bd_doc_version') $actual = wp_get_post_terms($post_id, 'doc_version', ['fields' => 'slugs']);
        if ($key === 'bd_doc_status') $actual = [get_post_meta($post_id, '_bd_docs_status', true)];
        $actual = is_wp_error($actual) ? [] : array_filter((array) $actual);
        $has_match = count(array_intersect($actual, array_map('sanitize_title', $required))) > 0;
        return $compare === '!=' ? !$has_match : $has_match;
    }

    private static function term_value($post_id, $taxonomy, $field) {
        $terms = wp_get_post_terms($post_id, $taxonomy);
        if (is_wp_error($terms) || !$terms) return '';
        return $terms[0]->{$field} ?? '';
    }

    private static function term_options($taxonomy) {
        $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
        if (is_wp_error($terms)) return [];
        $options = [];
        foreach ($terms as $term) $options[$term->slug] = $term->name;
        return $options;
    }
}
