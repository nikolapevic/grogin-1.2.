<?php

/**
 * page.php
 * @package WordPress
 * @subpackage Grogin
 * @since Grogin 1.0
 */
?>

<?php get_header(); ?>

<?php $elementor_page = get_post_meta(get_the_ID(), '_elementor_edit_mode', true); ?>

<?php if (class_exists('woocommerce')) { ?>

    <?php if (is_cart()) { ?>
        <div class="page-wrapper shop-page-default">
            <div class="container">
                <?php woocommerce_breadcrumb(); ?>

                <?php while (have_posts()) : the_post(); ?>
                    <?php the_content(); ?>
                    <?php wp_link_pages(array('before' => '<div class="klb-pagination">' . esc_html__('Pages:', 'grogin'), 'after'  => '</div>', 'next_or_number' => 'number')); ?>
                <?php endwhile; ?>
            </div>
        </div>
    <?php } elseif (is_checkout()) { ?>
        <div class="page-wrapper shop-page-default">
            <div class="container">
                <?php woocommerce_breadcrumb(); ?>

                <?php while (have_posts()) : the_post(); ?>
                    <?php the_content(); ?>
                    <?php wp_link_pages(array('before' => '<div class="klb-pagination">' . esc_html__('Pages:', 'grogin'), 'after'  => '</div>', 'next_or_number' => 'number')); ?>
                <?php endwhile; ?>
            </div>
        </div>
    <?php } elseif (is_account_page()) { ?>
        <div class="page-wrapper shop-page-default my-account-page">
            <div class="container">
                <?php woocommerce_breadcrumb(); ?>

                <?php while (have_posts()) : the_post(); ?>
                    <?php the_content(); ?>
                    <?php wp_link_pages(array('before' => '<div class="klb-pagination">' . esc_html__('Pages:', 'grogin'), 'after'  => '</div>', 'next_or_number' => 'number')); ?>
                <?php endwhile; ?>
            </div>
        </div>
    <?php } elseif ($elementor_page) { ?>

        <?php while (have_posts()) : the_post(); ?>
            <?php the_content(); ?>
            <?php wp_link_pages(array('before' => '<div class="klb-pagination">' . esc_html__('Pages:', 'grogin'), 'after'  => '</div>', 'next_or_number' => 'number')); ?>
        <?php endwhile; ?>

    <?php } else { ?>
        <div class="empty-klb"></div>
        <div class="klb-page page-wrapper shop-page-default section">
            <div class="container">
                <div class="row ">
                    <div class="col-12 col-lg-10 offset-lg-1">
                        <?php while (have_posts()) : the_post(); ?>
                            <h1 class="klb-page-title"><?php the_title(); ?></h1>
                            <div class="klb-post">
                                <?php the_content(); ?>
                                <?php wp_link_pages(array('before' => '<div class="klb-pagination">' . esc_html__('Pages:', 'grogin'), 'after'  => '</div>', 'next_or_number' => 'number')); ?>
                            </div>
                        <?php endwhile; ?>
                        <div class="single-post">
                            <?php comments_template(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } else { ?>

    <?php if ($elementor_page) { ?>

        <?php while (have_posts()) : the_post(); ?>
            <?php the_content(); ?>
            <?php wp_link_pages(array('before' => '<div class="klb-pagination">' . esc_html__('Pages:', 'grogin'), 'after'  => '</div>', 'next_or_number' => 'number')); ?>
        <?php endwhile; ?>

    <?php } else { ?>
        <div class="empty-klb"></div>
        <div class="klb-page page-wrapper shop-page-default section">
            <div class="container">
                <div class="row ">
                    <div class="col-12 col-lg-10 offset-lg-1">
                        <?php while (have_posts()) : the_post(); ?>
                            <h1 class="klb-page-title"><?php the_title(); ?></h1>
                            <div class="klb-post">
                                <?php the_content(); ?>
                                <?php wp_link_pages(array('before' => '<div class="klb-pagination">' . esc_html__('Pages:', 'grogin'), 'after'  => '</div>', 'next_or_number' => 'number')); ?>
                            </div>
                        <?php endwhile; ?>
                        <div class="single-post">
                            <?php comments_template(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>
<div
    class="container"
    style="">

    <h5>Ispisi returnova funkcija idu na ovaj page</h5>
    <p style="font-style: italic;">Namjena: Brzo testiranje backenda</p>

    <div style="margin: 30px 0;">
        <hr />
    </div>

    <?php

    // if (! function_exists('is_plugin_active')) {
    //     include_once(ABSPATH . 'wp-admin/includes/plugin.php');
    // }

    // if (is_plugin_active('dokan-nearby-products/dokan-nearby-products.php')) {
    //     echo "Dokan plugin active";
    // }

    //server time not good, 1hr late from Zagreb, hardcoding going to Zagreb time
    // $currentDateTime = date('d/m H:i');

    function check_if_product_stock_done_for_day_test($start_pickup_time = null, $end_pickup_time = null)
    {
        // start_pickup_time, end_pickup_time --> string, HH:MM format
        if ($start_pickup_time == null || $end_pickup_time == null) {
            return true;
        }

        // Set the timezone to Zagreb
        $currentTime = new DateTime('now', new DateTimeZone('Europe/Zagreb'));

        // Attempt to create DateTime objects for start and end times
        $startTime = DateTime::createFromFormat('H:i', $start_pickup_time, new DateTimeZone('Europe/Zagreb'));
        $endTime = DateTime::createFromFormat('H:i', $end_pickup_time, new DateTimeZone('Europe/Zagreb'));

        // Validate the format by checking if the DateTime objects were created successfully
        if (!$startTime || !$endTime || $startTime->format('H:i') !== $start_pickup_time || $endTime->format('H:i') !== $end_pickup_time) {
            // Return true if either time is not in the correct format
            return true;
        }

        // Check if current time is before start or after end time
        if ($currentTime < $startTime || $currentTime > $endTime) {
            return true;
        }
        return false;
    }

    $products_query_args = [
        'limit' => -1,
        'stock_status' => 'instock',
        'status' => 'publish',
    ];

    $products_query = wc_get_products($products_query_args);

    $products_arr = [];

    foreach ($products_query as $product) {
        $id = $product->get_id();
        $product_arr = [
            'id' => $id,
            'name' => $product->get_name(),
            'post_author' => get_post_field('start_pickup_time', $id),
            'start_pickup_time' => get_post_field('start_pickup_time', $id),
            'end_pickup_time' => get_post_field('end_pickup_time', $id),
            'current_stock' => $product->get_stock_quantity(),
        ];
        $products_arr[] = $product_arr;
    }

    foreach ($products_arr as &$product) {
        $product["stock_needs_to_be_nulled"] = false;
        if ((int)$product["current_stock"] > 0) {
            $product["stock_needs_to_be_nulled"] = check_if_product_stock_done_for_day_test($product['start_pickup_time'], $product['end_pickup_time']);
        }
        if ($product["stock_needs_to_be_nulled"]) {
            $productObj = wc_get_product($product["id"]);
            // $product["obj"] = $productObj;
            // $productObj->set_stock_quantity(0);
            // $productObj->save();
        }
    }

    ?>
    <br />
    <br />
    <p>function test:</p>
    <?php print_r(check_if_product_stock_done_for_day_test("10:00", "14:00")) ?>

    <br />
    <br />
    <p>Produts:</p>
    <br />
    <pre>
    <?php print_r($products_arr) ?>
    </pre>
</div>