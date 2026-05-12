<?php

namespace core;

use Couchbase\View;

class Post extends RequestMethod
{
    public function __construct()
    {
        parent::__construct($_POST);
    }
}