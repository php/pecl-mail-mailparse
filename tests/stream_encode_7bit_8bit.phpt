--TEST--
mailparse_stream_encode() with the 7bit and 8bit encodings
--SKIPIF--
<?php if (!extension_loaded("mailparse")) print "skip"; ?>
--FILE--
<?php
function encode($data, $encoding) {
    $src = fopen("php://memory", "w+b");
    $dst = fopen("php://memory", "w+b");
    fwrite($src, $data);
    rewind($src);
    $ret = mailparse_stream_encode($src, $dst, $encoding);
    rewind($dst);
    $out = stream_get_contents($dst);
    fclose($src);
    fclose($dst);
    return var_export($ret, true) . " " . var_export($out, true);
}

foreach (["7bit", "8bit", "base64", "quoted-printable"] as $encoding) {
    echo "$encoding text: ", encode("hello, text=hello.", $encoding), "\n";
    echo "$encoding empty: ", encode("", $encoding), "\n";
}
?>
--EXPECT--
7bit text: true 'hello, text=hello.'
7bit empty: true ''
8bit text: true 'hello, text=hello.'
8bit empty: true ''
base64 text: true 'aGVsbG8sIHRleHQ9aGVsbG8u'
base64 empty: true ''
quoted-printable text: true 'hello, text=3Dhello.'
quoted-printable empty: true ''
