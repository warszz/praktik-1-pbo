<?php

class luaslingkaran{
    public const p = 3.14;
    public int $jari;
}
$lingkaran =  new luaslingkaran();
$lingkaran ->jari = 5;

$rumus = luaslingkaran::p * ($lingkaran->jari * $lingkaran->jari);

echo "hasilnya adalah". $rumus;