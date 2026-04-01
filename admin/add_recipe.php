<?php
/**
 * admin/add_recipe.php
 * Allows admin to add new recipes. 
 * This page handles ingredient normalization: if an ingredient is new, 
 * it's added to the ingredients table.
 */

// We need to move up one directory level for db.php
require_once '../db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $recipe_name = trim($_POST['recipe_name']);
    $instructions = trim($_POST['instructions']);
    $category = trim($_POST['category']);
    $type = $_POST['type'];
    $image = trim($_POST['image']);
    $ingredients_input = trim($_POST['ingredients']);

    // NEW FIELDS
    $cuisine_type = $_POST['cuisine_type'];
    $meal_type = $_POST['meal_type'];
    $cooking_time = intval($_POST['cooking_time']);
    $difficulty_level = $_POST['difficulty_level'];
    $is_leftover_friendly = isset($_POST['is_leftover_friendly']) ? 1 : 0;

    // 1. Insert Recipe
    $stmt = $conn->prepare("INSERT INTO recipes (recipe_name, instructions, category, type, image, cuisine_type, meal_type, cooking_time, difficulty_level, is_leftover_friendly) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssisii", $recipe_name, $instructions, $category, $type, $image, $cuisine_type, $meal_type, $cooking_time, $difficulty_level, $is_leftover_friendly);
    
    if ($stmt->execute()) {
        $recipe_id = $conn->insert_id;
        
        // 2. Process Ingredients
        $ing_array = array_map('trim', explode(',', strtolower($ingredients_input)));
        $ing_array = array_filter($ing_array);

        foreach ($ing_array as $ing_name) {
            // Check if ingredient exists
            $stmt_check = $conn->prepare("SELECT id FROM ingredients WHERE ingredient_name = ?");
            $stmt_check->bind_param("s", $ing_name);
            $stmt_check->execute();
            $res = $stmt_check->get_result();

            if ($row = $res->fetch_assoc()) {
                $ing_id = $row['id'];
            } else {
                // Insert new ingredient
                $stmt_ins = $conn->prepare("INSERT INTO ingredients (ingredient_name) VALUES (?)");
                $stmt_ins->bind_param("s", $ing_name);
                $stmt_ins->execute();
                $ing_id = $conn->insert_id;
            }

            // Link ingredient to recipe
            $stmt_re = $conn->prepare("INSERT IGNORE INTO recipe_ingredients (recipe_id, ingredient_id) VALUES (?, ?)");
            $stmt_re->bind_param("ii", $recipe_id, $ing_id);
            $stmt_re->execute();
        }
        $message = '<div class="alert alert-success">Recipe added successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Recipe | Admin Panel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .admin-card { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">🍳 Recipe Recommender (Admin)</a>
            <div class="ms-auto">
                <a href="manage_recipes.php" class="btn btn-outline-light btn-sm">Manage Recipes</a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card admin-card p-4 p-md-5">
                    <h2 class="fw-bold mb-4">Add a New Recipe</h2>
                    <?php echo $message; ?>

                    <form action="add_recipe.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Recipe Name</label>
                            <input type="text" name="recipe_name" class="form-control" placeholder="e.g. Garlic Fried Rice" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Category</label>
                                <input type="text" name="category" class="form-control" placeholder="e.g. Lunch, Rice Dishes" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">Type</label>
                                <select name="type" class="form-select">
                                    <option value="Veg">Veg</option>
                                    <option value="Non-Veg">Non-Veg</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">Difficulty</label>
                                <select name="difficulty_level" class="form-select">
                                    <option value="Easy">Easy</option>
                                    <option value="Medium">Medium</option>
                                    <option value="Hard">Hard</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Cuisine</label>
                                <select name="cuisine_type" class="form-select">
                                    <option value="South Indian">South Indian</option>
                                    <option value="North Indian">North Indian</option>
                                    <option value="Chinese">Chinese</option>
                                    <option value="Continental">Continental</option>
                                    <option value="Street Food">Street Food</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Meal Type</label>
                                <select name="meal_type" class="form-select">
                                    <option value="Breakfast">Breakfast</option>
                                    <option value="Lunch">Lunch</option>
                                    <option value="Dinner">Dinner</option>
                                    <option value="Snacks">Snacks</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Cook Time (Min)</label>
                                <input type="number" name="cooking_time" class="form-control" placeholder="30" required>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_leftover_friendly" id="is_leftover_friendly">
                            <label class="form-check-label fw-bold" for="is_leftover_friendly">
                                This recipe is Leftover-friendly
                            </label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ingredients (comma-separated)</label>
                            <input type="text" name="ingredients" class="form-control" placeholder="e.g. rice, garlic, butter, salt" required>
                            <small class="text-muted">Enter ingredients in singular form (e.g. "tomato" not "tomatoes").</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Instructions</label>
                            <textarea name="instructions" class="form-control" rows="6" placeholder="Describe the steps to cook this recipe..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Image Filename (Optional)</label>
                            <input type="text" name="image" class="form-control" placeholder="example.jpg">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Save Recipe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
