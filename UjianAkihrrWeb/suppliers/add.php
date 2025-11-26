<div class="card">
    <div class="card-body row">
            <div class="card-title h3 col-8">Tambah Data Siswa</div>
            <div class="col-4 mb-3">
                <a href="?m=sales&s=view" class="btn btn-md btn-primary float-end">Kembali</a>
            </div>
            
            <form action="?m=suppliers&s=save" method="post">
                <div class="mb-2">
                    <input type="text" class="form-control" name="id" placeholder="Nomor" autofocus required>
                </div>
                <div class="mb-2">
                    <input type="text" class="form-control" name="name" placeholder="Nama">
                </div>
                
                 <div class="mb-2">
                    <input type="text" class="form-control" name="address" placeholder="address">
                </div>
                 <div class="mb-2">
                    <input type="date" class="form-control" name="phone" placeholder="phone">
                </div>
                
                 <div class="mb-2">
                    <input type="email" class="form-control" name="email" placeholder="Email" autofocus required>
                </div>
                <div class="mb-2">
                    <select name="suppliers_id" class="form-control" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php
                        include_once "setting.php";
                        $sales = mysqli_query($koneksi, "SELECT * FROM sales");
                        while ($j = mysqli_fetch_array($sales)) {
                            echo "<option value='$j[id]'>$j[sales]<?option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-2">
                    <input type="reset" class="btn btn-sm btn-danger">
                    <input type="submit" class="btn btn-sm btn-primary" name="save" value="save">
                </div>
            </form>
    </div>
</div>
