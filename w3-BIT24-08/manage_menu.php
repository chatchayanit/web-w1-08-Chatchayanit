<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<style>
    body {
        font-family: 'Kanit', Arial, sans-serif;
        background-color: #fff5f5;
        padding: 30px;
        color: #333;
    }

    /* ปุ่มเพิ่มเมนู */
    a[href="add_menu.php"] {
        display: inline-block;
        padding: 10px 20px;
        background-color: #d32f2f;
        color: #ffffff;
        text-decoration: none;
        font-weight: bold;
        border: 2px solid #9a0007;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px rgba(211, 47, 47, 0.2);
        transition: all 0.3s ease;
    }

    a[href="add_menu.php"]:hover {
        background-color: #9a0007;
        box-shadow: 0 6px 8px rgba(154, 0, 7, 0.3);
    }

    /* ตาราง */
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #ffffff;
        border: 2px solid #d32f2f;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(211, 47, 47, 0.15);
    }

    /* หัวตาราง */
    th {
        background-color: #d32f2f;
        color: #ffffff;
        padding: 14px;
        font-size: 16px;
        border: 1px solid #b71c1c;
        text-align: center;
    }

    /* เซลล์ข้อมูล */
    td {
        padding: 12px;
        border: 1px solid #ffcdd2;
        text-align: center;
        vertical-align: middle;
    }

    /* สลับสีแถวตาราง */
    tr:nth-child(even) {
        background-color: #fff8f8;
    }

    /* ไฮไลต์แถวเมื่อชี้ */
    tr:hover {
        background-color: #ffebee;
    }

    /* ตกแต่งรูปภาพ */
    table img {
        border: 2px solid #ef9a9a;
        border-radius: 8px;
        padding: 4px;
        background-color: #ffffff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* ปุ่มแก้ไข */
    a[href^="edit_menu.php"] {
        display: inline-block;
        padding: 6px 14px;
        color: #d32f2f;
        background-color: #ffffff;
        border: 1.5px solid #d32f2f;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        margin-right: 5px;
        transition: all 0.2s ease;
    }

    a[href^="edit_menu.php"]:hover {
        background-color: #d32f2f;
        color: #ffffff;
    }

    /* ปุ่มลบ */
    a[href^="action/delete_menu.php"] {
        display: inline-block;
        padding: 6px 14px;
        color: #ffffff;
        background-color: #c62828;
        border: 1.5px solid #8e0000;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.2s ease;
    }

    a[href^="action/delete_menu.php"]:hover {
        background-color: #8e0000;
    }
</style>
</head>
<body>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include "action/connect.php";

$sql = "SELECT * FROM menus";
$result = mysqli_query($con, $sql);
?>

<a href="add_menu.php">เพิ่มเมนู</a>

<table border=1>
<thead>
<th>รหัสเมนู</th>
<th>ชื่อเมนู</th>
<th>ราคา</th>
<th>ภาพ</th>
<th>ประเภท</th>
<th>จัดการ</th>
</thead>

<?php
foreach($result as $menu){
?>
<tr>
<td><?= $menu["menu_id"] ?></td>
<td><?= $menu["menu_name"] ?></td>
<td><?= $menu["menu_price"] ?></td>
<td>
<img
    src="<?= $menu["menu_image"] ?>"
    alt=""
    style="width:200px"
>
</td>
<td><?= $menu["type_id"] ?></td>
<td>
    <a href="edit_menu.php?id=<?= $menu["menu_id"] ?>" >แก้ไข</a>

    <a href="action/delete_menu.php?id=<?= $menu["menu_id"] ?>" >ลบ</a>
</td>
</tr>
<?php
}
?>

</table>

</body>
</html>