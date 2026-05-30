<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>404 - Page Not Found</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#fce4e4;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    background:#fff;
    width:400px;
    text-align:center;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 20px rgba(0,0,0,.1);
    border-top:5px solid #e74c3c;
}

.icon{
    font-size:50px;
}

h1{
    color:#e74c3c;
    font-size:70px;
    margin:10px 0;
}

h2{
    color:#2c3e50;
}

p{
    color:#666;
}

.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:#e74c3c;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.btn:hover{
    background:#c0392b;
}

</style>

</head>
<body>

<div class="card">

    <div class="icon">⚠️</div>

    <h1>404</h1>

    <h2>Page Not Found</h2>

    <p>
        The page or catalog item you are looking for
        does not exist or may have been removed.
    </p>

    <a href="index.php" class="btn">
        Back to Home
    </a>

</div>

</body>
</html>