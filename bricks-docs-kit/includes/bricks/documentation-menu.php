<?php
if (!defined('ABSPATH')) {
    exit;
}

class BD_Docs_Menu extends \Bricks\Element {
    public $category = 'docs-kit';
    public $name = 'bd-docs-menu';
    public $icon = 'ti-book';
    public $keywords = ['docs', 'documentation', 'menu', 'navigation'];

    public function get_label() {
        return esc_html__('Documentation Menu', 'bricks-docs-kit');
    }

    public function set_control_groups() {
        $this->control_groups['query'] = ['title' => esc_html__('Query', 'bricks-docs-kit')];
        $this->control_groups['display'] = ['title' => esc_html__('Display', 'bricks-docs-kit')];
        $this->control_groups['items'] = ['title' => esc_html__('Items', 'bricks-docs-kit')];
    }

    public function set_controls() {
        $this->controls['title'] = [
            'tab' => 'content',
            'label' => esc_html__('Title', 'bricks-docs-kit'),
            'type' => 'text',
            'default' => esc_html__('Documentation', 'bricks-docs-kit'),
        ];

        $this->controls['productMode'] = [
            'tab' => 'content',
            'group' => 'query',
            'label' => esc_html__('Product filter', 'bricks-docs-kit'),
            'type' => 'select',
            'options' => [
                'current' => esc_html__('Current doc product', 'bricks-docs-kit'),
                'all' => esc_html__('All products', 'bricks-docs-kit'),
                'specific' => esc_html__('Specific product slug', 'bricks-docs-kit'),
            ],
            'default' => 'current',
            'inline' => true,
        ];

        $this->controls['productSlug'] = [
            'tab' => 'content',
            'group' => 'query',
            'label' => esc_html__('Product slug', 'bricks-docs-kit'),
            'type' => 'text',
            'required' => ['productMode', '=', 'specific'],
        ];

        $this->controls['categorySlug'] = [
            'tab' => 'content',
            'group' => 'query',
            'label' => esc_html__('Category slug', 'bricks-docs-kit'),
            'type' => 'text',
            'placeholder' => esc_html__('Optional', 'bricks-docs-kit'),
        ];

        $this->controls['rootDoc'] = [
            'tab' => 'content',
            'group' => 'query',
            'label' => esc_html__('Root doc ID / slug', 'bricks-docs-kit'),
            'type' => 'text',
            'placeholder' => esc_html__('Optional parent doc for partial menu', 'bricks-docs-kit'),
        ];

        $this->controls['includeRootDoc'] = [
            'tab' => 'content',
            'group' => 'query',
            'label' => esc_html__('Include root doc item', 'bricks-docs-kit'),
            'type' => 'checkbox',
            'default' => true,
        ];

        $this->controls['maxDepth'] = [
            'tab' => 'content',
            'group' => 'query',
            'label' => esc_html__('Max depth', 'bricks-docs-kit'),
            'type' => 'number',
            'min' => 1,
            'max' => 6,
            'default' => 4,
            'inline' => true,
        ];

        $this->controls['showSearch'] = [
            'tab' => 'content',
            'group' => 'display',
            'label' => esc_html__('Show filter search', 'bricks-docs-kit'),
            'type' => 'checkbox',
            'default' => true,
        ];

        $this->controls['showExcerpts'] = [
            'tab' => 'content',
            'group' => 'display',
            'label' => esc_html__('Show top-level excerpts', 'bricks-docs-kit'),
            'type' => 'checkbox',
        ];

        $this->controls['itemTypography'] = [
            'tab' => 'content',
            'group' => 'items',
            'label' => esc_html__('Typography', 'bricks-docs-kit'),
            'type' => 'typography',
            'css' => [['property' => 'font', 'selector' => '.bd-docs-menu__link']],
        ];

        $this->controls['activeColor'] = [
            'tab' => 'content',
            'group' => 'items',
            'label' => esc_html__('Active color', 'bricks-docs-kit'),
            'type' => 'color',
            'css' => [['property' => 'color', 'selector' => '.bd-docs-menu__link.is-current']],
        ];

        $this->controls['activeBackground'] = [
            'tab' => 'content',
            'group' => 'items',
            'label' => esc_html__('Active background', 'bricks-docs-kit'),
            'type' => 'color',
            'css' => [['property' => 'background-color', 'selector' => '.bd-docs-menu__link.is-current']],
        ];

        $this->controls['itemPadding'] = [
            'tab' => 'content',
            'group' => 'items',
            'label' => esc_html__('Item padding', 'bricks-docs-kit'),
            'type' => 'spacing',
            'css' => [['property' => 'padding', 'selector' => '.bd-docs-menu__link']],
        ];
    }

