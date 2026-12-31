<?php
declare(strict_types=1);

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
    ['POST', '/admin/login', 'AuthController@login'],
    ['POST', '/admin/logout', 'AuthController@logout'],
    ['GET', '/admin', 'AdminController@index'],
];
