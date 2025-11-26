<?php
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    
    include_once "setting.php";
    $sql = "INSERT INTO suppliers SET id='$id', name='$name', address='$address' phone='$phone', email='$email'";
    $result = mysqli_query($koneksi, $sql);
    if($result) {
        header('location: ?m=suppliers&s=tampil');
    }else {
        echo "Error: " . $sql ."<br>" . $koneksi->error;
    }
}else {
    echo "Jangan Akses Langsung ke file simpan.php";

}    
