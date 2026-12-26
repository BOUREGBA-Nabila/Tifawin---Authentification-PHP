<?php

function journaliser(string $action): void{
    if(!is_dir("logs")){
        mkdir("logs");
    }
    $file= "logs/connexions.log";
    $f=fopen($file, "a+");
    fwrite($f, date("d-m-Y à H:i:s"). " || " .$action."\n");
    fclose($f);
}


?>