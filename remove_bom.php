<?php
$c = file_get_contents('database_lama.sql'); 
$c = preg_replace('/^\xEF\xBB\xBF/', '', $c); 
file_put_contents('database_lama.sql', $c);
