<?php

namespace Zycomposer\Autoload;
defined('BASEPATH') OR exit('No direct script access allowed');

// 使用示例：
/*
$loader = new EnhancedClassLoader();

*/

class EnhancedClassLoader
{
   
    // 存储第三方包的 PSR-0 映射  
    private $thirdPartyPsr0 = [];
    
    // 类映射表（用于快速查找）
    public $classMap = [];

    // PSR-0
    public $prefixesPsr0 = array();  // static中定义的结构数组

    // PSR-4 第三方
    public $thirdPartyPsr4 = array();

    // authoritative class map
    private $classMapAuthoritative;

    // apcuPrefix
    private $apcuPrefix;

    /**
     * Turns off searching the prefix and fallback directories for classes
     * that have not been registered with the class map.
     *
     * @param bool $classMapAuthoritative
     */
    public function setClassMapAuthoritative($classMapAuthoritative)
    {
        $this->classMapAuthoritative = $classMapAuthoritative;
    }

    /**
     * Should class lookup fail if not found in the current class map?
     *
     * @return bool
     */
    public function isClassMapAuthoritative()
    {
        return $this->classMapAuthoritative;
    }

    /**
     * APCu prefix to use to cache found/not-found classes, if the extension is enabled.
     *
     * @param string|null $apcuPrefix
     */
    public function setApcuPrefix($apcuPrefix)
    {
        $this->apcuPrefix = function_exists('apcu_fetch') && ini_get('apc.enabled') ? $apcuPrefix : null;
    }

    /**
     * The APCu prefix in use, or null if APCu caching is not enabled.
     *
     * @return string|null
     */
    public function getApcuPrefix()
    {
        return $this->apcuPrefix;
    }    

    /**
     * 添加第三方 PSR-4 自动加载配置
     */
    public function addThirdPartyPsr4($prefix, $paths, $prepend = false)
    {
        if (!$prefix) {
            // 注册根命名空间
            if ($prepend) {
                $this->thirdPartyPsr4 = array_merge(
                    (array) $paths,
                    $this->thirdPartyPsr4
                );
            } else {
                $this->thirdPartyPsr4 = array_merge(
                    $this->thirdPartyPsr4,
                    (array) $paths
                );
            }
        } else {
            $length = strlen($prefix);
            if ('\\' !== $prefix[$length - 1]) {
                throw new \InvalidArgumentException("PSR-4 prefix must end with namespace separator.");
            }
            
            if (!isset($this->thirdPartyPsr4[$prefix])) {
                $this->thirdPartyPsr4[$prefix] = (array) $paths;
            } elseif ($prepend) {
                $this->thirdPartyPsr4[$prefix] = array_merge(
                    (array) $paths,
                    $this->thirdPartyPsr4[$prefix]
                );
            } else {
                $this->thirdPartyPsr4[$prefix] = array_merge(
                    $this->thirdPartyPsr4[$prefix],
                    (array) $paths
                );
            }
        }
    }

    /**
     * 添加第三方 PSR-0 自动加载配置
     */
    public function addThirdPartyPsr0($prefix, $paths, $prepend = false)
    {
        if (!$prefix) {
            if ($prepend) {
                $this->thirdPartyPsr0 = array_merge(
                    (array) $paths,
                    $this->thirdPartyPsr0
                );
            } else {
                $this->thirdPartyPsr0 = array_merge(
                    $this->thirdPartyPsr0,
                    (array) $paths
                );
            }
        } else {
            $first = $prefix[0];
            if (!isset($this->thirdPartyPsr0[$first][$prefix])) {
                $this->thirdPartyPsr0[$first][$prefix] = (array) $paths;
            } elseif ($prepend) {
                $this->thirdPartyPsr0[$first][$prefix] = array_merge(
                    (array) $paths,
                    $this->thirdPartyPsr0[$first][$prefix]
                );
            } else {
                $this->thirdPartyPsr0[$first][$prefix] = array_merge(
                    $this->thirdPartyPsr0[$first][$prefix],
                    (array) $paths
                );
            }
        }
    }

    /**
     * 添加类映射
     */
    public function addClassMap(array $classMap)
    {
        $this->classMap = array_merge($this->classMap, $classMap);
    }

