<?php
$mysqli = new mysqli("localhost", "root", "", "bank_system");

if(isset($_POST['add_account'])){
    $name = $_POST['account_name'];
    $balance = $_POST['balance'];

    $stmt = $mysqli->prepare("INSERT INTO Accounts (account_name, balance) VALUES (?, ?)");
    $stmt->bind_param("sd", $name, $balance);
    $stmt->execute();
    $stmt->close();
}

if(isset($_POST['add_transaction'])){
    $account_id = $_POST['account_id'];
    $type = $_POST['type'];
    $amount = $_POST['amount'];

    // تحديث الرصيد
    if($type == 'إيداع'){
        $mysqli->query("UPDATE Accounts SET balance = balance + $amount WHERE account_id = $account_id");
    } else {
        $mysqli->query("UPDATE Accounts SET balance = balance - $amount WHERE account_id = $account_id");
    }

    $stmt = $mysqli->prepare("INSERT INTO Transactions (account_id, type, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("isd", $account_id, $type, $amount);
    $stmt->execute();
    $stmt->close();
}
?>

<h2>إضافة حساب جديد</h2>
<form method="post">
    الاسم: <input type="text" name="account_name" required>
    الرصيد الابتدائي: <input type="number" name="balance" step="0.01" required>
    <button type="submit" name="add_account">إضافة حساب</button>
</form>

<h2>إضافة معاملة</h2>
<form method="post">
    الحساب:
    <select name="account_id">
        <?php
        $res = $mysqli->query("SELECT * FROM Accounts");
        while($row = $res->fetch_assoc()){
            echo "<option value='{$row['account_id']}'>{$row['account_name']}</option>";
        }
        ?>
    </select>
    النوع:
    <select name="type">
        <option value="إيداع">إيداع</option>
        <option value="سحب">سحب</option>
    </select>
    المبلغ: <input type="number" name="amount" step="0.01" required>
    <button type="submit" name="add_transaction">إضافة معاملة</button>
</form>
