<?php
if (!defined('ABSPATH')) exit;

final class BD_Docs_Settings {
    const OPTION = 'bd_docs_appearance_settings';

    public static function init() {
        add_action('admin_menu', [__CLASS__, 'admin_menu']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueue_admin']);
        add_action('admin_post_bd_docs_save_settings', [__CLASS__, 'handle_save']);
    }

    public static function defaults() {
        return [
            'css_mode' => 'full',
            'color_text' => '#172033',
            'color_muted' => '#687385',
            'color_border' => '#e3e8ef',
            'color_surface' => '#ffffff',
            'color_subtle' => '#f6f8fb',
            'color_accent' => '#155e75',
            'color_accent_soft' => '#e8f6f9',
            'color_link' => '#356b9a',
            'color_button_bg' => '#155e75',
            'color_button_text' => '#ffffff',
            'color_card_meta' => '#155e75',
            'color_callout_note_bg' => '#f6f8fb',
            'color_callout_note_border' => '#155e75',
            'color_callout_tip_bg' => '#ecfdf5',
            'color_callout_tip_border' => '#059669',
            'color_callout_warning_bg' => '#fffbeb',
            'color_callout_warning_border' => '#d97706',
            'color_callout_deprecated_bg' => '#fff1f2',
            'color_callout_deprecated_border' => '#be123c',
            'color_callout_api_bg' => '#eff6ff',
            'color_callout_api_border' => '#2563eb',
            'color_code_bg' => '#101827',
            'color_code_text' => '#f8fbff',
            'statuses' => [
                ['key' => 'new', 'label' => 'New', 'bg' => '#d9fbff', 'text' => '#0891b2'],
                ['key' => 'updated', 'label' => 'Updated', 'bg' => '#d9fbff', 'text' => '#0891b2'],
                ['key' => 'deprecated', 'label' => 'Deprecated', 'bg' => '#fff1f2', 'text' => '#be123c'],
                ['key' => 'advanced', 'label' => 'Advanced', 'bg' => '#ccfbf1', 'text' => '#0f766e'],
            ],
            'status_new_label' => 'New',
            'status_new_bg' => '#d9fbff',
            'status_new_text' => '#0891b2',
            'status_updated_label' => 'Updated',
            'status_updated_bg' => '#d9fbff',
            'status_updated_text' => '#0891b2',
            'status_deprecated_label' => 'Deprecated',
            'status_deprecated_bg' => '#fff1f2',
            'status_deprecated_text' => '#be123c',
            'status_advanced_label' => 'Advanced',
            'status_advanced_bg' => '#ccfbf1',
            'status_advanced_text' => '#0f766e',
            'status_padding_y' => '0.18rem',
            'status_padding_x' => '0.42rem',
            'status_gap' => '0.45rem',
            'radius' => '8px',
            'content_line_height' => '1.75',
        ];
    }

    public static function presets() {
        return [
            'default' => ['label' => __('Docs Kit defaults', 'bricks-docs-kit'), 'values' => self::defaults()],
            'acss' => ['label' => __('Automatic.css style variables', 'bricks-docs-kit'), 'values' => [
                'color_text' => 'var(--base)',
                'color_muted' => 'var(--base-light)',
                'color_border' => 'var(--base-light)',
                'color_surface' => 'var(--white)',
                'color_subtle' => 'var(--base-ultra-light)',
                'color_accent' => 'var(--primary)',
                'color_accent_soft' => 'var(--primary-ultra-light)',
                'color_link' => 'var(--primary)',
                'color_button_bg' => 'var(--primary)',
                'color_button_text' => 'var(--white)',
                'color_card_meta' => 'var(--primary)',
                'color_code_bg' => 'var(--base-ultra-dark)',
                'color_code_text' => 'var(--white)',
                'status_new_bg' => 'var(--primary-ultra-light)',
                'status_new_text' => 'var(--primary)',
                'status_updated_bg' => 'var(--primary-ultra-light)',
                'status_updated_text' => 'var(--primary)',
                'status_advanced_bg' => 'var(--primary-ultra-light)',
                'status_advanced_text' => 'var(--primary)',
                'statuses' => [
                    ['key' => 'new', 'label' => 'New', 'bg' => 'var(--primary-ultra-light)', 'text' => 'var(--primary)'],
                    ['key' => 'updated', 'label' => 'Updated', 'bg' => 'var(--primary-ultra-light)', 'text' => 'var(--primary)'],
                    ['key' => 'deprecated', 'label' => 'Deprecated', 'bg' => '#fff1f2', 'text' => '#be123c'],
                    ['key' => 'advanced', 'label' => 'Advanced', 'bg' => 'var(--primary-ultra-light)', 'text' => 'var(--primary)'],
                ],
                'radius' => 'var(--radius-m)',
                'content_line_height' => '1.75',
            ]],
            'core-framework' => ['label' => __('Core Framework style variables', 'bricks-docs-kit'), 'values' => [
                'color_text' => 'var(--text-title)',
                'color_muted' => 'var(--text-body)',
                'color_border' => 'var(--border-light)',
                'color_surface' => 'var(--bg-surface)',
                'color_subtle' => 'var(--bg-muted)',
                'color_accent' => 'var(--primary)',
                'color_accent_soft' => 'var(--primary-light)',
                'color_link' => 'var(--primary)',
                'color_button_bg' => 'var(--primary)',
                'color_button_text' => 'var(--neutral-0)',
                'color_card_meta' => 'var(--primary)',
                'color_code_bg' => 'var(--neutral-900)',
                'color_code_text' => 'var(--neutral-0)',
                'status_new_bg' => 'var(--primary-light)',
                'status_new_text' => 'var(--primary)',
                'status_updated_bg' => 'var(--primary-light)',
                'status_updated_text' => 'var(--primary)',
                'status_advanced_bg' => 'var(--primary-light)',
                'status_advanced_text' => 'var(--primary)',
                'statuses' => [
                    ['key' => 'new', 'label' => 'New', 'bg' => 'var(--primary-light)', 'text' => 'var(--primary)'],
                    ['key' => 'updated', 'label' => 'Updated', 'bg' => 'var(--primary-light)', 'text' => 'var(--primary)'],
                    ['key' => 'deprecated', 'label' => 'Deprecated', 'bg' => '#fff1f2', 'text' => '#be123c'],
                    ['key' => 'advanced', 'label' => 'Advanced', 'bg' => 'var(--primary-light)', 'text' => 'var(--primary)'],
                ],
                'radius' => 'var(--radius)',
                'content_line_height' => '1.75',
            ]],
            'gencss' => ['label' => __('Generic CSS variable theme', 'bricks-docs-kit'), 'values' => [
                'color_text' => 'var(--color-text)',
                'color_muted' => 'var(--color-muted)',
                'color_border' => 'var(--color-border)',
                'color_surface' => 'var(--color-surface)',
                'color_subtle' => 'var(--color-subtle)',
                'color_accent' => 'var(--color-primary)',
                'color_accent_soft' => 'var(--color-primary-soft)',
                'color_link' => 'var(--color-link)',
                'color_button_bg' => 'var(--color-primary)',
                'color_button_text' => 'var(--color-on-primary)',
                'color_card_meta' => 'var(--color-primary)',
                'color_code_bg' => 'var(--color-code-bg)',
                'color_code_text' => 'var(--color-code-text)',
                'status_new_bg' => 'var(--color-primary-soft)',
                'status_new_text' => 'var(--color-primary)',
                'status_updated_bg' => 'var(--color-primary-soft)',
                'status_updated_text' => 'var(--color-primary)',
                'status_advanced_bg' => 'var(--color-primary-soft)',
                'status_advanced_text' => 'var(--color-primary)',
                'statuses' => [
                    ['key' => 'new', 'label' => 'New', 'bg' => 'var(--color-primary-soft)', 'text' => 'var(--color-primary)'],
                    ['key' => 'updated', 'label' => 'Updated', 'bg' => 'var(--color-primary-soft)', 'text' => 'var(--color-primary)'],
                    ['key' => 'deprecated', 'label' => 'Deprecated', 'bg' => '#fff1f2', 'text' => '#be123c'],
                    ['key' => 'advanced', 'label' => 'Advanced', 'bg' => 'var(--color-primary-soft)', 'text' => 'var(--color-primary)'],
                ],
                'radius' => 'var(--radius-md)',
                'content_line_height' => '1.75',
            ]],
        ];
    }

    public static function get_options() {
        $options = get_option(self::OPTION, []);
        $options = wp_parse_args(is_array($options) ? $options : [], self::defaults());
        $options['statuses'] = self::normalise_statuses($options['statuses'] ?? [], $options);
        return $options;
    }

    public static function admin_menu() {
        add_submenu_page('edit.php?post_type=docs', __('Appearance', 'bricks-docs-kit'), __('Appearance', 'bricks-docs-kit'), 'manage_options', 'bd-docs-appearance', [__CLASS__, 'render_page']);
    }

    public static function enqueue_admin($hook) {
        if (strpos((string) $hook, 'bd-docs-appearance') === false) return;
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');
        $script = <<<'JS'
jQuery(function($){
  function initPickers(scope){
    $(scope).find('.bd-docs-color-picker').wpColorPicker({
    change:function(e,ui){
      $(e.target).closest('.bd-docs-color-field').find('.bd-docs-token-input').val(ui.color.toString());
    }
  });
  }
  initPickers(document);
  $(document).on('input','.bd-docs-token-input',function(){
    var val=$(this).val();
    var picker=$(this).closest('.bd-docs-color-field').find('.bd-docs-color-picker');
    if(/^#([0-9a-f]{3}){1,2}$/i.test(val)){
      picker.wpColorPicker('color',val);
    }
  });
  $('#bd-docs-add-status').on('click',function(){
    var list=$('#bd-docs-status-list');
    var index=list.find('.bd-docs-status-row').length + 1 + Date.now();
    var html=$('#bd-docs-status-template').html().replace(/__i__/g,index);
    var row=$(html).appendTo(list);
    initPickers(row);
  });
  $(document).on('click','.bd-docs-remove-status',function(){
    $(this).closest('.bd-docs-status-row').remove();
  });
});
JS;
        wp_add_inline_script('wp-color-picker', $script);
    }

    public static function render_page() {
        $options = self::get_options();
        $color_fields = self::color_fields();
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Bricks Docs Kit Appearance', 'bricks-docs-kit'); ?></h1>
            <p><?php esc_html_e('Use a colour picker for fixed colours, or type a CSS variable such as var(--action). Minimal/Off modes are useful when your Bricks site already uses a framework, global classes, or design-system variables for final styling.', 'bricks-docs-kit'); ?></p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('bd_docs_save_settings'); ?>
                <input type="hidden" name="action" value="bd_docs_save_settings">
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="bd-docs-css-mode"><?php esc_html_e('CSS output', 'bricks-docs-kit'); ?></label></th>
                        <td>
                            <select id="bd-docs-css-mode" name="settings[css_mode]">
                                <?php foreach (['full' => 'Full component styling', 'minimal' => 'Minimal structural CSS', 'off' => 'Off - no plugin CSS'] as $value => $label) : ?>
                                    <option value="<?php echo esc_attr($value); ?>" <?php selected($options['css_mode'], $value); ?>><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="bd-docs-preset"><?php esc_html_e('Apply preset', 'bricks-docs-kit'); ?></label></th>
                        <td>
                            <select id="bd-docs-preset" name="settings[preset]">
                                <option value=""><?php esc_html_e('Do not apply a preset', 'bricks-docs-kit'); ?></option>
                                <?php foreach (self::presets() as $key => $preset) : ?>
                                    <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($preset['label']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description"><?php esc_html_e('Choosing a preset replaces the token values below when you save.', 'bricks-docs-kit'); ?></p>
                        </td>
                    </tr>
                    <?php foreach ($color_fields as $key => $label) :
                        $value = $options[$key];
                        $picker_value = preg_match('/^#([0-9a-f]{3}){1,2}$/i', $value) ? $value : '#155e75';
                        ?>
                        <tr>
                            <th scope="row"><label for="bd-docs-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th>
                            <td class="bd-docs-color-field">
                                <input type="text" class="bd-docs-color-picker" value="<?php echo esc_attr($picker_value); ?>">
                                <input id="bd-docs-<?php echo esc_attr($key); ?>" type="text" class="regular-text bd-docs-token-input" name="settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>" placeholder="#155e75 or var(--action)">
                                <p class="description"><code><?php echo esc_html(self::field_to_var($key)); ?></code></p>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr><th scope="row"><label for="bd-docs-radius"><?php esc_html_e('Radius token', 'bricks-docs-kit'); ?></label></th><td><input id="bd-docs-radius" type="text" class="regular-text" name="settings[radius]" value="<?php echo esc_attr($options['radius']); ?>"><p class="description"><code>--bd-docs-radius</code>, e.g. 8px or var(--radius-m)</p></td></tr>
                    <tr><th scope="row"><label for="bd-docs-line-height"><?php esc_html_e('Content line height', 'bricks-docs-kit'); ?></label></th><td><input id="bd-docs-line-height" type="text" class="regular-text" name="settings[content_line_height]" value="<?php echo esc_attr($options['content_line_height']); ?>"><p class="description"><code>--bd-docs-content-line-height</code></p></td></tr>
                    <tr>
                        <th scope="row"><?php esc_html_e('Status labels', 'bricks-docs-kit'); ?></th>
                        <td>
                            <div id="bd-docs-status-list">
                                <?php foreach ($options['statuses'] as $index => $status) : ?>
                                    <?php self::render_status_row((int) $index, $status); ?>
                                <?php endforeach; ?>
                            </div>
                            <p><button type="button" class="button" id="bd-docs-add-status"><?php esc_html_e('Add status label', 'bricks-docs-kit'); ?></button></p>
                            <script type="text/html" id="bd-docs-status-template"><?php self::render_status_row('__i__', ['key' => '', 'label' => '', 'bg' => '#d9fbff', 'text' => '#0891b2']); ?></script>
                            <p><label><?php esc_html_e('Vertical padding', 'bricks-docs-kit'); ?> <input type="text" name="settings[status_padding_y]" value="<?php echo esc_attr($options['status_padding_y']); ?>"></label></p>
                            <p><label><?php esc_html_e('Horizontal padding', 'bricks-docs-kit'); ?> <input type="text" name="settings[status_padding_x]" value="<?php echo esc_attr($options['status_padding_x']); ?>"></label></p>
                            <p><label><?php esc_html_e('Gap from doc title', 'bricks-docs-kit'); ?> <input type="text" name="settings[status_gap]" value="<?php echo esc_attr($options['status_gap']); ?>"></label></p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(__('Save appearance settings', 'bricks-docs-kit')); ?>
            </form>
        </div>
        <?php
    }

    public static function color_fields() {
        return [
            'color_text' => __('Docs text colour', 'bricks-docs-kit'),
            'color_muted' => __('Docs muted text colour', 'bricks-docs-kit'),
            'color_border' => __('Docs border colour', 'bricks-docs-kit'),
            'color_surface' => __('Docs surface colour', 'bricks-docs-kit'),
            'color_subtle' => __('Docs subtle background colour', 'bricks-docs-kit'),
            'color_accent' => __('Docs accent colour', 'bricks-docs-kit'),
            'color_accent_soft' => __('Docs soft accent colour', 'bricks-docs-kit'),
            'color_link' => __('Docs link colour', 'bricks-docs-kit'),
            'color_button_bg' => __('Docs button background colour', 'bricks-docs-kit'),
            'color_button_text' => __('Docs button text colour', 'bricks-docs-kit'),
            'color_card_meta' => __('Product card meta colour', 'bricks-docs-kit'),
            'color_callout_note_bg' => __('Callout note background', 'bricks-docs-kit'),
            'color_callout_note_border' => __('Callout note border', 'bricks-docs-kit'),
            'color_callout_tip_bg' => __('Callout tip background', 'bricks-docs-kit'),
            'color_callout_tip_border' => __('Callout tip border', 'bricks-docs-kit'),
            'color_callout_warning_bg' => __('Callout warning background', 'bricks-docs-kit'),
            'color_callout_warning_border' => __('Callout warning border', 'bricks-docs-kit'),
            'color_callout_deprecated_bg' => __('Callout deprecated background', 'bricks-docs-kit'),
            'color_callout_deprecated_border' => __('Callout deprecated border', 'bricks-docs-kit'),
            'color_callout_api_bg' => __('Callout API background', 'bricks-docs-kit'),
            'color_callout_api_border' => __('Callout API border', 'bricks-docs-kit'),
            'color_code_bg' => __('Docs code background colour', 'bricks-docs-kit'),
            'color_code_text' => __('Docs code text colour', 'bricks-docs-kit'),
        ];
    }

    public static function field_to_var($key) {
        return '--bd-docs-' . str_replace('_', '-', $key);
    }

    public static function status_keys() {
        return [
            'new' => __('New', 'bricks-docs-kit'),
            'updated' => __('Updated', 'bricks-docs-kit'),
            'deprecated' => __('Deprecated', 'bricks-docs-kit'),
            'advanced' => __('Advanced', 'bricks-docs-kit'),
        ];
    }

    public static function status_labels() {
        $labels = [];
        foreach (self::status_definitions() as $key => $status) {
            $labels[$key] = $status['label'];
        }
        return $labels;
    }

    public static function status_definitions() {
        $options = self::get_options();
        $definitions = [];
        foreach ($options['statuses'] as $status) {
            if (empty($status['key']) || empty($status['label'])) continue;
            $definitions[$status['key']] = $status;
        }
        return $definitions;
    }

    public static function status_style($key) {
        $definitions = self::status_definitions();
        if (empty($definitions[$key])) return '';
        $status = $definitions[$key];
        $styles = [];
        if (!empty($status['bg'])) $styles[] = '--bd-docs-status-bg:' . esc_attr(self::with_fallback($status['bg'], '#d9fbff'));
        if (!empty($status['text'])) $styles[] = '--bd-docs-status-text:' . esc_attr(self::with_fallback($status['text'], '#0891b2'));
        return $styles ? ' style="' . implode(';', $styles) . '"' : '';
    }

    public static function handle_save() {
        if (!current_user_can('manage_options') || !check_admin_referer('bd_docs_save_settings')) wp_die(__('Not allowed.', 'bricks-docs-kit'));
        $incoming = isset($_POST['settings']) && is_array($_POST['settings']) ? wp_unslash($_POST['settings']) : [];
        $defaults = self::defaults();
        $preset_key = isset($incoming['preset']) ? sanitize_key($incoming['preset']) : '';
        if ($preset_key && isset(self::presets()[$preset_key])) {
            $incoming = array_merge($incoming, self::presets()[$preset_key]['values']);
        }
        $saved = [];
        $saved['css_mode'] = in_array($incoming['css_mode'] ?? 'full', ['full', 'minimal', 'off'], true) ? $incoming['css_mode'] : 'full';
        foreach ($defaults as $key => $default) {
            if (in_array($key, ['css_mode', 'statuses'], true)) continue;
            $value = isset($incoming[$key]) ? trim((string) $incoming[$key]) : $default;
            $saved[$key] = $value !== '' ? sanitize_text_field($value) : $default;
        }
        $saved['statuses'] = self::normalise_statuses($incoming['statuses'] ?? [], array_merge($defaults, $saved));
        update_option(self::OPTION, $saved, false);
        wp_safe_redirect(admin_url('edit.php?post_type=docs&page=bd-docs-appearance&updated=1'));
        exit;
    }

    public static function css_variables() {
        $options = self::get_options();
        $map = [
            'color_text' => '--bd-docs-color-text', 'color_muted' => '--bd-docs-color-muted', 'color_border' => '--bd-docs-color-border',
            'color_surface' => '--bd-docs-color-surface', 'color_subtle' => '--bd-docs-color-subtle', 'color_accent' => '--bd-docs-color-accent',
            'color_accent_soft' => '--bd-docs-color-accent-soft', 'color_link' => '--bd-docs-color-link', 'color_button_bg' => '--bd-docs-color-button-bg',
            'color_button_text' => '--bd-docs-color-button-text', 'color_card_meta' => '--bd-docs-color-card-meta',
            'color_callout_note_bg' => '--bd-docs-callout-note-bg', 'color_callout_note_border' => '--bd-docs-callout-note-border',
            'color_callout_tip_bg' => '--bd-docs-callout-tip-bg', 'color_callout_tip_border' => '--bd-docs-callout-tip-border',
            'color_callout_warning_bg' => '--bd-docs-callout-warning-bg', 'color_callout_warning_border' => '--bd-docs-callout-warning-border',
            'color_callout_deprecated_bg' => '--bd-docs-callout-deprecated-bg', 'color_callout_deprecated_border' => '--bd-docs-callout-deprecated-border',
            'color_callout_api_bg' => '--bd-docs-callout-api-bg', 'color_callout_api_border' => '--bd-docs-callout-api-border',
            'color_code_bg' => '--bd-docs-color-code-bg', 'color_code_text' => '--bd-docs-color-code-text',
            'status_new_bg' => '--bd-docs-status-new-bg', 'status_new_text' => '--bd-docs-status-new-text',
            'status_updated_bg' => '--bd-docs-status-updated-bg', 'status_updated_text' => '--bd-docs-status-updated-text',
            'status_deprecated_bg' => '--bd-docs-status-deprecated-bg', 'status_deprecated_text' => '--bd-docs-status-deprecated-text',
            'status_advanced_bg' => '--bd-docs-status-advanced-bg', 'status_advanced_text' => '--bd-docs-status-advanced-text',
            'status_padding_y' => '--bd-docs-status-padding-y', 'status_padding_x' => '--bd-docs-status-padding-x', 'status_gap' => '--bd-docs-status-gap',
            'radius' => '--bd-docs-radius', 'content_line_height' => '--bd-docs-content-line-height',
        ];
        $declarations = [];
        $defaults = self::defaults();
        foreach ($map as $key => $var) $declarations[] = $var . ': ' . esc_attr(self::with_fallback($options[$key], $defaults[$key] ?? '')) . ';';
        return ':root {' . implode('', $declarations) . '}';
    }

    private static function with_fallback($value, $fallback) {
        $value = trim((string) $value);
        if (preg_match('/^var\(\s*(--[a-zA-Z0-9_-]+)\s*\)$/', $value, $matches) && $fallback) {
            return 'var(' . $matches[1] . ', ' . $fallback . ')';
        }
        return $value;
    }

    private static function normalise_statuses($statuses, $options = []) {
        $normalised = [];
        if (is_array($statuses)) {
            foreach ($statuses as $status) {
                if (!is_array($status)) continue;
                $key = sanitize_key($status['key'] ?? '');
                $label = sanitize_text_field($status['label'] ?? '');
                if (!$key || !$label) continue;
                $normalised[$key] = [
                    'key' => $key,
                    'label' => $label,
                    'bg' => sanitize_text_field($status['bg'] ?? '#d9fbff'),
                    'text' => sanitize_text_field($status['text'] ?? '#0891b2'),
                ];
            }
        }

        if (!$normalised) {
            foreach (self::status_keys() as $key => $default_label) {
                $normalised[$key] = [
                    'key' => $key,
                    'label' => sanitize_text_field($options['status_' . $key . '_label'] ?? $default_label),
                    'bg' => sanitize_text_field($options['status_' . $key . '_bg'] ?? '#d9fbff'),
                    'text' => sanitize_text_field($options['status_' . $key . '_text'] ?? '#0891b2'),
                ];
            }
        }

        return array_values($normalised);
    }

    private static function render_status_row($index, $status) {
        $key = $status['key'] ?? '';
        $label = $status['label'] ?? '';
        $bg = $status['bg'] ?? '#d9fbff';
        $text = $status['text'] ?? '#0891b2';
        ?>
        <fieldset class="bd-docs-status-row" style="border:1px solid #dcdcde;padding:12px;margin:0 0 12px;max-width:860px;">
            <p>
                <label><?php esc_html_e('Key', 'bricks-docs-kit'); ?> <input type="text" name="settings[statuses][<?php echo esc_attr($index); ?>][key]" value="<?php echo esc_attr($key); ?>" placeholder="beta"></label>
                <label><?php esc_html_e('Label', 'bricks-docs-kit'); ?> <input type="text" class="regular-text" name="settings[statuses][<?php echo esc_attr($index); ?>][label]" value="<?php echo esc_attr($label); ?>" placeholder="<?php esc_attr_e('Beta', 'bricks-docs-kit'); ?>"></label>
                <button type="button" class="button-link-delete bd-docs-remove-status"><?php esc_html_e('Remove', 'bricks-docs-kit'); ?></button>
            </p>
            <p class="bd-docs-color-field"><label><?php esc_html_e('Background', 'bricks-docs-kit'); ?> <input type="text" class="bd-docs-color-picker" value="<?php echo esc_attr(preg_match('/^#([0-9a-f]{3}){1,2}$/i', $bg) ? $bg : '#d9fbff'); ?>"> <input type="text" class="regular-text bd-docs-token-input" name="settings[statuses][<?php echo esc_attr($index); ?>][bg]" value="<?php echo esc_attr($bg); ?>" placeholder="#d9fbff or var(--primary-light)"></label></p>
            <p class="bd-docs-color-field"><label><?php esc_html_e('Text colour', 'bricks-docs-kit'); ?> <input type="text" class="bd-docs-color-picker" value="<?php echo esc_attr(preg_match('/^#([0-9a-f]{3}){1,2}$/i', $text) ? $text : '#0891b2'); ?>"> <input type="text" class="regular-text bd-docs-token-input" name="settings[statuses][<?php echo esc_attr($index); ?>][text]" value="<?php echo esc_attr($text); ?>" placeholder="#0891b2 or var(--primary)"></label></p>
        </fieldset>
        <?php
    }
}
