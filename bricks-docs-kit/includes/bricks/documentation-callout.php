<?php
if (!defined('ABSPATH')) exit;

class BD_Docs_Callout extends \Bricks\Element {
    public $category = 'docs-kit';
    public $name = 'bd-docs-callout';
    public $icon = 'ti-announcement';
    public $keywords = ['docs', 'callout', 'admonition', 'note', 'warning'];

    public function get_label() {
        return esc_html__('Documentation Callout', 'bricks-docs-kit');
    }

    public function set_control_groups() {
        $this->control_groups['content'] = ['title' => esc_html__('Content', 'bricks-docs-kit')];
        $this->control_groups['style'] = ['title' => esc_html__('Style', 'bricks-docs-kit')];
    }

    public function set_controls() {
        $this->controls['type'] = [
            'tab' => 'content',
            'group' => 'content',
            'label' => esc_html__('Type', 'bricks-docs-kit'),
            'type' => 'select',
            'options' => [
                'note' => esc_html__('Note', 'bricks-docs-kit'),
                'tip' => esc_html__('Tip', 'bricks-docs-kit'),
                'warning' => esc_html__('Warning', 'bricks-docs-kit'),
                'deprecated' => esc_html__('Deprecated', 'bricks-docs-kit'),
                'api' => esc_html__('API caveat', 'bricks-docs-kit'),
            ],
            'default' => 'note',
        ];
        $this->controls['title'] = ['tab' => 'content', 'group' => 'content', 'label' => esc_html__('Title', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Note', 'bricks-docs-kit')];
        $this->controls['content'] = ['tab' => 'content', 'group' => 'content', 'label' => esc_html__('Content', 'bricks-docs-kit'), 'type' => 'textarea', 'default' => esc_html__('Add supporting documentation guidance here.', 'bricks-docs-kit')];
        $this->controls['iconText'] = ['tab' => 'content', 'group' => 'content', 'label' => esc_html__('Icon text', 'bricks-docs-kit'), 'type' => 'text', 'default' => '!'];
        $this->controls['showIcon'] = ['tab' => 'content', 'group' => 'content', 'label' => esc_html__('Show icon', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
        $this->controls['background'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Background', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => 'background-color', 'selector' => '.bd-docs-callout']]];
        $this->controls['borderColor'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Border colour', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => 'border-color', 'selector' => '.bd-docs-callout']]];
        $this->controls['textColor'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Text colour', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => 'color', 'selector' => '.bd-docs-callout']]];
    }

    public function render() {
        $settings = wp_parse_args($this->settings, [
            'type' => 'note',
            'title' => __('Note', 'bricks-docs-kit'),
            'content' => __('Add supporting documentation guidance here.', 'bricks-docs-kit'),
            'iconText' => '!',
            'showIcon' => true,
        ]);

        $type = sanitize_html_class($settings['type']);
        $this->set_attribute('_root', 'class', ['bd-docs-callout', 'bd-docs-callout--' . $type]);

        echo '<aside ' . $this->render_attributes('_root') . '>';
        if (!empty($settings['showIcon'])) {
            echo '<span class="bd-docs-callout__icon" aria-hidden="true">' . esc_html($settings['iconText']) . '</span>';
        }
        echo '<div class="bd-docs-callout__body">';
        if (!empty($settings['title'])) {
            echo '<strong class="bd-docs-callout__title">' . esc_html($settings['title']) . '</strong>';
        }
        if (!empty($settings['content'])) {
            echo '<div class="bd-docs-callout__content">' . wp_kses_post(wpautop($settings['content'])) . '</div>';
        }
        echo '</div></aside>';
    }
}
