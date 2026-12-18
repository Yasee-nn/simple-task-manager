document.querySelectorAll(".manage-task-btn").forEach((button) => {
    button.addEventListener("click", () => {
        const task = JSON.parse(button.dataset.task);

        document.getElementById("title").value = task.title;
        document.getElementById("desc").value = task.desc;
        document.getElementById("status").value = task.status;
        document
            .getElementById("managetask-form")
            .setAttribute("action", `/updatetask/${task.id}`);
        document.querySelector(".managetask-modal").classList.add("active");
    });
});

document.querySelector(".close-modal-btn").addEventListener("click", () => {
    document.querySelector(".managetask-modal").classList.remove("active");
});
