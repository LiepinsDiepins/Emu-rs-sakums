<?php require "views/components/header.php"; ?>

<?php require "views/components/navbar.php"; ?>

<main class="article">
    <h1><?= htmlspecialchars($post['content']) ?></h1>
    
    <?php if ($post['category_name']) { ?>
        <p>Kategorija: <strong><?= htmlspecialchars($post['category_name']) ?></strong></p>
    <?php } else { ?>
        <p>Kategorija: <em>Nav norādīta</em></p>
    <?php } ?>
    
    <a href="/edit?id=<?= $post['id'] ?>" class="edit-btn">Rediģēt</a>
    
    <form method="POST" action="/delete" style="display: inline;">
        <input type="hidden" name="id" value="<?= $post['id'] ?>">
        <button type="submit" class="delete-btn">Dzēst</button>
    </form>
</main>

<?php require "views/components/footer.php"; ?>