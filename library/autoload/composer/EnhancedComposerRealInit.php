<?php

defined('SYSPATH') OR exit('No direct script access allowed');

class EnhancedComposerRealInit
{
    private static $loader;

    public static function loadClassLoader($class)
    {
        if ('Zycomposer\Autoload\EnhancedClassLoader' === $class) {
            require SYSPATH . '/autoload/composer/EnhancedClassLoader.php';
        }
    }

    public static function getLoader()
    {
        if (null !== self::$loader) {
            return self::$loader;
        }

        spl_autoload_register(array('EnhancedComposerRealInit', 'loadClassLoader'), true, true);
        self::$loader = $loader = new \Zycomposer\Autoload\EnhancedClassLoader();
        spl_autoload_unregister(array('EnhancedComposerRealInit', 'loadClassLoader'));

        require_once SYSPATH . '/autoload/composer/EnhancedComposerStaticInit.php';
        call_user_func(\Zycomposer\Autoload\EnhancedComposerStaticInit::getInitializer($loader));

        $loader->register(true);
        return $loader;
    }
}
