<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   
    <div>
        <h1 style="color: blue;">Welcome to Our Application</h1>
        <p>This is the home page of our application.</p>
        <div style="margin-top: 2px;
        font-weight: bold;
        ">
            <a href="{{ route('about') }}">Learn More About Us</a>

            <h1 style="margin-top: 0px;
            font-weight: normal;
            color: green;
            "><FORM>
                <p>NAME</p>
                <input type="text" name="name" placeholder="Enter your name">
                <p>EMAIL</p>
                <input type="email" name="email" placeholder="Enter your email">
                <br><br>
                <p>age</p>
                <input type="number" name="age" placeholder="Enter your age">
                <br><br>
                <p>location</p>
                <input type="text" name="location" placeholder="Enter your location">
                <br><br>
                <button type="submit">Submit</button>


            </FORM>
            </h1>
        </div>
    </div>
</body>
</html>