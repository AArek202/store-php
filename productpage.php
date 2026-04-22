<?php
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID");
}

$id = (int) $_GET['id'];

$url = "https://dummyjson.com/products/$id";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
    exit;
}

$data = json_decode($response, true);
if (!$data) {
    die("Product not found");
}
curl_close($ch);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Product Details</title>
</head>

<body class="bg-body-tertiary p-5">
    <h1>Product Details</h1><br>
    <div class="d-flex flex-wrap justify-content-center">
        <div class="card p-5 mb-5" style="width: 60rem;">
            <img src="<?= $data['thumbnail'] ?>" width="20%" alt="<?= $data['title'] ?>">
            <h2><?= $data['title'] ?></h2>
            <p><?= $data['description'] ?></p>
            <p>Price: $ <?= $data['price'] ?></p>
            <p>Discount: <?= $data['discountPercentage'] ?></p>
            <p>Rating: <?= $data['rating'] ?>/5</p>
            <p>Stock: <?= $data['stock'] ?></p>
            <p>Brand: <?= $data['brand'] ?></p>
            <p>Category: <?= $data['category'] ?></p>
        </div>
    </div>
    <a class="btn btn-primary" href="storepage.php">Back</a>
</body>

</html>