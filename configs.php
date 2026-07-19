<?php

    $root_folder = __DIR__;

//$host = "192.168.10.13";
//$host = "localhost";
    $host = "127.0.0.1";
    $db = "imdb";
//$user = "imasa";
    $user = "root";
    $pass = "";
//$pass = "wsgbnd";
    $charset = "utf8mb4";

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = '';

    try{
        $pdo = new PDO($dsn, $user, $pass, $options);
    } catch(PDOException $e){
        exit("Connection failed: " . $e->getMessage());
    }
    global $pdo;

    $CONFIGS['app'] = array('name' => 'IMASA', 'fullname' => 'Institute of Market Agents South Africa');
    $CONFIGS['url'] = array($_SERVER['REQUEST_SCHEME'] . '://', $_SERVER['SERVER_NAME'], $_SERVER['REQUEST_URI']);
    $CONFIGS['path'] = array(
        'active' => str_replace("\\", "/", getcwd()),
        'root' => str_replace("\\", "/", __DIR__),
    );
//$CONFIGS['dir'] = array(
//    'images'  => '/images/',
//    'uploads' => '/uploads/',
//    'docs'    => '/uploads/documents/',
//    'videos'  => '/videos/',
//    'plugins' => 'plugins/',
//);

    $CONFIGS['email'] = array(
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'auth' => 'true',
        'username' => 'origintech.inc@gmail.com',
        'password' => 'mvtjoydusvbopoxw',
        'address' => 'origintech.inc@gmail.com',
        'tls' => 'PHPMailer::ENCRYPTION_STARTTLS',
    );
