<?php
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $suppliers_id = $_POST['suppliers_id'];
    $total = $_POST['total'];
    

    include_once "setting.php";
    $sql = "UPDATE sales SET sales='$sales', suppliers_id='$suppliers_id', total='$total' WHERE id='$id'";
    $result = mysqli_query($koneksi, $sql);
    if($result) {
        header('location: ?m=sales&s=tampil');
    }else {
        echo "Error: " . $sql ."<br>" . $koneksi->error;
    }
}else {
    echo "Jangan Akses Langsung ke file simpan.php";

}    
