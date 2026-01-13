<?php
$result_show = false;
$error_msg = "";
$suggestion_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $memberType = isset($_POST['memberType']) ? $_POST['memberType'] : 'general';

    if ($amount < 0) {
        $error_msg = "กรุณาระบุยอดเงินให้ถูกต้อง (ห้ามติดลบ)";
    } else {
        $result_show = true;
        $discount_level = "";
        $base_percent = 0;
        $next_tier_target = 0;
        $next_tier_percent = 0;

        if ($amount >= 5000) {
            $discount_level = "Platinum";
            $base_percent = 20;
        } elseif ($amount >= 3000) {
            $discount_level = "Gold";
            $base_percent = 15;
            $next_tier_target = 5000;
            $next_tier_percent = 20;
        } elseif ($amount >= 1000) {
            $discount_level = "Silver";
            $base_percent = 10;
            $next_tier_target = 3000;
            $next_tier_percent = 15;
        } elseif ($amount >= 500) {
            $discount_level = "Bronze";
            $base_percent = 5;
            $next_tier_target = 1000;
            $next_tier_percent = 10;
        } else {
            $discount_level = "ไม่ได้รับส่วนลด";
            $base_percent = 0;
            $next_tier_target = 500;
            $next_tier_percent = 5;
        }

        $member_percent = 0;
        if ($memberType == 'member' && $amount >= 500) {
            $member_percent = 5;
        }

        $total_percent = $base_percent + $member_percent;
        $discount_baht = $amount * ($total_percent / 100);
        $net_price = $amount - $discount_baht;

        if ($next_tier_target > 0) {
            $diff = $next_tier_target - $amount;
            $potential_total_percent = $next_tier_percent + ($memberType == 'member' ? 5 : 0);

            $suggestion_msg = "ซื้อเพิ่มอีก <b>" . number_format($diff, 2) . " บาท</b> <br>เพื่อรับส่วนลดระดับถัดไป ($potential_total_percent%)";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>HW04: คำนวณส่วนลดร้านค้า</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(#2b2f42, #1d1f2e);
            display: flex;
            justify-content: center;
            min-height: 100vh;
            align-items: center;
        }

        select option {
            background-color: #2b2f42;
            color: #ffffff;
        }

        .card {
            width: 450px;
            background: #ffffff10;
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            padding: 30px;
            color: #e8e8e8;
            text-align: center;
            border: 1px solid #ffffff30;
            margin: 20px;
        }

        h2 {
            margin-top: 0;
            font-size: 26px;
            color: #f3f3f3;
            border-bottom: 1px solid #ffffff30;
            padding-bottom: 15px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #ffd85c;
        }

        input[type="number"],
        select {
            width: 100%;
            padding: 12px;
            background: #ffffff15;
            border: 1px solid #ffffff30;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            box-sizing: border-box;
            outline: none;
        }

        input[type="number"]:focus,
        select:focus {
            background: #ffffff25;
            border-color: #ffd85c;
        }

        button.btn-submit {
            display: block;
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background: #4b5e57;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.25s;
            font-family: inherit;
        }

        button.btn-submit:hover {
            background: #5f7b72;
        }

        .info-box {
            margin-top: 25px;
            text-align: left;
            padding: 20px;
            background: #ffffff15;
            border-radius: 10px;
            border: 1px solid #ffffff25;
        }

        .info-box p {
            margin: 8px 0;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
        }

        b {
            color: #ffd85c;
        }

        .total-price {
            font-size: 1.2em;
            color: #ffffff;
            font-weight: bold;
        }

        .suggestion-box {
            margin-top: 15px;
            padding: 10px;
            background: rgba(255, 216, 92, 0.1);
            border: 1px dashed #ffd85c;
            border-radius: 8px;
            text-align: center;
            font-size: 0.95em;
            color: #ffd85c;
        }

        .error-box {
            color: #ff6b6b;
            background: rgba(255, 0, 0, 0.1);
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        a.back-link {
            display: inline-block;
            margin-top: 20px;
            color: #ccc;
            text-decoration: none;
            font-size: 0.9em;
        }

        a.back-link:hover {
            color: white;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>โปรแกรมคำนวณส่วนลด</h2>

        <?php if (!empty($error_msg)): ?>
            <div class="error-box"><?= $error_msg ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="amount">ยอดซื้อสินค้า (บาท)</label>
                <input type="number" step="0.01" name="amount" id="amount" required placeholder="เช่น 2500"
                    value="<?= isset($_POST['amount']) ? $_POST['amount'] : '' ?>">
            </div>

            <div class="form-group">
                <label for="memberType">สถานะสมาชิก</label>
                <select name="memberType" id="memberType">
                    <option value="general" <?= (isset($_POST['memberType']) && $_POST['memberType'] == 'general') ? 'selected' : '' ?>>ลูกค้าทั่วไป</option>
                    <option value="member" <?= (isset($_POST['memberType']) && $_POST['memberType'] == 'member') ? 'selected' : '' ?>>สมาชิก (Member)</option>
                </select>
            </div>

            <button type="submit" class="btn-submit">คำนวณส่วนลด</button>
        </form>

        <?php if ($result_show): ?>
            <div class="info-box">
                <p>ยอดซื้อ: <span><?= number_format($amount, 2) ?> บาท</span></p>

                <p>ระดับส่วนลด: <span><?= $discount_level ?></span></p>

                <p>เปอร์เซ็นต์ส่วนลด:
                    <span>
                        <?= $base_percent ?>%
                        <?php if ($member_percent > 0)
                            echo " <small>(+สมาชิก $member_percent%)</small>"; ?>
                    </span>
                </p>

                <p>ส่วนลดที่ได้รับ: <span><?= number_format($discount_baht, 2) ?> บาท</span></p>

                <div style="border-top: 1px solid #ffffff30; margin: 10px 0;"></div>

                <p class="total-price">ราคาสุทธิ: <span><?= number_format($net_price, 2) ?> บาท</span></p>
                <?php if ($suggestion_msg != ""): ?>
                    <div class="suggestion-box">
                        <?= $suggestion_msg ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>


</body>

</html>