<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>
Register
<?= $this->endSection() ?>

<?= $this->section('form') ?>
<form action="/register" method="POST">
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

    <h1>Regsiter</h1>
    <?= csrf_field() ?>
    <input type="text" name="name" placeholder="Enter name">
    <input type="email" name="email" placeholder="Enter email">
    <input type="password" name="password" placeholder="Enter password">
    <p>Already have an account ? <a href="/login">Login</a></p>
    <button type="submit">Regsiter</button>
</form>
<?= $this->endSection() ?>