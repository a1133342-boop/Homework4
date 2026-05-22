<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>垃圾郵件寄送系統</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>垃圾郵件寄送系統</h1>

<h2>新增 Email</h2>

<form action="add_email.php" method="post">
    Email：
    <input type="text" name="email">
    <input type="submit" value="新增">
</form>

<hr>

<h2>Email 清單</h2>

<table border="1">
<tr>
    <th>No.</th>
    <th>Email</th>
</tr>

<?php

$sql = "SELECT * FROM emails";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "</tr>";
}

?>

</table>

<hr>

<h2>寄送設定</h2>

<form action="send.php" method="post">

主旨：
<input type="text" name="subject">

<br><br>

內容：
<br>
<textarea name="message" rows="10" cols="50"></textarea>

<br><br>

寄送方式：

<select name="type">
    <option value="all">全部寄送</option>
    <option value="random">隨機寄送</option>
</select>

<br><br>

隨機寄送幾筆：
<input type="number" name="count">

<br><br>

間隔秒數：
<input type="number" name="delay" value="1">

<br><br>

<input type="submit" value="開始寄送">

</form>

</body>
</html>