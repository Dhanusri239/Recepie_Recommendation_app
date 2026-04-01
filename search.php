<?php
/**
 * search.php
 * This is the core 'brain' of the recommender. 
 * It takes user input, matches it against standard ingredient IDs, 
 * and calculates a match percentage for each recipe.
 */

require_once 'db.php';

// Step 1: Input Processing
$user_input = isset($_GET['ingredients']) ? $_GET['ingredients'] : '';
if (empty($user_input)) {
    header("Location: index.php");
    exit();
}

// Convert to lowercase, trim, and split by comma
$input_array = array_map('trim', explode(',', strtolower($user_input)));
$input_array = array_filter($input_array); // remove empty entries

// Step 2: Convert User Inputs to standard Ingredient IDs
$matched_ingredient_ids = [];

foreach ($input_array as $name) {
    // A. Check in standard ingredients table
    $stmt = $conn->prepare("SELECT id FROM ingredients WHERE ingredient_name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $matched_ingredient_ids[] = $row['id'];
    } else {
        // B. Check in ingredient_aliases table
        $stmt_alias = $conn->prepare("SELECT ingredient_id FROM ingredient_aliases WHERE alias_name = ?");
        $stmt_alias->bind_param("s", $name);
        $stmt_alias->execute();
        $result_alias = $stmt_alias->get_result();
        
        if ($row_alias = $result_alias->fetch_assoc()) {
            $matched_ingredient_ids[] = $row_alias['ingredient_id'];
        }
    }
}

