<?php
if (!defined('ABSPATH')) exit;

class BD_Docs_Version_Switcher extends \Bricks\Element {
    public $category = 'docs-kit';
    public $name = 'bd-docs-version-switcher';
    public $icon = 'ti-layers';

    public function get_label() {
        return esc_html__('Documentation Version Switcher', 'bricks-docs-kit');
    }

    public function set_controls() {
        $this->controls['label'] = ['tab' => 'content', 'label' => esc_html__('Label', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Version', 'bricks-docs-kit')];
        $this->controls['showEmpty'] = ['tab' => 'content', 'label' => esc_html__('Show empty versions', 'bricks-docs-kit'), 'type' => 'checkbox'];
    }

    public function render() {
        $settings = wp_parse_args($this->settings, ['label' => 'Version', 'showEmpty' => false]);
        $terms = get_terms(['taxonomy' => 'doc_version', 'hide_empty' => empty($settings['showEmpty'])]);
        if (is_wp_error($terms) || !$terms) return;
        $current = is_singular('docs') ? wp_get_post_terms(get_the_ID(), 'doc_version', ['fields' => 'ids']) : [];
        $this->set_attribute('_root', 'class', ['bd-docs-version-switcher']);
        echo '<div ' . $this->render_attributes('_root') . '><span>' . esc_html($settings['label']) . '</span><select onchange="if(this.value) window.location.href=this.value">';
        foreach ($terms as $term) {
            $url = get_term_link($term);
            if (is_wp_error($url)) continue;
            echo '<option value="' . esc_url($url) . '" ' . selected(in_array((int) $term->term_id, array_map('intval', $current), true), true, false) . '>' . esc_html($term->name) . '</option>';
        }
        echo '</select></div>';
    }
}
