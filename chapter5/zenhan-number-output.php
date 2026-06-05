<?php require'../feader.php'; ?>
<?php
    $count=mb_convert_kana($_REQUEST['number'], 'n');
    if(preg_match('/^[0-9]+$/'), $count){
        
    }