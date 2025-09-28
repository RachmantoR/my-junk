<?php

namespace core\RiREnvReader;
use Exception;

class EnvReader
{
    private $FileEnv = __DIR__."../../../env/.env";
    private $ChoppedData = [];
    private $RequestedData = [];
    private $RawData;

    public function __construct()
    {
        $this->RawData = file_get_contents($this->FileEnv);
    }

    public function parse()
    {
        preg_match_all("/([a-zA-Z0-9_]+)=([a-zA-Z0-9_]+)/i", $this->RawData, $Matches, PREG_SET_ORDER);
        foreach($Matches as $item)
        {
            $this->ChoppedData[$item[1]] = $item[2];
        }
        preg_match_all("/([a-zA-Z0-9_]+)=(?![a-zA-Z0-9_]+)/i", $this->RawData, $Matches, PREG_SET_ORDER);
        foreach($Matches as $item)
        {
            $this->ChoppedData[$item[1]] = "";
        }
        return $this;
    }

    public function prep($key)
    {
        $this->RequestedData[] = $this->ChoppedData[$key];
        return $this;
    }

    public function grab()
    {
        return $this->RequestedData;
    }

    public function check()
    {
        echo "<pre>";
        var_dump($this->ChoppedData);
    }
}