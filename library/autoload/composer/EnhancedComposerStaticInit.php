<?php

namespace Zycomposer\Autoload;
defined('SYSPATH') OR exit('No direct script access allowed');

class EnhancedComposerStaticInit
{
    public static $prefixesPsr0 = [
        'Service' => BASEPATH . 'models/service/',
        'Dao'     => BASEPATH . 'models/provider/',
        'Twig'    => SYSPATH . 'twig/',
        'Zy'      => SYSPATH,
    ];

    // 第三方包的 PSR-4 配置
    public static $thirdPartyPsr4 = [
        'Alipay\\' => [VENDORPATH . 'alipay-sdk-php/src'],
        'Wxpay\\'  => [VENDORPATH . 'wxpay-sdk-php/src'],
    ];

    // 类映射
    public static $classMap = [
        // 可以预置一些常用类的映射
    ];

    public static function getInitializer(EnhancedClassLoader $loader)
    {
        return \Closure::bind(function () use ($loader) {
            $loader->prefixesPsr0 = EnhancedComposerStaticInit::$prefixesPsr0;
            $loader->thirdPartyPsr4 = EnhancedComposerStaticInit::$thirdPartyPsr4;
            $loader->classMap = EnhancedComposerStaticInit::$classMap;
        }, null, EnhancedClassLoader::class);
    }
}
