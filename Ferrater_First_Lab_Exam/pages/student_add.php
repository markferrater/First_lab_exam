<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class='container'>
    <div class='inner-container'>
      <h2>Create Student Record</h2>
        <form method='POST'>
           <label>ID Number:</label><br>
           <input type="text" name="id_number" required><br><br>
 
           <label>Name:</label><br>
           <input type="password" name="name" required><br><br>

           <label>Email:</label><br>
           <input type="email" name="Email" required><br><br>

           <label>Course:</label><br>
           <input type="password" name="Course" required><br><br>

           <div class='btn-card'>
              <button type="submit">Add Student +</button>
              <a href='student_records.php'>Cancel</a>
           </div>

        </form>
    </div>
</div>
</body>
</html>