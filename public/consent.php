<?php
declare(strict_types=1);
session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Consent</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
  <h2>Consent</h2>
  <p>This is a demo online experiment template. Participation is voluntary.</p>
  <ul>
    <li>We collect your answers, response time, and basic technical metadata (user-agent).</li>
    <li>For demo purposes, IP is stored as a one-way hash.</li>
  </ul>

  <form method="post" action="task.php">
    <label>
      <input type="checkbox" name="agree" value="1" required>
      I agree to participate.
    </label>
    <br><br>
    <button type="submit">Continue</button>
  </form>
</body>
</html>