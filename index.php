<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php study</title>
    <style>
        .bg{
            background-color: gray;
        }
    </style>
</head>
<body>
    <?= "membuat table" ?>
    <table border="1">
        <?php for($i = 0; $i<=5; $i++) : ?>
            <?php if($i % 2 == 0) : ?>
                <tr class="bg">

            <?php endif ?>
                <?php for($j = 0 ; $j<=5;$j++) : ?>
                    <td><?= "$i,$j" ?></td>
                <?php endfor ?>
            </tr>
        <?php endfor?>
    </table>
</body>
</html>