<?php require "views/components/header.php"; ?>

<?php require "views/components/navbar.php"; ?>

<main class="Categories">
    <h1><?= $title ?? "Kategorijas" ?></h1>
    <div class="Create-cat">
    <a href="/categories/create">Create category</a>
    </div>
    <ul>
        <?php foreach ($categories as $category) { ?>
            <li>
                <a href="/categories/show?id=<?= $category['id'] ?>">
                    <?= htmlspecialchars($category['category_name']) ?>
                </a>
            </li>
        <?php } ?>
    </ul>
</main>

<?php require "views/components/footer.php"; ?>