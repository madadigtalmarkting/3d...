<?php

require "config.php";


/* تحديث السعر والحجم والحالة */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id"]);

    $projectSize =
        trim($_POST["project_size"]);

    $price =
        floatval($_POST["price"]);

    $status =
        $_POST["status"];


    $sql = "
        UPDATE projects

        SET

        project_size = ?,

        price = ?,

        status = ?

        WHERE id = ?
    ";


    $stmt =
        $conn->prepare($sql);


    $stmt->bind_param(
        "sdsi",
        $projectSize,
        $price,
        $status,
        $id
    );


    $stmt->execute();

}


/* جلب المشاريع */

$result =
    $conn->query(
        "SELECT *
         FROM projects
         ORDER BY id DESC"
    );

?>

