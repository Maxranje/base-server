<?php

define('APP_NAME',  'mapi');
define('ENV',       'development');
define('BASEPATH',  dirname(__FILE__).DIRECTORY_SEPARATOR);
define('SYSPATH',   BASEPATH . 'library/');
define('VIEWPATH',  BASEPATH . 'public/mis');
define('VENDORPATH', BASEPATH . 'vendor/');

# init error reporting by env
switch (ENV) {
	case 'development':
		ini_set('display_errors', 1);
		error_reporting(-1);

        # reset path
        define('HOSTNAME',   "http://127.0.0.1:8020/");        
		break;

	case 'production':
		ini_set('display_errors', 1);
		error_reporting (E_ERROR & E_USER_WARNING);

        # reset path
        define('HOSTNAME',  "https://zdss.cn/");        
		break;

	default:
		exit(1);
}

// 注册系统加载文件
require_once SYSPATH . 'autoload/autoload.php';

// 注册第三方加载文件
require_once VENDORPATH . 'autoload.php';

// 系统启动
Zy_Core_Bootstrap::getInstance()->run();