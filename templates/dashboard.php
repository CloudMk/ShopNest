<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
$username = $_SESSION['username'] ?? 'Utilisateur';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>ShopNest</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
    .course { border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; background: white; border-radius: 5px; position: relative; }
    .countdown { color: red; font-weight: bold; }
    .task-list { list-style: none; padding-left: 0; }
    .task-list li { display: flex; justify-content: space-between; align-items: center; padding: 5px 0; }
    .task-list .bought { text-decoration: line-through; opacity: 0.6; }
    .circle-container { display: flex; align-items: center; margin-top: 10px; }
    .circle-container svg { margin-right: 10px; }
    .editable { cursor: text; }
    .delete-btn { position: absolute; top: 10px; right: 10px; color: red; cursor: pointer; }
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background: #f4f4f4;
    }

    .course {
      border: 1px solid #ccc;
      padding: 20px;
      margin-bottom: 20px;
      background: white;
      border-radius: 5px;
      position: relative;
    }

    .countdown {
      color: red;
      font-weight: bold;
    }

    .task-list {
      list-style: none;
      padding-left: 0;
    }

    .task-list li {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 5px 0;
    }

    .task-list .bought {
      text-decoration: line-through;
      opacity: 0.6;
    }

    .circle-container {
      display: flex;
      align-items: center;
      margin-top: 10px;
    }

    .circle-container svg {
      margin-right: 10px;
    }

    .editable {
      cursor: text;
    }

    .delete-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      color: red;
      cursor: pointer;
    }
    #createCourseForm{
      display: none;
    }
    .navbar{
      background: orangered;
    }
    .nav_logo{
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 2px solid white;
    }
    .btn-outline-light:hover, .btn-outline-light:active{
      color: orangered !important;
      transition: 1s all cubic-bezier(.47, 1.64, .41, .8) !important;
    }
    .err{
      width: 50% !important;
    }
    .color_icon{
      color: orangered !important;
    }
    /* Couleurs orangered personnalisées */
    .modal-content {
      border-radius: 0.5rem;
    }

    .modal-header {
      background-color: orangered;
      color: white;
    }

    .modal-footer {
      background-color: #ff7043; /* une teinte un peu plus claire */
    }

    .btn-primary {
      background-color: orangered;
      border-color: orangered;
    }

    .btn-primary:hover,
    .btn-primary:focus {
      background-color: #e64a19;
      border-color: #e64a19;
    }

    .btn-success {
      background-color: #ff5722;
      border-color: #ff5722;
    }

    .btn-success:hover,
    .btn-success:focus {
      background-color: #e64a19;
      border-color: #e64a19;
    }

    .btn-secondary {
      background-color: #ffccbc;
      border-color: #ffccbc;
      color: #6d4c41;
    }

    .btn-secondary:hover,
    .btn-secondary:focus {
      background-color: #ffab91;
      border-color: #ffab91;
      color: #4e342e;
    }
    .course {
      border: 1px solid #ff7043;
      border-radius: 8px;
      margin-bottom: 20px;
      padding: 15px;
      background: #fff3e0; /* un fond doux orangered clair */
      box-shadow: 0 4px 8px rgba(255, 87, 34, 0.15);
    }

    .course h5 {
      color: orangered;
      margin-bottom: 0.5rem;
    }

    .course .course-meta {
      font-size: 0.9rem;
      color: #bf360c;
      margin-bottom: 10px;
    }

    .course .countdown {
      font-weight: 600;
      color: #d84315;
    }

    .task-list {
      padding-left: 0;
      list-style: none;
      margin-bottom: 10px;
    }

    .task-list li {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 6px 10px;
      border-bottom: 1px solid #ffe0b2;
      font-size: 0.9rem;
      color: #4e342e;
    }

    .task-list li .bought {
      text-decoration: line-through;
      color: gray;
      font-style: italic;
    }

    .task-list li button {
      font-size: 0.8rem;
      padding: 2px 6px;
    }

    .delete-btn {
      float: right;
      cursor: pointer;
      color: #d32f2f;
      font-size: 1.2rem;
      margin-bottom: 5px;
      user-select: none;
    }
    .delete-btn:hover {
      color: #b71c1c;
    }

    .course .btn-outline-primary,
    .course .btn-outline-success,
    .course .btn-outline-danger,
    .course .btn-outline-secondary {
      font-size: 0.85rem;
      padding: 0.25rem 0.5rem;
    }

  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark px-4 shadow-sm fixed-top w-100">
    <a class="navbar-brand fw-bold text-light" href="index.php">
      <img src="../static/images/logo.png" class="nav_logo" alt="ShopNest Logo"> ShopNest
    </a>

    <!-- Mobile toggle button -->
    <button class="navbar-toggler text-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
      aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Collapsible content -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 gap-lg-3 mt-3 mt-lg-0 err">
        <button id="showCreateCourse" class="btn btn-outline-light w-100 w-lg-auto" >
          <i class="fas fa-plus-circle me-1"></i> Create New List
        </button>
        <button id="toggleDarkMode" class="btn btn-outline-light w-100 w-lg-auto">
          <i class="fas fa-moon me-1"></i> Dark Mode
        </button>
        <a href="logout.php" class="btn btn-outline-light w-100 w-lg-auto">
          <i class="fas fa-sign-out-alt me-1"></i> Logout
        </a>
      </div>
    </div>
  </nav>

  <div class="container py-4 mt-5">
  <h1><i class="fas fa-list-alt me-2 color_icon"></i>Create a Shopping List</h1>
  <h2>
    Welcome to ShopNest, <?php echo htmlspecialchars($username); ?> 👋
  </h2>

  <form id="createCourseForm" class="mb-4">
    <div class="mb-3">
      <label class="form-label"><i class="fas fa-heading me-2"></i>Title:</label>
      <input type="text" name="title" class="form-control" placeholder="Enter a list title" required>
    </div>

    <div class="mb-3">
      <label class="form-label"><i class="fas fa-tasks me-2"></i>Task Limit:</label>
      <input type="number" name="course_limit" class="form-control" min="1" placeholder="Ex: 5">
    </div>

    <div class="mb-3">
      <label class="form-label"><i class="fas fa-clock me-2"></i>Deadline:</label>
      <input type="datetime-local" name="due_date" id="due_date" class="form-control" required>
    </div>

    <h5><i class="fas fa-plus me-2 text-secondary"></i>Tasks to add:</h5>
    <div id="tasksContainer" class="mb-3">
      <!-- Task input fields will be added dynamically here -->
    </div>

    <button type="button" class="btn btn-outline-primary mb-3" onclick="addTaskField()">
      <i class="fas fa-plus-circle me-1"></i> Add a Task
    </button><br>

    <button type="submit" class="btn btn-success">
      <i class="fas fa-check me-1"></i> Create List
    </button>
  </form>

  <hr>

  <h2><i class="fas fa-list me-2 color_icon"></i>Shopping Lists</h2>
  <div id="coursesList">
    <!-- Lists will be loaded dynamically -->
  </div>
