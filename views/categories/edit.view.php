<?php require "views/components/header.php"; ?>

<?php require "views/components/navbar.php"; ?>

<main class="article">
    <div class="blog">
        <h1>Rediģēt kategoriju</h1>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $category['id'] ?>">
            
            <label>
                <h3>Nosaukums:</h3>
                <input type="text" name="category_name" required value="<?= $_POST['category_name'] ?? $category['category_name'] ?>">
            </label>

            <?php if(isset($errors["category_name"])) { ?>
                <p class="error"><?= $errors["category_name"] ?></p>
            <?php } ?>
            
            <button type="submit">Saglabāt</button>
        </form>
    </div>
</main>

<?php require "views/components/footer.php"; ?>