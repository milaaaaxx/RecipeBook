<?php 
require_once __DIR__ . "/../config/database.php";

$message  =  "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (($_POST["action"] ?? "") === "delete"){
        $id = filter_var(
            $_POST["id"] ?? "", 
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );
        if ($id === false) {
            http_response_code(400);
            exit("invalid recipe");
        }
        $statement = $pdo->prepare("DELETE FROM recipes WHERE id = :id");
        $statement->execute(["id" => $id]);

        header("Location: /", true, 303);
        exit;
    }
    $name = trim($_POST["name"] ??  "");
    $description = trim($_POST["description"] ?? "");
    $ingredients = trim($_POST["ingredients"] ?? "");
    $instructions = trim($_POST["instructions"] ?? "");
    $category = trim($_POST["category"] ?? "");

    $prepInput = trim($_POST["prep_time_minutes"] ?? "");
    $servingsInput = trim($_POST["servings"] ?? "");
    
    $prepTime = $prepInput === ""
    ? null
    : filter_var($prepInput, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 0],
    ]);

    $servings = $servingsInput === "" 
    ? null 
    : filter_var($servingsInput, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1],
    ]);

    if ($name === "" || $ingredients === "" || $instructions === "") {
        $message = "Please fill in the recipe name, ingredients, and instructions";
    } elseif ($prepTime === false || $servings === false) {
        $message = "Please enter a valid preparation time  and serving count.";
    }else {
    $duplicateCheck = $pdo->prepare(
        "SELECT id FROM recipes
         WHERE LOWER(name) = LOWER(:name)
         LIMIT 1"
    );
    $duplicateCheck->execute(["name" => $name]);

    if ($duplicateCheck->fetch()) {
        $message = "You already saved a recipe with this name.";
    } else {
        $statement = $pdo->prepare(
            "INSERT INTO recipes
            (name, description, ingredients, instructions, prep_time_minutes, servings, category)
            VALUES
            (:name, :description, :ingredients, :instructions, :prep_time_minutes, :servings, :category)"
        );

        $statement->execute([
            "name" => $name,
            "description" => $description,
            "ingredients" => $ingredients,
            "instructions" => $instructions,
            "prep_time_minutes" => $prepTime,
            "servings" => $servings,
            "category" => $category,
        ]);

        $message = "Recipe added :)";
    }
}

    

}




 $statement = $pdo->query(
        "SELECT id, name, description, ingredients, instructions,
        prep_time_minutes, servings,category 
        FROM recipes
        ORDER BY id DESC"
    );
    
    $recipes = $statement->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipebook</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>
    <script src="animation.js" defer></script>
    
</head>
<body>
    


<header class="page-header">
    <h1>RecipeBook</h1>
    <a href="#saved-recipes" class="saved-link">Saved Recipes</a>
    
</header>

<form method="post" class="recipe-form">
    <div class="form-field">
        <label for="name">Recipe Name</label>
        <input id="name" name="name" required>
    </div>

    <div class="form-field">
        <label for="description">Description</label>
        <textarea name="description" id="description"></textarea>
    </div>

    <div class="form-field wide-field">
        <label for="ingredients">Ingredients</label>
        <textarea name="ingredients" id="ingredients" required></textarea>
    </div>

    <div class="form-field wide-field">
        <label for="instructions">Instructions</label>
        <textarea name="instructions" id="instructions"></textarea>
    </div>

    <div class="form-field">
        <label for="prep_time_minutes">Preparation time</label>
        <input name="prep_time_minutes" id="prep_time_minutes" type="number" min="0">
    </div>

    <div class="form-field">
        <label for="servings">Servings</label>
        <input type="number" id="servings" name="servings" min="1">
    </div>

    <div class="form-field">
        <label for="category">Category</label>
        <input id="category" name="category">
    </div>

    <button type="button" id="suggest-recipe">Suggest a recipe</button>
    <button type="submit">Add Recipe</button>
</form>

<h2>Free recipe ideas</h2>

<section id="suggestion" aria-live="polite"></section>

<?php if ($message !== ""): ?>
<p><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>


<h2 id="saved-recipes">Saved Recipes</h2>


<?php if (empty($recipes)): ?>
<p>No recipes yet. Add your first one</p>
<?php else: ?>
    <div class="recipe-list">
        <?php foreach ($recipes as $recipe): ?>

            <article class="recipe-card">
                <h3><?= htmlspecialchars($recipe["name"], ENT_QUOTES, "UTF-8") ?></h3>
                <div class="expandable-text">
                    <p class="expandable-content"><?= nl2br(htmlspecialchars($recipe["description"], ENT_QUOTES, "UTF-8")) ?></p>
                    <button class="text-toggle" type="button" hidden>Read More</button>
                </div>
                
                <p><strong>Ingredients:</strong> </p>
                <div class="expandable-text">
                    <p class="expandable-content"><?= nl2br(htmlspecialchars($recipe["ingredients"], ENT_QUOTES, "UTF-8")) ?></p>
                      <button class="text-toggle" type="button" hidden>Read More</button>
                </div>
                
                <p><strong>Instructions:</strong>
                <div class="expandable-text">
                    <p class="expandable-content"><?= nl2br(htmlspecialchars($recipe["instructions"], ENT_QUOTES, "UTF-8")) ?></p>
                     <?= nl2br(htmlspecialchars($recipe["instructions"], ENT_QUOTES, "UTF-8")) ?>   
                    <button class="text-toggle" type="button" hidden>Read More</button> 
                    </div>
                
              
                </p>

                <p><strong>Preparation time:</strong>
                <?= (int) $recipe["prep_time_minutes"] ?> minutes
            </p>

            <p><strong>Servings:</strong>
            <?= (int) $recipe["servings"] ?> 
        </p>

        <p><strong>Category</strong>
        <?= htmlspecialchars($recipe["category"], ENT_QUOTES, "UTF-8") ?>
    </p>

    <form method="post">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= (int) $recipe["id"] ?>">
        <button type="submit" class="delete-button">Delete recipe</button>
    </form>

            </article>
            <?php endforeach; ?>
    </div>
    <?php endif; ?>
    </body>
    </html>