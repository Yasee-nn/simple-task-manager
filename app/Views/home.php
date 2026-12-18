<?php

/** @var array $tasks */ ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Taskly
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Tasks List</h1>

<div class="task-container">

    <?php if (count($tasks) > 0): ?>
        <?php foreach ($tasks as $task): ?>

            <div class="task">
                <h1 class="task-title"><?= esc($task['title']) ?></h1>
                <p class="task-desc"><?= esc($task['desc']) ?></p>
                <p class="task-status"><?= esc($task['status']) ?></p>
                <div>
                    <button type="button" class="manage-task-btn" data-task="<?= esc(json_encode($task)) ?>">Manage</button> |
                    <form action="/deletetask/<?= esc($task['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" onclick="">Delete</button>
                    </form>
                </div>
            </div>

        <?php endforeach; ?>
    <?php else: ?>
        <p class="message">No tasks Available.</p>
    <?php endif; ?>

</div>

<div class="managetask-modal">
    <form id="managetask-form" class="managetask-form" method="post">
        <?= csrf_field() ?>
        <div class="titlebar">
            <h1>Manage Task</h1>
            <button type="button" class="close-modal-btn">Close</button>
        </div>
        <input type="text" placeholder="Task title" name="title" id="title">
        <textarea name="desc" placeholder="Task description" id="desc"></textarea>
        <div class="bottomsec">
            <select name="status" id="status">
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="incompleted">Incompleted</option>
            </select>
            <button type="submit">Save</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>