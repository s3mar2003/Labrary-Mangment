<?php
namespace App\Trait

trait LoggingTrait{
    public function log(string $action){
        $log =data('Y-m-d H:i:s') ."-".$action.PHP_EOL;
        file_put_contents(__DIR__ .'/../log.txt',$log, FILE_APPEND);
    }
}
?>