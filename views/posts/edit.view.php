<?php require "views/components/header.php"; ?>

<?php require "views/components/navbar.php"; ?>

<main class="article">
    <div class="blog">
        <h1>Rediģēt bloga ierakstu</h1>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $post['id'] ?>">
            <label>
                <h3>Saturs:</h3>
                <textarea name="content" rows="2" required><?= $_POST['content'] ?? $post['content'] ?></textarea>
            </label>
            <?php if(isset($errors["content"])) { ?>
                <p class="error"><?= $errors["content"] ?></p>
            <?php } ?>
            <label>
                <h3>Kategorija:</h3>
                <select name="category_id">
                    <option value="">Nav kategorijas<option>
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= $category['id'] ?>" 
                            <?= ($post['category_id'] == $category['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
            <button type="submit">Saglabāt</button>
        </form>
    </div>
</main>

<?php require "views/components/footer.php"; ?>