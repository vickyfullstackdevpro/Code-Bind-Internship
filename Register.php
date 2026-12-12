<?php include("header.html")?>
<div class="register">
    <form action="connect.php" method="POST">

        <label for="name">Name</label><br>
        <input type="text" name="name"><br><br>

        <label for="age">Age</label><br>
        <input type="int" name="age"><br><br>

        <label for="dob">DOB</label><br>
        <input type="date" name="dob"><br><br>

        <label for="gender">Gender</label><br>
        <input type="radio" name="gender" value="male">Male
        <input type="radio" name="gender" value="female">Female<br><br>

        <label for="email">Email</label><br>
        <input type="email" name="email"><br><br>

        <label for="dept">Department</label><br>
        <select name="dept">
            <option value="cse">CSE</option>
            <option value="ece">ECE</option>
            <option value="eee">EEE</option>
        </select><br><br>

        <label for="pass">Password</label><br>
        <input type="password" name="pass"><br><br>

        <button type="submit">Submit</button><br>
        <button type="reset">Cancel</button>

    </form>
</div>
<?php include("footer.html")?>