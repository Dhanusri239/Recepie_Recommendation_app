<?php
/**
 * admin/manage_recipes.php
 * Lists all recipes stored in the database. 
 * Admins can see the recipe category, type, and navigate to details.
 */

require_once '../db.php';

// Fetch all recipes
$sql = "SELECT * FROM recipes ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Recipes | Admin Panel</title>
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
                <a href="add_recipe.php" class="btn btn-primary btn-sm">Add New Recipe</a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card admin-card p-4">
                    <h2 class="fw-bold mb-4">Recipes Dashboard</h2>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Recipe Name</th>
                                    <th>Category</th>
                                    <th>Type</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td>#<?php echo $row['id']; ?></td>
                                            <td><strong><?php echo $row['recipe_name']; ?></strong></td>
                                            <td><?php echo $row['category']; ?></td>
                                            <td>
                                                <span class="badge <?php echo $row['type'] == 'Veg' ? 'bg-success' : 'bg-danger'; ?>">
                                                    <?php echo $row['type']; ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="../recipe_details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm">View</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">No recipes found. Start by adding one!</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
