<div class="card">
    <div class="card-body row">
        <div class="card-title h3 col-8">Edit Data Siswa</div>
        <div class="col-4 mb-3">
            <a href="?m=suppliers&s=view" class="btn btn-md btn-primary float-end">Kembali</a>
        </div>

         <?php
                    include_once "setting.php";
                    $id = $_GET['id'];
                    $sql = "SELECT * FROM suppliers JOIN sales ON suppliers.sales_id=sales.id WHERE id='$id'";
                    $query = mysqli_query($koneksi, $sql);
                    $r = mysqli_fetch_array($query);
                    ?>


                    <form action="?m=suppliers&s=update" method="post">
                <div class="mb-2">
                    <input type="text" class="form-control" name="name" value="<?= $r['name']; ?>" placeholder="name" autofocus required>
                </div>
                <div class="mb-2">
                    <input type="text" class="form-control" name="address" value="<?= $r['address']; ?>" placeholder="address">
                </div>
            
                 <div class="mb-2">
                    <input type="number" class="form-control" name="phone" value="<?= $r['phone']; ?>" placeholder="phone">
                </div>
                 <div class="mb-2">
                    <input type="email" class="form-control" name="email"value="<?= $r['email']; ?>" placeholder="email">
                </div>
                
                <div class="mb-2">
                    <select name="suppliers_id" class="form-control" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php
                        include_once "setting.php";
                        $jurusan = mysqli_query($koneksi, "SELECT * FROM sales");
                        while ($j = mysqli_fetch_array($sales)) {
                            echo "<option value='$j[id]' " . ($r['sales_id'] ? 'selected' : '') .">$j[sales]<?option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-2">
                    <input type="hidden" name="name" value="<?= $r['name']; ?>">
                    <input type="reset" class="btn btn-sm btn-danger">
                    <input type="submit" class="btn btn-sm btn-primary" name="update" value="Update">
                </div>
            </form>
    </div>
</div>