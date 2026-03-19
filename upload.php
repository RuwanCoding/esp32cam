<?php
echo "<h1>ESP 32 CAM Project..<h2>";
$target_dir = "uploads/";

if(!file_exists($target_dir)){
    mkdir($target_dir, 0777, true);
}

$filename = "img_" . time() . ".jpg";
$target_file = $target_dir . $filename;

$data = file_get_contents("php://input");

if(file_put_contents($target_file, $data)){
    echo "Upload OK: " . $filename;
} else {
    echo "Upload Failed";
}

?>