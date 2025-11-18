<?php
error_reporting(E_ALL); ini_set('display_errors',1);
$plain = '123456';
$hash_new = password_hash($plain, PASSWORD_DEFAULT);
echo "plain: ".htmlentities($plain)."<br>\n";
echo "hash_new: ".htmlentities($hash_new)."<br>\n";
echo "verify(new): ".(password_verify($plain,$hash_new) ? 'TRUE' : 'FALSE')."<br>\n";
