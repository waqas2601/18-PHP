<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">
    <?php include_once("header.php"); ?>

<main class="content">
    <h1 class="heading">Contact Us</h1>

    <form class="contact-form">
        <input type="text" placeholder="Your Name">
        <input type="email" placeholder="Your Email">
        <textarea placeholder="Your Message"></textarea>
        <button type="submit">Send</button>
    </form>
    </main>

    <?php include_once("footer.php"); ?>
</div>

</body>
</html>
