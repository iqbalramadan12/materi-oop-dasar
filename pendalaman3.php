<?php
class User {
    public $nama;
    public function __construct($nama){ 
     $this->nama = $nama;
    } 
    public function tampilUser() {
        echo "Nama User : " . $this->nama . ".";
    }
}
class Admin extends User {
    public function role() {
        echo $this->nama . " adalah seorang Admin Hotel";
    }
}

class Customer extends User {
    public function role() {
        echo $this->nama . " adalah seorang Customer Hotel";
    }
}
class Kamar {
    public function detailKamar() {
        echo "Detail kamar hotel";
    }
}
class Suite extends Kamar {
    public function detailKamar() {
        echo "Kamar Suite : Tempat tidur king size, jacuzzi, ruang tamu";
    }
}
class Deluxe extends Kamar {
    public function detailKamar() {
        echo "Kamar Deluxe : Tempat tidur queen size, balkon, TV ";
    }
}
class Standard extends Kamar {
    public function detailKamar() {
        echo "Kamar Standard : Tempat tidur single, kipas angin";
    }
}

$admin1 = new Admin("iqbal");
$admin1->tampilUser();
$admin1->role();

echo "<br>";
$customer1 = new Customer("siska");
$customer1->tampilUser();
$customer1->role();

echo "<br>";
$kamar1 = new Suite();
$kamar2 = new Deluxe();
$kamar3 = new Standard();

$kamar1->detailKamar();
$kamar2->detailKamar();
$kamar3->detailKamar();
?>                                                                                                                            