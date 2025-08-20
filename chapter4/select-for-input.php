<?php require'../header.php'; ?>
<p>購入数を入力してください</P>
<form action="select-for-output.php" method="post">
    <select name="count">
        <?php
            for($i=0; $i<10; $i++){
                echo '<option value="', $i,'">', $i, '</option>';
            }
        ?>
    </select>
<p><input type="submit" value="確定"></p>
<?php require'../footer.php'; ?>