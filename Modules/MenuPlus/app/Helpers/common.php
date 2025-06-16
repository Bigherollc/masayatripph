<?php

if (!function_exists('dereference')) {
    function dereference($data) {
        return (object) $data;
    }
}

if (!function_exists('encode_html_entities')) {
    function encode_html_entities($data) {
        if (is_object($data) || is_array($data)) {
            foreach ($data as &$value) {
                $value = encode_html_entities($value);
            }
        } else {
            $data = e($data);
        }

        return $data;
    }
}