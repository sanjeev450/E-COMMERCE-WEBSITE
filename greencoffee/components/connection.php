<?php
    $db_name = 'mysql:host=localhost;dbname=green_coffee';
    $db_user = 'root';
    $db_password = '12345';

    $conn = new PDO($db_name,$db_user,$db_password);

    

    

    function unique_id(){
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charLength = strlen($chars);
        $randomString = '';
        for ($i = 0; $i < 20 ;  $i++) {
            $randomString .= $chars[mt_rand(0, $charLength - 1)];
        }
        return $randomString;
    }
?>