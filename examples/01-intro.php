<?php
/**
 * Plugin Name: Pizza Timer
 * Description: Shows the baking time and counts orders.
 * Version:     1.0.0
 * Requires PHP: 8.0
 * License:     GPL-2.0-or-later
 */

namespace PizzaTimer;

defined('ABSPATH') || exit;     // nobody opens the file directly

const OPTION = 'pizza_timer_settings';

register_activation_hook(__FILE__, function () {
    add_option(OPTION, ['label' => 'Ready in', 'show' => true]);
});

add_filter('the_content', __NAMESPACE__ . '\add_time');

function add_time(string $content): string
{
    $settings = get_option(OPTION, []);
    $minutes = (int) get_post_meta(get_the_ID(), 'minutes', true);
    if (!is_singular('post') || !$minutes || empty($settings['show'])) {
        return $content;
    }

    return $content . sprintf('<p class="pizza-time">⏱ %s %d min</p>', esc_html($settings['label']), $minutes);
}

function order(int $id): int
{
    $count = 1 + (int) get_post_meta($id, 'pizza_orders', true);
    update_post_meta($id, 'pizza_orders', $count);
    do_action('pizza_timer_ordered', $id, $count);

    return $count;
}

demo(function () {
    echo "Before activation:\n", page_text('/margherita/');
    activate();
    echo "\nAfter activation:\n", page_text('/margherita/');

    add_action('pizza_timer_ordered', fn ($id, $n) => print(get_the_title($id) . " was ordered, total: $n\n"), 10, 2);
    echo "\n";
    order(1);
    order(1);
});
