<?php
if (!defined('ABSPATH')) exit;

class BD_Docs_Share extends \Bricks\Element {
    public $category = 'docs-kit';
    public $name = 'bd-docs-share';
    public $icon = 'ti-share';
    public $keywords = ['docs', 'share', 'link', 'social'];

    public function get_label() {
        return esc_html__('Documentation Link / Share', 'bricks-docs-kit');
    }

    public function set_control_groups() {
        $this->control_groups['items'] = ['title' => esc_html__('Share items', 'bricks-docs-kit')];
        $this->control_groups['display'] = ['title' => esc_html__('Display', 'bricks-docs-kit')];
        $this->control_groups['links'] = ['title' => esc_html__('Links & message', 'bricks-docs-kit')];
        $this->control_groups['style'] = ['title' => esc_html__('Style', 'bricks-docs-kit')];
    }

    public function set_controls() {
        $this->controls['label'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Label', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Share this doc', 'bricks-docs-kit')];
        $this->controls['showLabel'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Show label', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
        $this->controls['layout'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Layout', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['row' => 'Row', 'column' => 'Column'], 'default' => 'row'];
        $this->controls['buttonStyle'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Button style', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['solid' => 'Solid', 'outline' => 'Outline', 'plain' => 'Plain'], 'default' => 'solid'];
        $this->controls['showText'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Show item text', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
        $this->controls['showIcons'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Show icons', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => true];
        $this->controls['align'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Alignment', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right'], 'default' => 'left'];
        $this->controls['mobileFullWidth'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Full-width buttons on mobile', 'bricks-docs-kit'), 'type' => 'checkbox', 'default' => false];
        $this->controls['copiedText'] = ['tab' => 'content', 'group' => 'display', 'label' => esc_html__('Copied text', 'bricks-docs-kit'), 'type' => 'text', 'default' => esc_html__('Copied', 'bricks-docs-kit')];

        $this->controls['shareTitle'] = ['tab' => 'content', 'group' => 'links', 'label' => esc_html__('Share title template', 'bricks-docs-kit'), 'type' => 'text', 'placeholder' => '{title}'];
        $this->controls['shareMessage'] = ['tab' => 'content', 'group' => 'links', 'label' => esc_html__('Share message template', 'bricks-docs-kit'), 'type' => 'textarea', 'placeholder' => '{title} {url}'];
        $this->controls['globalTarget'] = ['tab' => 'content', 'group' => 'links', 'label' => esc_html__('Default target', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['_blank' => 'New tab', '_self' => 'Same tab'], 'default' => '_blank'];
        $this->controls['relPreset'] = ['tab' => 'content', 'group' => 'links', 'label' => esc_html__('Default rel', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['noopener' => 'noopener', 'nofollow' => 'nofollow noopener', 'sponsored' => 'sponsored noopener', 'custom' => 'Custom'], 'default' => 'noopener'];
        $this->controls['relCustom'] = ['tab' => 'content', 'group' => 'links', 'label' => esc_html__('Custom rel', 'bricks-docs-kit'), 'type' => 'text', 'placeholder' => 'nofollow noopener'];

        $this->controls['items'] = [
            'tab' => 'content',
            'group' => 'items',
            'label' => esc_html__('Items', 'bricks-docs-kit'),
            'type' => 'repeater',
            'titleProperty' => 'label',
            'fields' => [
                'type' => [
                    'label' => esc_html__('Type', 'bricks-docs-kit'),
                    'type' => 'select',
                    'options' => self::item_type_options(),
                    'default' => 'copy',
                ],
                'label' => ['label' => esc_html__('Label', 'bricks-docs-kit'), 'type' => 'text'],
                'icon' => ['label' => esc_html__('Icon', 'bricks-docs-kit'), 'type' => 'icon'],
                'iconImage' => ['label' => esc_html__('Icon image/SVG', 'bricks-docs-kit'), 'type' => 'image'],
                'iconText' => ['label' => esc_html__('Icon text fallback', 'bricks-docs-kit'), 'type' => 'text'],
                'customUrl' => ['label' => esc_html__('Custom URL/template', 'bricks-docs-kit'), 'type' => 'text', 'placeholder' => 'https://example.com/share?url={url}&title={title}'],
                'target' => ['label' => esc_html__('Target override', 'bricks-docs-kit'), 'type' => 'select', 'options' => ['' => 'Use default', '_blank' => 'New tab', '_self' => 'Same tab'], 'default' => ''],
                'rel' => ['label' => esc_html__('Rel override', 'bricks-docs-kit'), 'type' => 'text'],
                'background' => ['label' => esc_html__('Background', 'bricks-docs-kit'), 'type' => 'color'],
                'color' => ['label' => esc_html__('Text/icon colour', 'bricks-docs-kit'), 'type' => 'color'],
                'borderColor' => ['label' => esc_html__('Border colour', 'bricks-docs-kit'), 'type' => 'color'],
                'hoverBackground' => ['label' => esc_html__('Hover background', 'bricks-docs-kit'), 'type' => 'color'],
                'hoverColor' => ['label' => esc_html__('Hover text/icon colour', 'bricks-docs-kit'), 'type' => 'color'],
                'ariaLabel' => ['label' => esc_html__('ARIA label', 'bricks-docs-kit'), 'type' => 'text'],
            ],
            'default' => self::default_items(),
        ];

        $this->controls['buttonBackground'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Default button background', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => '--bd-docs-share-default-bg', 'selector' => '']]];
        $this->controls['buttonColor'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Default button text/icon colour', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => '--bd-docs-share-default-color', 'selector' => '']]];
        $this->controls['buttonBorderColor'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Default border colour', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => '--bd-docs-share-default-border', 'selector' => '']]];
        $this->controls['buttonHoverBackground'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Default hover background', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => '--bd-docs-share-default-hover-bg', 'selector' => '']]];
        $this->controls['buttonHoverColor'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Default hover text/icon colour', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => '--bd-docs-share-default-hover-color', 'selector' => '']]];
        $this->controls['gap'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Gap', 'bricks-docs-kit'), 'type' => 'number', 'units' => true, 'css' => [['property' => 'gap', 'selector' => '.bd-docs-share__actions']]];
        $this->controls['iconSize'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Icon size', 'bricks-docs-kit'), 'type' => 'number', 'units' => true, 'css' => [['property' => '--bd-docs-share-icon-size', 'selector' => '']]];
        $this->controls['itemMinWidth'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Item minimum width', 'bricks-docs-kit'), 'type' => 'number', 'units' => true, 'css' => [['property' => 'min-width', 'selector' => '.bd-docs-share__button, .bd-docs-share__link']]];
        $this->controls['itemMinHeight'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Item minimum height', 'bricks-docs-kit'), 'type' => 'number', 'units' => true, 'css' => [['property' => 'min-height', 'selector' => '.bd-docs-share__button, .bd-docs-share__link']]];
        $this->controls['itemRadius'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Item radius', 'bricks-docs-kit'), 'type' => 'number', 'units' => true, 'css' => [['property' => 'border-radius', 'selector' => '.bd-docs-share__button, .bd-docs-share__link']]];
        $this->controls['labelColor'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Label colour', 'bricks-docs-kit'), 'type' => 'color', 'css' => [['property' => 'color', 'selector' => '.bd-docs-share__label']]];
        $this->controls['itemPadding'] = ['tab' => 'content', 'group' => 'style', 'label' => esc_html__('Item padding', 'bricks-docs-kit'), 'type' => 'dimensions', 'css' => [['property' => 'padding', 'selector' => '.bd-docs-share__button, .bd-docs-share__link']]];
    }

    public function render() {
        $settings = wp_parse_args($this->settings, [
            'label' => __('Share this doc', 'bricks-docs-kit'),
            'layout' => 'row',
            'buttonStyle' => 'solid',
            'copiedText' => __('Copied', 'bricks-docs-kit'),
            'items' => self::default_items(),
        ]);

        $items = !empty($settings['items']) && is_array($settings['items']) ? $settings['items'] : $this->legacy_items($settings);
        $classes = ['bd-docs-share', 'bd-docs-share--' . sanitize_html_class($settings['layout']), 'bd-docs-share--' . sanitize_html_class($settings['buttonStyle']), 'bd-docs-share--align-' . sanitize_html_class($settings['align'] ?? 'left')];
        if ($this->setting_enabled($settings['mobileFullWidth'] ?? false)) $classes[] = 'bd-docs-share--mobile-full';
        $this->set_attribute('_root', 'class', $classes);

        echo '<div ' . $this->render_attributes('_root') . '>';
        if ($this->setting_enabled($settings['showLabel'] ?? true) && !empty($settings['label'])) echo '<span class="bd-docs-share__label">' . esc_html($settings['label']) . '</span>';
        echo '<div class="bd-docs-share__actions">';
        foreach ($items as $item) echo $this->render_item($item, $settings);
        echo '</div></div>';
    }

    private function render_item($item, $settings) {
        $item = wp_parse_args((array) $item, ['type' => 'copy', 'label' => '', 'icon' => '', 'iconImage' => '', 'iconText' => '', 'customUrl' => '', 'target' => '', 'rel' => '', 'background' => '', 'color' => '', 'borderColor' => '', 'hoverBackground' => '', 'hoverColor' => '', 'ariaLabel' => '']);
        $type = sanitize_key($item['type']);
        $label = $item['label'] ?: self::default_label($type);
        $aria = $item['ariaLabel'] ?: sprintf(__('Share on %s', 'bricks-docs-kit'), $label);
        if ($type === 'copy') $aria = $item['ariaLabel'] ?: __('Copy documentation link', 'bricks-docs-kit');
        if ($type === 'native') $aria = $item['ariaLabel'] ?: __('Share this documentation page', 'bricks-docs-kit');
        $style = $this->item_style($item);
        $content = '';
        if ($this->setting_enabled($settings['showIcons'] ?? false)) $content .= $this->render_item_icon($item, $type);
        if ($this->setting_enabled($settings['showText'] ?? false) && $label !== '') $content .= '<span class="bd-docs-share__text">' . esc_html($label) . '</span>';
        if ($content === '') $content = '<span class="screen-reader-text">' . esc_html($label) . '</span>';

        if ($type === 'copy') {
            return '<button class="bd-docs-share__button bd-docs-share__item bd-docs-share__item--copy" type="button" data-bd-docs-copy="' . esc_url($this->doc_url()) . '" data-copied-text="' . esc_attr($settings['copiedText']) . '" aria-label="' . esc_attr($aria) . '"' . $style . '>' . $content . '</button>';
        }

        if ($type === 'native') {
            return '<button class="bd-docs-share__button bd-docs-share__item bd-docs-share__item--native" type="button" data-bd-docs-native-share data-share-url="' . esc_url($this->doc_url()) . '" data-share-title="' . esc_attr($this->share_value('title', $settings)) . '" data-share-text="' . esc_attr($this->share_value('message', $settings)) . '" aria-label="' . esc_attr($aria) . '"' . $style . '>' . $content . '</button>';
        }

        $href = $this->share_url($type, $item['customUrl']);
        if (!$href) return '';
        $target = in_array($item['target'], ['_blank', '_self'], true) ? $item['target'] : ($settings['globalTarget'] ?? '_blank');
        $target = in_array($target, ['_blank', '_self'], true) ? $target : '_blank';
        $rel = sanitize_text_field($item['rel'] ?: $this->default_rel($settings));
        return '<a class="bd-docs-share__link bd-docs-share__item bd-docs-share__item--' . esc_attr($type) . '" href="' . esc_url($href) . '" target="' . esc_attr($target) . '" rel="' . esc_attr($rel) . '" aria-label="' . esc_attr($aria) . '"' . $style . '>' . $content . '</a>';
    }

    private function share_url($type, $custom = '') {
        $url = rawurlencode($this->doc_url());
        $title = rawurlencode($this->share_value('title'));
        $message = rawurlencode($this->share_value('message'));
        $excerpt = rawurlencode(wp_strip_all_tags(get_the_excerpt()));
        $templates = [
            'x' => 'https://twitter.com/intent/tweet?url={url}&text={title}',
            'facebook' => 'https://www.facebook.com/sharer/sharer.php?u={url}',
            'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url={url}',
            'email' => 'mailto:?subject={title}&body={url}',
            'whatsapp' => 'https://wa.me/?text={title}%20{url}',
            'telegram' => 'https://t.me/share/url?url={url}&text={title}',
            'reddit' => 'https://www.reddit.com/submit?url={url}&title={title}',
            'pinterest' => 'https://www.pinterest.com/pin/create/button/?url={url}&description={title}',
            'bluesky' => 'https://bsky.app/intent/compose?text={title}%20{url}',
            'threads' => 'https://www.threads.net/intent/post?text={title}%20{url}',
            'hackernews' => 'https://news.ycombinator.com/submitlink?u={url}&t={title}',
            'mastodon' => '',
            'slack' => '',
            'discord' => '',
            'tiktok' => '',
            'custom' => $custom,
        ];
        $template = $custom ?: ($templates[$type] ?? '');
        if (!$template) return '';
        return str_replace(['{url}', '{title}', '{message}', '{excerpt}', '{slug}'], [$url, $title, $message, $excerpt, rawurlencode(get_post_field('post_name', get_the_ID()))], $template);
    }

    private function doc_url() {
        return get_permalink() ?: home_url('/');
    }

    private function item_style($item) {
        $styles = [];
        $background = $this->css_color_value($item['background'] ?? '');
        $color = $this->css_color_value($item['color'] ?? '');
        $border_color = $this->css_color_value($item['borderColor'] ?? '');
        $hover_background = $this->css_color_value($item['hoverBackground'] ?? '');
        $hover_color = $this->css_color_value($item['hoverColor'] ?? '');
        if ($background) $styles[] = '--bd-docs-share-item-bg:' . esc_attr($background);
        if ($color) $styles[] = '--bd-docs-share-item-color:' . esc_attr($color);
        if ($border_color) $styles[] = '--bd-docs-share-item-border:' . esc_attr($border_color);
        if ($hover_background) $styles[] = '--bd-docs-share-item-hover-bg:' . esc_attr($hover_background);
        if ($hover_color) $styles[] = '--bd-docs-share-item-hover-color:' . esc_attr($hover_color);
        return $styles ? ' style="' . implode(';', $styles) . '"' : '';
    }

    private function setting_enabled($value) {
        if (is_bool($value)) return $value;
        if (is_numeric($value)) return (bool) $value;
        if (is_string($value)) return !in_array(strtolower(trim($value)), ['', '0', 'false', 'off', 'no'], true);
        return !empty($value);
    }

    private function css_color_value($value) {
        if (is_array($value)) {
            if (!empty($value['raw'])) return $value['raw'];
            if (!empty($value['id'])) return 'var(--bricks-color-' . sanitize_key($value['id']) . ')';
            return '';
        }
        return is_string($value) ? trim($value) : '';
    }

    private function render_item_icon($item, $type) {
        if (!empty($item['icon']) && is_array($item['icon'])) {
            return '<span class="bd-docs-share__icon" aria-hidden="true">' . self::render_icon($item['icon']) . '</span>';
        }

        $image = $this->image_url($item['iconImage'] ?? '');
        if ($image) {
            return '<span class="bd-docs-share__icon bd-docs-share__icon--image" aria-hidden="true"><img src="' . esc_url($image) . '" alt=""></span>';
        }

        $svg = self::default_svg($type);
        if ($svg) {
            return '<span class="bd-docs-share__icon bd-docs-share__icon--svg" aria-hidden="true">' . $svg . '</span>';
        }

        $icon = $item['iconText'] ?: self::default_icon($type);
        return $icon !== '' ? '<span class="bd-docs-share__icon" aria-hidden="true">' . esc_html($icon) . '</span>' : '';
    }

    private function image_url($image) {
        if (is_numeric($image)) return wp_get_attachment_image_url((int) $image, 'thumbnail');
        if (is_array($image)) {
            if (!empty($image['url'])) return $image['url'];
            if (!empty($image['id'])) return wp_get_attachment_image_url((int) $image['id'], 'thumbnail');
        }
        return is_string($image) && filter_var($image, FILTER_VALIDATE_URL) ? $image : '';
    }

    private function share_value($field, $settings = null) {
        $settings = $settings ?: $this->settings;
        $template = $field === 'message' ? ($settings['shareMessage'] ?? '') : ($settings['shareTitle'] ?? '');
        if ($template === '') $template = $field === 'message' ? '{title} {url}' : '{title}';

        return str_replace(
            ['{url}', '{title}', '{excerpt}', '{slug}'],
            [$this->doc_url(), get_the_title(), wp_strip_all_tags(get_the_excerpt()), get_post_field('post_name', get_the_ID())],
            $template
        );
    }

    private function default_rel($settings) {
        $preset = $settings['relPreset'] ?? 'noopener';
        if ($preset === 'custom') return $settings['relCustom'] ?? 'noopener';
        $values = ['noopener' => 'noopener', 'nofollow' => 'nofollow noopener', 'sponsored' => 'sponsored noopener'];
        return $values[$preset] ?? 'noopener';
    }

    private function legacy_items($settings) {
        $items = [];
        if (!empty($settings['showCopy'])) $items[] = ['type' => 'copy', 'label' => $settings['buttonText'] ?? __('Copy link', 'bricks-docs-kit'), 'iconText' => ''];
        if (!empty($settings['showX'])) $items[] = ['type' => 'x', 'label' => 'X', 'iconText' => 'X'];
        if (!empty($settings['showLinkedIn'])) $items[] = ['type' => 'linkedin', 'label' => 'LinkedIn', 'iconText' => 'in'];
        if (!empty($settings['showEmail'])) $items[] = ['type' => 'email', 'label' => 'Email', 'iconText' => '@'];
        return $items ?: self::default_items();
    }

    private static function item_type_options() {
        return [
            'copy' => esc_html__('Copy link', 'bricks-docs-kit'),
            'native' => esc_html__('Native browser share', 'bricks-docs-kit'),
            'x' => esc_html__('X / Twitter', 'bricks-docs-kit'),
            'facebook' => esc_html__('Facebook', 'bricks-docs-kit'),
            'linkedin' => esc_html__('LinkedIn', 'bricks-docs-kit'),
            'tiktok' => esc_html__('TikTok / custom', 'bricks-docs-kit'),
            'email' => esc_html__('Email', 'bricks-docs-kit'),
            'whatsapp' => esc_html__('WhatsApp', 'bricks-docs-kit'),
            'telegram' => esc_html__('Telegram', 'bricks-docs-kit'),
            'reddit' => esc_html__('Reddit', 'bricks-docs-kit'),
            'pinterest' => esc_html__('Pinterest', 'bricks-docs-kit'),
            'bluesky' => esc_html__('Bluesky', 'bricks-docs-kit'),
            'threads' => esc_html__('Threads', 'bricks-docs-kit'),
            'mastodon' => esc_html__('Mastodon / custom instance', 'bricks-docs-kit'),
            'slack' => esc_html__('Slack / custom webhook', 'bricks-docs-kit'),
            'discord' => esc_html__('Discord / custom', 'bricks-docs-kit'),
            'hackernews' => esc_html__('Hacker News', 'bricks-docs-kit'),
            'custom' => esc_html__('Custom', 'bricks-docs-kit'),
        ];
    }

    private static function default_items() {
        return [
            ['type' => 'copy', 'label' => __('Copy link', 'bricks-docs-kit'), 'iconText' => '', 'background' => ['raw' => '#155e75'], 'color' => ['raw' => '#ffffff']],
            ['type' => 'x', 'label' => 'X', 'iconText' => 'X', 'background' => ['raw' => '#111111'], 'color' => ['raw' => '#ffffff']],
            ['type' => 'facebook', 'label' => 'Facebook', 'iconText' => 'f', 'background' => ['raw' => '#1877f2'], 'color' => ['raw' => '#ffffff']],
            ['type' => 'linkedin', 'label' => 'LinkedIn', 'iconText' => 'in', 'background' => ['raw' => '#0a66c2'], 'color' => ['raw' => '#ffffff']],
            ['type' => 'email', 'label' => __('Email', 'bricks-docs-kit'), 'iconText' => '@', 'background' => ['raw' => '#475569'], 'color' => ['raw' => '#ffffff']],
        ];
    }

    private static function default_label($type) {
        $labels = ['copy' => __('Copy link', 'bricks-docs-kit'), 'native' => __('Share', 'bricks-docs-kit'), 'x' => 'X', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'tiktok' => 'TikTok', 'email' => __('Email', 'bricks-docs-kit'), 'whatsapp' => 'WhatsApp', 'telegram' => 'Telegram', 'reddit' => 'Reddit', 'pinterest' => 'Pinterest', 'bluesky' => 'Bluesky', 'threads' => 'Threads', 'mastodon' => 'Mastodon', 'slack' => 'Slack', 'discord' => 'Discord', 'hackernews' => 'Hacker News', 'custom' => __('Custom', 'bricks-docs-kit')];
        return $labels[$type] ?? __('Share', 'bricks-docs-kit');
    }

    private static function default_icon($type) {
        $icons = ['copy' => '', 'native' => '', 'x' => 'X', 'facebook' => 'f', 'linkedin' => 'in', 'tiktok' => 'tk', 'email' => '@', 'whatsapp' => 'wa', 'telegram' => 'tg', 'reddit' => 'r', 'pinterest' => 'p', 'bluesky' => 'b', 'threads' => '@', 'mastodon' => 'm', 'slack' => '#', 'discord' => 'd', 'hackernews' => 'Y', 'custom' => '*'];
        return $icons[$type] ?? '*';
    }

    private static function default_svg($type) {
        $inline = [
            'copy' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 7a3 3 0 0 1 3-3h7a3 3 0 0 1 3 3v7a3 3 0 0 1-3 3h-2v-2h2a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1h-7a1 1 0 0 0-1 1v2H8V7Zm-5 4a3 3 0 0 1 3-3h7a3 3 0 0 1 3 3v7a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3v-7Zm3-1a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h7a1 1 0 0 0 1-1v-7a1 1 0 0 0-1-1H6Z"/></svg>',
            'native' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 7 8h3v7h4V8h3l-5-5ZM5 13H3v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7h-2v7H5v-7Z"/></svg>',
        ];

        if (!empty($inline[$type])) return $inline[$type];
        if (!defined('BRICKS_PATH_ASSETS')) return '';

        $files = [
            'copy' => 'link.svg',
            'x' => 'x.svg',
            'facebook' => 'facebook.svg',
            'linkedin' => 'linkedin.svg',
            'email' => 'email.svg',
            'whatsapp' => 'whatsapp.svg',
            'telegram' => 'telegram.svg',
            'pinterest' => 'pinterest.svg',
        ];

        if (empty($files[$type])) return '';

        $path = BRICKS_PATH_ASSETS . 'svg/frontend/' . $files[$type];
        return is_readable($path) ? file_get_contents($path) : '';
    }
}
