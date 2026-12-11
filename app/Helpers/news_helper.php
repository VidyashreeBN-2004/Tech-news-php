<?php

if (!function_exists('article_image_url')) {
    function article_image_url(?string $image): string
    {
        if (empty($image)) {
            return '';
        }

        $filename = basename($image);
        $path     = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $filename;

        if (is_file($path)) {
            return base_url('uploads/' . rawurlencode($filename));
        }

        return '';
    }
}
