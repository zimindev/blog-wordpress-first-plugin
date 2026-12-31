<?php

register_activation_hook(__FILE__, 'pizza_timer_activate');      // create tables, settings
register_deactivation_hook(__FILE__, function () {
    wp_clear_scheduled_hook('pizza_timer_daily');                // stop tasks
});
