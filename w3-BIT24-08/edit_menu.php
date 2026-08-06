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
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* ตกแต่งฟอร์ม/กล่องข้อความหลัก */
        form {
            background-color: #ffffff;
            width: 100%;
            max-width: 450px;
            padding: 30px;
            border-radius: 12px;
            border: 2px solid #dc2626;
            box-shadow: 0 8px 24px rgba(220, 38, 38, 0.15);
        }

        /* ตกแต่ง Label */
        label {
            display: block;
            font-weight: 600;
            color: #991b1b;
            margin-top: 15px;
            margin-bottom: 6px;
            font-size: 15px;
        }

        label:first-of-type {
            margin-top: 0;
        }

        /* ใส่กรอบข้อความให้กับ Input และ Select */
        input[type="text"],
        select {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #fca5a5;
            border-radius: 8px;
            font-size: 14px;
            color: #450a0a;
            background-color: #fff8f8;
            box-sizing: border-box;
            transition: all 0.2s ease;
            outline: none;
        }

        /* เอฟเฟกต์เมื่อคลิกใส่กรอบข้อความ */
        input[type="text"]:focus,
        select:focus {
            border-color: #dc2626;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2);
        }

        /* ตกแต่งปุ่มกดสีแดง */
        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background-color: #dc2626;
            color: #ffffff;
            border: 2px solid #991b1b;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(220, 38, 38, 0.25);
            transition: all 0.2s ease;
        }

        button:hover {
            background-color: #991b1b;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(153, 27, 27, 0.35);
        }

        button:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <?php 
error_reporting(E_ALL);

// Force errors to be displayed on the screen
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

        $id = $_GET['id'];

        include "action/connect.php";

        $sql = "SELECT * FROM menus WHERE menu_id = '$id' ";

        // echo $sql;

        $result = mysqli_query($con, $sql);

        $menu = mysqli_fetch_assoc($result);



    ?>


    
    <form action="action/update_menu.php" method="post">

        <label for="">รหัสเมนู</label>
        <input type="text" name="menu_id"  value="<?= $menu['menu_id']  ?>" > <br>

         <label for="">ชื่อเมนู</label>
        <input type="text" name="menu_name"  value="<?= $menu['menu_name']  ?>" > <br>

         <label for="">ราคา</label>
        <input type="text" name="menu_price" value="<?= $menu['menu_price']  ?>"> <br>

         <label for="">ภาพ</label>
        <input type="text" name="menu_image" value="<?= $menu['menu_image']  ?>"> <br>

        <?php
            include "action/connect.php";

            $sql = "SELECT * FROM menu_types";

            $result = mysqli_query($con, $sql);
        
        ?>
        <label for="">ประเภทเมนู</label>
        <select name="type_id" >
                <?php
                    foreach($result as $type){
                        ?>
                        <option value="<?= $type ["type_id"] ?>"

                        <?= $type["type_id"] == $menu["type_id"] ? "selected" : ''  ?>
                         > 
                            <?= $type ["type_name"] ?> </option>
                        <?php
                    }
                ?>
        </select>

            <br>
        <button>บันทึก</button>

    </form>
    
  
</body>
</html>