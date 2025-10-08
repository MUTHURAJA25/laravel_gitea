<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * @param $page
     * @return array|mixed
     */
    protected function getMetaTags($page): mixed
    {
        $metaTag = [];
        $metaJson = public_path('assets/json/meta-tags/' . $page . '.json');

        if (file_exists($metaJson)) {
            $getMetaTag = file_get_contents(public_path('assets/json/meta-tags/' . $page . '.json'));
            $metaTag = json_decode($getMetaTag, true);
        }

        return $metaTag;
    }
}
