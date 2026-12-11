<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function add()
    {
        return view('pages/add');
    }

    public function article()
    {
        return view('pages/article');
    }

    public function edit()
    {
        return view('pages/edit');
    }

    public function post()
    {
        return view('pages/post');
    }

    public function subscribe()
    {
        return view('pages/subscribe');
    }

    public function account()
    {
        return view('pages/account');
    }
}