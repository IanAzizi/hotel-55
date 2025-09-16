<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"]);
    $room     = trim($_POST["room"]);
    $price    = trim($_POST["price"]);
    $checkin  = trim($_POST["checkin"]);
    $checkout = trim($_POST["checkout"]);

    // مسیر آپلود
    $uploadDir = __DIR__ . "/uploads/"; 
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    // بررسی خطا
    if ($_FILES["receipt"]["error"] !== UPLOAD_ERR_OK) {
        die("❌ خطا در آپلود فایل. کد خطا: " . $_FILES["receipt"]["error"]);
    }

    // اسم یکتا برای فایل
    $ext = strtolower(pathinfo($_FILES["receipt"]["name"], PATHINFO_EXTENSION));
    $allowedTypes = ["jpg", "jpeg", "png", "pdf"];
    if (!in_array($ext, $allowedTypes)) {
        die("❌ فرمت فایل مجاز نیست!");
    }

    $filename = time() . "_" . uniqid() . "." . $ext;
    $targetPath = $uploadDir . $filename;

    // انتقال فایل
    if (!move_uploaded_file($_FILES["receipt"]["tmp_name"], $targetPath)) {
        die("❌ خطا در ذخیره فایل روی سرور!");
    }

    // لینک رسید (آدرس اینترنتی)
    $domain = "https://new.hotel-55.com"; 
    $receiptLink = $domain . "/uploads/" . $filename;

    // متن پیام
    $message = urlencode(
        "رزرو جدید:\n".
        "نام: $fullname\n".
        "اتاق: $room\n".
        "قیمت: $price ریال\n".
        "ورود: $checkin\n".
        "خروج: $checkout\n".
        "رسید: $receiptLink"
    );

    // شماره واتساپ (با کد کشور، بدون +)
    $phone = "989174817892";
    $link  = "https://wa.me/$phone?text=$message";

    header("Location: $link");
    exit;
}
?>
