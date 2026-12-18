<?php
// Catalog data: multidimensional associative array
$books = [
    ["name" => "Noli Me Tangere",         "category" => "Classic",  "price" => 350,  "stock" => 12],
    ["name" => "El Filibusterismo",       "category" => "Classic",  "price" => 320,  "stock" => 4],
    ["name" => "Harry Potter and the Sorcerer's Stone", "category" => "Fantasy", "price" => 599.50, "stock" => 20],
    ["name" => "The Hobbit",              "category" => "Fantasy",  "price" => 480,  "stock" => 0],
    ["name" => "Atomic Habits",           "category" => "Self-Help","price" => 750,  "stock" => 8],
    ["name" => "The Alchemist",           "category" => "Fiction",  "price" => 425,  "stock" => 2],
];

// Function 1: format the price
function formatPrice($amount) {
    return "₱" . number_format($amount, 2);
}

// Function 2: count all books that are available
function totalAvailableItems($books) {
    $total = 0;
    foreach ($books as $book) {
        $total += $book["stock"];
    }
    return $total;
}

require "header.php";
?>

<main class="container">

    <div class="summary">
        Total Available Items: <strong><?php echo totalAvailableItems($books); ?></strong>
    </div>

    <div class="grid">
        <?php foreach ($books as $book): ?>

            <?php
            // Availability badge
            if ($book["stock"] == 0) {
                $badgeText  = "Out of Stock";
                $badgeClass = "badge-out";
            } elseif ($book["stock"] <= 5) {
                $badgeText  = "Low Stock";
                $badgeClass = "badge-low";
            } else {
                $badgeText  = "In Stock";
                $badgeClass = "badge-in";
            }
            ?>

            <div class="card">
                <span class="category"><?php echo $book["category"]; ?></span>
                <h2><?php echo $book["name"]; ?></h2>
                <p class="price"><?php echo formatPrice($book["price"]); ?></p>
                <p class="stock">Stock: <?php echo $book["stock"]; ?></p>
                <span class="badge <?php echo $badgeClass; ?>"><?php echo $badgeText; ?></span>
            </div>

        <?php endforeach; ?>
    </div>

</main>

<?php require "footer.php"; ?>
