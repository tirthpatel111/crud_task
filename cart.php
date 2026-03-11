ALTER TABLE cart ADD qty INT DEFAULT 1;

<?php

session_start();

require_once __DIR__.'/../utility/db.php';

if(isset($_POST['cart_id'])){

$cart_id = intval($_POST['cart_id']);
$qty = intval($_POST['qty']);

$sql = "UPDATE cart SET qty=:qty WHERE cart_id=:cart_id";

$stmt = $connect->prepare($sql);

$stmt->execute([
':qty'=>$qty,
':cart_id'=>$cart_id
]);

}

header("Location: cart.php");
exit;


<?php

session_start();

ini_set('display_errors',1);
error_reporting(E_ALL);

require_once __DIR__.'/../utility/db.php';

if(!isset($_SESSION['email'])){
    header('Location: ../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

try{

$sql = "
SELECT c.cart_id,c.qty,
p.product_id,
p.product_name,
p.product_detail,
p.product_price,
p.product_image
FROM cart c
JOIN products p ON c.product_id=p.product_id
WHERE c.user_id=:user_id
ORDER BY c.cart_id ASC
";

$stmt = $connect->prepare($sql);
$stmt->execute([':user_id'=>$user_id]);

$cart = $stmt->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $e){

echo $e->getMessage();

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h3 class="mb-4">Shopping Cart</h3>

<?php if(!empty($cart)){ ?>

<?php
$total = 0;
?>

<?php foreach($cart as $item){

$subtotal = $item['product_price'] * $item['qty'];
$total += $subtotal;

?>

<div class="row border p-3 mb-3 align-items-center">

<div class="col-md-2">

<img src="../asset/uploads/<?= $item['product_image'] ?>" class="img-fluid">

</div>

<div class="col-md-4">

<h5><?= $item['product_name'] ?></h5>

<p><?= $item['product_detail'] ?></p>

<p>Price : ₹<?= $item['product_price'] ?></p>

</div>

<div class="col-md-2">

<form action="update_qty.php" method="POST">

<input type="hidden"
name="cart_id"
value="<?= $item['cart_id'] ?>">

<input type="number"
name="qty"
value="<?= $item['qty'] ?>"
min="1"
class="form-control mb-2">

<button class="btn btn-primary btn-sm w-100">
Update
</button>

</form>

</div>

<div class="col-md-2">

Subtotal : ₹<?= $subtotal ?>

</div>

<div class="col-md-2">

<a href="delete.php?cart_id=<?= $item['cart_id'] ?>" class="text-danger">
Remove
</a>

</div>

</div>

<?php } ?>

<div class="card p-3">

<h4>
Total : ₹ <?= $total ?>
</h4>

<a href="../order/shipping.php" class="btn btn-success mt-3">
Proceed To Shipping
</a>

</div>

<?php }else{ ?>

<p class="fs-5">
No product found. Start shopping
<a href="../product/products.php" class="btn btn-warning">Here</a>
</p>

<?php } ?>

</div>

</body>
</html>