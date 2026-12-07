  <?= $this->extend('layouts/main') ?>

  <?= $this->section('title') ?>
  Taskly
  <?= $this->endSection() ?>

  <?= $this->section('content') ?>

  <h1>Tasks List</h1>

  <div class="task-container">

      <?php /** @var array $tasks*/
        foreach ($tasks as $task): ?>
        
          <div class="task">
              <h1 class="task-title"><?= esc($task['title']) ?></h1>
              <p class="task-desc"><?= esc($task['desc']) ?></p>
              <p class="task-status"><?= esc($task['status']) ?></p>
              <p class="task-manage-btn">Manage Task</p>
          </div>

      <?php endforeach; ?>

  </div>

  <?= $this->endSection() ?>