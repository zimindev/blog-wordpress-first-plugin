<?php

echo esc_html__('Ready in', 'pizza-timer');
printf(esc_html(_n('%d minute', '%d minutes', $n, 'pizza-timer')), $n);
