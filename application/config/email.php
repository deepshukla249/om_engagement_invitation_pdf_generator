<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config = array(
    'protocol'   => 'smtp',
    'smtp_host'  => 'smtp.yourdomain.com',   // e.g. mail.yourdomain.com
    'smtp_user'  => 'noreply@yourdomain.com',
    'smtp_pass'  => 'your email password',
    'smtp_port'  => 587,                     // 465 for ssl, 587 for tls
    'smtp_crypto'=> 'tls',                   // 'ssl' or 'tls' or '' 
    'mailtype'   => 'html',
    'charset'    => 'utf-8',
    'newline'    => "\r\n",
    'crlf'       => "\r\n",
    'wordwrap'   => TRUE,
);
