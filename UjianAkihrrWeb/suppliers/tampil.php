<div class="card">
    <div class="card-body row">
            <div class="card-title h3 col-8">Data Jurusan</div>
            <div class="col-4 mb-2">
                <a href="?m=suppliers&s=add" class="btn btn-md btn-primary float-end">Tambah</a>
            </div>
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Email</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    include_once "setting.php";
                    $sql = "SELECT suppliers.*, sales.* FROM suppliers JOIN sales ON sales.id=suppliers.sales_id";
                    $result = mysqli_query($koneksi, $sql);
                    if ($r = mysqli_num_rows($result) > 0) {
                        $no = 1;
                        while ($r = mysqli_fetch_assoc($result)) {
                            echo'<tr>
                            <td>' . $no . '</td>
                            <td>' . $r['name'] . '</td>
                            <td>' . $r['address'] . '</td>
                            <td>' . $r['phone'] . '</td>
                            <td>' . $r['email'] . '</td>
                            <td>
                                <a href="?m=suppliers&s=edit&id=' . $r['id'] . '" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?m=suppliers&s=delete&id=' . $r['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Apakah Anda Yakin\')">delete</a>
                            </td>
                            </tr>';
                            $no++;
                        }
                    }else {
                        echo '<tr>
                            <td colspan="5" align="center">Data Kosong</td>
                        </tr>';
                    }
                    ?>
                </tbody>
            </table>
    </div>
</div>