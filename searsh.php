<?php
$query = $_GET["q"] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Results</title>
</head>
<body>

<h3>Search Results</h3>

<p>You searched for:</p>

<div class="result">
    <?php echo $query; ?>
</div>

<!-- search system v1.2 -->

</body>
</html>
