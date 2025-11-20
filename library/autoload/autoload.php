<?php

defined('SYSPATH') OR exit('No direct script access allowed');

require_once SYSPATH . '/autoload/composer/EnhancedComposerRealInit.php';
return EnhancedComposerRealInit::getLoader();
