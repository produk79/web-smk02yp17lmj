<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

abstract class BaseAdmin extends BaseController
{
    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        helper('admin');
        user_session_start();
    }
}