    /**
     * 增强的文件查找方法
     */
    public function findFile($class)
    {
        // 1. 首先检查类映射表（最快）
        if (isset($this->classMap[$class])) {
            return $this->classMap[$class];
        }

        // 2. 尝试第三方 PSR-4 自动加载
        $file = $this->findThirdPartyPsr4($class);
        if ($file) {
            return $file;
        }

        // 3. 尝试第三方 PSR-0 自动加载
        $file = $this->findThirdPartyPsr0($class);
        if ($file) {
            return $file;
        }

        // 4. 最后尝试通用 PSR-0 查找
        $file = $this->findUniversalPsr0($class);
        
        return $file;
    }

    /**
     * 第三方 PSR-4 文件查找
     */
    private function findThirdPartyPsr4($class)
    {
        $logicalPath = strtr($class, '\\', DIRECTORY_SEPARATOR) . '.php';
        
        $first = $class[0];
        if (isset($this->thirdPartyPsr4[$first])) {
            foreach ($this->thirdPartyPsr4 as $prefix => $dirs) {
                if (0 === strpos($class, $prefix)) {
                    foreach ($dirs as $dir) {
                        $file = $dir . DIRECTORY_SEPARATOR . substr($logicalPath, strlen($prefix));
                        if (file_exists($file)) {
                            return $file;
                        }
                    }
                }
            }
        }
        
        return false;
    }

    /**
     * 第三方 PSR-0 文件查找
     */
    private function findThirdPartyPsr0($class)
    {
        if (false !== $pos = strrpos($class, '\\')) {
            // 命名空间类名
            $namespace = substr($class, 0, $pos);
            $className = substr($class, $pos + 1);
            $logicalPath = strtr($namespace, '\\', DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        } else {
            // PEAR 风格类名
            $logicalPath = '';
            $className = $class;
        }
        
        $logicalPath .= strtr($className, '_', DIRECTORY_SEPARATOR) . '.php';
        
        $first = $class[0];
        if (isset($this->thirdPartyPsr0[$first])) {
            foreach ($this->thirdPartyPsr0[$first] as $prefix => $dirs) {
                if (0 === strpos($class, $prefix)) {
                    foreach ($dirs as $dir) {
                        $file = $dir . DIRECTORY_SEPARATOR . $logicalPath;
                        if (file_exists($file)) {
                            return $file;
                        }
                    }
                }
            }
        }
        
        return false;
    }

    /**
     * 通用 PSR-0 文件查找（兼容现有框架）
     */
    private function findUniversalPsr0($class)
    {
        // 现有框架的类名格式：Zy_Helper_Reg
        $segments = explode('_', $class);
        if (count($segments) < 2) {
            return false;
        }

        $prefix = $segments[0];
        $basePath = $this->findBasePathForPrefix($prefix);
        
        if (!$basePath) {
            return false;
        }

        $path = $basePath;
        $isTwig = (stripos($basePath, 'twig') !== false);
        
        // 构建路径
        for ($i = 1; $i < count($segments) - 1; $i++) {
            if ($isTwig) {
                $path .= $segments[$i] . DIRECTORY_SEPARATOR;
            } else {
                $path .= strtolower($segments[$i]) . DIRECTORY_SEPARATOR;
            }
        }

        $className = $segments[count($segments) - 1];
        
        // 尝试小写文件名
        $file = $path . strtolower($className) . '.php';
        if (file_exists($file)) {
            return $file;
        }
        
        // 尝试原文件名
        $file = $path . $className . '.php';
        if (file_exists($file)) {
            return $file;
        }

        return false;
    }

    /**
     * 根据前缀查找基础路径
     */
    private function findBasePathForPrefix($prefix)
    {
        // 检查现有的前缀映射
        if (isset($this->prefixesPsr0[$prefix])) {
            return $this->prefixesPsr0[$prefix];
        }
        
        // 可以在这里添加更多前缀映射逻辑
        switch ($prefix) {
            case 'Alipay':
            case 'Wxpay':
                return VENDORPATH . $prefix . DIRECTORY_SEPARATOR;
            default:
                return false;
        }
    }

    /**
     * Registers this instance as an autoloader.
     *
     * @param bool $prepend Whether to prepend the autoloader or not
     */
    public function register($prepend = false)
    {
        spl_autoload_register(array($this, 'loadClass'), true, $prepend);
    }

    /**
     * Unregisters this instance as an autoloader.
     */
    public function unregister()
    {
        spl_autoload_unregister(array($this, 'loadClass'));
    }

    /**
     * Loads the given class or interface.
     *
     * @param  string    $class The name of the class
     * @return bool|null True if loaded, null otherwise
     */
    public function loadClass($class)
    {
        if ($file = $this->findFile($class)) {
            include $file;
            return true;
        }
    }

}