    public function render() {
        if (!function_exists('bd_docs_get_menu_tree')) {
            return;
        }

        $settings = wp_parse_args($this->settings, [
            'title' => esc_html__('Documentation', 'bricks-docs-kit'),
            'showSearch' => true,
            'showExcerpts' => false,
            'includeRootDoc' => true,
        ]);

        $tree = bd_docs_get_menu_tree($settings);
        $this->set_attribute('_root', 'class', ['bd-docs-menu']);
        $output = '<nav ' . $this->render_attributes('_root') . ' aria-label="' . esc_attr__('Documentation navigation', 'bricks-docs-kit') . '">';

        if (!empty($settings['title'])) {
            $output .= '<div class="bd-docs-menu__title">' . esc_html($settings['title']) . '</div>';
        }

        if (!empty($settings['showSearch'])) {
            $output .= '<label class="bd-docs-menu__search"><span class="screen-reader-text">' . esc_html__('Filter documentation', 'bricks-docs-kit') . '</span><input type="search" placeholder="' . esc_attr__('Filter docs...', 'bricks-docs-kit') . '" data-bd-docs-filter></label>';
        }

        if (empty($tree['posts'])) {
            $output .= '<p class="bd-docs-menu__empty">' . esc_html__('No documentation pages found yet.', 'bricks-docs-kit') . '</p>';
        } else {
            $output .= $this->render_level($tree, 0, 1, !empty($settings['showExcerpts']));
        }

        $output .= '</nav>';
        echo $output;
    }

    private function render_level($tree, $parent_id, $depth, $show_excerpts) {
        if ($depth > $tree['max_depth'] || empty($tree['by_parent'][$parent_id])) {
            return '';
        }

        $output = '<ul class="bd-docs-menu__list bd-docs-menu__list--depth-' . (int) $depth . '">';
        foreach ($tree['by_parent'][$parent_id] as $post) {
            $is_current = (int) $post->ID === (int) $tree['current_id'];
            $is_ancestor = $tree['current_id'] ? in_array((int) $post->ID, array_map('intval', get_post_ancestors($tree['current_id'])), true) : false;
            $classes = ['bd-docs-menu__item'];
            if ($is_current) { $classes[] = 'is-current'; }
            if ($is_ancestor) { $classes[] = 'is-ancestor'; }

            $link_classes = ['bd-docs-menu__link'];
            if ($is_current) { $link_classes[] = 'is-current'; }
            if ($is_ancestor) { $link_classes[] = 'is-ancestor'; }

            $output .= '<li class="' . esc_attr(implode(' ', $classes)) . '">';
            $status = function_exists('bd_docs_get_status_label') ? bd_docs_get_status_label($post->ID) : '';
            $status_key = get_post_meta($post->ID, '_bd_docs_status', true);
            $status_style = function_exists('bd_docs_status_style_attr') ? bd_docs_status_style_attr($status_key) : '';
            $output .= '<a class="' . esc_attr(implode(' ', $link_classes)) . '" href="' . esc_url(get_permalink($post)) . '"><span>' . esc_html(get_the_title($post)) . '</span>';
            if ($status) $output .= '<em class="bd-docs-status bd-docs-status--' . esc_attr($status_key) . '"' . $status_style . '>' . esc_html($status) . '</em>';
            $output .= '</a>';

            if ($show_excerpts && $depth === 1 && has_excerpt($post)) {
                $output .= '<p class="bd-docs-menu__excerpt">' . esc_html(wp_strip_all_tags(get_the_excerpt($post))) . '</p>';
            }

            $output .= $this->render_level($tree, (int) $post->ID, $depth + 1, $show_excerpts);
            $output .= '</li>';
        }
        $output .= '</ul>';
        return $output;
    }
}
