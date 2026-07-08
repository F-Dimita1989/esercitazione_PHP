<?php

class Request
{
    public static function all()
    {
        return array_merge($_GET, $_POST);
    }

    public static function get($key)
    {
        return $_GET[$key] ?? null;
    }

    public static function post($key)
    {
        return $_POST[$key] ?? null;
    }

    public static function input($key)
    {
        return $_POST[$key] ?? $_GET[$key] ?? null;
    }

    public static function method()
    {
        return $_SERVER['REQUEST_METHOD'];
    }
}