<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>
Login
<?= $this->endSection() ?>

<?= $this->section('form') ?>
<form action="/login" method="POST">

    <?php if (session()->getFlashdata('error')): ?>
        <div class="error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="error">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="message">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <h1>Login</h1>
    <?= csrf_field() ?>
    <input type="email" name="email" placeholder="Enter email">
    <input type="password" name="password" placeholder="Enter password">
    <p>Don't have an account ? <a href="/register">Register</a></p>
    <button type="submit">Login</button>
</form>
<?= $this->endSection() ?>