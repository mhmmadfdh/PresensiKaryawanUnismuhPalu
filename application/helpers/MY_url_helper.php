<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('site_url'))
{
    /**
     * Site URL
     *
     * Create a local URL based on your basepath. Segments can be passed via as
     * a string or an array.
     *
     * @param    string    $uri
     * @param    string    $protocol
     * @return    string
     */
    function site_url($uri = '', $protocol = NULL)
    {
        $CI =& get_instance();
        
        if (is_array($uri))
        {
            $uri = implode('/', $uri);
        }

        // Split query string if exists
        $query = '';
        if ($uri != '' && strpos($uri, '?') !== false)
        {
            list($uri, $query) = explode('?', $uri, 2);
            $query = '?' . $query;
        }

        // Encrypt the URI if it's not empty and doesn't look like an already encrypted v/ uri
        if ($uri != '' && strpos($uri, 'v/') !== 0)
        {
            $encoded = strtr(base64_encode($uri), '+/=', '-_~');
            $uri = 'v/' . $encoded;
        }

        return $CI->config->site_url($uri . $query, $protocol);
    }
}

if ( ! function_exists('base_url'))
{
    /**
     * Base URL
     *
     * Create a local URL based on your basepath.
     * Segments can be passed in as a string or an array, same as site_url
     * or a URL to a file can be passed in, e.g. to an image file.
     *
     * @param    string    $uri
     * @param    string    $protocol
     * @return    string
     */
    function base_url($uri = '', $protocol = NULL)
    {
        $CI =& get_instance();
        
        if (is_array($uri))
        {
            $uri = implode('/', $uri);
        }

        // Split query string if exists
        $query = '';
        if ($uri != '' && strpos($uri, '?') !== false)
        {
            list($uri, $query) = explode('?', $uri, 2);
            $query = '?' . $query;
        }

        // We only want to encrypt if it refers to a controller (like admin, karyawan, auth)
        // and avoid encrypting static assets (css, js, images) or already encrypted ones
        if ($uri != '' && strpos($uri, 'v/') !== 0 && !preg_match('/\.(css|js|png|jpg|jpeg|gif|woff|woff2|ttf|svg|ico)$/i', $uri) && !preg_match('/^(assets|uploads)\//i', $uri))
        {
            // Encrypt
            $encoded = strtr(base64_encode($uri), '+/=', '-_~');
            $uri = 'v/' . $encoded;
        }

        return $CI->config->base_url($uri . $query, $protocol);
    }
}
