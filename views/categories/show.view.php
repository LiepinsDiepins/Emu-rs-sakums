<?php require "views/components/header.php"; ?>

<?php require "views/components/navbar.php"; ?>

<main class="article">
    <h1><?= htmlspecialchars($category['category_name']) ?></h1>

    <a href="/categories/edit?id=<?= $category['id'] ?>" class="edit-btn">Rediģēt</a>
    
    <form method="POST" action="/categories/delete" style="display: inline;">
        <input type="hidden" name="id" value="<?= $category['id'] ?>">
        <button type="submit" class="delete-btn">Dzēst</button>
    </form>
</main>

<?php require "views/components/footer.php"; ?>