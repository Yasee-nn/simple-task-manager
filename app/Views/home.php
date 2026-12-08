<?php

/** @var array $tasks*/ ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Taskly
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Tasks List</h1>

<div class="task-container">

    <?php foreach ($tasks as $task): ?>

        <div class="task">
            <h1 class="task-title"><?= esc($task['title']) ?></h1>
            <p class="task-desc"><?= esc($task['desc']) ?></p>
            <p class="task-status"><?= esc($task['status']) ?></p>
            <p class="task-manage-btn"><a href="#managetask">Manage</a></p>
        </div>

    <?php endforeach; ?>

</div>

<div id="managetask" class="managetask">
    <form class="managetask-form">
        <div class="titlebar">
            <h1>Manage Task</h1>
            <a href="#">Close</a>
        </div>
        <input type="text" placeholder="Task title" name="title" id="">
        <textarea name="desc" placeholder="Task description" id=""></textarea>
        <div class="bottomsec">
            <select name="" id="">
                <option value="">Select</option>
                <option value="">Pending</option>
                <option value="">Finished</option>
            </select>
            <button type="submit">Save</button>
        </div>

    </form>

</div>

<?= $this->endSection() ?>