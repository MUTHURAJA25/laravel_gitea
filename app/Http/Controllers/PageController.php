<?php

namespace App\Http\Controllers;
use Illuminate\View\View;
class PageController extends Controller
{
    /**
     * @param $page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|object|void
     */
    public function index($page): View
    {
        $metaTags = $this->getMetaTags($page);

        if (view()->exists($page)) {
            return view($page, compact('metaTags'));
        } else {
            abort(404);
        }
    }
}
