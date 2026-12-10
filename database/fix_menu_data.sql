-- ============================================================================
-- Migration: mô tả đầy đủ, tên danh mục hiển thị và dữ liệu combo
-- Chạy idempotent; an toàn khi đã chạy lần trước.
-- ============================================================================

ALTER TABLE menu_categories ADD COLUMN IF NOT EXISTS code VARCHAR(20);
CREATE UNIQUE INDEX IF NOT EXISTS menu_categories_code_unique ON menu_categories(code);
ALTER TABLE menu_items ADD COLUMN IF NOT EXISTS code VARCHAR(20);
CREATE UNIQUE INDEX IF NOT EXISTS menu_items_code_unique ON menu_items(code);

UPDATE menu_categories SET name = 'Món nước - Bún - Phở' WHERE code = 'CAT02' OR slug = 'mon-nuoc-bun-pho';
UPDATE menu_categories SET name = 'Món chính' WHERE code IN ('CAT03','CAT04','CAT05') OR slug IN ('com-viet-truyen-thong','mon-chinh-dac-san-vung-mien','mon-viet-hien-dai-fusion');

UPDATE menu_items SET description = 'Bánh tráng thịt cuốn tôm, thịt, bún và rau sống, dùng kèm nước chấm.', updated_at = NOW() WHERE code = 'KV001' OR name = 'Gỏi cuốn tôm';
UPDATE menu_items SET description = 'Nem rán Hà Nội có nhân thịt và rau củ, chiên vàng giòn.', updated_at = NOW() WHERE code = 'KV002' OR name = 'Nem rán Hà Nội';
UPDATE menu_items SET description = 'Chả giò miền Nam nhân thịt và rau củ, chiên giòn, ăn kèm nước chấm.', updated_at = NOW() WHERE code = 'KV003' OR name = 'Chả giò miền Nam';
UPDATE menu_items SET description = 'Ngó sen giòn trộn tôm, thịt và rau thơm với nước chua ngọt.', updated_at = NOW() WHERE code = 'KV004' OR name = 'Gỏi ngó sen tôm thịt';
UPDATE menu_items SET description = 'Đu đủ xanh trộn bò khô, rau thơm và nước trộn chua ngọt.', updated_at = NOW() WHERE code = 'KV005' OR name = 'Nộm bò khô';
UPDATE menu_items SET description = 'Xoài xanh khô trộn tôm khô, rau thơm và nước mắm chua ngọt.', updated_at = NOW() WHERE code = 'KV006' OR name = 'Gỏi xoài tôm khô';
UPDATE menu_items SET description = 'Bánh bột lọc Huế có nhân tôm thịt, ăn kèm nước mắm.', updated_at = NOW() WHERE code = 'KV007' OR name = 'Bánh bột lọc Huế';
UPDATE menu_items SET description = 'Bánh bèo chén hấp mềm, dùng với tôm chấy và nước mắm.', updated_at = NOW() WHERE code = 'KV008' OR name = 'Bánh bèo chén';
UPDATE menu_items SET description = 'Súp cua sánh nhẹ, có trứng cút và rau củ.', updated_at = NOW() WHERE code = 'KV009' OR name = 'Súp cua trứng cút';
UPDATE menu_items SET description = 'Súp gà xé nấu cùng nấm hương, thơm nhẹ.', updated_at = NOW() WHERE code = 'KV010' OR name = 'Súp gà nấm hương';
UPDATE menu_items SET description = 'Khoai lang kén nghiền tạo hình, chiên vàng.', updated_at = NOW() WHERE code = 'KV011' OR name = 'Khoai lang kén';
UPDATE menu_items SET description = 'Đậu phụ chiên giòn, áo sả thơm.', updated_at = NOW() WHERE code = 'KV012' OR name = 'Đậu phụ chiên sả';
UPDATE menu_items SET description = 'Phở nước truyền thống dùng bò, bánh phở, thịt bò và rau thơm.', updated_at = NOW() WHERE code = 'MN001' OR name = 'Phở bò truyền thống';
UPDATE menu_items SET description = 'Phở gà với nước dùng thanh, thịt gà và hành rau.', updated_at = NOW() WHERE code = 'MN002' OR name = 'Phở gà ta';
UPDATE menu_items SET description = 'Bún nước dùng đậm đà theo phong cách Huế.', updated_at = NOW() WHERE code = 'MN003' OR name = 'Bún bò Huế';
UPDATE menu_items SET description = 'Bún riêu cua đồng, cà chua và rau ăn kèm.', updated_at = NOW() WHERE code = 'MN004' OR name = 'Bún riêu cua';
UPDATE menu_items SET description = 'Bún ăn cùng chả thịt nướng, rau sống và nước chấm.', updated_at = NOW() WHERE code = 'MN005' OR name = 'Bún chả Hà Nội';
UPDATE menu_items SET description = 'Bún, thịt nướng, rau sống, đồ chua và nước mắm.', updated_at = NOW() WHERE code = 'MN006' OR name = 'Bún thịt nướng';
UPDATE menu_items SET description = 'Bún, đậu chiên, rau thơm và mắm tôm.', updated_at = NOW() WHERE code = 'MN007' OR name = 'Bún đậu mắm tôm';
UPDATE menu_items SET description = 'Bún cá với nước dùng và rau ăn kèm.', updated_at = NOW() WHERE code = 'MN008' OR name = 'Bún cá Hải Phòng';
UPDATE menu_items SET description = 'Bún nước mắm Tây đặc trưng miền Tây, ăn cùng hải sản và rau.', updated_at = NOW() WHERE code = 'MN009' OR name = 'Bún mắm miền Tây';
UPDATE menu_items SET description = 'Mì Quảng với thịt gà, rau sống, bánh tráng và nước dùng.', updated_at = NOW() WHERE code = 'MN010' OR name = 'Mì Quảng gà';
UPDATE menu_items SET description = 'Bánh canh cua sợi dai, nước dùng cua sánh.', updated_at = NOW() WHERE code = 'MN011' OR name = 'Bánh canh cua';
UPDATE menu_items SET description = 'Hủ tiếu với tôm, thịt và nước dùng.', updated_at = NOW() WHERE code = 'MN012' OR name = 'Hủ tiếu Nam Vang';
UPDATE menu_items SET description = 'Mì cao lầu với thịt xá xíu, rau sống và bánh giòn.', updated_at = NOW() WHERE code = 'MN013' OR name = 'Cao lầu Hội An';
UPDATE menu_items SET description = 'Bánh đa đỏ ăn cùng nước dùng cua và rau. ', updated_at = NOW() WHERE code = 'MN014' OR name = 'Bánh đa cua';
UPDATE menu_items SET description = 'Cơm nấu cháy cạnh niêu, có lớp cháy cạnh thơm giòn.', updated_at = NOW() WHERE code = 'CV001' OR name = 'Cơm niêu cháy cạnh';
UPDATE menu_items SET description = 'Cơm ăn cùng sườn nướng và đồ chua.', updated_at = NOW() WHERE code = 'CV002' OR name = 'Cơm sườn nướng';
UPDATE menu_items SET description = 'Cơm ăn cùng gà chiên giòn da.', updated_at = NOW() WHERE code = 'CV003' OR name = 'Cơm gà xối mỡ';
UPDATE menu_items SET description = 'Cơm tấm với sườn nướng, bì, chả và nước mắm.', updated_at = NOW() WHERE code = 'CV004' OR name = 'Cơm tấm sườn bì chả';
UPDATE menu_items SET description = 'Thịt kho trứng với nước dừa và gia vị.', updated_at = NOW() WHERE code = 'CV005' OR name = 'Thịt kho tàu';
UPDATE menu_items SET description = 'Cá kho trong tộ đất với nước màu và tiêu.', updated_at = NOW() WHERE code = 'CV006' OR name = 'Cá kho tộ';
UPDATE menu_items SET description = 'Tôm rim cùng nước mắm, đường và gia vị.', updated_at = NOW() WHERE code = 'CV007' OR name = 'Tôm rim mặn ngọt';
UPDATE menu_items SET description = 'Thịt ba chỉ rang cạnh xém vàng, đậm vị.', updated_at = NOW() WHERE code = 'CV008' OR name = 'Ba chỉ rang cháy cạnh';
UPDATE menu_items SET description = 'Gà rang cùng gừng tươi và gia vị.', updated_at = NOW() WHERE code = 'CV009' OR name = 'Gà rang gừng';
UPDATE menu_items SET description = 'Canh chua cá lóc nấu cùng rau củ đặc trưng.', updated_at = NOW() WHERE code = 'CV010' OR name = 'Canh chua cá lóc';
UPDATE menu_items SET description = 'Canh cua đay đồng nấu rau đay, có thể dùng cùng mướp.', updated_at = NOW() WHERE code = 'CV011' OR name = 'Canh cua rau đay';
UPDATE menu_items SET description = 'Rau muống xào tỏi.', updated_at = NOW() WHERE code = 'CV012' OR name = 'Rau muống xào tỏi';
UPDATE menu_items SET description = 'Cà pháo ăn kèm mắm tôm pha.', updated_at = NOW() WHERE code = 'CV013' OR name = 'Cà pháo mắm tôm';
UPDATE menu_items SET description = 'Trứng chiên cùng thịt bằm và hành.', updated_at = NOW() WHERE code = 'CV014' OR name = 'Trứng chiên thịt bằm';
UPDATE menu_items SET description = 'Cá bống kho tiêu đậm vị.', updated_at = NOW() WHERE code = 'CV015' OR name = 'Cá bống kho tiêu';
UPDATE menu_items SET description = 'Gà tẩm ướp mật ong và gia vị, nướng thơm.', updated_at = NOW() WHERE code = 'DC001' OR name = 'Gà nướng mật ong';
UPDATE menu_items SET description = 'Gà hấp giữ vị ngọt, dùng cùng lá chanh.', updated_at = NOW() WHERE code = 'DC002' OR name = 'Gà hấp lá chanh';
UPDATE menu_items SET description = 'Bò lúc lắc áp chảo cùng rau củ, ăn với khoai tây.', updated_at = NOW() WHERE code = 'DC003' OR name = 'Bò lúc lắc khoai tây';
UPDATE menu_items SET description = 'Bò áp chảo ốp la nóng cùng trứng ốp la.', updated_at = NOW() WHERE code = 'DC004' OR name = 'Bò né trứng ốp la';
UPDATE menu_items SET description = 'Sườn ướp sốt BBQ kiểu Việt, nướng thơm.', updated_at = NOW() WHERE code = 'DC005' OR name = 'Sườn nướng BBQ kiểu Việt';
UPDATE menu_items SET description = 'Thịt heo giòn bì quay với lớp bì giòn.', updated_at = NOW() WHERE code = 'DC006' OR name = 'Heo quay giòn bì';
UPDATE menu_items SET description = 'Cá lóc nướng trui nguyên con theo phong cách dân dã Nam Bộ.', updated_at = NOW() WHERE code = 'DC007' OR name = 'Cá lóc nướng trui';
UPDATE menu_items SET description = 'Cá hấp cùng xì dầu, gừng và hành.', updated_at = NOW() WHERE code = 'DC008' OR name = 'Cá hấp xì dầu';
UPDATE menu_items SET description = 'Tôm sú rang muối, thơm và đậm vị.', updated_at = NOW() WHERE code = 'DC009' OR name = 'Tôm sú rang muối';
UPDATE menu_items SET description = 'Mực hấp cùng gừng và hành.', updated_at = NOW() WHERE code = 'DC010' OR name = 'Mực hấp gừng';
UPDATE menu_items SET description = 'Mực chiên giòn áo sốt nước mắm.', updated_at = NOW() WHERE code = 'DC011' OR name = 'Mực chiên nước mắm';
UPDATE menu_items SET description = 'Nghêu hấp cùng sả và gia vị.', updated_at = NOW() WHERE code = 'DC012' OR name = 'Nghêu hấp sả';
UPDATE menu_items SET description = 'Hàu nướng với mỡ hành.', updated_at = NOW() WHERE code = 'DC013' OR name = 'Hàu nướng mỡ hành';
UPDATE menu_items SET description = 'Thịt ếch xào sả ớt.', updated_at = NOW() WHERE code = 'DC014' OR name = 'Ếch xào sả ớt';
UPDATE menu_items SET description = 'Lẩu riêu cua bắp bò ăn cùng bắp bò, rau và bún.', updated_at = NOW() WHERE code = 'DC015' OR name = 'Lẩu riêu cua bắp bò';
UPDATE menu_items SET description = 'Lẩu gà nấu lá é, ăn cùng rau và bún.', updated_at = NOW() WHERE code = 'DC016' OR name = 'Lẩu gà lá é';
UPDATE menu_items SET description = 'Lẩu cá kèo với rau ăn kèm.', updated_at = NOW() WHERE code = 'DC017' OR name = 'Lẩu cá kèo';
UPDATE menu_items SET description = 'Lẩu chua cay với hải sản và rau.', updated_at = NOW() WHERE code = 'DC018' OR name = 'Lẩu Thái hải sản';
UPDATE menu_items SET description = 'Lẩu mắm với hải sản, thịt và rau miền Tây.', updated_at = NOW() WHERE code = 'DC019' OR name = 'Lẩu mắm miền Tây';
UPDATE menu_items SET description = 'Lẩu gà nấu cùng các loại nấm. ', updated_at = NOW() WHERE code = 'DC020' OR name = 'Lẩu nấm gà';
UPDATE menu_items SET description = 'Bánh mì với bò nấu sốt vang.', updated_at = NOW() WHERE code = 'HT001' OR name = 'Bánh mì bò sốt vang';
UPDATE menu_items SET description = 'Bánh mì nhân gà nướng và phô mai.', updated_at = NOW() WHERE code = 'HT002' OR name = 'Bánh mì gà nướng phô mai';
UPDATE menu_items SET description = 'Cơm với bò sốt tiêu đen.', updated_at = NOW() WHERE code = 'HT003' OR name = 'Cơm bò sốt tiêu đen';
UPDATE menu_items SET description = 'Cơm với gà sốt mắm tỏi.', updated_at = NOW() WHERE code = 'HT004' OR name = 'Cơm gà sốt mắm tỏi';
UPDATE menu_items SET description = 'Mì xào tôm, mực và rau củ kiểu Việt.', updated_at = NOW() WHERE code = 'HT005' OR name = 'Mì xào hải sản kiểu Việt';
UPDATE menu_items SET description = 'Xoài, rau và tôm nướng trộn cùng.', updated_at = NOW() WHERE code = 'HT006' OR name = 'Salad xoài tôm nướng';
UPDATE menu_items SET description = 'Bò cuộn nấm kim châm, áp chảo hoặc nướng.', updated_at = NOW() WHERE code = 'HT007' OR name = 'Bò cuộn nấm kim châm';
UPDATE menu_items SET description = 'Sườn non chế biến với sốt me chua ngọt.', updated_at = NOW() WHERE code = 'HT008' OR name = 'Sườn non sốt me';
UPDATE menu_items SET description = 'Cánh gà chiên áo sốt mắm tỏi.', updated_at = NOW() WHERE code = 'HT009' OR name = 'Cánh gà sốt mắm tỏi';
UPDATE menu_items SET description = 'Cơm chiên hải sản trình bày trong lá sen.', updated_at = NOW() WHERE code = 'HT010' OR name = 'Cơm chiên hải sản lá sen';
UPDATE menu_items SET description = 'Đậu phụ nấu cùng sốt cà chua.', updated_at = NOW() WHERE code = 'MC001' OR name = 'Đậu phụ sốt cà chua';
UPDATE menu_items SET description = 'Các loại nấm xào cùng rau củ.', updated_at = NOW() WHERE code = 'MC002' OR name = 'Nấm xào thập cẩm';
UPDATE menu_items SET description = 'Rau củ luộc quẹt kho chay.', updated_at = NOW() WHERE code = 'MC003' OR name = 'Rau củ kho quẹt chay';
UPDATE menu_items SET description = 'Cuốn rau, bún và nguyên liệu chay.', updated_at = NOW() WHERE code = 'MC004' OR name = 'Gỏi cuốn chay';
UPDATE menu_items SET description = 'Chả giò nhân rau củ và nấm.', updated_at = NOW() WHERE code = 'MC005' OR name = 'Chả giò chay';
UPDATE menu_items SET description = 'Cơm chiên cùng rau củ.', updated_at = NOW() WHERE code = 'MC006' OR name = 'Cơm chiên rau củ';
UPDATE menu_items SET description = 'Cơm sen với hạt sen và rau củ.', updated_at = NOW() WHERE code = 'MC007' OR name = 'Cơm sen chay';
UPDATE menu_items SET description = 'Canh thanh nhẹ nấu cùng nấm và rau củ.', updated_at = NOW() WHERE code = 'MC008' OR name = 'Canh nấm rau củ';
UPDATE menu_items SET description = 'Lẩu nấm và rau củ, dùng cùng mì hoặc bún.', updated_at = NOW() WHERE code = 'MC009' OR name = 'Lẩu nấm chay';
UPDATE menu_items SET description = 'Bún nước dùng chay với rau và nguyên liệu thực vật. ', updated_at = NOW() WHERE code = 'MC010' OR name = 'Bún Huế chay';
UPDATE menu_items SET description = 'Chè nhiều lớp với đậu, thạch và nước cốt dừa.', updated_at = NOW() WHERE code = 'TM001' OR name = 'Chè ba màu';
UPDATE menu_items SET description = 'Chè đậu xanh và cùi bưởi giòn.', updated_at = NOW() WHERE code = 'TM002' OR name = 'Chè bưởi';
UPDATE menu_items SET description = 'Chè thạch bạch sữa ăn cùng trái cây và hạnh nhân.', updated_at = NOW() WHERE code = 'TM003' OR name = 'Chè khúc bạch';
UPDATE menu_items SET description = 'Chè đậu xanh nấu mềm.', updated_at = NOW() WHERE code = 'TM004' OR name = 'Chè đậu xanh';
UPDATE menu_items SET description = 'Bánh flan mềm với caramel.', updated_at = NOW() WHERE code = 'TM005' OR name = 'Bánh flan caramel';
UPDATE menu_items SET description = 'Sữa chua ăn cùng nếp cẩm.', updated_at = NOW() WHERE code = 'TM006' OR name = 'Sữa chua nếp cẩm';
UPDATE menu_items SET description = 'Rau câu làm từ nước dừa.', updated_at = NOW() WHERE code = 'TM007' OR name = 'Rau câu dừa';
UPDATE menu_items SET description = 'Bánh chuối nướng thơm.', updated_at = NOW() WHERE code = 'TM008' OR name = 'Bánh chuối nướng';
UPDATE menu_items SET description = 'Đĩa trái cây theo mùa.', updated_at = NOW() WHERE code = 'TM009' OR name = 'Trái cây theo mùa';
UPDATE menu_items SET description = 'Kem dừa dùng trong trái dừa hoặc ly. ', updated_at = NOW() WHERE code = 'TM010' OR name = 'Kem dừa';
UPDATE menu_items SET description = 'Cà phê phin pha với đá.', updated_at = NOW() WHERE code = 'DU001' OR name = 'Cà phê đen đá';
UPDATE menu_items SET description = 'Cà phê pha đá phin cùng sữa đặc và đá.', updated_at = NOW() WHERE code = 'DU002' OR name = 'Cà phê sữa đá';
UPDATE menu_items SET description = 'Đồ uống cà phê sữa với tỷ lệ sữa cao.', updated_at = NOW() WHERE code = 'DU003' OR name = 'Bạc xỉu';
UPDATE menu_items SET description = 'Trà đào kết hợp cam và sả.', updated_at = NOW() WHERE code = 'DU004' OR name = 'Trà đào cam sả';
UPDATE menu_items SET description = 'Trà tắc pha mật ong.', updated_at = NOW() WHERE code = 'DU005' OR name = 'Trà tắc mật ong';
UPDATE menu_items SET description = 'Trà kết hợp quả vải.', updated_at = NOW() WHERE code = 'DU006' OR name = 'Trà vải';
UPDATE menu_items SET description = 'Cam tươi ép lấy nước.', updated_at = NOW() WHERE code = 'DU007' OR name = 'Nước ép cam';
UPDATE menu_items SET description = 'Dưa hấu tươi ép lấy nước.', updated_at = NOW() WHERE code = 'DU008' OR name = 'Nước ép dưa hấu';
UPDATE menu_items SET description = 'Bơ xay cùng sữa và đá.', updated_at = NOW() WHERE code = 'DU009' OR name = 'Sinh tố bơ';
UPDATE menu_items SET description = 'Xoài xay cùng sữa và đá.', updated_at = NOW() WHERE code = 'DU010' OR name = 'Sinh tố xoài';
UPDATE menu_items SET description = 'Nước mía ép tươi, mát và ngọt tự nhiên.', updated_at = NOW() WHERE code = 'DU011' OR name = 'Nước mía';
UPDATE menu_items SET description = 'Nước suối đóng chai, tinh khiết, phù hợp uống lạnh.', updated_at = NOW() WHERE code = 'DU012' OR name = 'Nước suối';

