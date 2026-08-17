<?php

require "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["customer_name"]);
    $phone = trim($_POST["phone"]);

    /* Note */
    $note = trim($_POST["note"] ?? "");

    /* Point */
    $point = $_POST["point"] ?? "";

    if ($name == "" || $phone == "") {

        $message = "من فضلك ادخل الاسم ورقم الهاتف";

    } elseif ($point == "") {

        $message = "من فضلك اختر Point";

    } elseif (!isset($_FILES["stl_file"])) {

        $message = "من فضلك اختر ملف STL";

    } else {

        $file = $_FILES["stl_file"];

        $fileName = basename($file["name"]);

        $fileSize = $file["size"];

        $extension = strtolower(
            pathinfo($fileName, PATHINFO_EXTENSION)
        );


        /* التأكد أن الملف STL */

        if ($extension != "stl") {

            $message = "يسمح فقط بملفات STL";

        }

        /* أقصى حجم 50 MB */

        elseif ($fileSize > 50 * 1024 * 1024) {

            $message = "حجم الملف يجب ألا يتجاوز 50 MB";

        }

        else {

            /* إنشاء اسم جديد للملف */

            $newFileName =
                time() . "_" .
                uniqid() . "_" .
                $fileName;


            $uploadPath =
                "uploads/" . $newFileName;


            /* رفع الملف */

            if (move_uploaded_file(
                $file["tmp_name"],
                $uploadPath
            )) {


                /* حفظ البيانات في MySQL */

                $sql = "
                    INSERT INTO projects
                    (
                        customer_name,
                        phone,
                        point,
                        note,
                        file_name,
                        stored_file,
                        file_size
                    )

                    VALUES
                    (
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?
                    )
                ";


                $stmt = $conn->prepare($sql);


                $stmt->bind_param(
                    "ssssssi",
                    $name,
                    $phone,
                    $point,
                    $note,
                    $fileName,
                    $newFileName,
                    $fileSize
                );


                if ($stmt->execute()) {

                    $message =
                        "تم إرسال المشروع بنجاح ❤️";

                } else {

                    $message =
                        "حدث خطأ أثناء حفظ البيانات";

                }

            } else {

                $message =
                    "حدث خطأ أثناء رفع الملف";

            }

        }

    }

}





 
require_once 'db.php';
 
$message = "";
 
// دالة لتحويل حجم الملف من بايت إلى صيغة مقروءة (KB / MB)
function formatFileSize($bytes) {
    $bytes = (float) $bytes;
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 2) . " MB";
    } elseif ($bytes >= 1024) {
        return round($bytes / 1024, 2) . " KB";
    }
    return $bytes . " B";
}
 
// ---------------------------------------------------------
// 1) رفع مشروع جديد (فورم الرفع في الأعلى)
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['stl_file'])) {
 
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $point         = trim($_POST['point'] ?? '');
    $note          = trim($_POST['note'] ?? '');
 
    if ($customer_name && $phone && $point && $_FILES['stl_file']['error'] === UPLOAD_ERR_OK) {
 
        $tmp_name      = $_FILES['stl_file']['tmp_name'];
        $original_name = $_FILES['stl_file']['name'];
        $ext           = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
 
        if ($ext === 'stl') {
 
            $stored_file = uniqid('stl_') . '.' . $ext;
            $upload_dir  = __DIR__ . '/uploads/';
 
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
 
            $target_path = $upload_dir . $stored_file;
 
            if (move_uploaded_file($tmp_name, $target_path)) {
 
                // حساب حجم الملف بالبايت وقت الرفع
                $file_size_bytes = filesize($target_path);
 
                $stmt = $pdo->prepare(
                    "INSERT INTO projects
                        (customer_name, phone, point, note, stored_file, file_size, status, created_at)
                     VALUES (?, ?, ?, ?, ?, ?, 'New', NOW())"
                );
                $stmt->execute([
                    $customer_name, $phone, $point, $note, $stored_file, $file_size_bytes
                ]);
 
                $message = "تم رفع المشروع بنجاح! حجم الملف: " . formatFileSize($file_size_bytes);
 
            } else {
                $message = "حدث خطأ أثناء رفع الملف، حاول مرة أخرى.";
            }
 
        } else {
            $message = "الرجاء رفع ملف بصيغة STL فقط.";
        }
 
    } else {
        $message = "الرجاء تعبئة جميع الحقول المطلوبة (الاسم، الهاتف، النقطة، الملف).";
    }
}
 
// ---------------------------------------------------------
// 2) حفظ التعديلات من الجدول (النقطة، الملاحظة، حجم المشروع، السعر، الحالة)
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_project') {
 
    $id           = (int) ($_POST['id'] ?? 0);
    $point        = $_POST['point'] ?? '';
    $note         = $_POST['note'] ?? '';
    $project_size = trim($_POST['project_size'] ?? '');
    $price        = $_POST['price'] !== '' ? $_POST['price'] : null;
    $status       = $_POST['status'] ?? 'New';
 
    $stmt = $pdo->prepare(
        "UPDATE projects
            SET point = ?, note = ?, project_size = ?, price = ?, status = ?
          WHERE id = ?"
    );
    $stmt->execute([$point, $note, $project_size, $price, $status, $id]);
 
    $message = "تم حفظ التعديلات بنجاح.";
}
 
// ---------------------------------------------------------
// جلب كل المشاريع لعرضها في الجدول
// ---------------------------------------------------------
$stmt     = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>