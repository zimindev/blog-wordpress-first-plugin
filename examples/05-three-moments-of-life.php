<?php

add_action('plugins_loaded', function () {
    if (get_option('pizza_timer_version') !== '1.1.0') {
        // changes for the new version
        update_option('pizza_timer_version', '1.1.0');
    }
});
