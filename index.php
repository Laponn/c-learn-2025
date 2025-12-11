<?php 
$nama = "Naufal Sulthan Fakhry";
$umur = 19;
$uang = 200000.00; 
$hobi = ["Bemain game", "Belajar", "Coding"];
$sudah_makan = true;
$beli_makanan = 50000.00;
$sisa_uang = $uang - $beli_makanan;

if($sudah_makan == true){
    echo "Halo nama saya $nama";
    echo "<br>Umur saya $umur tahun";
    echo "<br>Uang saya sebanyak Rp $uang";
    echo "<br>Hobi pertama saya adalah: $hobi[0]";
    echo "<br>Hobi kedua saya adalah: $hobi[1]";
    echo "<br>Hobi ketiga saya adalah: $hobi[2]";
    echo "<br>Saya sudah makan";
    echo "<br>Saya beli makanan seharga Rp $beli_makanan";
    echo "<br>Sisa uang saya sekarang Rp $sisa_uang";
    echo "<br>Terima kasih";
    
} else {
   echo "Halo nama saya $nama";
    echo "<br>Umur saya $umur tahun";
    echo "<br>Sisa uang saya sebanyak Rp $uang";
    echo "<br>Hobi pertama saya adalah: $hobi[0]";
    echo "<br>Hobi kedua saya adalah: $hobi[1]";
    echo "<br>Hobi ketiga saya adalah: $hobi[2]";
    echo "<br>Saya belum makan";
    echo "<br>Terima kasih";
}

?>