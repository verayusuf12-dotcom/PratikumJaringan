<?php
namespace Src\Controllers;

use Src\Helpers\Response;

class VersionController extends BaseController
{
    public function show()
    {
        Response::json([
            'status' => 'success',
            'version' => '8.1.10',
            'message' => 'API version info'
        ]);
    }
}