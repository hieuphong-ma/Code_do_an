<?php
require_once __DIR__ . '/../config/app.php';
require_customer();
$u = current_user();
$khId = (int)$u['kh_id'];
$kh = KhachHang::find($khId);
DonHangController::customerCancel($u);
DonHangController::customerConfirmReceived($u);

$msg = null;

/* =========================
   CẬP NHẬT ẢNH ĐẠI DIỆN
========================= */
if (is_post() && post('action') === 'avatar') {
    csrf_check();

    if (
        !isset($_FILES['avatar']) ||
        $_FILES['avatar']['error'] !== UPLOAD_ERR_OK
    ) {
        $msg = ['danger', 'Vui lòng chọn ảnh hợp lệ để tải lên.'];
    } else {
        $file = $_FILES['avatar'];

        // Giới hạn dung lượng 30MB
        if ($file['size'] > 30 * 1024 * 1024) {
    $msg = ['danger', 'Ảnh đại diện không được vượt quá 5 MB.'];
      } else {
            $imageInfo = @getimagesize($file['tmp_name']);
            $mime = $imageInfo['mime'] ?? '';

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            if (!$imageInfo || !isset($allowedTypes[$mime])) {
                $msg = ['danger', 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.'];
            } else {
                $uploadDir = ROOT_PATH . '/assets/images/avatar/';

                if (
                    !is_dir($uploadDir) &&
                    !mkdir($uploadDir, 0755, true)
                ) {
                    $msg = ['danger', 'Không thể tạo thư mục lưu ảnh.'];
                } else {
                    $extension = $allowedTypes[$mime];

                    $newAvatar = 'avatar_' . $khId . '_' .
                        bin2hex(random_bytes(8)) . '.' . $extension;

                    $targetPath = $uploadDir . $newAvatar;

                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        try {
                            $oldAvatar = $kh['Avatar'] ?? null;

                            // Lưu tên ảnh mới vào database
                            KhachHang::updateAvatar($khId, $newAvatar);

                            // Xóa ảnh cũ sau khi cập nhật thành công
                            if ($oldAvatar) {
                                $oldName = basename($oldAvatar);
                                $oldPath = $uploadDir . $oldName;

                                if (
                                    $oldName !== $newAvatar &&
                                    is_file($oldPath)
                                ) {
                                    @unlink($oldPath);
                                }
                            }

                            flash('success', 'Đã cập nhật ảnh đại diện.');
                            redirect('pages/taikhoan.php?tab=thongtin');

                        } catch (Throwable $e) {
                            if (is_file($targetPath)) {
                                @unlink($targetPath);
                            }

                            $msg = ['danger', 'Không thể cập nhật ảnh đại diện.'];
                        }
                    } else {
                        $msg = ['danger', 'Không thể lưu ảnh. Vui lòng thử lại.'];
                    }
                }
            }
        }
    }
}

/* =========================
   CẬP NHẬT THÔNG TIN CÁ NHÂN
========================= */
if (is_post() && post('action') === 'profile') {
    csrf_check();
    $email = strtolower(post('email')); $phone = post('sdt');
    if (mb_strlen(post('hoten')) < 2) $msg = ['danger', 'Họ tên không hợp lệ.'];
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $msg = ['danger', 'Email không hợp lệ.'];
    elseif (!validate_phone($phone)) $msg = ['danger', 'Số điện thoại không hợp lệ.'];
    elseif (TaiKhoan::exists('Email', $email, (int)$u['id'])) $msg = ['danger', 'Email đã được dùng bởi tài khoản khác.'];
    else {
        $old = KhachHang::find($khId);
        KhachHang::update($khId, ['HoTen' => post('hoten'), 'NgaySinh' => post('ngaysinh'), 'GioiTinh' => post('gioitinh'), 'DiaChi' => post('diachi'), 'GhiChu' => $old['GhiChu']]);
        TaiKhoan::updateContact((int)$u['id'], $email, $phone);
        $_SESSION['user']['name'] = post('hoten'); $_SESSION['user']['email'] = $email;
        flash('success', 'Đã cập nhật thông tin cá nhân.'); redirect('pages/taikhoan.php');
    }
}
if (is_post() && post('action') === 'password') {
    csrf_check();
    $err = AuthController::changePassword((int)$u['id']);
    if ($err) $msg = ['danger', $err]; else { flash('success', 'Đã đổi mật khẩu.'); redirect('pages/taikhoan.php?tab=matkhau'); }
}

