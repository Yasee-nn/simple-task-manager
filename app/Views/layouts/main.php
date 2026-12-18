<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title'); ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
    <?= $this->include('partials/sidebar'); ?>

    <main>
        <section class="main-content">
            <?= $this->include('partials/header'); ?>
            <?= $this->renderSection('content'); ?>
        </section>
    </main>
    <script src="<?= base_url('assets/js/index.js') ?>"></script>
</body>

</html>