<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau tableau - Kanbanio</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <main class="container">
        <section class="card form-card">
            <h1>Créer un tableau</h1>

            <?php if ($message !== ''): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="title">Nom du tableau</label>
                    <input type="text" name="title" id="title">
                </div>

                <button type="submit">Créer</button>
            </form>

            <p class="link-line">
                <a href="boards.php">Retour aux tableaux</a>
            </p>
        </section>
    </main>
</body>

</html>