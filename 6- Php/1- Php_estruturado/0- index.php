<html>
    <head>  
        <meta charset="utf-8"/>
    </head> 
    <body>
    <p><?= 'Utilizando a tag de impressão'; ?></p>

        <?php 
            echo 'Utilizando a tag padrão'; 
            $a = 'Imprimindo o valor de uma variável!';
            echo '<hr>';
            echo $a;
            echo '<hr>';
        ?>
        <?= 'Utilizando a tag de impressão'; ?>
    </body>
</html>