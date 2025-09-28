<?php

namespace core\RiRRender;

use core\RiRTemplateEngine\TemplateEngine;

class Render
{

    public static function Load($Page, $Data = null, $Array = null)
    {
        $Template = new TemplateEngine($Page, $Data, $Array);
        $Template->RunTemplating();
    }
}