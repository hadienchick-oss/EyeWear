        <!-- =================================================================
             1. CỬA HÀNG VIỆT MAC (DANH SÁCH BÁN CHẠY HÀNG ĐẦU + TÌM KIẾM + CHI TIẾT SP)
             ================================================================= -->
        <section id="shop-view" class="section-view <?= $activeTab === 'shop-view' ? 'active' : '' ?>">
            <div class="section-header">
                <div>
                    <h2>Bộ Sưu Tập Mắt Kính Việt MAC</h2>
                    <p style="font-size:13px; color:#64748b;">Tìm kiếm theo tên, màu sắc, thương hiệu và ấn vào sản phẩm để xem thông số chi tiết</p>
                </div>
            </div>

            <!-- 1. THANH TÌM KIẾM & BỘ LỌC Ở TRÊN CÙNG -->
            <div class="search-filter-bar">
                <div class="search-input-wrap">
                    <input type="text" id="shopSearchInput" oninput="filterShopProducts()" 
                           placeholder="Tìm kiếm thông minh (VD: kính màu đen, kính hãng Prada, Titanium Nam...)">
                </div>
                <select id="shopBrandFilter" class="filter-select" onchange="filterShopProducts()">
                    <option value="">Tất cả thương hiệu</option>
                    <?php foreach ($dsThuongHieu as $th): ?>
                        <option value="<?= htmlspecialchars(strtolower($th['tenThuongHieu'])) ?>"><?= htmlspecialchars($th['tenThuongHieu']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="color-chips">
                    <span style="font-size:12px; color:#64748b; align-self:center; margin-right:4px;">Lọc nhanh màu:</span>
                    <button type="button" class="color-chip active" onclick="selectColorChip('', this)">Tất cả</button>
                    <button type="button" class="color-chip" onclick="selectColorChip('đen', this)">Màu Đen</button>
                    <button type="button" class="color-chip" onclick="selectColorChip('bạc', this)">Màu Bạc</button>
                    <button type="button" class="color-chip" onclick="selectColorChip('đồi mồi', this)">Đồi Mồi</button>
                    <button type="button" class="color-chip" onclick="selectColorChip('vàng', this)">Vàng / Gold</button>
                    <button type="button" class="color-chip" onclick="selectColorChip('trong', this)">Trong Suốt</button>
                </div>
            </div>

            <!-- 2. DANH SÁCH SẢN PHẨM BÁN CHẠY HIỆN NGAY BÊN DƯỚI THANH TÌM KIẾM & BỘ LỌC -->
<!--             <?php if (!empty($dsBanChay)): ?>
            <div class="bestseller-section" id="bestsellerSection">
                <div class="section-header" style="margin-bottom:14px;">
                    <div>
                        <h2 style="font-size:18px;">🔥 Sản Phẩm Bán Chạy Hàng Đầu</h2>
                        <p style="font-size:12.5px; color:#64748b;">Những mẫu gọng kính được khách hàng Việt MAC lựa chọn nhiều nhất</p>
                    </div>
                </div>
                <div class="product-grid">
                    <?php foreach ($dsBanChay as $rankIdx => $spTop): 
                        $tonTop = (int)$spTop['soLuong'] - (int)$spTop['soLuongDat'];
                        $muaDuocTop = ($spTop['trangThai'] === 'Đang bán' && $tonTop > 0);
                        $imgTop = !empty($spTop['hinhAnh']) ? 'images/anh_sp/' . htmlspecialchars($spTop['hinhAnh']) : 'https://via.placeholder.com/260x140?text=Viet+MAC';
                    ?>
                        <div class="product-card <?= !$muaDuocTop ? 'product-out' : '' ?>">
                            <div class="product-clickable" onclick="openProductDetail('<?= $spTop['maSanPham'] ?>')">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                                    <span class="bestseller-badge">Top #<?= $rankIdx + 1 ?> Bán Chạy</span>
                                    <span style="font-size:11.5px; color:#64748b; font-weight:600;">Đã bán: <?= (int)$spTop['daBan'] ?></span>
                                </div>
                                <img src="<?= $imgTop ?>" class="product-main-img" alt="">
                                <div class="product-brand"><?= htmlspecialchars($spTop['tenThuongHieu'] ?? 'Việt MAC') ?></div>
                                <div class="product-title"><?= htmlspecialchars($spTop['tenSanPham']) ?></div>
                                <div style="font-size:12px; color:#64748b; margin-bottom:6px;">
                                    Màu: <?= htmlspecialchars($spTop['mauSac'] ?? 'Đen') ?> | Size: <?= htmlspecialchars($spTop['kichThuoc'] ?? 'M') ?>
                                </div>
                            </div>
                            <div>
                                <div class="product-price"><?= number_format($spTop['gia'], 0, ',', '.') ?> đ</div>
                                <div class="product-card-actions" style="display:flex; gap:6px;">
                                    <button type="button" class="btn btn-outline btn-sm" style="flex:1;" onclick="openProductDetail('<?= $spTop['maSanPham'] ?>')">Chi Tiết</button>
                                    <?php if ($muaDuocTop): ?>
                                        <button type="button" class="btn btn-dark btn-sm" style="flex:1.4;" onclick="openLensWizard('<?= $spTop['maSanPham'] ?>', '<?= htmlspecialchars($spTop['tenSanPham'], ENT_QUOTES) ?>', <?= $spTop['gia'] ?>)">Chọn Tròng &amp; Mua</button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-disabled btn-sm" style="flex:1.4;" disabled>Tạm Hết</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?> -->

            <div class="section-header" id="allProductsHeading">
                <div>
                    <h2 style="font-size:18px;">Tất Cả Mẫu Kính Tại Việt MAC</h2>
                </div>
            </div>

            <div class="product-grid" id="shopProductGrid">
                <?php 
                $soSanPhamHienThi = 0;
                foreach ($dsSanPham as $sp): 
                    if (in_array($sp['trangThai'], ['Ngừng bán', 'Tạm ngưng bán'])) {
                        continue;
                    }
                    $soSanPhamHienThi++;
                    $tonKhaDung = (int)$sp['soLuong'] - (int)$sp['soLuongDat'];
                    $coTheMua = ($sp['trangThai'] === 'Đang bán' && $tonKhaDung > 0);
                    $mainImgPath = !empty($sp['hinhAnh']) ? 'images/anh_sp/' . htmlspecialchars($sp['hinhAnh']) : 'https://via.placeholder.com/260x140?text=Viet+MAC';
                    $searchBlob = implode(' ', [
                        $sp['maSanPham'],
                        $sp['tenSanPham'],
                        $sp['tenThuongHieu'] ?? '',
                        $sp['mauSac'] ?? '',
                        $sp['vatLieu'] ?? '',
                        $sp['gioiTinh'] ?? '',
                        $sp['kichThuoc'] ?? ''
                    ]);
                ?>
                    <div class="product-card <?= !$coTheMua ? 'product-out' : '' ?>"
                         data-search="<?= htmlspecialchars($searchBlob) ?>"
                         data-brand="<?= htmlspecialchars(strtolower($sp['tenThuongHieu'] ?? '')) ?>"
                         data-color="<?= htmlspecialchars(strtolower($sp['mauSac'] ?? '')) ?>">
                        <div class="product-clickable" onclick="openProductDetail('<?= $sp['maSanPham'] ?>')">
                            <img id="main-img-<?= $sp['maSanPham'] ?>" src="<?= $mainImgPath ?>" class="product-main-img" alt="">
                            
                            <?php if (!empty($sp['dsAnh']) && count($sp['dsAnh']) > 1): ?>
                                <div class="product-thumbs">
                                    <?php foreach ($sp['dsAnh'] as $idx => $anh): ?>
                                        <img src="images/anh_sp/<?= htmlspecialchars($anh['hinhAnh']) ?>" 
                                             class="product-thumb-item <?= $idx === 0 ? 'active-thumb' : '' ?>" 
                                             onclick="changeProductCardImage('<?= $sp['maSanPham'] ?>', 'images/anh_sp/<?= htmlspecialchars($anh['hinhAnh']) ?>', this, event)"
                                             alt="">
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="product-brand"><?= htmlspecialchars($sp['tenThuongHieu'] ?? 'Việt MAC') ?></div>
                            <div class="product-title"><?= htmlspecialchars($sp['tenSanPham']) ?></div>
                            <div style="font-size:12px; color:#64748b; margin-bottom:6px;">
                                Màu: <?= htmlspecialchars($sp['mauSac'] ?? 'Đen') ?> | Size: <?= htmlspecialchars($sp['kichThuoc'] ?? 'M') ?> | ★ <?= $sp['diemTrungBinh'] ?> (Đã bán <?= (int)$sp['daBan'] ?>)
                            </div>
                        </div>

                        <div>
                            <div class="product-price"><?= number_format($sp['gia'], 0, ',', '.') ?> đ</div>
                            <div class="product-card-actions" style="display:flex; gap:6px;">
                                <button type="button" class="btn btn-outline btn-sm" style="flex:1;"
                                        onclick="openProductDetail('<?= $sp['maSanPham'] ?>')">
                                    Chi Tiết
                                </button>
                                <?php if ($coTheMua): ?>
                                    <button type="button" class="btn btn-dark btn-sm" style="flex:1.4;"
                                            onclick="openLensWizard('<?= $sp['maSanPham'] ?>', '<?= htmlspecialchars($sp['tenSanPham'], ENT_QUOTES) ?>', <?= $sp['gia'] ?>)">
                                        Chọn Tròng &amp; Mua
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-disabled btn-sm" style="flex:1.4;" disabled>
                                        Tạm Hết Hàng
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- THANH PHÂN TRANG DANH SÁCH SẢN PHẨM (8 SP / TRANG) -->
            <div id="shopPaginationWrap" class="shop-pagination-wrap" style="display:<?= $soSanPhamHienThi > 0 ? 'flex' : 'none' ?>;">
                <div id="shopPaginationInfo" class="shop-pagination-info"></div>
                <div id="shopPaginationButtons" class="shop-pagination-buttons"></div>
            </div>

            <p id="shopEmptySearch" style="display:<?= $soSanPhamHienThi === 0 ? 'block' : 'none' ?>; text-align:center; color:#64748b; padding:40px 0;">
                Không tìm thấy mẫu kính phù hợp với từ khóa hoặc bộ lọc hiện tại.
            </p>
        </section>
