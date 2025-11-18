<?php
echo 'phpversion: '.phpversion()."<br>\n";
echo 'PASSWORD_BCRYPT constant: '.(defined('PASSWORD_BCRYPT') ? 'yes' : 'no')."<br>\n";
echo 'PASSWORD_DEFAULT constant: '.(defined('PASSWORD_DEFAULT') ? 'yes' : 'no')."<br>\n";
phpinfo();
