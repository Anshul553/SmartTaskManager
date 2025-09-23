async function loadTasks() {
  const res = await fetch("fetch_tasks.php");
  const tasks = await res.json();
  renderTasks(tasks);
}

async function addTask() {
  const taskInput = document.getElementById("taskInput").value.trim();
  const taskDate = document.getElementById("taskDate").value;
  const taskPriority = document.getElementById("taskPriority").value;
  const taskRepeat = document.getElementById("taskRepeat").value;

  if (!taskInput || !taskDate) {
    alert("Please enter task and date!");
    return;
  }

  await fetch("add_task.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      task: taskInput,
      due_date: taskDate,
      priority: taskPriority,
      repeat_option: taskRepeat
    })
  });

  document.getElementById("taskInput").value = "";
  document.getElementById("taskDate").value = "";
  loadTasks();
}

async function deleteTask(id) {
  await fetch("delete_task.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id })
  });
  loadTasks();
}

async function toggleComplete(id) {
  await fetch("toggle_complete.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id })
  });
  loadTasks();
}

function renderTasks(tasks) {
  const taskList = document.getElementById("taskList");
  taskList.innerHTML = "";

  tasks.forEach(task => {
    const li = document.createElement("li");
    li.innerHTML = `
      <div class="task-info">
        <span>${task.task}</span>
        <span class="task-date">Due: ${task.due_date}</span>
        <span class="task-priority">${task.priority}</span>
        <span class="task-repeat">${task.repeat_option !== "None" ? "Repeat: " + task.repeat_option : ""}</span>
      </div>
      <div class="actions">
        <button onclick="toggleComplete(${task.id})">${task.completed == 1 ? "Undo" : "✔"}</button>
        <button onclick="deleteTask(${task.id})">❌</button>
      </div>
    `;
    if (task.completed == 1) li.classList.add("completed");
    taskList.appendChild(li);
  });
}

function sortByDate() {
  fetch("fetch_tasks.php")
    .then(res => res.json())
    .then(tasks => {
      tasks.sort((a, b) => new Date(a.due_date) - new Date(b.due_date));
      renderTasks(tasks);
    });
}

function sortByPriority() {
  const order = { High: 1, Medium: 2, Low: 3 };
  fetch("fetch_tasks.php")
    .then(res => res.json())
    .then(tasks => {
      tasks.sort((a, b) => order[a.priority] - order[b.priority]);
      renderTasks(tasks);
    });
}

function clearCompleted() {
  // simple: reload tasks excluding completed
  fetch("fetch_tasks.php")
    .then(res => res.json())
    .then(tasks => {
      const incomplete = tasks.filter(t => t.completed == 0);
      renderTasks(incomplete);
    });
}

document.getElementById("searchTask").addEventListener("input", function () {
  const query = this.value.toLowerCase();
  fetch("fetch_tasks.php")
    .then(res => res.json())
    .then(tasks => {
      const filtered = tasks.filter(t => t.task.toLowerCase().includes(query));
      renderTasks(filtered);
    });
});

loadTasks();