// If no matching ingredients found in database
if (empty($matched_ingredient_ids)) {
    $results = [];
} else {
    // Step 3 & 4: Compare with recipes and calculate percentage
    $ids_string = implode(',', $matched_ingredient_ids);
    
    // CAPTURE FILTERS
    $cuisine = isset($_GET['cuisine']) ? $_GET['cuisine'] : '';
    $meal_type = isset($_GET['meal_type']) ? $_GET['meal_type'] : '';
    $dietary_type = isset($_GET['type']) ? $_GET['type'] : '';
    $max_time = isset($_GET['max_time']) && $_GET['max_time'] !== '' ? intval($_GET['max_time']) : 0;
    $difficulty = isset($_GET['difficulty']) ? $_GET['difficulty'] : '';
    $leftover_mode = isset($_GET['leftover_mode']) ? 1 : 0;

    // BUILD DYNAMIC SQL
    $where_clauses = ["ri.ingredient_id IN ($ids_string)"];
    
    if (!empty($cuisine)) $where_clauses[] = "r.cuisine_type = '" . $conn->real_escape_string($cuisine) . "'";
    if (!empty($meal_type)) $where_clauses[] = "r.meal_type = '" . $conn->real_escape_string($meal_type) . "'";
    if (!empty($dietary_type)) $where_clauses[] = "r.type = '" . $conn->real_escape_string($dietary_type) . "'";
    if ($max_time > 0) $where_clauses[] = "r.cooking_time <= $max_time";
    if (!empty($difficulty)) $where_clauses[] = "r.difficulty_level = '" . $conn->real_escape_string($difficulty) . "'";
    if ($leftover_mode) $where_clauses[] = "r.is_leftover_friendly = 1";

    $where_sql = implode(' AND ', $where_clauses);

    $sql = "SELECT r.id, r.recipe_name, r.category, r.type, r.image, r.cooking_time, r.difficulty_level, r.cuisine_type, r.meal_type,
            (SELECT COUNT(*) FROM recipe_ingredients ri2 WHERE ri2.recipe_id = r.id) as total_ingredients,
            (SELECT COUNT(*) FROM recipe_ingredients ri3 WHERE ri3.recipe_id = r.id AND ri3.ingredient_id IN ($ids_string)) as matched_count
            FROM recipes r
            JOIN recipe_ingredients ri ON r.id = ri.recipe_id
            WHERE $where_sql
            GROUP BY r.id
            ORDER BY (matched_count / total_ingredients) DESC";

    $result = $conn->query($sql);
    $results = [];
    while ($row = $result->fetch_assoc()) {
        $row['match_percentage'] = round(($row['matched_count'] / $row['total_ingredients']) * 100);
        
        // Fetch matched and missing ingredient names
        $recipe_id = $row['id'];
        
        // Matched names
        $matched_sql = "SELECT i.ingredient_name FROM ingredients i 
                        JOIN recipe_ingredients ri ON i.id = ri.ingredient_id 
                        WHERE ri.recipe_id = $recipe_id AND i.id IN ($ids_string)";
        $res_m = $conn->query($matched_sql);
        $matched_names = [];
        while($rm = $res_m->fetch_assoc()) $matched_names[] = $rm['ingredient_name'];
        
        // Missing names
        $missing_sql = "SELECT i.ingredient_name FROM ingredients i 
                        JOIN recipe_ingredients ri ON i.id = ri.ingredient_id 
                        WHERE ri.recipe_id = $recipe_id AND i.id NOT IN ($ids_string)";
        $res_ms = $conn->query($missing_sql);
        $missing_names = [];
        while($rms = $res_ms->fetch_assoc()) $missing_names[] = $rms['ingredient_name'];
        
        $row['matched_list'] = implode(', ', $matched_names);
        $row['missing_list'] = implode(', ', $missing_names);
        
        $results[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results | Recipe Recommender</title>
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
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-primary btn-sm">Home</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold">Recommendations for you</h2>
                <p class="text-muted">Based on: <strong><?php echo htmlspecialchars($user_input); ?></strong></p>
                <hr>
            </div>
        </div>

        <div class="row g-4">
            <?php if (empty($results)): ?>
                <div class="col-12 text-center py-5">
                    <div class="h1 mb-3">🍳</div>
                    <h3 class="fw-bold">No perfect matches yet...</h3>
                    <p class="text-muted">Try a different combination or broader terms.</p>
                    <div class="mt-4">
                        <p class="small fw-bold text-uppercase">Popular Ingredients to try:</p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="search.php?ingredients=rice,egg" class="btn btn-sm btn-outline-secondary rounded-pill">Rice & Egg</a>
                            <a href="search.php?ingredients=paneer,tomato" class="btn btn-sm btn-outline-secondary rounded-pill">Paneer & Tomato</a>
                            <a href="search.php?ingredients=chicken,onion" class="btn btn-sm btn-outline-secondary rounded-pill">Chicken & Onion</a>
                            <a href="search.php?ingredients=bread,cheese" class="btn btn-sm btn-outline-secondary rounded-pill">Bread & Cheese</a>
                        </div>
                    </div>
                    <a href="index.php" class="btn btn-primary mt-5 px-4 shadow-sm">Refine Search</a>
                </div>
            <?php else: ?>
                <?php foreach ($results as $recipe): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card recipe-card position-relative">
                            <span class="percentage-badge"><?php echo $recipe['match_percentage']; ?>% Match</span>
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
                                 class="card-img-top" 
                                 alt="<?php echo $recipe['recipe_name']; ?>" 
                                 loading="lazy"
                                 onload="this.classList.add('loaded')"
                                 onerror="this.src='https://via.placeholder.com/400x250?text=Food+Recipe'">
                            <div class="card-body">
                                <div class="mb-2">
                                    <span class="badge bg-light text-dark"><?php echo $recipe['cuisine_type']; ?></span>
                                    <span class="badge bg-light text-dark"><?php echo $recipe['meal_type']; ?></span>
                                    <span class="badge <?php echo ($recipe['type'] == 'Veg') ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'; ?>">
                                        <?php echo $recipe['type']; ?>
                                    </span>
                                </div>
                                <h5 class="card-title fw-bold"><?php echo $recipe['recipe_name']; ?></h5>
                                
                                <div class="d-flex justify-content-between small text-muted mb-3">
                                    <span>⏱️ <?php echo $recipe['cooking_time']; ?> mins</span>
                                    <span>📊 <?php echo $recipe['difficulty_level']; ?></span>
                                </div>
                                
                                <p class="card-text small mb-1">
                                    <strong class="matched-text">Matched:</strong> <?php echo $recipe['matched_list']; ?>
                                </p>
                                
                                <?php if (!empty($recipe['missing_list'])): ?>
                                <p class="card-text small mb-3">
                                    <strong class="missing-text">Missing:</strong> <?php echo $recipe['missing_list']; ?>
                                </p>
                                <?php endif; ?>

                                <a href="recipe_details.php?id=<?php echo $recipe['id']; ?>" class="btn btn-primary w-100">View Recipe</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <p class="mb-0">© 2024 Recipe Recommender. Made with ❤️ for food lovers.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
