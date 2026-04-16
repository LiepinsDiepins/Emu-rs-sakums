<?php require "views/components/header.php"; ?>

<?php require "views/components/navbar.php"; ?>

<main class="article">
    <div class="blog">
        <h1>Izveidot kategoriju</h1>

        <form method="POST">
            <label>
                <h3>Nosaukums:</h3>
                <input 
                    type="text" 
                    name="category_name" 
                    required 
                    value="<?= $_POST['category_name'] ?? '' ?>"
                >
            </label>

            <?php if(isset($errors["category_name"])) { ?>
                <p class="error"><?= $errors["category_name"] ?></p>
            <?php } ?>

            <button type="submit">Izveidot</button>
        </form>
    </div>
</main>

<?php require "views/components/footer.php"; ?>