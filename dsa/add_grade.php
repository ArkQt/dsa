<!DOCTYPE html>
<html>
<head>
    <title>Add Grade</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
        h2 { color: #333; }
        form { background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #ddd; }
        label { display: block; margin-top: 15px; font-weight: bold; color: #555; }
        select, input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        button { margin-top: 20px; padding: 12px 30px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
        button:hover { background: #45a049; }
        button:disabled { background: #ccc; cursor: not-allowed; }
        #result { margin-top: 15px; padding: 10px; border-radius: 4px; text-align: center; font-weight: bold; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .links { margin-bottom: 20px; }
        .links a { padding: 10px 15px; background: #2196F3; color: white; text-decoration: none; margin-right: 10px; border-radius: 4px; display: inline-block; }
        .links a:hover { background: #0b7dda; }
    </style>
</head>
<body>

<div class="links">
    <a href="main.php">🏠 Dashboard</a>
    <a href="add_student.php">➕ Add Student</a>
</div>

<h2>📝 Add Grade</h2>

<form id="gradeForm">
    <label>Student:</label>
    <select name="student_id" id="students" required>
        <option value="">-- Select Student --</option>
    </select>

    <label>Subject:</label>
    <select name="subject_id" id="subjects" required>
        <option value="">-- Select Subject --</option>
    </select>

    <label>Grade (0-100):</label>
    <input type="number" name="grade" min="0" max="100" required>

    <button type="submit" id="submitBtn">Add Grade</button>
</form>

<p id="result"></p>

<script>
// Load students
function loadStudents() {
    fetch("api/get_students.php")
        .then(r => r.json())
        .then(data => {
            let select = document.getElementById("students");
            // Clear existing options except the first one
            select.innerHTML = '<option value="">-- Select Student --</option>';

            data.students.forEach(s => {
                let opt = document.createElement("option");
                opt.value = s.id;
                opt.textContent = s.name + " (" + s.class + ")";
                select.appendChild(opt);
            });
        })
        .catch(err => console.error("Error loading students:", err));
}

// Load subjects
function loadSubjects() {
    fetch("api/get_subjects.php")
        .then(r => r.json())
        .then(data => {
            let select = document.getElementById("subjects");
            // Clear existing options except the first one
            select.innerHTML = '<option value="">-- Select Subject --</option>';

            data.subjects.forEach(s => {
                let opt = document.createElement("option");
                opt.value = s.id;
                opt.textContent = s.subject_name;
                select.appendChild(opt);
            });
        })
        .catch(err => console.error("Error loading subjects:", err));
}

// Submit grade
document.getElementById("gradeForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    let submitBtn = document.getElementById("submitBtn");
    let resultElem = document.getElementById("result");

    // Disable button during submission
    submitBtn.disabled = true;
    submitBtn.textContent = "Adding...";

    fetch("api/add_grade.php", {
        method: "POST",
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === "success") {
            resultElem.innerHTML = "✅ Grade added successfully!";
            resultElem.className = "success";
            
            // Reset the form after 1.5 seconds
            setTimeout(() => {
                this.reset();
                resultElem.innerHTML = "";
                resultElem.className = "";
            }, 1500);
        } else {
            resultElem.innerHTML = "❌ " + (data.message || "Error adding grade");
            resultElem.className = "error";
        }
        
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.textContent = "Add Grade";
    })
    .catch(err => {
        resultElem.innerHTML = "❌ Error: " + err.message;
        resultElem.className = "error";
        submitBtn.disabled = false;
        submitBtn.textContent = "Add Grade";
    });
});

// Initial load
loadStudents();
loadSubjects();
</script>

</body>
</html>