</div>


  <!-- EDIT LIST MODAL -->
  <div class="modal fade" id="editCourseModal" tabindex="-1" aria-labelledby="editCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form id="editCourseForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editCourseModalLabel">Edit List</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editCourseId" name="course_id" />
          <div class="mb-3">
            <label for="editCourseTitle" class="form-label">Title</label>
            <input type="text" id="editCourseTitle" name="title" class="form-control" required />
          </div>
          <div class="mb-3">
            <label for="editCourseLimit" class="form-label">Task Limit</label>
            <input type="number" id="editCourseLimit" name="course_limit" class="form-control" min="1" />
          </div>
          <div class="mb-3">
            <label for="editCourseDueDate" class="form-label">Deadline</label>
            <input type="datetime-local" id="editCourseDueDate" name="due_date" class="form-control" required />
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- DELETE CONFIRMATION MODAL -->
  <div class="modal fade" id="confirmDeleteModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Deletion</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p id="confirmDeleteText">Are you sure you want to delete?</p>
          <input type="hidden" id="confirmDeleteId" />
          <input type="hidden" id="confirmDeleteType" value="course" />
        </div>
        <div class="modal-footer">
          <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Delete</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <!-- EDIT TASK MODAL -->
  <div class="modal fade" id="editTaskModal" tabindex="-1" aria-labelledby="editTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form id="editTaskForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editTaskModalLabel">Edit Task</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editTaskId" name="task_id" />
          <div class="mb-3">
            <label for="editTaskName" class="form-label">Task Name</label>
            <input type="text" id="editTaskName" name="product_name" class="form-control" required />
          </div>
          <div class="mb-3">
            <label for="editTaskQuantity" class="form-label">Quantity</label>
            <input type="number" id="editTaskQuantity" name="quantity" class="form-control" min="1" required />
          </div>
          <div class="mb-3">
            <label for="editTaskUnit" class="form-label">Unit</label>
            <input type="text" id="editTaskUnit" name="unit" class="form-control" />
          </div>
          <div class="mb-3">
            <label for="editTaskPrice" class="form-label">Estimated Price (Ar)</label>
            <input type="number" id="editTaskPrice" name="price_est" class="form-control" step="0.01" />
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ADD TASK MODAL -->
  <div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog">
      <form id="addTaskForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New Task</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="addTaskCourseId" name="course_id" />
          <div class="mb-3">
            <label for="taskName" class="form-label">Task Name</label>
            <input type="text" id="taskName" name="task_name" class="form-control" required />
          </div>
          <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" id="quantity" name="quantity" class="form-control" min="1" value="1" required />
          </div>
          <div class="mb-3">
            <label for="unit" class="form-label">Unit</label>
            <input type="text" id="unit" name="unit" class="form-control" placeholder="e.g. kg, pcs" />
          </div>
          <div class="mb-3">
            <label for="price_est" class="form-label">Estimated Price (Ar)</label>
            <input type="number" id="price_est" name="price_est" class="form-control" step="0.01" placeholder="Ar" />
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Add</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let showCreateCourse = document.getElementById('showCreateCourse');
    let createCourseForm = document.getElementById('createCourseForm');
    showCreateCourse.addEventListener('click', () =>{
      createCourseForm.style.display = "block";
    });
    function addTaskField(){
      const c=document.getElementById('tasksContainer');
      const d=document.createElement('div');
      d.className="mb-2";
      d.innerHTML=`
        <div class="row g-2 align-items-center mb-3 task-item">
        <!-- Task Name -->
        <div class="col-md-3">
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-tasks"></i></span>
            <input name="task_name[]" class="form-control" placeholder="Task Name" required>
          </div>
        </div>

        <!-- Quantity -->
        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-sort-numeric-up"></i></span>
            <input name="quantity[]" type="number" step="1" class="form-control" placeholder="Quantity" required>
          </div>
        </div>

        <!-- Unit -->
        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-ruler"></i></span>
            <input name="unit[]" class="form-control" placeholder="Unit">
          </div>
        </div>

        <!-- Estimated Price -->
        <div class="col-md-3">
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-dollar-sign"></i></span>
            <input name="price_est[]" type="number" step="0.01" class="form-control" placeholder="Estimated Price">
          </div>
        </div>

        <!-- Optional: Remove Task Button -->
        <div class="col-md-2 text-end">
          <button type="button" class="btn btn-outline-danger" onclick="removeTask(this)">
            <i class="fas fa-trash-alt"></i>
          </button>
        </div>
      </div>

      `;
      c.appendChild(d);
    }

    function startCountdown(dueStr, el) {
      const now = new Date();
      const due = new Date(dueStr);
      const diff = due - now;
      if (diff <= 0) {
        el.innerHTML = `<span style="color:#d84315; font-weight:bold;">⛔ Deadline passed</span>`;
        return;
      }

      // Calcul des unités
      const totalDays = Math.max(1, Math.ceil((due - now) / (1000 * 60 * 60 * 24)));
      const daysLeft = Math.floor(diff / (1000 * 60 * 60 * 24));
      const hoursLeft = Math.floor((diff / (1000 * 60 * 60)) % 24);
      const minutesLeft = Math.floor((diff / (1000 * 60)) % 60);
      const secondsLeft = Math.floor((diff / 1000) % 60);

      // Cercle complet en pixels
      const radius = 30;
      const circumference = 2 * Math.PI * radius;

      // Progressions relatives (1 = complet)
      const dayProgress = 1 - (daysLeft / totalDays);
      const hourProgress = 1 - (hoursLeft / 24);
      const minuteProgress = 1 - (minutesLeft / 60);
      const secondProgress = 1 - (secondsLeft / 60);

      function makeCircle(value, max, progress, label, color) {
        const offset = circumference * (1 - progress);
        return `
          <svg width="80" height="80" viewBox="0 0 100 100" style="margin-right:10px;">
            <circle
              cx="50" cy="50" r="${radius}"
              stroke="#eee" stroke-width="10" fill="none"/>
            <circle
              cx="50" cy="50" r="${radius}"
              stroke="${color}" stroke-width="10" fill="none"
              stroke-dasharray="${circumference}"
              stroke-dashoffset="${offset}"
              transform="rotate(-90 50 50)"/>
            <text x="50" y="55" font-size="20" text-anchor="middle" fill="${color}" font-weight="bold">
              ${value}
            </text>
            <text x="50" y="75" font-size="12" text-anchor="middle" fill="#333">
              ${label}
            </text>
          </svg>
        `;
      }

      el.innerHTML = `
        <div style="display:flex; align-items:center;">
          ${makeCircle(daysLeft, totalDays, dayProgress, 'j', '#d84315')}
          ${makeCircle(hoursLeft, 24, hourProgress, 'h', '#f57242')}
          ${makeCircle(minutesLeft, 60, minuteProgress, 'min', '#f7a54a')}
          ${makeCircle(secondsLeft, 60, secondProgress, 's', '#f9c36e')}
        </div>
      `;
    }



    setInterval(() => {
      document.querySelectorAll('.countdown').forEach(el => {
        const due = el.getAttribute('data-due');
        if (due) startCountdown(due, el);
      });
    }, 1000);



    function calculateProgress(tasks, container){
      const total=tasks.length, done=tasks.filter(t=>t.is_bought==1).length;
      const pct=total?Math.round(done/total*100):0;
      const cSize=40, circ=2*Math.PI*cSize, offset=circ - pct/100*circ;
      const html=`
        <div class="circle-container">
          <svg width="100" height="100">
            <circle r="${cSize}" cx="50" cy="50" fill="none" stroke="#eee" stroke-width="10"/>
            <circle r="${cSize}" cx="50" cy="50" fill="none" stroke="#28a745" stroke-width="10"
              stroke-dasharray="${circ}" stroke-dashoffset="${offset}" transform="rotate(-90 50 50)"/>
          </svg>
          <div><strong>Progression:</strong><br>${done}/${total} (${pct}%)</div>
        </div>`;
      container.insertAdjacentHTML('beforeend',html);
    }

    async function loadCourses(){
      const r = await fetch('../api/get_courses_api.php');
      const j = await r.json();
      const cont = document.getElementById('coursesList');
      cont.innerHTML = '';
      if(!j.success){
        cont.innerHTML = `<p class="text-danger">Error: ${j.message}</p>`;
        return;
      }
      const courses = j.data || [];
      courses.forEach(cr => {
        const div = document.createElement('div');
        div.className = 'course';

        const tasksHTML = (cr.tasks || []).map(t => `
          <li class="d-flex justify-content-between align-items-center">
            <div>
              <input type="checkbox" class="task-check form-check-input me-2" data-id="${t.id}" ${t.is_bought==1?'checked':''}>
              <span class="${t.is_bought==1?'bought':''}">${t.task_name || t.product_name || 'Unknown Task'}</span> — ${t.quantity} ${t.unit||''} (${t.price_est||'?'} Ar)
            </div>
            <div>
              <button class="btn btn-sm btn-outline-primary me-1" onclick="openEditTask(${t.id},'${t.task_name || t.product_name}',${t.quantity},'${t.unit}','${t.price_est}')">
                <i class="fas fa-pen"></i>
              </button>
              <button class="btn btn-sm btn-outline-danger" onclick="openDelete('task',${t.id})">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </li>
        `).join('');

        const tasksUL = `<ul class="task-list list-unstyled ps-0">${tasksHTML}</ul>`;

        div.innerHTML = `
          <div class="delete-btn" title="Delete list" onclick="openDelete('course',${cr.id})" style="cursor:pointer;">
            <i class="fas fa-trash fa-lg text-danger"></i>
          </div>
          <button class="btn btn-sm btn-outline-primary me-2" onclick='openEditCourse(${JSON.stringify(cr)})'>
            <i class="fas fa-pen"></i> Edit
          </button>
          <h5>${cr.title}</h5>
          <div class="course-meta mb-2">
            Task limit: <strong>${cr.course_limit || '–'}</strong> • Deadline: <strong>${cr.due_date || '–'}</strong><br>
            <span class="countdown" data-due="${cr.due_date}">Loading...</span>
          </div>
          ${tasksUL}
          <button class="btn btn-outline-success mt-2" onclick="openAddTaskModal(${cr.id})">
            <i class="fas fa-plus"></i> Add Task
          </button>
        `;

        cont.appendChild(div);

        if(cr.due_date) startCountdown(cr.due_date, div.querySelector('.countdown'));
        if(cr.tasks) calculateProgress(cr.tasks, div);
      });
    }



    function openDelete(type,id){
      document.getElementById('confirmDeleteType').value=type;
      document.getElementById('confirmDeleteId').value=id;
      document.getElementById('confirmDeleteText').textContent = `Supprimer ce${type==='course'?' cours':' tâche'} ?`;
      new bootstrap.Modal(document.getElementById('confirmDeleteModal')).show();
    }

    document.getElementById('confirmDeleteBtn').onclick = async () => {
      const id = document.getElementById('confirmDeleteId').value;
      const type = document.getElementById('confirmDeleteType').value;

      await fetch(`../api/delete_${type}.php?id=${id}`, {
        method: 'DELETE',
      });

      loadCourses();
      bootstrap.Modal.getInstance(document.getElementById('confirmDeleteModal')).hide();
    };


    document.addEventListener('change', async e=>{
      if(e.target.classList.contains('task-check')){
        const id=e.target.getAttribute('data-id');
        const done=e.target.checked?1:0;
        await fetch('../api/update_task_status_api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({task_id:id,is_bought:done})});
        loadCourses();
      }
    });

    document.getElementById('createCourseForm').addEventListener('submit', async e=>{
      e.preventDefault();
      const fd=new FormData(e.target);
      const resp=await fetch('../api/create_course_api.php',{ method:'POST',body:fd });
      const j=await resp.json();
      alert(j.message);
      if(j.success){e.target.reset();document.getElementById('tasksContainer').innerHTML='';loadCourses();}
    });

    async function addQuickTask(e,listId){
      if(e.key==='Enter'){
        const name=e.target.value.trim();
        if(!name)return;
        await fetch('../api/add_task_api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({list_id:listId,product_name:name})});
        e.target.value='';
        loadCourses();
      }
    }
    function openEditCourse(course) {
      document.getElementById('editCourseId').value = course.id;
      document.getElementById('editCourseTitle').value = course.title;
      document.getElementById('editCourseLimit').value = course.course_limit || '';
      const dueDate = course.due_date ? new Date(course.due_date) : null;
      if (dueDate) {
        const isoString = dueDate.toISOString().slice(0,16);
        document.getElementById('editCourseDueDate').value = isoString;
      } else {
        document.getElementById('editCourseDueDate').value = '';
      }
      const editModal = new bootstrap.Modal(document.getElementById('editCourseModal'));
      editModal.show();
    }
    function removeTask(button) {
      const taskItem = button.closest('.task-item');
      if (taskItem) {
        taskItem.remove();
      }
    }

    // Soumission du formulaire de modification de course

    document.getElementById('editCourseForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      const data = {
        id: document.getElementById('editCourseId').value,
        title: document.getElementById('editCourseTitle').value,
        course_limit: document.getElementById('editCourseLimit').value,
        due_date: document.getElementById('editCourseDueDate').value
      };

      try {
        const response = await fetch('../api/update_course.php', {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });

        const result = await response.json();
        alert(result.message || (result.success ? "Modification réussie !" : "Erreur lors de la modification"));

        if (result.success) {
          bootstrap.Modal.getInstance(document.getElementById('editCourseModal')).hide();
          loadCourses();
        }
      } catch (error) {
        alert("Erreur réseau ou serveur.");
        console.error(error);
      }
    });

    function openEditTask(id, productName, quantity, unit, priceEst) {
      document.getElementById('editTaskId').value = id;
      document.getElementById('editTaskName').value = productName;
      document.getElementById('editTaskQuantity').value = quantity;
      document.getElementById('editTaskUnit').value = unit;
      document.getElementById('editTaskPrice').value = priceEst;
      const editTaskModal = new bootstrap.Modal(document.getElementById('editTaskModal'));
      editTaskModal.show();
    }

    document.getElementById('editTaskForm').onsubmit = async function(e) {
      e.preventDefault();

      const form = e.target;
      const formData = new FormData(form);

      // Affiche dans la console ce qui sera envoyé
      for (let pair of formData.entries()) {
        console.log(pair[0]+ ': '+ pair[1]);
      }

      // Envoie la requête
      const response = await fetch('../api/update_task.php', {
        method: 'POST',
        body: formData
      });

      // Parse la réponse JSON
      const result = await response.json();
      console.log(result);

      if (result.success) {
        alert('Tâche modifiée avec succès');
        bootstrap.Modal.getInstance(document.getElementById('editTaskModal')).hide();
        loadCourses();
      } else {
        alert('Erreur : ' + (result.message || 'Erreur inconnue'));
      }
    };

    function openAddTaskModal(courseId) {
      document.getElementById('addTaskCourseId').value = courseId;
      document.getElementById('addTaskForm').reset();
      new bootstrap.Modal(document.getElementById('addTaskModal')).show();
    }

    document.getElementById('addTaskForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const data = {
        list_id: formData.get('course_id'),
        product_name: formData.get('task_name'),
        quantity: formData.get('quantity'),
        unit: formData.get('unit'),
        price_est: formData.get('price_est')
      };
      const response = await fetch('../api/add_task.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });
      const result = await response.json();
      if (result.success) {
        alert('Tâche ajoutée avec succès !');
        loadCourses();
        bootstrap.Modal.getInstance(document.getElementById('addTaskModal')).hide();
      } else {
        alert('Erreur lors de l\'ajout : ' + (result.message || 'Erreur serveur'));
      }
    });

    window.onload = loadCourses;
  </script>

  </body>
</html>
