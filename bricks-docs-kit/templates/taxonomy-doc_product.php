<?php
if (!defined('ABSPATH')) exit;

get_header();
$product = get_queried_object();
$search = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
$selected_category = isset($_GET['doc_category']) ? sanitize_title(wp_unslash($_GET['doc_category'])) : '';
$selected_version = isset($_GET['doc_version']) ? sanitize_title(wp_unslash($_GET['doc_version'])) : '';
$tax_query = [
    ['taxonomy' => 'doc_product', 'field' => 'term_id', 'terms' => [$product->term_id]],
];

if ($selected_category) {
    $tax_query[] = ['taxonomy' => 'doc_category', 'field' => 'slug', 'terms' => [$selected_category]];
}

if ($selected_version) {
    $tax_query[] = ['taxonomy' => 'doc_version', 'field' => 'slug', 'terms' => [$selected_version]];
}

$docs_args = [
    'post_type' => 'docs',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
    'tax_query' => count($tax_query) > 1 ? array_merge(['relation' => 'AND'], $tax_query) : $tax_query,
];

if ($search) {
    $docs_args['s'] = $search;
}

$docs = get_posts($docs_args);
?>
<main class="bd-docs-product-landing">
    <section class="bd-docs-overview bd-docs-overview--product">
        <div class="bd-docs-overview__header">
            <p class="bd-docs-overview__eyebrow"><?php esc_html_e('Product docs', 'bricks-docs-kit'); ?></p>
            <h1><?php echo esc_html($product->name); ?></h1>
            <?php if (!empty($product->description)) : ?><p class="bd-docs-product-landing__intro"><?php echo esc_html($product->description); ?></p><?php endif; ?>
            <form class="bd-docs-search bd-docs-overview__search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <input type="hidden" name="post_type" value="docs">
                <input type="hidden" name="doc_product" value="<?php echo esc_attr($product->slug); ?>">
                <input class="bd-docs-search__input" type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="<?php esc_attr_e('Search this product...', 'bricks-docs-kit'); ?>">
                <?php
                $categories = get_terms(['taxonomy' => 'doc_category', 'hide_empty' => false]);
                if (!is_wp_error($categories) && $categories) {
                    echo '<select class="bd-docs-search__select" name="doc_category"><option value="">' . esc_html__('All categories', 'bricks-docs-kit') . '</option>';
                    foreach ($categories as $category) echo '<option value="' . esc_attr($category->slug) . '" ' . selected($selected_category, $category->slug, false) . '>' . esc_html($category->name) . '</option>';
                    echo '</select>';
                }
                ?>
                <button class="bd-docs-search__button" type="submit"><?php esc_html_e('Search', 'bricks-docs-kit'); ?></button>
            </form>
        </div>
        <div class="bd-docs-overview__grid">
            <?php if (!$docs) : ?>
                <p class="bd-docs-menu__empty"><?php esc_html_e('No matching docs found for this product.', 'bricks-docs-kit'); ?></p>
            <?php endif; ?>
            <?php foreach ($docs as $doc) : ?>
                    <article class="bd-docs-product-card">
                        <div class="bd-docs-product-card__body">
                            <?php $status = bd_docs_get_status_label($doc->ID); ?>
                            <?php $status_key = get_post_meta($doc->ID, '_bd_docs_status', true); ?>
                            <?php $status_style = function_exists('bd_docs_status_style_attr') ? bd_docs_status_style_attr($status_key) : ''; ?>
                            <?php if ($status) : ?><div><em class="bd-docs-status bd-docs-status--<?php echo esc_attr($status_key); ?>"<?php echo $status_style; ?>><?php echo esc_html($status); ?></em></div><?php endif; ?>
                            <h2 class="bd-docs-product-card__title"><a href="<?php echo esc_url(get_permalink($doc)); ?>"><?php echo esc_html(get_the_title($doc)); ?></a></h2>
                            <?php if (has_excerpt($doc)) : ?><p class="bd-docs-product-card__excerpt"><?php echo esc_html(get_the_excerpt($doc)); ?></p><?php endif; ?>
                            <a class="bd-docs-product-card__cta" href="<?php echo esc_url(get_permalink($doc)); ?>"><?php esc_html_e('Read article', 'bricks-docs-kit'); ?></a>
                        </div>
                    </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
