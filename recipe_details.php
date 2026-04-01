<?php
/**
 * recipe_details.php
 * Displays the full details of a single recipe, 
 * including its category, type, and all required ingredients.
 */

require_once 'db.php';

$recipe_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($recipe_id <= 0) {
    header("Location: index.php");
    exit();
}

// Fetch basic recipe info
$stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$recipe = $stmt->get_result()->fetch_assoc();

if (!$recipe) {
    echo "Recipe not found.";
    exit();
}

// Fetch ingredients for this recipe
$sql_ing = "SELECT i.ingredient_name FROM ingredients i 
            JOIN recipe_ingredients ri ON i.id = ri.ingredient_id 
            WHERE ri.recipe_id = ?";
$stmt_ing = $conn->prepare($sql_ing);
$stmt_ing->bind_param("i", $recipe_id);
$stmt_ing->execute();
$ingredients_result = $stmt_ing->get_result();
$ingredients = [];
while($row = $ingredients_result->fetch_assoc()) {
    $ingredients[] = $row['ingredient_name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $recipe['recipe_name']; ?> | Recipe Recommender</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php" style="color: var(--primary-color);">🍳 Recipe Recommender</a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <button onclick="window.print()" class="btn btn-outline-secondary btn-sm d-none d-md-block">🖨️ Print</button>
                <a href="index.php" class="btn btn-outline-primary btn-sm">Home</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Recipe Header -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $recipe['recipe_name']; ?></li>
                    </ol>
                </nav>

                <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
                    <?php 
                        $img_src = get_recipe_image($recipe['recipe_name']);
                        if (!empty($recipe['image'])) {
                            if (file_exists("assets/images/" . $recipe['image'])) {
                                $img_src = "assets/images/" . $recipe['image'];
                            } elseif (filter_var($recipe['image'], FILTER_VALIDATE_URL)) {
                                $img_src = $recipe['image'];
                            }
                        }
                    ?>
                    <img src="<?php echo $img_src; ?>" 
                         class="img-fluid" 
                         alt="<?php echo $recipe['recipe_name']; ?>" 
                         loading="lazy"
                         onload="this.classList.add('loaded')"
                         onerror="this.src='https://via.placeholder.com/800x450?text=Food+Recipe'">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-light text-dark p-2 px-3 rounded-pill"><?php echo $recipe['category']; ?></span>
                            <span class="badge <?php echo $recipe['type'] == 'Veg' ? 'bg-success' : 'bg-danger'; ?> p-2 px-3 rounded-pill"><?php echo $recipe['type']; ?></span>
                        </div>
                        
                        <h1 class="display-5 fw-bold mb-3"><?php echo $recipe['recipe_name']; ?></h1>
                        
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle p-2 px-3 rounded-pill">🌍 <?php echo $recipe['cuisine_type']; ?></span>
                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle p-2 px-3 rounded-pill">🍽️ <?php echo $recipe['meal_type']; ?></span>
                            <span class="badge bg-info-subtle text-dark border border-info-subtle p-2 px-3 rounded-pill">⏱️ <?php echo $recipe['cooking_time']; ?> mins</span>
                            <span class="badge bg-secondary-subtle text-dark border border-secondary-subtle p-2 px-3 rounded-pill">📊 <?php echo $recipe['difficulty_level']; ?></span>
                            <?php if ($recipe['is_leftover_friendly']): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle p-2 px-3 rounded-pill">♻️ Leftover Friendly</span>
                            <?php endif; ?>
                        </div>
                        
                        <hr class="my-4">

                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <h5 class="fw-bold mb-3">Ingredients</h5>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($ingredients as $ing): ?>
                                        <li class="list-group-item ingredient-item border-0 ps-0">
                                            <i class="bi bi-check2-circle"></i>
                                            <?php echo ucfirst($ing); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="col-md-8">
                                <h5 class="fw-bold mb-3">Instructions</h5>
                                <div class="instructions-text bg-light p-4 rounded-4" style="line-height: 1.8;">
                                    <?php 
                                        $instr = htmlspecialchars($recipe['instructions']);
                                        // Simple markdown-ish conversion for numbered lists
                                        $instr = preg_replace('/(\d+\.)/', '<br><strong>$1</strong>', $instr);
                                        echo $instr;
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="index.php" class="btn btn-outline-primary rounded-pill px-4">Back to Search</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
