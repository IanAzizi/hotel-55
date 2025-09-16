<?php
include_once("jdf.php"); // برای تبدیل تاریخ شمسی
$room = isset($_GET['room']) ? $_GET['room'] : '';
$price = isset($_GET['price']) ? $_GET['price'] : '';
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>رزرو - هتل 55</title>

<!-- CSS ساده و زیبا -->
<style>
body { font-family:"DoranFanum",sans-serif; background:linear-gradient(to bottom,#f0f3f7,#fff); padding:50px 20px; margin:0; }
.form-box { max-width:500px; margin:0 auto; background:#fff; padding:30px 40px; border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,0.1); transition: transform 0.2s; }
.form-box:hover { transform: translateY(-5px); }
h2 { text-align:center; margin-bottom:25px; color:#007a73; }
label { display:block; margin:12px 0 6px; font-weight:bold; color:#333; }
input, select { width:100%; padding:12px 15px; border:1px solid #ccc; border-radius:8px; margin-bottom:15px; font-size:15px; transition:border-color 0.2s, box-shadow 0.2s; }
input:focus, select:focus { border-color:#007a73; box-shadow:0 0 5px rgba(0,122,115,0.3); outline:none; }
button { background:#007a73; color:white; padding:14px; width:100%; border:none; border-radius:10px; font-size:17px; font-weight:bold; cursor:pointer; transition:background 0.3s, transform 0.2s; }
button:hover { background:#055c56; transform:scale(1.02); }
@media(max-width:550px){.form-box{padding:20px;}}
</style>

<!-- jQuery و Persian Datepicker -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/persian-date/dist/persian-date.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>

</head>
<body>

<div class="form-box">
<h2>ثبت اطلاعات رزرو</h2>

<form action="" method="post" enctype="multipart/form-data">
<label>نام و نام خانوادگی</label>
<input type="text" name="fullname" required placeholder="مثال: علی رضایی">

<label>اتاق</label>
<input type="text" name="room" value="<?php echo htmlspecialchars($room); ?>" readonly>

<label>قیمت (ریال)</label>
<input type="text" name="price" value="<?php echo htmlspecialchars($price); ?>" readonly>

<label>تاریخ ورود</label>
<input type="text" id="checkin" name="checkin" required>

<label>تاریخ خروج</label>
<input type="text" id="checkout" name="checkout" required>

<label>آپلود رسید پرداخت</label>
<input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf" required>

<button type="submit">ارسال رزرو</button>
</form>
</div>

<script>
$("#checkin").persianDatepicker({ format: "YYYY/MM/DD" });
$("#checkout").persianDatepicker({ format: "YYYY/MM/DD" });
</script>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"]);
    $room     = trim($_POST["room"]);
    $price    = trim($_POST["price"]);
    $checkin  = trim($_POST["checkin"]);
    $checkout = trim($_POST["checkout"]);

    // تبدیل تاریخ شمسی به میلادی برای لینک واتساپ
    $checkin_shamsi  = $checkin;
    $checkout_shamsi = $checkout;

    // مسیر آپلود
    $uploadDir = __DIR__ . "/uploads/"; 
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    if ($_FILES["receipt"]["error"] !== UPLOAD_ERR_OK) {
        die("❌ خطا در آپلود فایل. کد خطا: " . $_FILES["receipt"]["error"]);
    }

    $ext = strtolower(pathinfo($_FILES["receipt"]["name"], PATHINFO_EXTENSION));
    $allowedTypes = ["jpg","jpeg","png","pdf"];
    if (!in_array($ext, $allowedTypes)) die("❌ فرمت فایل مجاز نیست!");

    $filename = time() . "_" . uniqid() . "." . $ext;
    $targetPath = $uploadDir . $filename;

    if (!move_uploaded_file($_FILES["receipt"]["tmp_name"], $targetPath)) {
        die("❌ خطا در ذخیره فایل روی سرور!");
    }

    $domain = "https://new.hotel-55.com"; 
    $receiptLink = $domain . "/uploads/" . $filename;

    // پیام واتساپ با تاریخ شمسی
    $message = urlencode(
        "رزرو جدید:\n".
        "نام: $fullname\n".
        "اتاق: $room\n".
        "قیمت: $price ریال\n".
        "ورود: $checkin_shamsi\n".
        "خروج: $checkout_shamsi\n".
        "رسید: $receiptLink"
    );

    $phone = "989174817892"; // شماره هتل
    $link  = "https://wa.me/$phone?text=$message";

    header("Location: $link");
    exit;
}
?>
</body>
</html>
