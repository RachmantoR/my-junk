<?php

namespace core\RiRTemplateEngine;

class TemplateEngine
{
    private static $Data;
    private static $Page;
    private static $Array;
    private static $ContentData = [];

    public function __construct($Page, $Data, $Array)
    {
        self::$Page = $Page;
        self::$Data = $Data;
        self::$Array = $Array;
    }

    public function RunTemplating()
    {
        $Array = self::$Array;

        if(!empty(self::$Data))
        {
            extract(self::$Data);
        }

        ob_start();
        include(__DIR__."/../../app/View/".self::$Page.".php");
        self::$Page = ob_get_clean();
        ob_flush();

        if(preg_match('/main\((("[^"]*"|[^)])+)\)/s', self::$Page, $mainPage))
        {
            preg_match_all('/loadFrom\((("[^"]*"|[^)])+)\)/s', self::$Page, $loadFrom);
            foreach($loadFrom[1] as $item)
            {
                $DataSplit = preg_split('/,(?=(?:[^"]*"[^"]*")*[^"]*$)/', $item);
                $DataSplit[0] = preg_replace('/^"|"$/', '', trim($DataSplit[0]));
                $DataSplit[1] = preg_replace('/^"|"$/', '', trim($DataSplit[1]));   

                ob_start();
                include(__DIR__."/../../app/View/".$DataSplit[0].".php");
                $LoadFromPage = ob_get_clean();
                ob_flush();

                preg_match('/set\("'.preg_quote($DataSplit[1], '/').'",\s*(("(?:[^"\\\\]|\\\\.)*"|[^)])*)\)/s', $LoadFromPage, $res);
                self::$Page = preg_replace('/loadFrom\('.preg_quote($item, '/').'\)/s', htmlspecialchars(preg_replace('/^"|"$/', '', trim($res[1]))), self::$Page);
            }
            
            preg_match_all('/set\((("[^"]*"|[^)])+)\)/s', self::$Page, $setContent);
            foreach($setContent[1] as $item)
            {
                $DataSplit = preg_split('/,(?=(?:[^"]*"[^"]*")*[^"]*$)/', $item);
                $DataSplit[0] = preg_replace('/^"|"$/', '', trim($DataSplit[0]));
                $DataSplit[1] = preg_replace('/^"|"$/', '', trim($DataSplit[1]));
                
                self::$ContentData[$DataSplit[0]] = $DataSplit[1];
            }

            $this->LoadMain(self::$ContentData);
        }
        else
        {
            self::$Page = preg_replace('/set\((?:[^"]*"[^"]*")*\)/s', "", self::$Page);
            self::$Page = preg_replace('/loadFrom\((?:[^"]*"[^"]*")*\)/s', "", self::$Page);
            echo self::$Page;
        }
    }

    private function LoadMain($MainTemplate = null)
    {
        preg_match('/main\((("[^"]*"|[^)])+)\)/s', self::$Page, $main);
        $main = preg_replace('/^"|"$/', '', $main[1]);
        $page = file_get_contents(__DIR__."/../../app/View/".$main.".php");

        
        preg_match_all('/load\((("[^"]*"|[^)])+)\)/s', $page, $load);
        foreach($load[1] as $item)
        {
            $keyword = preg_replace('/^"|"$/', '', $item);
            $page = preg_replace('/load\("'.preg_quote($keyword, '/').'"\)/s', htmlspecialchars_decode($MainTemplate[$keyword]), $page);

        }

        echo $page;
    }
}