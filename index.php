<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>PHP Bookstore</title>
</head>
<body>
    <h1>BOOKSTORE123</h1>
    <h2>Danh sach sach</h2>

    <?php
    $books = [
        ["Lap trinh Python", 120000],
        ["Lap trinh Java", 150000],
        ["Co so du lieu", 100000],
        ["Lap trinh PHP", 110000],
        ["Phat trien phan mem", 130000]
    ];
    ?>

    <table border="1" cellpadding="10">
        <tr>
            <th>STT</th>
            <th>Ten sach</th>
            <th>Gia tien</th>
        </tr>

        <?php foreach ($books as $i => $book): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($book[0]) ?></td>
            <td><?= number_format($book[1]) ?> VND</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>