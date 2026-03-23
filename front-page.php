<?php get_header(); ?>

<?php
// Get ACF values
$announcement_text = get_field('announcement_text') ?: 'Sign up and get 20% off to your first order.';
$announcement_link = get_field('announcement_link_text') ?: 'Sign Up Now';
$hero_heading      = get_field('hero_heading') ?: 'Find clothes that matches your style';
$hero_sub          = get_field('hero_subheading') ?: '';
$hero_btn          = get_field('hero_button_text') ?: 'Shop Now';
$hero_image        = get_field('hero_image');

// Brand logos — individual fields
$brand_logos = array_filter([
    get_field('brand_logo_one'),
    get_field('brand_logo_two'),
    get_field('brand_logo_three'),
    get_field('brand_logo_four'),
    get_field('brand_logo_five'),
]);

// New arrivals — get products from selected category
$na_category = get_field('new_arrivals_category') ?: '';
$products = new WP_Query([
    'post_type'      => 'product',
    'posts_per_page' => 2,
    'tax_query'      => $na_category ? [[
        'taxonomy' => 'product_cat',
        'field'    => 'term_id',
        'terms'    => $na_category,
    ]] : [],
]);
?>

<!-- ANNOUNCEMENT -->
<section id="announcement">
    <p><?php echo esc_html($announcement_text); ?> <span><?php echo esc_html($announcement_link); ?></span></p>
</section>

<!-- HEADER -->
<section id="header">
    <div>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/hamburger.png" alt="menu">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/logo.png" alt="logo">
    </div>
    <div>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/search.png" alt="search">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/cart.png" alt="cart">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/user.png" alt="user">
    </div>
</section>

<!-- HERO -->
<section id="hero">
    <div>
        <p class="heading"><?php echo esc_html($hero_heading); ?></p>
        <p class="sub_heading"><?php echo esc_html($hero_sub); ?></p>
        <button><?php echo esc_html($hero_btn); ?></button>
    </div>
    <div>
        <div class="count_card"><span>200+</span><span>International Brands</span></div>
        <div class="count_card_divider"></div>
        <div class="count_card"><span>2000+</span><span>High Quality Products</span></div>
    </div>
    <div>
        <div class="count_card"><span>30,000+</span><span>Happy Customers</span></div>
    </div>
    <div>
        <div class="hero_image_container">
            <?php if ($hero_image): ?>
                <img src="<?php echo esc_url($hero_image); ?>" alt="hero">
            <?php else: ?>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero_img.jpg" alt="hero">
            <?php endif; ?>
        </div>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/star.png" class="star one" alt="">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/star.png" class="star two" alt="">
    </div>
</section>

<!-- BRANDS -->
<?php if (!empty($brand_logos)): ?>
<section id="brands">
    <!-- Row 1: first 3 logos -->
    <div class="brands_row">
        <?php foreach (array_slice($brand_logos, 0, 3) as $logo): ?>
            <div class="brand_logo">
                <img src="<?php echo esc_url($logo); ?>" alt="brand">
            </div>
        <?php endforeach; ?>
    </div>
    <!-- Row 2: remaining logos -->
    <?php if (count($brand_logos) > 3): ?>
    <div class="brands_row">
        <?php foreach (array_slice($brand_logos, 3) as $logo): ?>
            <div class="brand_logo">
                <img src="<?php echo esc_url($logo); ?>" alt="brand">
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<!-- NEW ARRIVALS -->
<section id="new_arrivals">
    <p class="section_title">New Arrivals</p>
    <div class="products_grid">
        <?php while ($products->have_posts()): $products->the_post();
            global $product;
            $product  = wc_get_product(get_the_ID());
            $rating   = $product->get_average_rating();
            $price    = $product->get_regular_price();
            $sale     = $product->get_sale_price();
            $img_url  = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $discount = ($sale && $price) ? round((($price - $sale) / $price) * 100) : 0;
        ?>
            <div class="product_card">
                <div class="product_image_wrap">
                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title(); ?>">
                </div>
                <div class="product_info">
                    <p class="product_name"><?php the_title(); ?></p>
                    <div class="rating">
                        <div class="stars">
                            <?php for ($i = 1; $i <= 5; $i++):
                                if ($i <= floor($rating)) $class = 'filled';
                                elseif ($i - $rating < 1 && $i - $rating > 0) $class = 'half';
                                else $class = '';
                            ?>
                                <span class="star <?php echo $class; ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <span class="rating_score"><?php echo $rating; ?>/5</span>
                    </div>
                    <div class="pricing">
                        <span class="price_current">$<?php echo $sale ?: $price; ?></span>
                        <?php if ($sale): ?>
                            <span class="price_original">$<?php echo $price; ?></span>
                            <span class="discount_badge">-<?php echo $discount; ?>%</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile;
        wp_reset_postdata(); ?>
    </div>
    <button class="view_all_btn">View All</button>
</section>

<?php get_footer(); ?>