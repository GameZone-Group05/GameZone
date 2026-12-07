<?php
$name = trim($_POST['name'] ?? '');
$game = trim($_POST['game'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GameZone</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>GameZone</h1>
        <nav>
            <a href="index.html">Home</a> | 
            <a href="games.html">Games</a> | 
            <a href="suggest.html">Suggest a Game</a>
        </nav>
    </header>
    <main>
        <h2>Suggestion Result</h2>
        <?php if ($name == '' || $game == '') { ?>
            <p class="error">Error: Please fill in both required fields.</p>
        <?php } else { ?>
<p class="success">Thank you! Your suggestion was received.</p>
<p>Your name: <?php echo htmlspecialchars($name); ?></p>
<p>Suggested game: <?php echo htmlspecialchars($game); ?></p>
<?php } ?>
<a href="suggest.html">Back to form</a></main><footer>Group 05 - GameZone</footer></body></html>