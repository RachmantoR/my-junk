<?php

namespace core\RiROrm;
use core\RiROrm\DBPrepare\Prepare;
use core\RiRConnection\Connection;

class QueryBuilder extends Prepare
{
    protected $table = "";
    private static $queries = [];
    private static $parameter = [];

    public function select($coll = null)
    {
        if($coll == null)
        {
            self::$queries[] = "SELECT * FROM $this->table";
        }
        else
        {
            foreach($coll as $key => $item)
            {
                $coll[$key] = "$this->table." . $item;
            }
            $coll = implode(",", $coll);
            self::$queries[] = "SELECT $coll FROM $this->table";
        }
        return $this;
    }

    public function where($first, $second, $third = null)
    {
        if($third == null)
        {
            self::$queries[] = "WHERE $first = :$first";
            self::$parameter[":$first"] = $second;
        }
        else
        {
            self::$queries[] = "WHERE $first $second :$third";
            self::$parameter[":$first"] = $third;
        }
        return $this;
    }

    public function count()
    {
        foreach(self::$queries as $key => $item)
        {
            if(preg_match("/(SELECT)\s([a-zA-Z*,.]+)\s(FROM)\s([-$-a-zA-Z>]+)/i", $item, $match))
            {
                $match[2] = "COUNT($match[2])";
                $match = array_slice($match, 1);
                self::$queries[$key] = implode(" ", $match);
                break;
            }
        }
        return $this;
    }

    public function send()
    {
        $DB = new Connection;
        $DB->open();
        parent::__construct($DB::$Connection);
        parent::execute(implode(" ", self::$queries), self::$parameter);
        $Data[] = parent::getStatus();
        $Data[] = parent::$Data;
        return $Data;
    }

    public function getQ()
    {
        return implode(" ", self::$queries);
    }
}