<?php require'../header.php'; ?>
<?php
    if(isset($_REQUEST['genre'])){
        foreach($_REQUEST['genre'] as $item){
            echo '<p>', $item, '</p>';
        }
        echo 'に関する情報を送らせていただきます。';
        else{
            echo '情報はお送りしません。';   
        }
    }
?>
<?php require'../footer.php'; ?>