<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fields'])) {
    $fields = $_POST['fields'];
} else {
    die("<h2>No fields selected. <a href='builder.php'>Go Back</a></h2>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Generated Form</title>
  <link rel="stylesheet" href="style.css">
  <script>
    function validateForm() {
      let form = document.forms["dynamicForm"];
      <?php if (in_array("name", $fields)) { ?>
        if (form["name"].value.trim() === "") { alert("Name is required!"); return false; }
      <?php } ?>
      <?php if (in_array("email", $fields)) { ?>
        let email = form["email"].value;
        let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        if (!email.match(emailPattern)) { alert("Enter valid email!"); return false; }
      <?php } ?>
      <?php if (in_array("age", $fields)) { ?>
        let age = form["age"].value;
        if (age < 10 || age > 100) { alert("Age must be 10-100!"); return false; }
      <?php } ?>
      <?php if (in_array("feedback", $fields)) { ?>
        if (form["feedback"].value.length < 5) { alert("Feedback must be at least 5 characters!"); return false; }
      <?php } ?>
      return true;
    }
  </script>
</head>
<body>
  <div class="form-container">
    <h2>Custom Form</h2>
    <form name="dynamicForm" action="process.php" method="POST" onsubmit="return validateForm();">
      <?php if (in_array("name", $fields)) { ?>
        <div class="form-group">
          <label>Name <span>*</span></label>
          <input type="text" name="name" required>
        </div>
      <?php } ?>

      <?php if (in_array("email", $fields)) { ?>
        <div class="form-group">
          <label>Email <span>*</span></label>
          <input type="email" name="email" required>
        </div>
      <?php } ?>

      <?php if (in_array("age", $fields)) { ?>
        <div class="form-group">
          <label>Age <span>*</span></label>
          <input type="number" name="age" min="10" max="100" required>
        </div>
      <?php } ?>

      <?php if (in_array("gender", $fields)) { ?>
        <div class="form-group">
          <label>Gender <span>*</span></label>
          <select name="gender" required>
            <option value="">Select</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
      <?php } ?>

      <?php if (in_array("feedback", $fields)) { ?>
        <div class="form-group">
          <label>Feedback <span>*</span></label>
          <textarea name="feedback" required></textarea>
        </div>
      <?php } ?>

      <?php foreach ($fields as $f) { ?>
        <input type="hidden" name="fields[]" value="<?php echo $f; ?>">
      <?php } ?>

      <button type="submit">Submit</button>
    </form>
  </div>
</body>
</html>