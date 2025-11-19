<?php require_once "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Grades Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        th { background: #f0f0f0; }
        .pass { color: green; font-weight: bold; }
        .fail { color: red; font-weight: bold; }
        .chart-container { width: 45%; display: inline-block; margin-top: 20px; }
        #addStudentForm { margin-top: 20px; border: 1px solid #ccc; padding: 15px; width: 300px; background: #f9f9f9; }
        #addStudentForm input { margin-bottom: 10px; width: 100%; padding: 8px; }
        #addStudentForm button { padding: 8px 15px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        #addStudentForm button:hover { background: #45a049; }
        .links { margin: 20px 0; }
        .links a { padding: 10px 15px; background: #2196F3; color: white; text-decoration: none; margin-right: 10px; border-radius: 4px; }
        .links a:hover { background: #0b7dda; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>

<h1>📊 Student Grades Dashboard</h1>

<div class="links">
    <a href="add_student.php">➕ Add Student</a>
    <a href="add_grade.php">📝 Add Grade</a>
    <a href="main.php">🏠 Dashboard</a>
</div>

<h2>Add New Student</h2>
<form id="addStudentForm">
    <input type="text" name="name" placeholder="Student Name" required>
    <input type="text" name="class" placeholder="Section" required>
    <button type="submit">Add Student</button>
</form>
<p id="result"></p>

<h2>Students Table</h2>
<table id="studentsTable">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Section</th>
        <th>Average</th>
        <th>Status</th>
    </tr>
</table>

<div class="chart-container">
    <canvas id="barChart"></canvas>
</div>

<div class="chart-container">
    <canvas id="pieChart"></canvas>
</div>

<script>
let barChart, pieChart;

// Load students and update table + charts
function loadStudents() {
    fetch("api/get_students.php")
        .then(response => response.json())
        .then(data => {
            let table = document.getElementById("studentsTable");
            // Clear all rows except header
            while(table.rows.length > 1) {
                table.deleteRow(1);
            }

            let passCount = 0, failCount = 0;

            if (data.students.length === 0) {
                let row = table.insertRow();
                let cell = row.insertCell(0);
                cell.colSpan = 5;
                cell.textContent = "No students found. Add a student above!";
                cell.style.textAlign = "center";
                cell.style.fontStyle = "italic";
            } else {
                data.students.forEach(student => {
                    let row = table.insertRow();
                    row.insertCell(0).innerText = student.id;
                    row.insertCell(1).innerText = student.name;
                    row.insertCell(2).innerText = student.class;
                    row.insertCell(3).innerText = student.average || 0;

                    let status = (student.average || 0) >= 75 ? "Pass" : "Fail";
                    if(status === "Pass") passCount++; else failCount++;

                    row.insertCell(4).innerHTML = `<span class="${status.toLowerCase()}">${status}</span>`;
                });
            }

            updateCharts(data.subjects || [], data.subjectAverages || [], passCount, failCount);
        })
        .catch(error => {
            console.error("Error loading students:", error);
        });
}

// Update charts
function updateCharts(subjects, averages, passCount, failCount) {
    if(barChart) barChart.destroy();
    if(pieChart) pieChart.destroy();

    if (subjects.length > 0) {
        barChart = new Chart(document.getElementById("barChart"), {
            type: "bar",
            data: {
                labels: subjects,
                datasets: [{
                    label: "Average Score by Subject",
                    data: averages,
                    backgroundColor: "rgba(54, 162, 235, 0.6)"
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    }

    if (passCount > 0 || failCount > 0) {
        pieChart = new Chart(document.getElementById("pieChart"), {
            type: "pie",
            data: {
                labels: ["Pass (≥75)", "Fail (<75)"],
                datasets: [{
                    data: [passCount, failCount],
                    backgroundColor: ["#4CAF50", "#f44336"]
                }]
            }
        });
    }
}

// Handle Add Student form
document.getElementById("addStudentForm").addEventListener("submit", function(e) {
    e.preventDefault();
    
    let formData = new FormData(this);

    fetch("api/add_student.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        let resultElem = document.getElementById("result");
        
        if(data.status === "success") {
            resultElem.innerHTML = "✅ Student added successfully!";
            resultElem.className = "success";
            this.reset();
            
            setTimeout(() => {
                loadStudents();
            }, 300);
        } else {
            resultElem.innerHTML = "❌ " + (data.message || "Unknown error");
            resultElem.className = "error";
        }
    })
    .catch(error => {
        document.getElementById("result").innerHTML = "❌ Error: " + error.message;
        document.getElementById("result").className = "error";
    });
});

// Initial load
loadStudents();
</script>

</body>
</html>