$tab = in_array(get('tab'), ['donhang', 'matkhau'], true) ? get('tab') : 'thongtin';
$kh = KhachHang::find($khId);
$pageTitle = 'Tài khoản của tôi';
include ROOT_PATH . '/includes/header.php';
?>

<!-- Nhúng Bootstrap 5 & Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
  /* Đồng bộ bảng màu */
  :root {
    --tz-black: #0B0F14;
    --tz-ink: #111827;
    --tz-slate: #475569;
    --tz-mute: #94A3B8;
    --tz-line: #E5E9F0;
    --tz-white: #FFFFFF;
    --tz-paper: #F7FAFF;
    --tz-sea: #0A66C2;
    --tz-sea-dark: #084F97;
    --tz-sea-soft: #E6F0FF;
    --tz-sea-line: #BFD7F5;
    --tz-danger: #DC2626;
    --tz-danger-soft: #FEE2E2;
    --tz-success: #059669;
    --tz-success-soft: #D1FAE5;
    --tz-warning: #B45309;
    --tz-warning-soft: #FEF3C7;
  }

  .tz-wrapper {
    background-color: var(--tz-paper);
    font-family: "Be Vietnam Pro", system-ui, -apple-system, sans-serif;
    color: var(--tz-ink);
    min-height: 100vh;
    padding: 2rem 0 3rem;
  }

  /* Sidebar Menu */
  .tz-sidebar {
    background: #fff;
    border: 1px solid var(--tz-line);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    position: sticky;
    top: 90px;
  }
  .tz-user-info {
    padding: 1.5rem;
    text-align: center;
    border-bottom: 1px solid var(--tz-line);
    background: linear-gradient(180deg, #fff, var(--tz-paper));
  }
  .tz-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--tz-sea), var(--tz-sea-dark));
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    box-shadow: 0 8px 16px -6px rgba(10, 102, 194, 0.4);
    overflow: hidden;
    border: 3px solid white;
}

.tz-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.tz-avatar-upload {
    font-size: 0.85rem;
    margin-top: 0.5rem;
}

