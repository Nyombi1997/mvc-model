<?php

class MyAutoload
{
    public static function start()
    {
        spl_autoload_register([__CLASS__, 'autoload']);

        $root = __DIR__;
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        $baseUrl = $scriptDir === '' || $scriptDir === '/' ? '/' : $scriptDir . '/';

        self::defineOnce('ROOT', $root . '/');
        self::defineOnce('HOST', self::detectScheme() . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $baseUrl);
        self::defineOnce('BASE_URL', $baseUrl);
        self::defineOnce('ASSET', $baseUrl . 'asset/');

        self::defineOnce('CONTROLLER', ROOT . 'controller/');
        self::defineOnce('VIEW', ROOT . 'view/');
        self::defineOnce('CLASSES', ROOT . 'classes/');
        self::defineOnce('MODEL', ROOT . 'model/');
        self::defineOnce('SERVICE', ROOT . 'service/');
        self::defineOnce('CONFIG', ROOT . 'config/');
        self::defineOnce('FONCTION', ROOT . 'fonctions/');
        self::defineOnce('VENDOR', ROOT . 'vendor/');
        self::defineOnce('PAGE', ROOT . 'page/');

        date_default_timezone_set('Europe/Paris');
    }

    public static function autoload($class)
    {
        if (strpos($class, '\\') !== false) {
            return;
        }

        foreach ([MODEL, SERVICE, CONTROLLER, CLASSES, VIEW] as $directory) {
            $file = $directory . $class . '.php';
            if (file_exists($file)) {
                include_once $file;
                return;
            }
        }
    }

    private static function defineOnce($name, $value)
    {
        if (!defined($name)) {
            define($name, $value);
        }
    }

    private static function detectScheme()
    {
        $https = $_SERVER['HTTPS'] ?? '';
        return !empty($https) && $https !== 'off' ? 'https' : 'http';
    }
}
