<?php require "views/components/header.php"; ?>

<?php require "views/components/navbar.php"; ?>
  <main class="Search">
            <h1>Emuārs</h1>
        <form method="get">
            <input name="search_query" placeholder="Ieraksti kautko" value="<?= $_GET['search_query'] ?? '' ?>">
            <button>Meklēt</button>
        </form>

        <?php if (count($posts) == 0) { ?>
            <p>❌ Nav atrasts neviens ieraksts. 😭 Lūdzu, pamēģini citu vārdu vai frāzi 🐣</p>
        <?php } else { ?>
            <ul>
                <?php foreach ($posts as $post) { ?>
                    <li><a href="show?id=<?= $post["id"] ?>"> <?= htmlspecialchars($post['content']) ?></a></li>
                <?php } ?>
            </ul>
    </main>
<?php } ?>

<?php require "views/components/footer.php"; ?>


