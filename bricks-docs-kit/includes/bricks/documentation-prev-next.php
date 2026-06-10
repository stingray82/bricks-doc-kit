<?php
if (!defined('ABSPATH')) exit;

class BD_Docs_Prev_Next extends \Bricks\Element {
    public $category = 'docs-kit';
    public $name = 'bd-docs-prev-next';
    public $icon = 'ti-exchange-vertical';

    public function get_label() {
        return esc_html__('Documentation Previous Next', 'bricks-docs-kit');
    }

    public function set_controls() {
        $this->controls['previousLabel'] = ['tab' => 'content', 'label' => esc_html__('Previous label', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Previous', 'bricks-docs-kit')];
        $this->controls['nextLabel'] = ['tab' => 'content', 'label' => esc_html__('Next label', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Next', 'bricks-docs-kit')];
    }

    public function render() {
        if (!is_singular('docs') || !function_exists('bd_docs_get_adjacent_docs')) return;
        $settings = wp_parse_args($this->settings, ['previousLabel' => 'Previous', 'nextLabel' => 'Next']);
        $adjacent = bd_docs_get_adjacent_docs(get_the_ID());
        if (!$adjacent['previous'] && !$adjacent['next']) return;

        $this->set_attribute('_root', 'class', ['bd-docs-prev-next']);
        echo '<nav ' . $this->render_attributes('_root') . ' aria-label="' . esc_attr__('Documentation previous and next links', 'bricks-docs-kit') . '">';
        echo $this->render_link($adjacent['previous'], 'previous', $settings['previousLabel']);
        echo $this->render_link($adjacent['next'], 'next', $settings['nextLabel']);
        echo '</nav>';
    }

    private function render_link($post, $direction, $label) {
        if (!$post) {
            return '<span class="bd-docs-prev-next__link bd-docs-prev-next__link--empty"></span>';
        }
        return '<a class="bd-docs-prev-next__link bd-docs-prev-next__link--' . esc_attr($direction) . '" href="' . esc_url(get_permalink($post)) . '"><span>' . esc_html($label) . '</span><strong>' . esc_html(get_the_title($post)) . '</strong></a>';
    }
}
