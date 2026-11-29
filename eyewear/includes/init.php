<?php
require_once 'xuly/functions.php';

$dsThuongHieu = layDanhSachThuongHieu($conn);
$dsSanPham = layDanhSachSanPham($conn);
$dsTrongKinh = layDanhSachTrongKinh($conn);
$dsVoucher = layDanhSachVoucher($conn);
$hoSoHienTai = layHoSoNguoiDungHienTai($conn);
$maKhachHienTai = layMaKhachHangHienTai($conn);

// Tạo map sản phẩm theo maSanPham để mở Modal Chi Tiết Sản Phẩm mượt mà 100% không lỗi ký tự
$productsMap = [];
foreach ($dsSanPham as $spItem) {
    $productsMap[$spItem['maSanPham']] = $spItem;
}

// Danh sách sản phẩm bán chạy hàng đầu (Top 4 sản phẩm đang mở bán có lượt bán cao nhất)
$dsBanChay = [];
foreach ($dsSanPham as $spItem) {
    if (!in_array($spItem['trangThai'], ['Ngừng bán', 'Tạm ngưng bán'])) {
        $dsBanChay[] = $spItem;
    }
}
$dsBanChay = array_slice($dsBanChay, 0, 4);

// Dữ liệu dành riêng cho Quản trị / Nhân viên
$dsNhanVien = isAdmin() ? layDanhSachNhanVien($conn) : [];
$dsKhachHang = isAdmin() ? layDanhSachKhachHang($conn) : [];
$dsKhachVangLai = isAdmin() ? layDanhSachKhachVangLai($conn) : [];
$dsLichSuVoucher = isAdmin() ? layLichSuVoucher($conn) : [];
$dsDonHangQuanTri = isStaffOrAdmin() ? layDanhSachDonHang($conn) : [];
$dsKhieuNaiQuanTri = isStaffOrAdmin() ? layDanhSachKhieuNai($conn) : [];
$tbQuanTri = isStaffOrAdmin() ? demThongBaoQuanTri($conn) : ['donMoiCanXuLy' => 0, 'donDangMaiGiao' => 0, 'choKhieuNai' => 0, 'tongThongBao' => 0];

// Dữ liệu dành riêng cho Khách hàng
$sdtTraCuuKhach = trim($_GET['sdt_tracuu'] ?? '');
if ($maKhachHienTai) {
    $dsDonHangKhach = layDanhSachDonHang($conn, $maKhachHienTai);
    $dsKhieuNaiKhach = layDanhSachKhieuNai($conn, $maKhachHienTai);
} elseif ($sdtTraCuuKhach !== '') {
    $dsDonHangKhach = layDanhSachDonHang($conn, null, $sdtTraCuuKhach);
    $dsKhieuNaiKhach = [];
} else {
    $dsDonHangKhach = [];
    $dsKhieuNaiKhach = [];
}

// Thông tin khách vãng lai vừa đặt hàng xong (để hiện Popup mời tạo tài khoản theo dõi kiện hàng)
$guestJustOrdered = null;
if (!isLogged() && !empty($_SESSION['guest_just_ordered'])) {
    $guestJustOrdered = $_SESSION['guest_just_ordered'];
    unset($_SESSION['guest_just_ordered']);
}

// Tính giỏ hàng hiện tại
$cartItems = $_SESSION['cart'] ?? [];
$cartCount = 0;
$cartRawTotal = 0;
foreach ($cartItems as $cItem) {
    $cartCount += (int)$cItem['soLuong'];
    $cartRawTotal += ((float)$cItem['giaGong'] + (float)$cItem['giaTrong']) * (int)$cItem['soLuong'];
}

$savedVoucherCodes = $_SESSION['saved_vouchers'] ?? [];
$activeTab = $_GET['tab'] ?? (isStaffOrAdmin() ? 'admin-product' : 'shop-view');
?>
