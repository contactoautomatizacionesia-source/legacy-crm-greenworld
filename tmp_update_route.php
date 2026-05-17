<?php
$file = "E:/londo_repos/crmmundoverde-master/routes/api.php";
$lines = file($file);
$updated = false;
foreach ($lines as $i => $line) {
    if (strpos($line, "get_blogs/{category_id}/{criteria}") !== false) {
        $lines[$i] = str_replace(
            "get_blogs/{category_id}/{criteria}",
            "get_blogs/{category_id?}/{criteria?}",
            $line
        );
        $updated = true;
        break;
    }
}
if ($updated) {
    file_put_contents($file, implode("", $lines));
    echo "SUCCESS: Blog route updated" . PHP_EOL;
} else {
    echo "NOT FOUND: Could not find the route" . PHP_EOL;
}
