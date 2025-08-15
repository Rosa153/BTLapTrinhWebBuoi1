<?php
$tongSach = 100;
$sachMoiTrang = 10;
$tongTrang = ceil($tongSach / $sachMoiTrang);

$trangHienTai = isset($_GET['trang']) ? (int)$_GET['trang'] : 1;
if ($trangHienTai < 1) $trangHienTai = 1;
if ($trangHienTai > $tongTrang) $trangHienTai = $tongTrang;

$batDau = ($trangHienTai - 1) * $sachMoiTrang;

echo "
<style>
    body {
        font-family: Arial, sans-serif;
    }
    h2 {
        text-align: center;
        color:#064232;
        margin-top: 20px;
    }
    table {
        border-collapse: collapse;
        margin: 15px auto;
    }
    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }
    th {
        color: #568F87;
    }
    th:nth-child(1) { width: 80px; }
    th:nth-child(2) { width: 220px; }
    th:nth-child(3) { width: 320px; }
    .phantrang {
        margin-top: 15px;
        text-align: center; /* Căn giữa nút phân trang */
    }
    .phantrang a, .phantrang span {
        display: inline-block;
        text-decoration: none;
        padding: 6px 12px;
        border: 1px solid #ccc;
        margin: 0 2px;
        border-radius: 4px;
    }
    .phantrang a {
        background: #568F87;
        color: white;
    }
    .phantrang a:hover {
        background: #007BFF;
        color: white;
    }
    .phantrang span {
        background: #ddd;
        color: #999;
    }
</style>
";

echo "<h2>Danh sách sách</h2>";

echo "<table>";
echo "<tr>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nội dung sách</th>
      </tr>";

for ($i = $batDau + 1; $i <= min($batDau + $sachMoiTrang, $tongSach); $i++) {
    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>Tensach$i</td>";
    echo "<td>Noidung$i</td>";
    echo "</tr>";
}
echo "</table>";

echo "<div class='phantrang'>";

if ($trangHienTai > 1) {
    echo "<a href='?trang=1'>Trang đầu</a>";
    echo "<a href='?trang=" . ($trangHienTai - 1) . "'>Trang trước</a>";
} else {
    echo "<span>Trang đầu</span>";
    echo "<span>Trang trước</span>";
}

if ($trangHienTai < $tongTrang) {
    echo "<a href='?trang=" . ($trangHienTai + 1) . "'>Trang sau</a>";
    echo "<a href='?trang=$tongTrang'>Trang cuối</a>";
} else {
    echo "<span>Trang sau</span>";
    echo "<span>Trang cuối</span>";
}

echo "</div>";
?>
