<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h2>Add New Student</h2>

<form id="studentForm">
    Name: <input type="text" name="name" required><br><br>
    Class: <input type="text" name="class" required><br><br>

    <button type="submit">Add Student</button>
</form>
    <a href="main.php">🏠 Dashboard</a>


<p id="result"></p>

<script>
document.getElementById("studentForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("api/add_student.php", {
        method: "POST",
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === "success") {
            document.getElementById("result").innerHTML = "✅ Student added!";
            this.reset();
        } else {
            document.getElementById("result").innerHTML = "❌ " + data.message;
        }
    });
});
</script>

</body>
</html>
