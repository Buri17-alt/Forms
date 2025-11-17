<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP forms</title>
</head>
<body>
 <section>
    <h1>User Registration</h1>

    <form action="./register.php" method="POST">
        <div>
            <label for="name">Full Name:</label>
            <input type="text" name="fullName" id="fullName" required><br>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required><br>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br>

            <label for="gender">Gender:</label>
            <select name="gender" id="gender">
                <option value="" disabled selected hidden>none</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="confused">Confused</option>
            </select><br>

            <label for="dob">Date of Birth:</label>
            <input type="date" name="dob" id="dob" required><br>

            <label for="placeOfBirth">Place of Birth:</label>
            <input type="text" name="placeOfBirth" id="placeOfBirth"><br>

            <label for="phoneNumber">Phone Number:</label>
            <input type="text" name="phoneNumber" id="phoneNumber" required><br>

            <label for="address">Address:</label>
            <input name="address" id="address"></input><br>


        </div>
        <button type="submit" name="submit">Register</button>
    </form>
 </section>   
</body>
</html>