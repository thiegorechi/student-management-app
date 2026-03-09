<!DOCTYPE html>
<html>
<head>
    <title>Create Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Create Student</h2>

        <form action="index.php?action=store_student" method="POST">
            <input type="text" name="student_name" placeholder="Student Name" required>
            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="email" name="email" placeholder="Student Email" required>
            <button type="submit">Save Student</button>
        </form>

        <p><a href="index.php?action=students">Back to student list</a></p>
    </div>
</body>
</html>