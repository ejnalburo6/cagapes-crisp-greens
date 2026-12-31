<?php
declare(strict_types=1);

/** Route definitions are registered by the lightweight router in public/index.php. */
return [
    ['GET', '/', 'HomeController@index'],
    ['GET', '/our-story', 'PageController@story'],
    ['GET', '/our-farm', 'PageController@farm'],
    ['GET', '/growing-process', 'PageController@growingProcess'],
    ['GET', '/recognitions', 'PageController@recognitions'],
    ['GET', '/gallery', 'PageController@gallery'],
    ['GET', '/shop', 'ShopController@index'],
    ['GET', '/visit-our-farm', 'VisitController@index'],
    ['GET', '/contact', 'PageController@contact'],
    ['GET', '/admin/login', 'AuthController@showLogin'],
];