.tz-avatar-upload input {
    font-size: 0.8rem;
}
  .tz-user-info h6 { font-weight: 700; color: var(--tz-black); margin-bottom: 0.25rem; }
  .tz-user-info small { color: var(--tz-mute); font-size: 0.8rem; }

  .tz-sidebar .nav {
    padding: 0.5rem;
    gap: 4px;
  }
  .tz-sidebar .nav-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: var(--tz-slate);
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s;
  }
  .tz-sidebar .nav-link i { font-size: 1.15rem; }
  .tz-sidebar .nav-link:hover {
    background: var(--tz-sea-soft);
    color: var(--tz-sea);
  }
  .tz-sidebar .nav-link.active {
    background: var(--tz-sea);
    color: white;
    box-shadow: 0 6px 12px -4px rgba(10, 102, 194, 0.4);
  }

  /* Content Card */
  .tz-card { 
    border: 1px solid var(--tz-line); 
    border-radius: 14px; 
    background: #fff; 
    box-shadow: 0 1px 3px rgba(0,0,0,0.02); 
    overflow: hidden; 
    margin-bottom: 1.5rem;
  }
  .tz-card-header { 
    background: linear-gradient(180deg, #fff, var(--tz-paper)); 
    border-bottom: 1px solid var(--tz-line); 
    padding: 1rem 1.5rem; 
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .tz-card-header h1, .tz-card-header h2 { 
    font-size: 1.15rem; 
    font-weight: 700; 
    margin: 0; 
    color: var(--tz-black); 
    display: flex; 
    align-items: center; 
    gap: 0.5rem; 
  }
  .tz-card-body { padding: 1.5rem; }

  /* Form Controls */
  .form-label { font-weight: 600; font-size: 0.9rem; color: var(--tz-ink); margin-bottom: 0.5rem; }
  .form-control, .form-select {
    border: 1px solid var(--tz-line);
    border-radius: 8px;
    padding: 0.6rem 1rem;
    font-size: 0.95rem;
    transition: all 0.2s;
  }
  .form-control:focus, .form-select:focus {
    border-color: var(--tz-sea);
    box-shadow: 0 0 0 3px rgba(10, 102, 194, 0.1);
  }
  .form-control:disabled {
    background-color: var(--tz-paper);
    color: var(--tz-mute);
  }

  /* Buttons */
  .tz-btn-primary {
    background-color: var(--tz-sea);
    color: white;
    border: 1px solid var(--tz-sea);
    font-weight: 600;
    border-radius: 8px;
    padding: 0.6rem 1.5rem;
    transition: all 0.2s;
  }
  .tz-btn-primary:hover { background-color: var(--tz-sea-dark); border-color: var(--tz-sea-dark); color: white; }

  .tz-btn-outline {
    background: transparent;
    color: var(--tz-sea);
    border: 1px solid var(--tz-sea-line);
    border-radius: 8px;
    font-weight: 600;
    padding: 0.4rem 1rem;
    transition: all 0.2s;
  }
  .tz-btn-outline:hover { background: var(--tz-sea); color: white; border-color: var(--tz-sea); }

  /* Table in Orders */
  .tz-table { margin: 0; }
  .tz-table thead th {
    background: var(--tz-paper);
    border-bottom: 1px solid var(--tz-line);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--tz-slate);
    padding: 0.75rem 1rem;
    font-weight: 700;
  }
  .tz-table tbody td {
    vertical-align: middle;
    padding: 1rem;
    border-bottom: 1px solid var(--tz-line);
    font-size: 0.9rem;
  }
  .tz-table tbody tr:hover { background: #FCFDFF; }
  
  /* Order Detail Styles */
  .tz-order-detail { border: 1px solid var(--tz-line); border-radius: 12px; background: #fff; margin-bottom: 1.5rem; }
  .tz-order-item { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.25rem; border-bottom: 1px solid var(--tz-line); }
  .tz-order-item:last-child { border-bottom: 0; }
  .tz-order-item img { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; border: 1px solid var(--tz-line); }

  /* Timeline */
  .tz-timeline { list-style: none; padding: 0; margin: 0; position: relative; }
  .tz-timeline li { position: relative; padding-left: 2rem; padding-bottom: 1.25rem; border-left: 2px solid var(--tz-sea-soft); margin-left: 0.5rem; }
  .tz-timeline li:last-child { border-left-color: transparent; padding-bottom: 0; }
  .tz-timeline li::before {
    content: '';
    position: absolute;
    left: -7px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--tz-sea);
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px var(--tz-sea-soft);
  }

  /* Alerts */
  .tz-alert { border: 1px solid transparent; border-radius: 10px; padding: 1rem; display: flex; align-items: flex-start; gap: 0.75rem; margin-bottom: 1.5rem; font-size: 0.95rem; }
  .tz-alert-success { background: var(--tz-success-soft); color: #065F46; border-color: #A7F3D0; }
  .tz-alert-danger  { background: var(--tz-danger-soft);  color: #7F1D1D; border-color: #FECACA; }
  .tz-alert-info    { background: var(--tz-sea-soft);     color: var(--tz-sea-dark); border-color: var(--tz-sea-line); }

  /* Badges */
  .tz-badge { font-size: 0.75rem; font-weight: 600; padding: 0.3rem 0.6rem; border-radius: 6px; display: inline-flex; align-items: center; gap: 0.25rem; }
</style>

<div class="tz-wrapper">
  <div class="container">

    <!-- Page Header -->
    <div class="mb-4">
      <h1 class="fw-bold mb-1" style="font-family: 'Space Grotesk', sans-serif; font-size: 2rem;">Tài khoản của tôi</h1>
      <p class="text-muted mb-0">Quản lý thông tin cá nhân, theo dõi đơn hàng và bảo mật tài khoản.</p>
    </div>

    <?php if ($msg): ?>
      <div class="tz-alert tz-alert-<?= $msg[0] ?>">
        <i class="bi bi-<?= $msg[0] === 'danger' ? 'exclamation-triangle-fill' : 'info-circle-fill' ?> fs-5"></i>
        <div><?= e($msg[1]) ?></div>
      </div>
    <?php endif; ?>

    <div class="row g-4">
      
      <!-- SIDEBAR TRÁI -->
      <aside class="col-lg-3">
        <div class="tz-sidebar">
          <div class="tz-user-info">
            <div class="tz-avatar">
    <?php if (!empty($kh['Avatar'])): ?>
        <img
            id="avatarPreview"
            src="<?= url('assets/images/avatar/' . rawurlencode(basename($kh['Avatar']))) ?>"
            alt="Ảnh đại diện"
        >
    <?php else: ?>
        <img
            id="avatarPreview"
            src=""
            alt="Ảnh đại diện"
            style="display:none;"
        >

        <span id="avatarInitial">
            <?= e(mb_substr($kh['HoTen'], 0, 1, 'UTF-8')) ?>
        </span>
    <?php endif; ?>
</div>


            <h6><?= e($kh['HoTen']) ?></h6>
            <small><i class="bi bi-envelope me-1"></i><?= e($kh['Email']) ?></small>
            <form method="post"
      enctype="multipart/form-data"
      class="tz-avatar-upload">

    <?= csrf_field() ?>

    <input type="hidden" name="action" value="avatar">

    <input
        type="file"
        name="avatar"
        id="avatarInput"
        class="form-control form-control-sm"
        accept="image/jpeg,image/png,image/webp"
        required
    >

    <button type="submit"
            class="btn tz-btn-primary btn-sm mt-2">
        <i class="bi bi-camera me-1"></i>
        Cập nhật ảnh
    </button>

    
</form>
          </div>
          <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link <?= $tab === 'thongtin' ? 'active' : '' ?>" href="?tab=thongtin">
                <i class="bi bi-person"></i> Thông tin cá nhân
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $tab === 'donhang' ? 'active' : '' ?>" href="?tab=donhang">
                <i class="bi bi-box-seam"></i> Đơn hàng của tôi
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $tab === 'matkhau' ? 'active' : '' ?>" href="?tab=matkhau">
                <i class="bi bi-shield-lock"></i> Đổi mật khẩu
              </a>
            </li>
          </ul>
        </div>
      </aside>

      <!-- NỘI DUNG CHÍNH -->
      <section class="col-lg-9">

        <?php if ($tab === 'thongtin'): ?>
          <!-- TAB THÔNG TIN -->
          <div class="tz-card">
            <div class="tz-card-header">
              <h1><i class="bi bi-person-fill text-tz-sea"></i> Thông tin cá nhân</h1>
            </div>
            <div class="tz-card-body">
              <form method="post" class="row g-3">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="profile">
                
                <div class="col-md-6">
                  <label class="form-label">Tên đăng nhập</label>
                  <input class="form-control" value="<?= e($kh['TenDangNhap']) ?>" disabled>
                  <div class="form-text">Tên đăng nhập không thể thay đổi.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Họ tên</label>
                  <input class="form-control" name="hoten" value="<?= e($kh['HoTen']) ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input class="form-control" type="email" name="email" value="<?= e($kh['Email']) ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Số điện thoại</label>
                  <input class="form-control" name="sdt" maxlength="11" value="<?= e($kh['SoDienThoai']) ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Ngày sinh</label>
                  <input class="form-control" type="date" name="ngaysinh" value="<?= e($kh['NgaySinh']) ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Giới tính</label>
                  <select class="form-select" name="gioitinh">
                    <option value="">— Chọn —</option>
                    <?php foreach (['NAM' => 'Nam', 'NU' => 'Nữ', 'KHAC' => 'Khác'] as $k => $l): ?>
                      <option value="<?= $k ?>" <?= $kh['GioiTinh'] === $k ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label">Địa chỉ</label>
                  <input class="form-control" name="diachi" value="<?= e($kh['DiaChi']) ?>" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành">
                </div>
                <div class="col-12 pt-2 border-top mt-3">
                  <button type="submit" class="tz-btn-primary">
                    <i class="bi bi-check-circle me-1"></i> Lưu thay đổi
                  </button>
                </div>
              </form>
            </div>
          </div>

        <?php elseif ($tab === 'matkhau'): ?>
          <!-- TAB ĐỔI MẬT KHẨU -->
          <div class="tz-card" style="max-width: 520px;">
            <div class="tz-card-header">
              <h1><i class="bi bi-shield-lock-fill text-tz-sea"></i> Đổi mật khẩu</h1>
            </div>
            <div class="tz-card-body">
              <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="password">
                
                <div class="mb-3">
                  <label class="form-label">Mật khẩu hiện tại</label>
                  <input class="form-control" type="password" name="old" required placeholder="Nhập mật khẩu đang sử dụng">
                </div>
                <div class="mb-3">
                  <label class="form-label">Mật khẩu mới</label>
                  <input class="form-control" type="password" name="password" minlength="8" required placeholder="Tối thiểu 8 ký tự">
                </div>
                <div class="mb-4">
                  <label class="form-label">Nhập lại mật khẩu mới</label>
                  <input class="form-control" type="password" name="password2" required placeholder="Xác nhận mật khẩu mới">
                </div>
                <button type="submit" class="tz-btn-primary w-100">
                  <i class="bi bi-key me-1"></i> Cập nhật mật khẩu
                </button>
              </form>
            </div>
          </div>

        <?php else: 
          $oid = (int)get('id'); $o = $oid ? DonHang::find($oid) : null;
          if ($o && (int)$o['MaKhachHang'] !== $khId) $o = null;
          
          if ($o): 
            $its = DonHang::items($oid); $pay = DonHang::payment($oid); $hist = DonHang::history($oid); 
        ?>
          <!-- CHI TIẾT ĐƠN HÀNG -->
          <?php if (get('moi')): ?>
    <div class="tz-alert tz-alert-success">
        <i class="bi bi-check-circle-fill fs-4"></i>

        <div class="w-100">
            <strong>Đặt hàng thành công!</strong>
            Mã đơn
            <strong class="text-tz-sea">
                <?= e($o['MaDonHangCode']) ?>
            </strong>.
            Chúng tôi sẽ sớm liên hệ xác nhận.

            <?php if (
                $pay['PhuongThuc'] === 'CHUYEN_KHOAN'
                && $pay['TrangThai'] === 'CHO_THANH_TOAN'
            ): ?>

                <div class="mt-3 pt-3 border-top">
                    <h6 class="fw-bold text-tz-black mb-3">
                        <i class="bi bi-qr-code text-tz-sea me-1"></i>
                        Quét mã QR để thanh toán
                    </h6>

                    <div class="text-center">
                        <img
                            src="<?= url('assets/images/qr-thanh-toan.png') ?>"
                            alt="QR thanh toán TechZone"
                            style="width:250px; max-width:100%; border:1px solid #E5E9F0; border-radius:12px; padding:8px; background:white;"
                        >
                    </div>

                    <div class="mt-3 p-3 rounded-3 bg-white border">
                        <div class="mb-2">
                            <strong>Ngân hàng:</strong>
                            <?= e(BANK_INFO) ?>
                        </div>

                        <div class="mb-2">
                            <strong>Số tiền:</strong>
                            <span class="text-danger fw-bold">
                                <?= money($o['TongThanhToan']) ?>
                            </span>
                        </div>

                        <div>
                            <strong>Nội dung chuyển khoản:</strong>
                            <span class="text-tz-sea fw-bold">
                                <?= e($o['MaDonHangCode']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="small text-muted mt-2">
                        Vui lòng chuyển khoản đúng số tiền và nội dung
                        để hệ thống có thể đối chiếu thanh toán.
                    </div>
                </div>

            <?php elseif ($pay['TrangThai'] === 'THANH_CONG'): ?>

                <div class="mt-3 pt-3 border-top text-success">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    <strong>Đơn hàng đã được thanh toán.</strong>
                    Bạn không cần chuyển khoản nữa.
                </div>

            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

          <div class="tz-card">
            <div class="tz-card-header">
              <div>
                <h1 class="mb-1">Đơn <?= e($o['MaDonHangCode']) ?></h1>
                <small class="text-muted"><i class="bi bi-clock me-1"></i>Đặt lúc <?= date('H:i d/m/Y', strtotime($o['NgayDat'])) ?></small>
              </div>
              <div class="d-flex flex-column align-items-end gap-2">
                <?= badge($o['TrangThai']) ?>
                <?= badge($pay['TrangThai'], PAY_STATUS) ?>
              </div>
            </div>
            <div class="tz-card-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="p-3 rounded-3 bg-tz-paper border">
                    <div class="text-muted mb-1" style="font-size: 0.85rem;"><i class="bi bi-geo-alt-fill me-1"></i>Giao tới</div>
                    <div class="fw-semibold"><?= e($o['HoTenNguoiNhan']) ?> · <?= e($o['SoDienThoaiNhan']) ?></div>
                    <div class="small text-muted mt-1"><?= e($o['DiaChiGiaoHang']) ?></div>
                    <?php if ($o['GhiChu']): ?>
                      <div class="small text-muted mt-2 pt-2 border-top"><i class="bi bi-chat-left-text me-1"></i>Ghi chú: <?= e($o['GhiChu']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-md-6">
    <div class="p-3 rounded-3 bg-tz-paper border">
        <div class="text-muted mb-1" style="font-size: 0.85rem;">
            <i class="bi bi-wallet2 me-1"></i>Thanh toán
        </div>

        <div class="fw-semibold">
            <?= e(PAY_METHOD[$pay['PhuongThuc']]) ?>
        </div>

        <div class="small text-muted mt-1">
            Trạng thái: <?= badge($pay['TrangThai'], PAY_STATUS) ?>
        </div>

        
    </div>
    
</div>
<?php if (
    $pay['PhuongThuc'] === 'CHUYEN_KHOAN'
    && $pay['TrangThai'] === 'CHO_THANH_TOAN'
): ?>
            <hr>

            <div class="text-center">
                <div class="fw-bold mb-2">
                    <i class="bi bi-qr-code text-tz-sea"></i>
                    Quét mã QR thanh toán
                </div>

                <img
                    src="<?= url('assets/images/qr-thanh-toan.png.jpg') ?>"
                    alt="QR thanh toán"
                    style="width: 220px; max-width: 100%; background: white; padding: 8px; border: 1px solid #E5E9F0; border-radius: 10px;"
                >
            </div>

            <div class="small mt-3">
                <div class="mb-1">
                    <strong>Số tiền:</strong>
                    <span class="text-danger fw-bold">
                        <?= money($o['TongThanhToan']) ?>
                    </span>
                </div>

                <div>
                    <strong>Nội dung:</strong>
                    <span class="text-tz-sea fw-bold">
                        <?= e($o['MaDonHangCode']) ?>
                    </span>
                </div>
            </div>
        <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Danh sách sản phẩm trong đơn -->
          <div class="tz-card">
            <div class="tz-card-header">
              <h2><i class="bi bi-bag-check text-tz-sea"></i> Sản phẩm (<?= count($its) ?>)</h2>
            </div>
            <?php foreach ($its as $i): ?>
              <div class="tz-order-item">
                <img src="<?= e(product_image($i['HinhAnh'])) ?>" alt="">
                <div class="flex-grow-1">
                  <a class="text-decoration-none fw-semibold text-tz-black" href="<?= url('pages/chitietsanpham.php?id=' . $i['MaSanPham']) ?>"><?= e($i['TenSanPhamLucDat']) ?></a>
                  <div class="small text-muted mt-1"><?= money($i['DonGia']) ?> × <?= $i['SoLuong'] ?></div>
                </div>
                <b class="text-tz-sea" style="font-family: monospace;"><?= money($i['ThanhTien']) ?></b>
              </div>
            <?php endforeach; ?>
            <div class="p-3 bg-tz-paper border-top">
              <div class="d-flex justify-content-between small mb-1"><span class="text-muted">Tạm tính</span><span><?= money($o['TongTienHang']) ?></span></div>
              <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Vận chuyển</span><span><?= money($o['PhiVanChuyen']) ?></span></div>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="fw-bold">Tổng thanh toán</span>
                <span class="fw-bold text-tz-sea" style="font-size: 1.25rem; font-family: 'Space Grotesk', sans-serif;"><?= money($o['TongThanhToan']) ?></span>
              </div>
            </div>
          </div>

          <!-- Timeline -->
          <div class="tz-card">
            <div class="tz-card-header">
              <h2><i class="bi bi-clock-history text-tz-sea"></i> Tiến trình đơn hàng</h2>
            </div>
            <div class="tz-card-body">
              <ul class="tz-timeline">
                <?php foreach ($hist as $h): ?>
                  <li>
                    <div class="d-flex align-items-center gap-2 mb-1">
                      <?= badge($h['TrangThaiMoi']) ?>
                      <small class="text-muted"><?= date('H:i d/m/Y', strtotime($h['ThoiGian'])) ?></small>
                    </div>
                    <?php if ($h['GhiChu']): ?>
                      <div class="small text-muted"><?= e($h['GhiChu']) ?></div>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>

          <!-- Actions -->
        <!-- Actions -->
<div class="d-flex gap-2 flex-wrap">

    <a class="btn tz-btn-outline" href="?tab=donhang">
        <i class="bi bi-arrow-left me-1"></i>
        Tất cả đơn hàng
    </a>

    <!-- Xác nhận đã nhận hàng -->
    <?php if ($o['TrangThai'] === 'DANG_GIAO'): ?>
        <form method="post"
              data-confirm="Bạn xác nhận đã nhận đầy đủ sản phẩm?"
              class="m-0">

            <?= csrf_field() ?>

            <input type="hidden" name="action" value="confirm_received">
            <input type="hidden" name="id" value="<?= $oid ?>">

            <button type="submit" class="btn btn-success"
                    style="border-radius: 8px; font-weight: 600;">
                <i class="bi bi-check-circle me-1"></i>
                Xác nhận đã nhận hàng
            </button>
        </form>
    <?php endif; ?>


    <?php if (in_array($o['TrangThai'], ['CHO_XAC_NHAN', 'DA_XAC_NHAN'], true)): ?>
        <form method="post"
              data-confirm="Bạn chắc chắn muốn hủy đơn hàng này?"
              class="m-0">

            <?= csrf_field() ?>

            <input type="hidden" name="action" value="cancel">
            <input type="hidden" name="id" value="<?= $oid ?>">

            <button type="submit" class="btn btn-outline-danger"
                    style="border-radius: 8px; font-weight: 600;">
                <i class="bi bi-x-circle me-1"></i>
                Hủy đơn hàng
            </button>
        </form>
    <?php endif; ?>

</div>

<?php else:
    $q = trim((string)get('q'));
    $statusFilter = trim((string)get('status'));
    $fromDate = trim((string)get('from_date'));
    $toDate = trim((string)get('to_date'));

    $orders = DonHang::byCustomer(
        $khId,
        $q,
        $statusFilter,
        $fromDate,
        $toDate
    );
?>
          <!-- DANH SÁCH ĐƠN HÀNG -->
          <div class="tz-card">
            <div class="tz-card-header">
              <h2><i class="bi bi-box-seam text-tz-sea"></i> Đơn hàng của tôi</h2>
              <span class="text-muted small"><?= count($orders) ?> đơn hàng</span>
            </div>
            <!-- TÌM KIẾM VÀ LỌC ĐƠN HÀNG -->
<div class="p-3 border-bottom">
    <form method="get" action="<?= url('pages/taikhoan.php') ?>">

        <input type="hidden" name="tab" value="donhang">

        <div class="row g-3">

            <!-- Tìm theo tên sản phẩm -->
            <div class="col-md-12">
                <label class="form-label">Tên sản phẩm</label>

                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Nhập tên sản phẩm cần tìm..."
                    value="<?= e($q) ?>"
                >
            </div>

            <!-- Lọc trạng thái -->
            <div class="col-md-4">
                <label class="form-label">Trạng thái đơn hàng</label>

                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>

                    <option value="CHO_XAC_NHAN"
                        <?= $statusFilter === 'CHO_XAC_NHAN' ? 'selected' : '' ?>>
                        Chờ xác nhận
                    </option>

                    <option value="DA_XAC_NHAN"
                        <?= $statusFilter === 'DA_XAC_NHAN' ? 'selected' : '' ?>>
                        Đã xác nhận
                    </option>

                    <option value="DANG_GIAO"
                        <?= $statusFilter === 'DANG_GIAO' ? 'selected' : '' ?>>
                        Đang giao
                    </option>

                    <option value="DA_GIAO"
                        <?= $statusFilter === 'DA_GIAO' ? 'selected' : '' ?>>
                        Đã giao
                    </option>

                    <option value="DA_HUY"
                        <?= $statusFilter === 'DA_HUY' ? 'selected' : '' ?>>
                        Đã hủy
                    </option>

                    <option value="TRA_HANG"
                        <?= $statusFilter === 'TRA_HANG' ? 'selected' : '' ?>>
                        Trả hàng
                    </option>
                </select>
            </div>

            <!-- Từ ngày -->
            <div class="col-md-4">
                <label class="form-label">Từ ngày</label>

                <input
                    type="date"
                    name="from_date"
                    class="form-control"
                    value="<?= e($fromDate) ?>"
                >
            </div>

            <!-- Đến ngày -->
            <div class="col-md-4">
                <label class="form-label">Đến ngày</label>

                <input
                    type="date"
                    name="to_date"
                    class="form-control"
                    value="<?= e($toDate) ?>"
                >
            </div>

            <!-- Nút tìm kiếm -->
            <div class="col-12 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn tz-btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Tìm kiếm
                </button>

                <a href="?tab=donhang" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Xóa bộ lọc
                </a>
            </div>

        </div>
    </form>
</div>
            <?php if (!$orders): ?>
              <div class="tz-card-body text-center py-5">
                <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; border-radius: 50%; background: var(--tz-sea-soft); color: var(--tz-sea);">
                  <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                </div>
                <?php if ($q !== ''): ?>
    <h5 class="fw-bold">Không tìm thấy đơn hàng</h5>
    <p class="text-muted">
        Không có đơn hàng nào chứa sản phẩm
        "<strong><?= e($q) ?></strong>".
    </p>
    <a href="?tab=donhang" class="btn tz-btn-outline mt-2">
        Xem tất cả đơn hàng
    </a>
<?php else: ?>
    <h5 class="fw-bold">Bạn chưa có đơn hàng nào</h5>
    <p class="text-muted">
        Hãy khám phá các sản phẩm mới nhất của chúng tôi.
    </p>
    <a href="<?= url('pages/sanpham.php') ?>" class="tz-btn-primary mt-2">
        <i class="bi bi-bag me-1"></i> Mua sắm ngay
    </a>
<?php endif; ?>
                <a href="<?= url('pages/sanpham.php') ?>" class="tz-btn-primary mt-2"><i class="bi bi-bag me-1"></i> Mua sắm ngay</a>
              </div>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table tz-table">
                  <thead>
                    <tr>
                      <th>Mã đơn</th>
                      <th>Ngày đặt</th>
                      <th class="text-center">SL</th>
                      <th class="text-end">Tổng tiền</th>
                      <th>Trạng thái</th>
                      <th class="text-end">Hành động</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($orders as $d): ?>
                      <tr>
                        <td>
    <b class="text-tz-black">
        <?= e($d['MaDonHangCode']) ?>
    </b>

    <?php if (!empty($d['TenSanPham'])): ?>
        <div class="small text-muted mt-1">
            <?php foreach (explode('|||', $d['TenSanPham']) as $tenSP): ?>
                <div>
                    <i class="bi bi-box-seam me-1"></i>
                    <?= e($tenSP) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</td>
                        <td class="text-muted"><?= date('d/m/Y', strtotime($d['NgayDat'])) ?></td>
                        <td class="text-center"><span class="badge bg-light text-dark border"><?= $d['SoSP'] ?></span></td>
                        <td class="text-end fw-bold"><?= money($d['TongThanhToan']) ?></td>
                        <td><?= badge($d['TrangThai']) ?></td>
                        <td class="text-end">
                          <a class="btn btn-sm tz-btn-outline" href="?tab=donhang&id=<?= $d['MaDonHang'] ?>">
                            Chi tiết <i class="bi bi-arrow-right ms-1"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
        <?php endif; ?>
      </section>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {

    // Xác nhận hành động
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // Xem trước ảnh đại diện
    const avatarInput = document.getElementById('avatarInput');
    const avatarPreview = document.getElementById('avatarPreview');
    const avatarInitial = document.getElementById('avatarInitial');

    if (avatarInput) {
        avatarInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
                this.value = '';
                return;
            }

            if (file.size > 30 * 1024 * 1024) {
                alert('Ảnh không được vượt quá 30 MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                avatarPreview.src = e.target.result;
                avatarPreview.style.display = 'block';

                if (avatarInitial) {
                    avatarInitial.style.display = 'none';
                }
            };

            reader.readAsDataURL(file);
        });
    }
});
  document.addEventListener('DOMContentLoaded', function () {
    // Confirm action
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
      });
    });
  });
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>