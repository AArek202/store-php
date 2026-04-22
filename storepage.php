<?php
$url = "https://dummyjson.com/products";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
    exit;
}

$data = json_decode($response, true);
curl_close($ch);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Mock Store</title>
</head>

<body class="p-4">
    <h1 class="h1">Mock Store</h1><br>
    <div class="d-flex flex-wrap gap-3 justify-content-center">

        <?php foreach ($data['products'] as $product): ?>
            <div class="card" style="width: 18rem;">
                <a href="productpage.php?id=<?= $product['id'] ?>"><img src="<?= $product['thumbnail'] ?>" class="card-img-top" alt="<?= $product['title'] ?>"></a>
                <div class="card-body">
                    <a href="productpage.php?id=<?= $product['id'] ?>">
                        <h5 class="card-title"><?= $product['title'] ?></h5>
                    </a>
                    <p class="card-text"><?= $product['description'] ?></p>
                    <p><strong>$<?= $product['price'] ?></strong></p>
                    <p><strong>⭐<?= $product['rating'] ?></strong></p>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</body>

</html>