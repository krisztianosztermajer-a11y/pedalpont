<?php

if (! function_exists('money')) {
    function money(int|float|string|null $amount): string
    {
        return number_format((int) $amount, 0, ',', ' ').' Ft';
    }
}
