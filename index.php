<?php 
// index.php
// This is the landing page of the application. 
// It provides a user-friendly interface to enter ingredients.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Recommender | Find Your Next Meal</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php" style="color: var(--primary-color);">🍳 Recipe Recommender</a>
            <div class="ms-auto">
                <a href="admin/add_recipe.php" class="btn btn-outline-secondary btn-sm">Admin Panel</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold">Hungry? Just type what you have!</h1>
            <p class="lead">Enter the ingredients sitting in your kitchen, and we'll tell you what delicious meals you can make.</p>
        </div>
    </div>

    <!-- Search Section -->
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-9 search-container">
                <form action="search.php" method="GET" class="bg-white p-4 p-md-5 rounded-4 shadow-sm text-start">
                    <div class="mb-4">
                        <label for="ingredients" class="form-label fw-bold">Enter Ingredients (separated by commas):</label>
                        <input type="text" 
                               name="ingredients" 
                               id="ingredients" 
                               class="form-control form-control-lg" 
                               placeholder="e.g. tomato, onion, egg, rice" 
                               required>
                        <small class="text-muted">Pro Tip: More ingredients usually mean better recommendations!</small>
                    </div>

                    <!-- Modern Filter Section -->
                    <div class="filter-dashboard border-top pt-4 mt-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="fs-5 fw-bold">🎨 Customize Your Results</span>
                        </div>
                        
                        <div class="row g-4">
                            <!-- Cuisine & Meal Type (Visual Selects) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">🌍 Cuisine Type</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-globe"></i></span>
                                    <select name="cuisine" class="form-select border-start-0 ps-0">
                                        <option value="">All Cuisines</option>
                                        <option value="South Indian">South Indian</option>
                                        <option value="North Indian">North Indian</option>
                                        <option value="Chinese">Chinese</option>
                                        <option value="Continental">Continental</option>
                                        <option value="Street Food">Street Food</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">🍽️ Meal Type</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-clock"></i></span>
                                    <select name="meal_type" class="form-select border-start-0 ps-0">
                                        <option value="">Any Meal</option>
                                        <option value="Breakfast">Breakfast</option>
                                        <option value="Lunch">Lunch</option>
                                        <option value="Dinner">Dinner</option>
                                        <option value="Snacks">Snacks</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Dietary Type (Chips) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">🥗 Dietary Preference</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="type" value="" id="dietBoth" checked>
                                    <label class="btn btn-outline-secondary" for="dietBoth">All</label>
                                    
                                    <input type="radio" class="btn-check" name="type" value="Veg" id="dietVeg">
                                    <label class="btn btn-outline-success" for="dietVeg">Veg Only</label>
                                    
                                    <input type="radio" class="btn-check" name="type" value="Non-Veg" id="dietNonVeg">
                                    <label class="btn btn-outline-danger" for="dietNonVeg">Non-Veg</label>
                                </div>
                            </div>

                            <!-- Difficulty (Chips) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">📊 Difficulty Level</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="difficulty" value="" id="diffAny" checked>
                                    <label class="btn btn-outline-secondary" for="diffAny">Any</label>
                                    
                                    <input type="radio" class="btn-check" name="difficulty" value="Easy" id="diffEasy">
                                    <label class="btn btn-outline-info" for="diffEasy">Easy</label>
                                    
                                    <input type="radio" class="btn-check" name="difficulty" value="Medium" id="diffMedium">
                                    <label class="btn btn-outline-warning" for="diffMedium">Medium</label>
                                </div>
                            </div>

                            <!-- Advanced Details -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">⏱️ Max Cook Time (mins)</label>
                                <input type="number" name="max_time" class="form-control" placeholder="e.g. 30">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check form-switch mb-2 p-0 w-100 d-flex justify-content-between align-items-center border rounded p-2 px-3">
                                    <label class="form-check-label fw-bold mb-0" for="leftoverMode">♻️ Leftover Mode</label>
                                    <input class="form-check-input ms-0" type="checkbox" name="leftover_mode" value="1" id="leftoverMode">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold shadow-premium">
                            Find Best Recipes <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>

                    <!-- Quick Picks for Leftovers -->
                    <div class="text-center mt-2">
                        <p class="small text-muted mb-2 fw-bold text-uppercase" style="letter-spacing: 1px;">Repurpose your leftovers:</p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button type="button" class="btn btn-light btn-sm border rounded-pill px-3" onclick="setLeftover('rice')">🍚 Leftover Rice</button>
                            <button type="button" class="btn btn-light btn-sm border rounded-pill px-3" onclick="setLeftover('bread')">🍞 Leftover Bread</button>
                            <button type="button" class="btn btn-light btn-sm border rounded-pill px-3" onclick="setLeftover('paratha')">🫓 Leftover Paratha</button>
                            <button type="button" class="btn btn-light btn-sm border rounded-pill px-3" onclick="setLeftover('curry')">🥘 Leftover Curry</button>
                            <button type="button" class="btn btn-light btn-sm border rounded-pill px-3" onclick="setLeftover('boiled potato')">🥔 Boiled Potato</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function setLeftover(item) {
            document.getElementById('ingredients').value = item;
            document.getElementById('leftoverMode').checked = true;
            // Optionally auto-submit:
            // document.querySelector('form').submit();
        }
    </script>

    <!-- Features Section -->
    <div class="container mt-5 py-5">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="h1 mb-3">🥗</div>
                    <h3>Smart Recommendations</h3>
                    <p>We use a custom algorithm to calculate matching percentages for every recipe.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="h1 mb-3">🔄</div>
                    <h3>Ingredient Aliases</h3>
                    <p>Type "fresh tomato" or "tomatoes" – our system knows they're the same thing!</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="h1 mb-3">👨‍🍳</div>
                    <h3>Easy Cooking</h3>
                    <p>Detailed step-by-step instructions help you cook like a pro in no time.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer text-center mt-auto">
        <div class="container">
            <p class="mb-0">© 2024 Recipe Recommender. Made with ❤️ for food lovers.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
