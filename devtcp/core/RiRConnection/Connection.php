<?php

namespace core\RiRConnection;

use core\RiREnvReader\EnvReader;
use PDOException;

class Connection
{
    private $Env;
    public static $Connection;

    public function __construct()
    {
        $this->Env = new EnvReader();
        $this->Env->parse()
            ->prep("DB_TYPE")
            ->prep("DB_HOST")
            ->prep("DB_USER")
            ->prep("DB_PASS")
            ->prep("DB_NAME")
        ;
    }

    public function open()
    {
        $Dbprm = [];
        switch ($this->Env->grab()[0])
        {
            case "mysql":
               $Dbprm[] = $this->Env->grab()[0] . ":host=" . $this->Env->grab()[1] . ";dbname=" . $this->Env->grab()[4] . ";";
               $Dbprm[] = $this->Env->grab()[2];
               $Dbprm[] = $this->Env->grab()[3]; 
            break;
            case "sqlite":
               $Dbprm[] = $this->Env->grab()[0] . ":" . $this->Env->grab()[1];
            break;
        }

        try 
        {
            if(!self::$Connection)
            {
                self::$Connection = new \PDO(...$Dbprm);
            }
        }
        catch (PDOException $e)
        {
            echo "something went wrong with your " . $this->Env->grab()[0] . " " . $e->getMessage();    
        }
    }
}