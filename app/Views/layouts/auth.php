<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <title><?= $this->renderSection('title') ?></title>
</head>
<body class="authBody">
    <div class="authLeft">

        <h1>Taskly</h1>
        <p>Welcome to Taskly - the lightweight way to track tasks, build momentum, and cross things off your list.</p>

    </div>
    <div class="authRight">
        <?= $this->renderSection('form') ?>
    </div>
</body>
</html>