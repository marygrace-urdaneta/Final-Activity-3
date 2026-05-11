<!DOCTYPE html>
<html>

<head>

    <title>Student Registration Form</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <h2>Student Registration Form</h2>

        <form method="POST" action="process.php">

            Name:
            <input type="text" name="name" required>

            Email:
            <input type="text" name="email" required>

            Password:
            <input type="password" name="password" required>

            Age:
            <input type="number" name="age" required>

            Gender:

            <div class="radio-group">

                <input type="radio" name="gender" value="Male"> Male

                <input type="radio" name="gender" value="Female"> Female

            </div>

            Course:

            <select name="course" required>

                <option value="">Select Course</option>

                <option value="BSIT">
                    BSIT - Bachelor of Science in Information Technology
                </option>

                <option value="BSCS">
                    BSCS - Bachelor of Science in Computer Science
                </option>

                <option value="BSEMC">
                    BSEMC - Bachelor of Science in Entertainment and Multimedia Computing
                </option>

                <option value="BSBA">
                    BSBA - Bachelor of Science in Business Administration
                </option>

                <option value="BSA">
                    BSA - Bachelor of Science in Accountancy
                </option>

                <option value="BSN">
                    BSN - Bachelor of Science in Nursing
                </option>

                <option value="BSED">
                    BSED - Bachelor of Secondary Education
                </option>

                <option value="BEED">
                    BEED - Bachelor of Elementary Education
                </option>

                <option value="BSHM">
                    BSHM - Bachelor of Science in Hospitality Management
                </option>

                <option value="BSTM">
                    BSTM - Bachelor of Science in Tourism Management
                </option>

                <option value="CRIMINOLOGY">
                    BS Criminology
                </option>

            </select>

            </select>

            Hobbies:

            <div class="checkbox-group">

                <input type="checkbox" name="hobbies[]" value="Gaming"> Gaming
                <input type="checkbox" name="hobbies[]" value="Music"> Music
                <input type="checkbox" name="hobbies[]" value="Coding"> Coding
                <input type="checkbox" name="hobbies[]" value="Reading"> Reading

            </div>

            Message:

            <textarea name="message"></textarea>

            <input type="submit" value="Submit">

            <input type="reset" value="Reset">

        </form>

        <footer>
            © 2026 Student Registration Form WEB'TECH | BSIT-1C Group 4 </footer>

    </div>

</body>

</html>