<!DOCTYPE html>
<html>
<head>
    <title>Form 1</title>
</head>
<body>
    <h2>Registration Form</h2>
    <form action="form2.php" method="post" enctype="multipart/form-data">
        <label>First Name (No spaces):</label><br>
        <input type="text" name="firstname" required pattern="^\S+$"><br><br>

        <label>Last Name (No special characters):</label><br>
        <input type="text" name="lastname" required pattern="^[a-zA-Z]+$"><br><br>

        <label>Age (Must be 18+):</label><br>
        <input type="number" name="age" min="18" required><br><br>

        <label>Profile Picture (JPG/PNG, Max 5MB):</label><br>
        <input type="file" name="profile_pic" accept=".jpg,.jpeg,.png" required><br><br>

        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>
