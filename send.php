<?php

include("db.php");

$subject = $_POST['subject'];
$message = $_POST['message'];

$type = $_POST['type'];

$count = $_POST['count'];

$delay = $_POST['delay'];

if($type == "all"){

    $sql = "SELECT * FROM emails";

}
else{

    $sql = "SELECT * FROM emails
            ORDER BY RAND()
            LIMIT $count";
}

$result = mysqli_query($conn, $sql);

$total = mysqli_num_rows($result);

$now = 0;

while($row = mysqli_fetch_assoc($result)){

    $email = $row['email'];

    // 寄信
    mail($email, $subject, $message);

    $now++;

    // 計算進度
    $percent = ($now / $total) * 100;

    echo "寄送給：".$email."<br>";
    echo "進度：".round($percent,2)."%<br><hr>";

    ob_flush();
    flush();

    sleep($delay);
}

echo "全部寄送完成";

?>