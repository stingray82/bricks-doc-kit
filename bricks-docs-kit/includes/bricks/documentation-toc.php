<?php
if (!defined('ABSPATH')) exit;

class BD_Docs_TOC extends \Bricks\Element {
    public $category = 'docs-kit';
    public $name = 'bd-docs-toc';
    public $icon = 'ti-list';

    public function get_label() {
        return esc_html__('Documentation TOC', 'bricks-docs-kit');
    }

    public function set_control_groups() {
        $this->control_groups['query'] = ['title' => esc_html__('Headings', 'bricks-docs-kit')];
        $this->control_groups['behaviour'] = ['title' => esc_html__('Behaviour', 'bricks-docs-kit')];
        $this->control_groups['display'] = ['title' => esc_html__('Display', 'bricks-docs-kit')];
    }

    public function set_controls() {
        $this->controls['title'] = ['tab' => 'content', 'label' => esc_html__('Title', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('On this page', 'bricks-docs-kit')];
        $this->controls['contentSelector'] = ['tab' => 'content', 'group' => 'query', 'label' => esc_html__('Content selector', 'bricks-docs-kit'), 'type' => 'text', 'default' => '#brxe-6febef'];
        $this->controls['headingSelectors'] = ['tab' => 'content', 'group' => 'query', 'label' => esc_html__('Heading selectors', 'bricks-docs-kit'), 'type' => 'text', 'default' => 'h2,h3,h4'];
        $this->controls['ignoreSelector'] = ['tab' => 'content', 'group' => 'query', 'label' => esc_html__('Skip headings matching selector', 'bricks-docs-kit'), 'type' => 'text', 'placeholder' => '.skip-toc, .no-toc'];
        $this->controls['minHeadings'] = ['tab' => 'content', 'group' => 'query', 'label' => esc_html__('Minimum headings', 'bricks-docs-kit'), 'type' => 'number', 'default' => 2, 'min' => 1, 'max' => 20];
        $this->controls['autoId'] = ['tab' => 'content', 'group' => 'behaviour', 'label' => esc_html__('Auto-generate heading IDs', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
        $this->controls['autoIdMode'] = ['tab' => 'content', 'group' => 'behaviour', 'label' => esc_html__('Heading ID style', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['text' => 'Use heading text', 'prefix' => 'Use prefix + number'], 'default' => 'text', 'required' => ['autoId', '=', true]];
        $this->controls['idPrefix'] = ['tab' => 'content', 'group' => 'behaviour', 'label' => esc_html__('ID prefix', 'bricks-docs-kit'), 'type' => 'text', 'default' => 'doc-heading', 'required' => ['autoId', '=', true]];
        $this->controls['smoothScroll'] = ['tab' => 'content', 'group' => 'behaviour', 'label' => esc_html__('Smooth scroll', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
        $this->controls['smoothOffset'] = ['tab' => 'content', 'group' => 'behaviour', 'label' => esc_html__('Smooth scroll offset', 'bricks-docs-kit'), 'type' => 'number', 'default' => 0, 'min' => 0, 'max' => 600, 'required' => ['smoothScroll', '=', true]];
        $this->controls['collapseDepth'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Collapse below depth', 'bricks-docs-kit'), 'type' => 'number', 'default' => 0, 'min' => 0, 'max' => 6];
        $this->controls['listType'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('List style', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['text' => 'Text', 'counter' => 'Counter', 'border' => 'Border'], 'default' => 'text'];
        $this->controls['wrapperTag'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Wrapper tag', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['nav' => 'nav', 'aside' => 'aside', 'div' => 'div'], 'default' => 'nav'];
        $this->controls['compact'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Compact', 'bricks-docs-kit'), 'type' => 'checkbox'];
    }

    public function render() {
        $settings = wp_parse_args($this->settings, ['title' => 'On this page', 'contentSelector' => '#brxe-6febef', 'headingSelectors' => 'h2,h3,h4', 'ignoreSelector' => '', 'minHeadings' => 2, 'autoId' => true, 'autoIdMode' => 'text', 'idPrefix' => 'doc-heading', 'smoothScroll' => true, 'smoothOffset' => 0, 'collapseDepth' => 0, 'listType' => 'text', 'wrapperTag' => 'nav', 'compact' => false]);
        $classes = ['bd-docs-toc'];
        if (!empty($settings['compact'])) $classes[] = 'bd-docs-toc--compact';
        $classes[] = 'bd-docs-toc--' . sanitize_html_class($settings['listType']);
        $this->set_attribute('_root', 'class', $classes);
        $this->set_attribute('_root', 'data-content-selector', $settings['contentSelector']);
        $this->set_attribute('_root', 'data-heading-selectors', $settings['headingSelectors']);
        $this->set_attribute('_root', 'data-ignore-selector', $settings['ignoreSelector']);
        $this->set_attribute('_root', 'data-min-headings', (string) absint($settings['minHeadings']));
        $this->set_attribute('_root', 'data-auto-id', !empty($settings['autoId']) ? '1' : '0');
        $this->set_attribute('_root', 'data-auto-id-mode', $settings['autoIdMode']);
        $this->set_attribute('_root', 'data-id-prefix', $settings['idPrefix']);
        $this->set_attribute('_root', 'data-smooth-scroll', !empty($settings['smoothScroll']) ? '1' : '0');
        $this->set_attribute('_root', 'data-smooth-offset', (string) absint($settings['smoothOffset']));
        $this->set_attribute('_root', 'data-collapse-depth', (string) absint($settings['collapseDepth']));
        $this->set_attribute('_root', 'data-list-type', $settings['listType']);
        $tag = in_array($settings['wrapperTag'], ['nav', 'aside', 'div'], true) ? $settings['wrapperTag'] : 'nav';
        echo '<' . esc_attr($tag) . ' ' . $this->render_attributes('_root') . ' aria-label="' . esc_attr__('Table of contents', 'bricks-docs-kit') . '">';
        if (!empty($settings['title'])) echo '<div class="bd-docs-toc__title">' . esc_html($settings['title']) . '</div>';
        echo '<ol class="bd-docs-toc__list"></ol></' . esc_attr($tag) . '>';
    }
}
