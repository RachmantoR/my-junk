<?php

require(__DIR__."/../vendor/autoload.php");

use core\RiROrm\QueryBuilder;

class test extends QueryBuilder
{
    protected $table = "siswa_master";

    public function __construct()
    {
        
    }

    public function get()
    {
        return $this->select()->send();
    }
}

$DATA = (new test)->get();
if($DATA[0])
{
    foreach($DATA[1] as $item)
    {
        echo $item["no"] . " ". $item["nama"] . "<br>";
    }
}