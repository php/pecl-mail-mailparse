--TEST--
A header parameter with a numeric name is returned under its own name
--SKIPIF--
<?php if (!extension_loaded("mailparse")) print "skip"; ?>
--FILE--
<?php
$m = mailparse_msg_create();
mailparse_msg_parse($m, "Content-Type: text/plain; charset=\"utf-8\"; 1=\"a\"\r\n"
    . "Content-Disposition: inline; 2=\"b\"\r\n\r\nbody\r\n");
$d = mailparse_msg_get_part_data($m);
var_dump($d["content-charset"]);
var_dump($d["content-1"]);
var_dump($d["content-disposition"]);
var_dump($d["disposition-2"]);
var_dump(isset($d["disposition-charset"]));
mailparse_msg_free($m);
echo "done\n";
?>
--EXPECT--
string(5) "utf-8"
string(1) "a"
string(6) "inline"
string(1) "b"
bool(false)
done
