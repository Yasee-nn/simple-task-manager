<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Add Task
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Add Task</h1>

<form class="addtask-form">
    <input type="text" placeholder="Task title" name="title" id="">
    <textarea name="desc" placeholder="Task description" id=""></textarea>
    <button type="submit">Add Task</button>
</form>

<?= $this->endSection() ?>