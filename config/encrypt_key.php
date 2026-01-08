<?php

//ENCRYPTION_KEY=a482f929a2ef50bd1a28478ed81c3690c79afa2b390d30f7af6559ff98d3a54e2979fdb14630ba

// owner = $2y$12$riCENGeWjlB1mk6LHAo4tu80bx5oOXG9N2GZFf9yZe6jcPBpdnjVK

//admin = $2y$12$bIpHsypWcM/XEfzat.5bleohBABK2xo/7cBTIfVjO9kB/atNYDCSm

if (!function_exists('easy_decrypt')) {
  function easy_decrypt($encrypted_password = "")
  {
    if ($encrypted_password != '') {
      $key = getenv('ENCRYPTION_KEY'); // Secure key from .env file
      //$encrypted_password = preg_replace('#_#','/',$encrypted_password);
      $encrypted_password = strtr($encrypted_password, ['-' => '+', '_' => '/', '~' => '=']);
      $data = base64_decode($encrypted_password);
      $iv = substr($data, 0, 16);
      $encrypted = substr($data, 16);
      return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
    } else {

      return;
    }
  }
}



?>