CREATE TABLE IF NOT EXISTS combos (
  id BIGINT NOT NULL GENERATED BY DEFAULT AS IDENTITY,
  code VARCHAR(20) NOT NULL,
  name VARCHAR(150) NOT NULL,
  segment VARCHAR(20) NOT NULL DEFAULT 'medium' CHECK (segment IN ('medium','premium','vip')),
  price DECIMAL(12,2) NOT NULL CHECK (price > 0),
  min_people SMALLINT NOT NULL DEFAULT 1,
  max_people SMALLINT NOT NULL DEFAULT 20,
  description TEXT NULL,
  style VARCHAR(80) NULL,
  occasion VARCHAR(150) NULL,
  image_path VARCHAR(255) NULL,
  is_active SMALLINT NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE (code),
  CONSTRAINT chk_combo_people CHECK (min_people > 0 AND max_people >= min_people)
);
CREATE INDEX IF NOT EXISTS idx_combos_sort ON combos (sort_order, id);
CREATE TABLE IF NOT EXISTS combo_items (
  id BIGINT NOT NULL GENERATED BY DEFAULT AS IDENTITY,
  combo_id BIGINT NOT NULL,
  menu_item_id INT NULL,
  item_name VARCHAR(150) NOT NULL,
  quantity SMALLINT NOT NULL DEFAULT 1 CHECK (quantity > 0),
  note TEXT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_combo_items_combo FOREIGN KEY (combo_id) REFERENCES combos(id) ON DELETE CASCADE,
  CONSTRAINT fk_combo_items_item FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS idx_combo_items_combo ON combo_items (combo_id, sort_order);

DELETE FROM combo_items WHERE combo_id IN (SELECT id FROM combos WHERE code LIKE 'COMBO%');
INSERT INTO combos (code, name, segment, price, min_people, max_people, description, style, occasion, sort_order, is_active, updated_at) VALUES
('COMBO01', 'Cơm Nhà Sum Vầy', 'medium', 329000, 3, 4, 'Bữa cơm Việt truyền thống với các món mặn, canh và rau.', 'Cơm gia đình truyền thống', 'Bữa ăn gia đình, gặp mặt thân mật', 1, 1, NOW()),
('COMBO02', 'Gà Nướng Quê Nhà', 'medium', 399000, 3, 4, 'Kết hợp món nướng, món khai vị và rau củ.', 'Món nướng Việt', 'Gia đình, nhóm bạn', 2, 1, NOW()),
('COMBO03', 'Hải Sản Tươi Ngon', 'medium', 499000, 3, 4, 'Combo hải sản với món hấp, món cuốn và lẩu.', 'Hải sản', 'Họp mặt, ăn uống cuối tuần', 3, 1, NOW()),
('COMBO04', 'Tiệc Nướng Việt', 'medium', 599000, 4, 5, 'Nhiều món nướng và món ăn kèm, phù hợp nhóm đông.', 'Tiệc nướng', 'Sinh nhật nhỏ, nhóm bạn, liên hoan', 4, 1, NOW()),
('COMBO05', 'Hải Sản Đại Tiệc', 'premium', 699000, 4, 5, 'Bữa tiệc hải sản đa dạng cách chế biến.', 'Hải sản cao cấp', 'Tiệc gia đình, họp mặt', 5, 1, NOW()),
('COMBO06', 'Đặc Sản Việt', 'premium', 799000, 5, 6, 'Kết hợp món ăn đặc trưng từ nhiều vùng miền Việt Nam.', 'Đặc sản vùng miền', 'Tiệc gia đình, tiếp khách thân mật', 6, 1, NOW()),
('COMBO07', 'Lẩu Thượng Hạng', 'premium', 899000, 5, 6, 'Nồi lẩu làm trung tâm, kết hợp thịt bò, hải sản và nấm.', 'Lẩu và hải sản', 'Họp mặt, liên hoan', 7, 1, NOW()),
('COMBO08', 'Yến Tiệc Sum Vầy', 'premium', 1090000, 6, 8, 'Thực đơn nhiều món, có khai vị, món chính và tráng miệng.', 'Tiệc gia đình cao cấp', 'Sinh nhật, tiệc gia đình, họp mặt đông người', 8, 1, NOW()),
('COMBO09', 'Hải Sản Hoàng Gia', 'vip', 1290000, 6, 8, 'Thực đơn hải sản cao cấp, đa dạng món nóng và món khai vị.', 'Tiệc hải sản VIP', 'Tiếp khách, sinh nhật, tiệc đặc biệt', 9, 1, NOW()),
('COMBO10', 'Tinh Hoa Ẩm Thực Việt', 'vip', 1590000, 8, 10, 'Tôn vinh nguyên liệu và món ăn Việt, kết hợp cách trình bày hiện đại.', 'Tiệc truyền thống cao cấp', 'Tiệc gia đình lớn, tiếp khách', 10, 1, NOW()),
('COMBO11', 'Đại Tiệc Thượng Lưu', 'vip', 2190000, 8, 10, 'Thực đơn cao cấp với hải sản, thịt và món khai vị.', 'Đại tiệc VIP', 'Tiệc doanh nghiệp, tiếp khách quan trọng', 11, 1, NOW()),
('COMBO12', 'Bàn Tiệc Đế Vương', 'vip', 2990000, 10, 12, 'Bàn tiệc dành cho dịp quan trọng, sử dụng nguyên liệu cao cấp. Giá hải sản có thể cập nhật theo thời điểm.', 'Tiệc đặc biệt siêu cao cấp', 'Tiệc VIP, sự kiện doanh nghiệp, tiếp khách đặc biệt', 12, 1, NOW())
ON CONFLICT (code) DO UPDATE SET name=EXCLUDED.name, segment=EXCLUDED.segment, price=EXCLUDED.price, min_people=EXCLUDED.min_people, max_people=EXCLUDED.max_people, description=EXCLUDED.description, style=EXCLUDED.style, occasion=EXCLUDED.occasion, sort_order=EXCLUDED.sort_order, is_active=1, updated_at=NOW();
DELETE FROM combo_items WHERE combo_id IN (SELECT id FROM combos WHERE code LIKE 'COMBO%');
INSERT INTO combo_items (combo_id, menu_item_id, item_name, quantity, note, sort_order)
SELECT c.id, m.id, v.item_name, v.quantity, v.note, v.sort_order
FROM (VALUES
('COMBO01', 'CV005', 'Thịt kho tàu', 1, NULL, 1),
('COMBO01', 'CV015', 'Cá bống kho tiêu', 1, NULL, 2),
('COMBO01', 'CV011', 'Canh cua rau đay', 1, NULL, 3),
('COMBO01', 'CV012', 'Rau muống xào tỏi', 1, NULL, 4),
('COMBO01', 'CV001', 'Cơm niêu', 1, NULL, 5),
('COMBO02', 'DC001', 'Gà nướng mật ong', 1, 'nửa con hoặc khẩu phần tương đương', 1),
('COMBO02', NULL, 'Gỏi xoài tôm khô', 1, NULL, 2),
('COMBO02', 'KV011', 'Khoai lang kén', 1, NULL, 3),
('COMBO02', NULL, 'Rau củ luộc', 1, NULL, 4),
('COMBO02', NULL, 'Cơm trắng', 1, NULL, 5),
('COMBO03', 'DC018', 'Lẩu Thái hải sản', 1, NULL, 1),
('COMBO03', 'DC012', 'Nghêu hấp sả', 1, NULL, 2),
('COMBO03', 'KV001', 'Gỏi cuốn tôm thịt', 1, NULL, 3),
('COMBO03', NULL, 'Rau và bún ăn kèm', 1, NULL, 4),
('COMBO04', 'DC005', 'Sườn nướng BBQ kiểu Việt', 1, NULL, 1),
('COMBO04', 'HT009', 'Cánh gà sốt mắm tỏi', 1, NULL, 2),
('COMBO04', 'HT007', 'Bò cuộn nấm kim châm', 1, NULL, 3),
('COMBO04', NULL, 'Salad rau củ', 1, NULL, 4),
('COMBO04', NULL, 'Cơm chiên hải sản', 1, NULL, 5),
('COMBO05', 'DC009', 'Tôm sú rang muối', 1, NULL, 1),
('COMBO05', 'DC010', 'Mực hấp gừng', 1, NULL, 2),
('COMBO05', 'DC013', 'Hàu nướng mỡ hành', 1, NULL, 3),
('COMBO05', 'DC018', 'Lẩu Thái hải sản', 1, NULL, 4),
('COMBO05', 'KV004', 'Gỏi ngó sen tôm thịt', 1, NULL, 5),
('COMBO06', 'DC002', 'Gà hấp lá chanh', 1, NULL, 1),
('COMBO06', 'DC003', 'Bò lúc lắc khoai tây', 1, NULL, 2),
('COMBO06', 'CV006', 'Cá kho tộ', 1, NULL, 3),
('COMBO06', 'KV002', 'Nem rán Hà Nội', 1, NULL, 4),
('COMBO06', 'CV010', 'Canh chua cá lóc', 1, NULL, 5),
('COMBO06', 'CV001', 'Cơm niêu', 1, NULL, 6),
('COMBO07', 'DC015', 'Lẩu riêu cua bắp bò', 1, NULL, 1),
('COMBO07', NULL, 'Tôm sú tươi', 1, NULL, 2),
('COMBO07', 'HT007', 'Bò cuộn nấm', 1, NULL, 3),
('COMBO07', 'DC010', 'Mực hấp gừng', 1, NULL, 4),
('COMBO07', NULL, 'Nấm tổng hợp', 1, NULL, 5),
('COMBO07', NULL, 'Rau và mì ăn kèm', 1, NULL, 6),
('COMBO08', 'DC001', 'Gà nướng mật ong', 1, 'nguyên con', 1),
('COMBO08', 'DC008', 'Cá hấp xì dầu', 1, NULL, 2),
('COMBO08', 'DC009', 'Tôm sú rang muối', 1, NULL, 3),
('COMBO08', 'DC005', 'Sườn nướng BBQ', 1, NULL, 4),
('COMBO08', 'KV004', 'Gỏi ngó sen', 1, NULL, 5),
('COMBO08', 'HT010', 'Cơm chiên hải sản lá sen', 1, NULL, 6),
('COMBO08', 'TM003', 'Chè khúc bạch', 1, NULL, 7),
('COMBO09', NULL, 'Tôm hùm nướng phô mai', 1, NULL, 1),
('COMBO09', NULL, 'Tôm sú hấp bia', 1, NULL, 2),
('COMBO09', 'DC013', 'Hàu nướng mỡ hành', 1, NULL, 3),
('COMBO09', 'DC008', 'Cá hấp xì dầu', 1, NULL, 4),
('COMBO09', NULL, 'Súp hải sản', 1, NULL, 5),
('COMBO09', NULL, 'Salad rong biển', 1, NULL, 6),
('COMBO09', 'TM009', 'Trái cây theo mùa', 1, NULL, 7),
('COMBO10', NULL, 'Gà Đông Tảo', 1, NULL, 1),
('COMBO10', 'HT003', 'Bò sốt tiêu đen', 1, NULL, 2),
('COMBO10', NULL, 'Cá lăng nướng riềng mẻ', 1, NULL, 3),
('COMBO10', 'DC009', 'Tôm sú rang muối', 1, NULL, 4),
('COMBO10', NULL, 'Nem công thức đặc biệt', 1, NULL, 5),
('COMBO10', 'DC015', 'Lẩu riêu cua bắp bò', 1, NULL, 6),
('COMBO10', 'TM003', 'Chè khúc bạch', 1, NULL, 7),
('COMBO11', NULL, 'Tôm hùm nướng bơ tỏi', 1, NULL, 1),
('COMBO11', NULL, 'Cua hấp', 1, NULL, 2),
('COMBO11', NULL, 'Cá tầm nướng', 1, NULL, 3),
('COMBO11', NULL, 'Bò áp chảo sốt tiêu', 1, NULL, 4),
('COMBO11', NULL, 'Súp bào ngư', 1, NULL, 5),
('COMBO11', NULL, 'Salad cao cấp', 1, NULL, 6),
('COMBO11', NULL, 'Trái cây và bánh tráng miệng', 1, NULL, 7),
('COMBO12', NULL, 'Tôm hùm hấp hoặc nướng', 1, NULL, 1),
('COMBO12', NULL, 'Cua hoàng đế theo thời giá', 1, NULL, 2),
('COMBO12', NULL, 'Bào ngư sốt dầu hào', 1, NULL, 3),
('COMBO12', NULL, 'Cá tầm hấp xì dầu', 1, NULL, 4),
('COMBO12', NULL, 'Bò Mỹ áp chảo', 1, NULL, 5),
('COMBO12', NULL, 'Lẩu hải sản đặc biệt', 1, NULL, 6),
('COMBO12', NULL, 'Tráng miệng cao cấp', 1, NULL, 7)
) AS v(code, item_code, item_name, quantity, note, sort_order)
JOIN combos c ON c.code = v.code
LEFT JOIN menu_items m ON m.code = v.item_code
;

-- Gộp CAT04/CAT05 vào CAT03 để thực đơn chỉ có một nhóm "Món chính".
UPDATE menu_items
SET category_id = 3
WHERE category_id IN (3, 4, 5);

DELETE FROM menu_categories
WHERE id IN (4, 5);
