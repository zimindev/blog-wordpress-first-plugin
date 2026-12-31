<?php
defined('WP_UNINSTALL_PLUGIN') || exit;

delete_option('pizza_timer_settings');
delete_post_meta_by_key('pizza_orders');
