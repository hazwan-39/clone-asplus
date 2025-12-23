<?php

if (!function_exists('encodeUserId')) {
    function encodeUserId($userId)
    {
        return str_pad(base_convert($userId, 10, 36), 6, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('decodeUserId')) {
    function decodeUserId($encodedUserId)
    {
        return base_convert($encodedUserId, 36, 10);
    }
}
