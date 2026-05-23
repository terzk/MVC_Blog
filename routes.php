<?php
return [
    'home'          => ['controller' => 'PostController', 'action' => 'index'],
    'post_show'     => ['controller' => 'PostController', 'action' => 'show'],
    'post_add'      => ['controller' => 'PostController', 'action' => 'add'],
    'post_store'    => ['controller' => 'PostController', 'action' => 'store'],
    'post_edit'     => ['controller' => 'PostController', 'action' => 'edit'],
    'post_update'   => ['controller' => 'PostController', 'action' => 'update'],
    'post_delete'   => ['controller' => 'PostController', 'action' => 'delete'],
    'login'         => ['controller' => 'AuthController', 'action' => 'login'],
    'login_post'    => ['controller' => 'AuthController', 'action' => 'authenticate'],
    'logout'        => ['controller' => 'AuthController', 'action' => 'logout'],
    'register'      => ['controller' => 'AuthController', 'action' => 'register'],
    'register_post' => ['controller' => 'AuthController', 'action' => 'storeUser']
];