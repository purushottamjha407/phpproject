<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Builder</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-container">
    <h2>Create Your Form</h2>
    <form action="form.php" method="POST">
      <label><input type="checkbox" name="fields[]" value="name"> Name</label><br>
      <label><input type="checkbox" name="fields[]" value="email"> Email</label><br>
      <label><input type="checkbox" name="fields[]" value="age"> Age</label><br>
      <label><input type="checkbox" name="fields[]" value="gender"> Gender</label><br>
      <label><input type="checkbox" name="fields[]" value="feedback"> Feedback</label><br><br>
      <button type="submit">Generate Form</button>
    </form>
  </div>
</body>
</html>