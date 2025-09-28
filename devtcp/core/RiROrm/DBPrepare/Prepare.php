<?php

namespace core\RiROrm\DBPrepare;

use core\RiRConnection\Connection;
use PDO;

class Prepare
{
    
    protected static $Data = [];
    protected static $Connection;
    protected $stmt;
    
    protected function __construct($Conn)
    {
        self::$Connection = $Conn;
    }

    protected function execute($Queries, $Data = [])
    {
        $this->stmt = self::$Connection->prepare($Queries);
        $this->stmt->execute($Data);

        return $this;
    }

    protected function getStatus()
    {
        if(!$this->stmt)
        {
            return false;
        }
        self::$Data = $this->stmt->fetchAll(PDO::FETCH_ASSOC);
        return true;
    }
}