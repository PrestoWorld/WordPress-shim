<?php
namespace Plugins\WordpressSeoPremium;

class Functions {
    public static function yoastSEOPremium() {
        if (function_exists('YoastSEO')) {
            return YoastSEO();
        }
        if (function_exists('YoastSEOPremium_global')) {
            return YoastSEOPremium_global();
        }
        return null;
    }
}
