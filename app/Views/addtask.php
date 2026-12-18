<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Add Task
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Add Task</h1>

<form action="/addtask" method="POST" id="addtask-form" class="addtask-form">
    <?= csrf_field() ?>
    <input type="text" name="title" placeholder="Task title">
    <textarea name="desc" placeholder="Task description"></textarea>
    <button id="addtask-btn" type="submit">Add Task</button>
</form>

<script>
    document.getElementById("addtask-form").addEventListener("submit", () => {
        const btn = document.getElementById("addtask-btn");
        btn.disabled = true
    });
</script>

<?= $this->endSection() ?>