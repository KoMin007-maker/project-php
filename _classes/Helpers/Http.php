<?php

namespace Helpers;

class Http
{
    static $base = "http://localhost/project/";

    static function redirect($path, $q="")
    {
        $url = static::$base . $path;
        if($q) $url .="?$q";
        header("location: $url");
        exit();
    }
}

?>