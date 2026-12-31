# Write Your First WordPress Plugin 🔌

![Write Your First WordPress Plugin](cover.png)

> Create a WordPress plugin from scratch: file header, structure, activation, uninstall, translations, updates and a working example.

📖 Read on the blog: [blog.zimin.dev/create-wordpress-plugin-from-scratch-tutorial](https://blog.zimin.dev/create-wordpress-plugin-from-scratch-tutorial/)

▶️ Live demo: [zimindev.github.io/blog-wordpress-first-plugin](https://zimindev.github.io/blog-wordpress-first-plugin/)

Hi, friends! A plugin is not something for big companies. One file with a comment at the top is already a plugin. Let's write a useful one: it shows how long a pizza is baked and counts how many times it was ordered. In the demo it is installed, activated and working.

```php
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
```

## The minimum

Create `wp-content/plugins/pizza-timer/pizza-timer.php` with a comment `Plugin Name:`. It will immediately appear in the list of plugins.

## The structure for growth

```text
pizza-timer/
├── pizza-timer.php      the header and the start
├── uninstall.php        what to clean when it is deleted
├── includes/            classes and functions
├── assets/              css, js
├── languages/
└── readme.txt           a description for the directory
```

## Names must not collide

Two functions with the same name are a fatal error for the whole site. Two ways:

- a namespace, as in the demo: `namespace PizzaTimer;`
- a prefix: `pizza_timer_add_time()`.

Options, hooks and meta keys do not know about namespaces, so they always get a prefix.

## Three moments of life

```php
register_activation_hook(__FILE__, 'pizza_timer_activate');      // create tables, settings
register_deactivation_hook(__FILE__, function () {
    wp_clear_scheduled_hook('pizza_timer_daily');                // stop tasks
});
```

`uninstall.php`:

```php
<?php
defined('WP_UNINSTALL_PLUGIN') || exit;

delete_option('pizza_timer_settings');
delete_post_meta_by_key('pizza_orders');
```

Switching off must not delete data: a person may just be looking for a guilty plugin. Clean only on deletion.

The activation hook does **not** run on updates. If a new version needs changes in the database, compare the number of the version:

```php
add_action('plugins_loaded', function () {
    if (get_option('pizza_timer_version') !== '1.1.0') {
        // changes for the new version
        update_option('pizza_timer_version', '1.1.0');
    }
});
```

## Safety from the first line

- Print through `esc_html()`, `esc_attr()`, `esc_url()`.
- Forms with a nonce and a check of rights.
- Queries only with `$wpdb->prepare()`.

## Translations

```php
echo esc_html__('Ready in', 'pizza-timer');
printf(esc_html(_n('%d minute', '%d minutes', $n, 'pizza-timer')), $n);
```

```bash
wp i18n make-pot . languages/pizza-timer.pot
```

Write in English in the code, and add other languages as files.

## Share it

- **The directory wordpress.org**: free, with a manual check. Before sending run the plugin **Plugin Check**.
- **Your own site or GitHub**: add the header `Update URI: https://example.com/pizza-timer`, so that WordPress does not replace your plugin with a stranger with the same name.

## When you do not need a plugin

Five lines for one site can live in a child theme. But as soon as it is about data (post types, forms), take a plugin: after changing the theme the data must stay available.

Read more: [Plugin Basics](https://developer.wordpress.org/plugins/plugin-basics/).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real WordPress in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-wordpress-playground](https://github.com/zimindev/blog-wordpress-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-the-structure-for-growth.txt](examples/02-the-structure-for-growth.txt)
- [03-three-moments-of-life.php](examples/03-three-moments-of-life.php)
- [04-three-moments-of-life.php](examples/04-three-moments-of-life.php)
- [05-three-moments-of-life.php](examples/05-three-moments-of-life.php)
- [06-translations.php](examples/06-translations.php)
- [07-translations.sh](examples/07-translations.sh)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
