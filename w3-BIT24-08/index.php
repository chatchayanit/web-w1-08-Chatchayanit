<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #fff5f5;
        margin: 0;
        padding: 40px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* ตกแต่งตารางและใส่กรอบเงาโทนสีแดง */
    table {
        border-collapse: separate !important;
        border-spacing: 0;
        width: 100%;
        max-width: 900px;
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(220, 38, 38, 0.15);
        border: 2px solid #dc2626 !important;
    }

    /* ตกแต่งหัวตารางสีแดงเข้ม */
    th {
        background-color: #b91c1c;
        color: #ffffff;
        font-weight: 600;
        padding: 16px;
        text-align: center;
        font-size: 15px;
        letter-spacing: 0.5px;
        border: 1px solid #991b1b;
    }

    /* ตกแต่งช่องข้อมูลพร้อมใส่กรอบข้อความสีแดงอ่อน */
    td {
        padding: 14px;
        text-align: center;
        border: 1px solid #fca5a5;
        color: #450a0a;
        font-size: 15px;
        font-weight: 500;
        vertical-align: middle;
        background-color: #ffffff;
    }

    /* ไฮไลท์แถวเมื่อเอาเมาส์ไปชี้ */
    tr:hover td {
        background-color: #fee2e2;
    }

    /* ตกแต่งกรอบภาพและปรับขนาด */
    table img {
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
        border: 2px solid #ef4444;
        transition: transform 0.2s ease;
    }

    table img:hover {
        transform: scale(1.05);
    }

    /* ตกแต่งกรอบปุ่มลิงก์สีแดง */
    a[href="menu_types.php"] {
        display: inline-block;
        margin: 15px;
        padding: 10px 20px;
        background-color: #dc2626;
        color: #ffffff;
        text-decoration: none;
        font-weight: bold;
        border: 2px solid #991b1b;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.3);
        transition: all 0.2s ease;
    }

    a[href="menu_types.php"]:hover {
        background-color: #991b1b;
        transform: translateY(-2px);
    }
</style>
</head>
<body>

<?php
//แสดง error
// Report all PHP errors
error_reporting(E_ALL);

// Force errors to be displayed on the screen
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include "action/connect.php";

// ดึง ทั้งหมด จาก ตาราง menus
$sql = "SELECT * FROM menus";
// ที่อยู่ฐาน, คิวรี่
$result = mysqli_query($con, $sql);
// ทดสอบ
// var_dump($result);

?>

<table border=1>
<thead>
<th>รหัสเมนู</th>
<th>ชื่อเมนู</th>
<th>ราคา</th>
<th>ภาพ</th>
<th>ประเภท</th>
</thead>


<?php
foreach($result as $menu){
?>
<tr>
<td><?= $menu["menu_id"] ?></td>
<td><?= $menu["menu_name"] ?></td>
<td><?= $menu["menu_price"] ?></td>
<td>
<img src="<?= $menu["menu_image"] ?>"
alt=""
style="width:120px; height:120px;"> </td>

<td><?= $menu["type_id"] ?></td>
</tr>
<?php
}
?>

<a href="manage_menu.php">ลิงค์ไปยังหน้าประเภท</a>

</table>
</body>
</html>
 