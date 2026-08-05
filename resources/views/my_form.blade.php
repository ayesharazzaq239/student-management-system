<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>My Form</title>
</head>

<body>
    <h1>Submit Your Info</h1>
    <form method="POST" action="/form">
        @csrf
        <!-- Cross-Site Request Forgery. -->
        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label>Skills</label>
            <div>
                <label><input type="checkbox" name="skills[]" value="html"> HTML</label>
                <label><input type="checkbox" name="skills[]" value="css"> CSS</label>
                <label><input type="checkbox" name="skills[]" value="javascript"> JavaScript</label>
                <label><input type="checkbox" name="skills[]" value="php"> PHP</label>
            </div>
        </div>
        <div>
            <label>Experience Level</label>
            <div>
                <label><input type="radio" name="experience" value="beginner" required> Beginner</label>
                <label><input type="radio" name="experience" value="intermediate"> Intermediate</label>
                <label><input type="radio" name="experience" value="advanced"> Advanced</label>
            </div>
        </div>
        <button type="submit">Submit</button>
    </form>
</body>

</html>