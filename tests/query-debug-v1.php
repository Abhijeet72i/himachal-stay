<?php
header('Content-Type: application/json');
echo json_encode(['get'=>$_GET,'query'=>$_SERVER['QUERY_STRING']??'']);
