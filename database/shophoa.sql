-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 05, 2025 at 08:10 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shophoa`
--

-- --------------------------------------------------------

--
-- Table structure for table `chi_tiet_hoa_don`
--

CREATE TABLE `chi_tiet_hoa_don` (
  `id` int(11) NOT NULL,
  `MaHoa` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `ma_hoa_don` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='chi_tiet_hoa_don';

--
-- Dumping data for table `chi_tiet_hoa_don`
--

INSERT INTO `chi_tiet_hoa_don` (`id`, `MaHoa`, `so_luong`, `ma_hoa_don`) VALUES
(1, 79, 1, 1),
(2, 13, 1, 2),
(3, 14, 1, 3),
(4, 17, 1, 4),
(5, 17, 1, 5),
(6, 17, 1, 6),
(7, 17, 1, 7),
(8, 18, 1, 8),
(9, 15, 1, 10),
(10, 18, 1, 11),
(11, 19, 1, 12),
(12, 14, 1, 13),
(13, 14, 1, 14),
(14, 78, 1, 15),
(15, 78, 1, 16),
(16, 78, 1, 17),
(17, 78, 1, 18),
(18, 78, 1, 19),
(19, 78, 1, 20),
(20, 74, 1, 24),
(21, 15, 1, 25),
(22, 15, 1, 26),
(23, 15, 1, 27),
(24, 15, 1, 28),
(25, 15, 1, 29),
(26, 15, 1, 30),
(27, 14, 1, 32),
(28, 14, 1, 33),
(29, 79, 1, 34),
(30, 78, 1, 35),
(31, 15, 1, 37),
(32, 13, 1, 38),
(33, 13, 1, 39),
(34, 14, 1, 40),
(35, 13, 1, 42),
(36, 13, 1, 43),
(37, 13, 1, 44),
(38, 13, 1, 45),
(39, 13, 1, 46),
(40, 66, 1, 47),
(41, 75, 1, 48),
(42, 18, 1, 49),
(43, 13, 1, 50),
(44, 76, 1, 51),
(45, 75, 1, 51),
(46, 72, 1, 52),
(47, 71, 1, 53);

-- --------------------------------------------------------

--
-- Table structure for table `gio_hang`
--

CREATE TABLE `gio_hang` (
  `id` int(11) NOT NULL,
  `ma_khach_hang` int(11) NOT NULL,
  `ma_hoa` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL DEFAULT 1,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hoa`
--

CREATE TABLE `hoa` (
  `MaHoa` int(11) NOT NULL,
  `TenHoa` varchar(50) NOT NULL,
  `TenHoa_URL` varchar(250) NOT NULL,
  `Gia` double NOT NULL,
  `GiaKhuyenMai` double NOT NULL DEFAULT 200000,
  `ThanhPhan` varchar(100) NOT NULL,
  `NoiDung` mediumtext NOT NULL,
  `Hinh` varchar(50) NOT NULL,
  `MaLoai` int(11) NOT NULL,
  `ThoiGian` date DEFAULT NULL,
  `SoLuongSP` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `hoa`
--

INSERT INTO `hoa` (`MaHoa`, `TenHoa`, `TenHoa_URL`, `Gia`, `GiaKhuyenMai`, `ThanhPhan`, `NoiDung`, `Hinh`, `MaLoai`, `ThoiGian`, `SoLuongSP`) VALUES
(13, 'Thanh khiết', 'thanh-khiet', 650000, 550000, 'Hoa hồng Ecuador màu xanh bơ, Thạch thảo trắng, Hoa cẩm chướng Nhật (Green Wicky), Lá phụ', 'Màu xanh lá chính là màu tự nhiên nên luôn gợi cho người ta cảm giác gần gũi, tự nhiên. Nó cho tượng trưng cho sự phát triển, hòa thuận, tươi mát màu mỡ. Màu xanh còn thể hiện sự hi vọng, chống chọi mọi khó khăn.', '6886fcdd272bd.jpg', 2, '2025-08-05', 24),
(14, 'Tuổi thanh xuân', 'tuoi-thanh-xuan', 350000, 320000, 'Hoa hồng đỏ, Hoa hồng cam, Hoa phi yến,', 'Được thiết kế từ hoa hồng, phi yến, mẫu hoa gợi lên nét ngọt ngào và dịu dàng của người con gái. \"Tuổi thanh xuân\" sẽ là món quà tuyệt vời cùng thông điệp an lành, hạnh phúc cho những người bạn gái của bạn.', 'hoa_hop_2.jpg', 2, '2025-08-05', 6),
(15, 'Lúc mới yêu', 'luc-moi-yeu', 310000, 270000, 'Hoa hồng đỏ vui tươi', 'Đơn giản, tinh tế và cổ điển là những gì có thể nhận xét về mẫu hoa này. Hoa hồng đỏ và hộp gỗ thông chính là sự kết hợp hoàn hảo, không bao giờ lỗi mốt. Nếu bạn đang tìm một món quà bất ngờ dành tặng cho những người thân yêu của mình, chọn ngay \"Lúc mới yêu\" nhé!', 'hoa_hop_3.jpg', 2, '2025-08-05', 14),
(16, 'Thầm mong', 'tham-mong', 270000, 0, 'Hoa hồng kem, Hoa hồng đỏ, Hoa Salem tím', 'Nhẹ nhàng và tao nhã, \"Thầm mong\" như một điều ước cho những điều an lành, hạnh phúc và may mắn cho người nhận.', 'hoa_hop_4.jpg', 2, '2025-08-05', 19),
(17, 'Đong đầy', 'dong-day', 450000, 350000, 'Hoa hồng đỏ, Hoa hồng kem, Hoa tú cầu', 'Với sự kết hợp tinh tế của hoa hồng và tú cầu, hộp hoa mang thông điệp sum họp, đong đầy, vươn lên tầm cao mới, thích hợp để tạng dịp chúc mừng, tặng người thân..', 'hoa_hop_5.jpg', 2, '2025-08-05', 14),
(18, 'Đại dương xanh', 'dai-duong-xanh', 400000, 330000, 'Hoa hồng đỏ, Hoa tú cầu, Hoa cẩm chướng, Hoa cúc trắng, Các loại hoa phụ khác', 'Mang theo nguồn cảm hứng từ đại dương xanh thẳm, mẫu hoa \"Đại dương xanh\" là sự kết hợp độc đáo giữa tú cầu và hoa cẩm chướng Nhật xanh mướt cùng hoa hồng và cúc trắng tinh khôi. Tông màu xanh trắng này gợi lên sự thanh lịch, tươi mát và chắc chắn sẽ mang lại nhiều niềm vui cho người nhận.', 'hoa_hop_6.jpg', 2, '2025-08-05', 7),
(19, 'Mùa yêu đầu', 'mua-yeu-dau', 260000, 0, 'Hoa hồng đỏ, Hoa hồng da', 'Hộp hoa với sự kết hợp khéo léo của hai màu hoa hồng mang đến hình ảnh của một bản tình ca lãng mạn, ngọt ngào. Mẫu hoa như món quà bất ngờ cùng thông điệp \"Anh nhớ em rất nhiều\".', 'hoahoa_hop_7.jpg', 2, '2025-08-05', 18),
(20, 'May mắn', 'may-man', 400000, 300000, 'Sen đá, Hoa hướng dương, Hoa hồng, Các loại hoa phụ', 'Được thiết kế với tông kết hợp, mẫu hoa gồm hoa hướng dương và sen đá mang đến thông điệp về một tình yêu bền vững, trọn đời. Ngoài ra còn có ý nghĩa mang lại tài lộc, may mắn cho gia đình. Đây sẽ là món quà tuyệt vời dành tặng những người thân yêu của bạn.', 'hoa_hop_8.jpg', 2, '2025-08-05', 17),
(21, 'Giọt nắng hồng', 'giot-nang-hong', 300000, 230000, 'Hoa hồng, Hoa phi yến, Cẩm chướng Nhật (Green Wicky), Các loại hoa phụ', 'Nhẹ nhàng và ngọt ngào như một giọt nắng ban mai, mẫu hoa mang đến một cảm giác yên bình, đáng yêu và dịu mắt đến không ngờ. Thiết kế đơn giản chỉ với 2 loại hoa nhưng \"Giọt nắng hồng\" vẫn nổi bật và dễ dàng chiều lòng những người yêu hoa.', 'hoa_hop_9.jpg', 2, '2025-08-05', 18),
(23, 'Giấc mơ hoa', 'giac-mo-hoa', 400000, 330000, 'Hoa hồng, Hoa ly mini, Hoa cúc tím, Hoa cúc Calimero, Hoa phụ khác', 'Với sự kết hợp tinh tế nhiều loại hoa mang sắc màu thanh nhã mang lại một cảm gác bình yên. \"Giấc mơ hoa\" như một điều ước cho những điều an lành, hạnh phúc và may mắn cho người nhận.', 'hoa_hop_11.jpg', 2, '2025-08-05', 20),
(24, 'Season\'s love', 'season\'s-love', 380000, 280000, 'Hoa hồng, Hoa tú cầu, Hoa thạch thảo tím, Hoa cúc tím', 'Hộp hoa \"Season\'s love\" được thiết kế với hoa hồng đỏ chủ đạo và mang màu sắc tươi sáng, ngọt ngào. Đúng như tên gọi, mẫu hoa tựa như lời yêu thương gửi đến người thân, gia đình và bạn bè. Khởi đầu một mùa xuân mới với thông điệp yêu thương này bạn nhé!', 'hoa_hop_12.jpg', 2, '2025-08-05', 20),
(25, 'Hương mùa xuân', 'huong-mua-xuan', 550000, 400000, 'Hoa phi yến, Hoa cẩm chướng, Hoa thược dược', 'Giỏ hoa mang một vẻ đẹp rạng rỡ, tươi mới qua sự kết hợp đa dạng của các loại hoa như hoa phi yến, cẩm chướng, cúc hồng. Sự sắp xếp tự nhiên và hài hòa của giỏ hoa mang lại cảm giác như mùa xuân đã về đến. Hãy để \"Hương mùa xuân\" thổi một làn gió mới đến cho những người thân yêu quanh bạn nhé.', 'hoa_gio_1.jpg', 3, '2025-08-05', 25),
(26, 'Chốn mộng mơ', 'chon-mong-mo', 400000, 330000, 'Hoa hồng leo, Giỏ tre', 'Người ấy của bạn chắc chắn sẽ không khỏi động lòng khi nhìn thấy giỏ hoa xinh đẹp này trước cửa nhà! Được thiết kế trên nền hoa hồng da cùng hồng đỏ rực rỡ, chắc hẳn đây là cách tuyệt vời nhất để bày tỏ thành ý của bạn đến người đặc biệt rồ', 'hoa_gio_2.jpg', 3, '2025-08-05', 29),
(27, 'Sáng tinh mơ', 'sang-tinh-mo', 450000, 320000, 'Hoa hồng trắng, Hoa tú cầu', 'Lẵng hoa Sáng Tinh Mơ với tổng màu trắng tinh khiết, xen lẫn hoa baby. Một món quà nhẹ nhàng, lãng mạn và ngọt ngào.', 'hoa_gio_3.jpg', 3, '2025-08-05', 26),
(28, 'Qua miền lãng du', 'qua-mien-lang-du', 450000, 310000, 'Hoa hồng, Hoa cẩm chướng, Hoa cúc mini, Các loại hoa lá phụ khác', 'Rong ruổi giữa đất trời, tìm đến những vùng đất mới, khám phá vạn vật chắc hẳn là mơ ước của rất nhiều người. “Qua miền lãng du” là một mẫu hoa gồm nhiều loại hoa khác nhau, lối sắp xếp tạo nên một tổng thể đa dạng nhưng cũng thật tự nhiên. Có lẽ vì thế, “Qua miền lãng du” chính là món quà dành tặng ý nghĩa dành cho những tâm hồn yêu tự do, tha thiết được tung hoàng khắp chốn nhân gian.', 'hoa_gio_4.jpg', 3, '2025-08-05', 10),
(29, 'Classic', 'classic', 460000, 0, '50 đóa hoa hồng đỏ, Hoa baby', 'Giỏ hoa The Classic, hay còn gọi là Cổ điển, được thiết kế từ 50 bông hồng đỏ kết hợp hoa baby trong giỏ mây sang trọng đem đến một vẻ đẹp của sự đơn giản, hoải cổ và quý phái.', 'hoa_gio_5.jpg', 3, '2025-08-05', 2),
(30, 'Tinh tế', 'tinh-te', 550000, 430000, 'Hoa hồng đỏ, Hoa ly, Hoa baby', 'Sự kết hợp của hoa hồng, hoa ly với một chút nhẹ nhàng của hoa baby rất hài hoa tinh tế. Giỏ hoa thích hợp tặng thầy cô, người thân, các dịp lễ..', 'hoa_gio_6.jpg', 3, '2025-08-05', 22),
(31, 'Nhiệt huyết 1', 'nhiet-huyet', 800000, 610000, 'Hoa địa lan, Hoa hồng môn, Hoa cúc, Hoa hồng, Hoa lan mokara, Hoa cát tường, Các loại hoa phụ', 'Giỏ hoa \"Nhiệt huyết\" được thiết kế với nhiều màu sắc. Như một lời chúc ngày mới tràn đầy năng lượng và sáng tạo. \"Nhiệt huyết\" khoác thêm trên mình một hi vọng về sự thành công. Hãy dành tặng \"Nhiệt huyết 2\" cho bạn bè, người thân, đồng nghiệp, đối tác ...', 'hoa_gio_7.jpg', 3, '2025-08-05', 2),
(32, 'Nhiệt huyết 2', 'nhiet-huyet-2', 850000, 750000, 'Hoa ly, Hoa lan hồ điệp, Hoa địa lan, Hoa hồng môn, Hoa tú cầu, Hoa cát tường', 'Giỏ hoa \"Nhiệt huyết\" được thiết kế với nhiều màu sắc. Như một lời chúc ngày mới tràn đầy năng lượng và sáng tạo. \"Nhiệt huyết\" khoác thêm trên mình một hi vọng về sự thành công. Hãy dành tặng \"Nhiệt huyết 2\" cho bạn bè, người thân, đồng nghiệp, đối tác ...', 'hoa_gio_8.jpg', 3, '2025-08-05', 21),
(33, 'Nắng ban mai', 'nang-ban-mai', 450000, 240000, 'Hoa cúc đại, Hoa đồng tiền, Hoa cúc mini', 'Như tia nắng ban mai mai rọi vào phòng lúc sáng sớm, giỏ hoa mang nét đẹp rất duyên, rất ngọt ngào. \"Nắng ban mai\" thích hợp để dành tăng sinh nhật, kỉ niệm.. cho những cô gái dịu dàng và vẫn thường mơ mộng.', 'hoa_gio_9.jpg', 3, '2016-07-27', 20),
(34, 'My Dear', 'my-dear', 500000, 390000, 'Hoa cát tường nhiều màu, Hoa tú cầu', 'My Dear là giỏ hoa cát tường nhiều màu kết hợp với hoa tú cầu nhẹ nhàng, tươi mát. \"My dear\" là mẫu hoa thích hợp để bạn gửi đến mẹ, chị gái bởi vẻ đẹp mộc mạc, bình dị.', 'hoa_gio_10.jpg', 3, '2016-07-27', 19),
(35, 'Đón xuân', 'don-xuan', 550000, 370000, 'Hoa hồng, Hoa cúc,Hoa thạch thảo tím,Hoa cẩm chướng, Các loại hoa phụ khác', 'Giỏ hoa với nhiều loại hoa có tông màu tươi sáng như thể \"Mùa xuân đến trăm hoa đua nhau khoe sắc\". \"Đón xuân\" mang đến sự vui tươi, sôi nổi... đó chính là nụ cười và có lẽ chỉ có nụ cười mới mang nhiều vẻ đẹp như vậy. Thích hợp tặng sinh nhật, bạn bè, người yêu...', 'hoa_gio_11.jpg', 3, '2016-07-27', 19),
(36, 'Đắm say', 'dam-say', 600000, 520000, 'Hoa hồng đỏ, Hoa hồng trắng, Hoa salem trắng', 'Sắc đỏ nồng nàn và quyến rũ của những bông hồng sasa này chắc chắn sẽ đem đến cho người nhận cảm giác về một tình yêu đầy lãng mạn, ngọt ngào. Còn chần chờ gì nữa mà không cùng \"Đắm say\" thể hiện tình yêu của bạn. Hãy chọn \"Đắm say\" trong những dịp như sinh nhật, chúc mừng, giáng sinh, cầu hôn hay thậm chí chẳng vì một ngày đặc biệt nào cả. Chỉ đơn giản là thể hiện tình yêu mà thôi.', 'hoa_gio_12.jpg', 3, '2016-06-12', 20),
(37, 'Luxury queen', 'luxury-queen', 1000000, 800000, 'Hoa lan hồ điệp trắng, hồng', 'Sự kết hợp giữa những cành lan hồ điệp sẽ mang đến cho cô dâu nét đẹp dịu dàng mà quý phái.', 'hoa_cuoi_1.jpg', 6, '2016-06-08', 20),
(38, 'Love Paradise', 'love-paradise', 450000, 320000, 'Hoa hồng trắng, Hoa chuỗi ngọc', 'Không quá rực rỡ nhưng cũng đủ để làm cô dâu trở nên nổi bật và rạng rỡ biết bao. Sắc trắng tinh khôi của hoa hồng trắng kết hợp với màu đỏ của chuỗi ngọc như thể hiện một tình yêu đầy lãng mạn, tinh khôi những và cũng tràn đầy nồng nhiệt.', 'hoa_cuoi_2.jpg', 6, '2016-07-27', 19),
(39, 'Dáng ngọc', 'dang-ngoc', 450000, 240000, 'Hoa đồng tiền, Hoa baby, Hoa cẩm chướng', '\"Dáng ngọc\" dành cho những cô dâu thích sự nhẹ nhàng trong sáng nhưng tràn vị ngọt ngào trong tình yêu', 'hoa_cuoi_3.jpg', 6, '2016-06-09', 20),
(40, 'Love is color', 'love-is-color', 500000, 260000, 'Hoa hồng nhiều màu', 'Bó hoa cưới kết hợp nhiều màu sắc của hoa hồng theo gam màu pastel làm cho cô dâu thêm phần sang trọng và rạng rỡ trong ngày cưới.', 'hoa_cuoi_4.jpg', 6, '2016-07-27', 20),
(41, 'Fresh girl', 'fresh-girl', 450000, 270000, 'Hoa hoàng anh, Hoa hồng, Hoa địa lan', 'Bó hoa mang đến vẻ đẹp trong lành thuần khiết như chính tên gọi của nó. \"Fresh girl\" sẽ mang đến cảm giác tự tin cho cô dâu trong ngày trọng đại.', 'hoa_cuoi_5.jpg', 6, '2016-07-27', 19),
(42, 'Purple Tulip', 'purple-tulip', 500000, 280000, '30 đóa hoa Tulip tím', 'Bó hoa tuy đơn giản nhưng khoác lên mình sự sang trọng quý phái. Bó hoa cưới này chắc chắn là sự lựa chọn tuyệt vời cho các cô dâu nhân ngày trọng đại.', 'hoa_cuoi_6.jpg', 6, '2016-07-27', 19),
(43, 'Tinh khôi', 'tinh-khoi', 600000, 390000, 'Hoa hồng trắng, Hoa hồng môn trắng, Hoa cẩm chướng Nhật (Green Wicky)', '\"Tinh khôi\" là mẫu hoa độc đáo, khác lạ dành cho cô dâu. Với tông màu trắng thuần khiết sẽ làm cho cô dâu y hệt như nàng công chúa bước ra từ cổ tích bên chàng hoàng tử ngọt ngào, say đắm.', 'hoa_cuoi_7.jpg', 6, '2016-07-27', 20),
(44, 'Đẳng cấp', 'dang-cap', 700000, 580000, 'Hoa mẫu đơn nhiều màu', 'Sắc rực rỡ của hoa mẫu đơn chắc chắn làm cho cô dâu thêm phần nổi bật trong ngày cưới. Hoa mẫu đơn mang sức hấp dẫn nồng nàn, thể hiện vẻ đẹp, sức quyến rũ của tình yêu. Ngoài ra bó hoa mẫu đơn còn làm cho cô dâu trở nên đẳng cấp và sang trọng.', 'hoa_cuoi_8.jpg', 6, '2016-07-27', 20),
(45, 'Fresh love', 'fresh-love', 700000, 540000, 'Hoa hồng trắng, Hoa hồng xanh, Sen đá, Các loại hoa lá phụ khác', 'Một bó hoa cưới thể hiện chính tình yêu ngọt ngào nhưng cũng đầy màu sắc của những cung bậc tình cảm giữa cô dâu- chú rể. Và cả niềm hi vọng về một tương lai phía trước đầy hạnh phúc.', 'hoa_cuoi_9.jpg', 6, '2016-07-27', 20),
(46, 'My love', 'my-love', 600000, 350000, 'Hoa hồng, Hoa lan, Các loại hoa phụ', 'Bó hoa cưới đơn giản nhưng cũng không kém phần sang trọng với tông màu trắng- tím. Như chính tình yêu lãng mạn và đầy thủy chung của cô dâu - chú rể.', 'hoa_cuoi_10.jpg', 6, '2016-07-27', 16),
(47, 'I\'m your', 'i\'m-your', 600000, 520000, 'Hoa hồng, Hoa mẫu đơn, Hoa baby', '\"I\'m your\" là mẫu hoa độc đáo, khác lạ dành cho cô dâu. Với thông điệp đơn giản, chân thành \"Em luôn đặc biệt, em là chính em và em là của anh\", \"I\'m your\" dành cho những bạn yêu thích sự mới lạ, độc đáo nhưng vẫn đơn giản và đẹp.', 'hoa_cuoi_11.jpg', 6, '2016-07-27', 20),
(48, 'Lavender - Rose', 'lavender- rose', 650000, 420000, 'Hoa lavender, Hoa hồng, Các loại hoa lá phụ', 'Bó hoa cưới mang sắc tím như chính tình yêu lãng mạn, thủy chung của cô dâu chú rể. Cùng với hoa lavender với vẻ đẹp hoang sơ mới mẻ, mang đến hương thơm nhẹ nhàng phảng phất tạo một cảm giác khó quên.', 'hoa_cuoi_12.jpg', 6, '2016-07-27', 20),
(49, 'Giã biệt', 'gia-biet', 1200000, 1000000, 'Hoa ly trắng, Hoa cúc trắng, Hoa hồng, Hoa cẩm chướng Nhật (Green Wicky)', 'Trong cuộc sống chúng ta mất bất cứ thứ gì chúng ta cũng có thể có lại được , nhưng khi chúng ta mất vĩnh viễn một người thân hay một người bạn chúng ta không bao giờ tìm lại được. Với vòng hoa chia buồn Giã Biệt được kết từ hoa Cúc, hoa ly và các phụ liệu khác. Chúng tôi sẽ thay mặt bạn đưa tiễn họ và chia sẽ cùng gia đình họ.', 'hoa_chia_buon_1.jpg', 4, '2016-05-31', 20),
(50, 'Thương nhớ', 'thuong-nho', 1100000, 1000000, 'Hoa ly, Hoa cúc nhiều màu, Hoa tú cầu xanh, Các loại hoa lá phụ khác', 'Bạn bè, người thân ra đi luôn để lại nỗi buồn và nhung nhớ khôn nguôi trong tâm trí mỗi người. Trong giây phút chia cách đau thương, từng kỷ niệm được hồi tưởng như một cuốn phim chiếu chậm, tràn ngập những niềm vui, nỗi buồn cũng như tiếc nuối. Kệ hoa “Thương nhớ” chất chứa nỗi niềm riêng của người ở lại giành cho người đã khuất, những nỗi niềm giờ đây đã không biết tỏ cùng ai.', 'hoa_chia_buon_2.jpg', 4, '2016-07-27', 20),
(51, 'Miền an lạc', 'niem-an-lac', 1200000, 1000000, 'Hoa ly, Hoa cúc tím, Hoa cúc trắng, Hoa tú cầu', 'Rũ bỏ những muộn phiền, trần ai của cuộc sống, để lòng thanh thản tiến vào hư vô là ý nghĩa của kệ hoa chia buồn “Miền An Lạc”. “Miền An Lạc” thể hiện lòng thành kính của những người ở lại đối với người đã ra đi, nguyện cầu ai rồi cũng đến được bến bờ bình yên.', 'hoa_chia_buon_3.jpg', 4, '2016-07-27', 20),
(52, 'Thành kính phân ưu', 'thanh-kinh-phan-uu', 900000, 750000, 'Hoa cúc trắng, Hoa ly trắng, Hoa tú cầu, Hoa mini trắng, Các loại lá phụ', 'Thành Kính Phân Ưu 1 gồm có hoa Cúc Trắng, hoa Ly Trắng, môn xanh và cẩm tú cầu. Thích hợp để tặng chia buồn.', 'hoa_chia_buon_4.jpg', 4, '2016-07-27', 20),
(53, 'Hạ trắng', 'ha-trang', 950000, 800000, 'Hoa ly trắng, Hoa hồng môn, Hoa cúc trắng, Hoa hồng, Các loại lá phụ', 'Trong cuộc sống chúng ta mất bất cứ thứ gì chúng ta cũng có thể có lại được , nhưng khi chúng ta mất vĩnh viễn một người thân hay một người bạn chúng ta không bao giờ tìm lại được. Với vòng hoa chia buồn \"Hạ trắng\" chúng tôi sẽ thay mặt bạn đưa tiễn họ và chia sẻ cùng gia đình họ.', 'hoa_chia_buon_5.jpg', 4, '2016-07-27', 20),
(54, 'Nốt trầm', 'not-tram', 1100000, 1000000, 'Hoa ly trắng, Hoa cúc trắng, lan hồ điệp trắng, Hoa cúc tím', 'Có người từng ví mỗi cuộc đời tựa như một bản nhạc với đầy đủ cung bậc thăng trầm. Ứng với những khoảnh khắc tươi vui là những giai điệu rộn ràng và ngược lại, đối với những đớn đau, mất mát thì người ta chỉ có thể cảm nhận sự buồn bã, trầm mặc. Kệ hoa “Nốt trầm” gửi gắm niềm tiếc thương của người ở lại đối với người đã đi xa, cảm tạ vì đã xuất hiện và là một phần cuộc sống của nhau, cùng nhau tạo nên bản nhạc ý nghĩa của cuộc đời.', 'hoa_chia_buon_6.jpg', 4, '2016-07-27', 20),
(55, 'Tôn kính', 'ton-kinh', 650000, 500000, 'Hoa lan tím, Hoa ly, Các loại lá phụ khác ', 'Trong cuộc sống chúng ta mất bất cứ thứ gì chúng ta cũng có thể có lại được, nhưng khi chúng ta mất vĩnh viễn một người thân hay một người bạn chúng ta không bao giờ tìm lại được. Với vòng hoa chia buồn Tôn Kính được kết từ hoa Ly Hồng, hoa Lan Tím và các phụ liệu khác chúng tôi sẽ thay mặt bạn đưa tiễn họ và chia sẻ cùng gia đình họ.', 'hoa_chia_buon_7.jpg', 4, '2016-07-27', 20),
(56, 'Luyến tiếc', 'luyen-tiec', 800000, 540000, 'Hoa hồng môn, Hoa ly trắng, Hoa cúc trắng, Hoa hồng xanh, Hoa tú cầu, Các loại hoa lá phụ khác', 'Trong cuộc sống chúng ta mất bất cứ thứ gì chúng ta cũng có thể có lại được, nhưng khi chúng ta mất vĩnh viễn một người thân hay một người bạn chúng ta không bao giờ tìm lại được. Với vòng hoa chia buồn Luyến Tiếc được kết từ hoa ly trắng, cúc trắng, hồng môn xanh và các phụ liệu khác. chúng tôi sẽ thay mặt bạn đưa tiễn họ và chia sẽ cùng gia đình họ.', 'hoa_chia_buon_8.jpg', 4, '2016-07-27', 10),
(57, 'Cõi mơ', 'coi-mo', 1000000, 800000, 'Hoa hồng vàng, Hoa hồng trắng, Hoa cúc tím, Hoa hồng tím, Các loại hoa lá phụ khác', 'Trong cuộc sống chúng ta mất bất cứ thứ gì chúng ta cũng có thể có lại được , nhưng khi chúng ta mất vĩnh viễn một người thân hay một người bạn chúng ta không bao giờ tìm lại được. Với vòng hoa chia buồn Cõi Mơ được kết từ hoa Hồng, hoa Cúc nhiều màu, và các phụ liệu khác chúng tôi sẽ thay mặt bạn đưa tiễn họ và chia sẻ cùng gia đình họ.', 'hoa_chia_buon_9.jpg', 4, '2016-06-17', 20),
(58, 'Vĩnh biệt', 'vinh-biet', 1100000, 1000000, 'Hoa lan hồ điệp trắng, Hoa hồng trắng, Hoa cúc trắng', 'Trong cuộc sống chúng ta mất bất cứ thứ gì chúng ta cũng có thể có lại được , nhưng khi chúng ta mất vĩnh viễn một người thân hay một người bạn chúng ta không bao giờ tìm lại được. Với vòng hoa chia buồn Vĩnh biệt 1 được kết từ hoa Cúc Trắng, Lan hồ điệp Trắng, Hồng Trắng và các phụ liệu khác chúng tôi sẽ thay mặt bạn đưa tiễn họ và chia sẻ cùng gia đình họ.', 'hoa_chia_buon_10.jpg', 4, '2016-07-27', 20),
(59, 'Hạc trắng', 'hac-trang', 700000, 620000, 'Hoa hồng trắng, Hoa lan trắng, Các loại lá phụ', 'Trong cuộc sống chúng ta mất bất cứ thứ gì chúng ta cũng có thể có lại được, nhưng khi chúng ta mất vĩnh viễn một người thân hay một người bạn chúng ta không bao giờ tìm lại được. Với kệ hoa chia buồn Hạc Trắng được kết từ hoa Lan, Hồng trắng trên kệ gỗ và các phụ liệu khác chúng tôi sẽ thay mặt bạn đưa tiễn họ và chia sẻ cùng gia đình họ.', 'hoa_chia_buon_11.jpg', 4, '2016-07-27', 20),
(60, 'Vĩnh cửu', 'vinh-cuu', 750000, 660000, 'Hoa lan trắng, Hoa lan tím, Các loại lá phụ', 'Trong cuộc sống chúng ta mất bất cứ thứ gì chúng ta cũng có thể có lại được, nhưng khi chúng ta mất vĩnh viễn một người thân hay một người bạn chúng ta không bao giờ tìm lại được. Với kệ hoa chia buồn Vĩnh cửu được kết từ hoa lan trắng, lan tím, và các phụ liệu khác chúng tôi sẽ thay mặt bạn đưa tiễn họ và chia sẻ cùng gia đình họ.', 'hoa_chia_buon_12.jpg', 4, '2016-07-27', 20),
(61, 'Bách chiến bách thắng', 'bach-chien-bach-thang', 2100000, 2000000, 'Hoa địa lan, Hoa lan hồ điệp, Hoa lan vũ nữ, Các loại hoa lá phụ khác', 'Kệ hoa khai trương kết hợp hài hòa giữa các loại hoa lan với màu sắc thanh lịch. Kệ hoa mang ý nghĩa tốt đẹp bới sắc màu ấy là biểu tượng của thành công, hợp tác thuận lợi. Thích hợp tặng dịp khai trương công ty, cửa hàng, văn phòng..', 'hoa_chuc_mung_1.jpg', 4, '2016-07-27', 20),
(62, 'Phát triển bền vững', 'phat-trien-ben-vung', 2100000, 2000000, 'Hoa tú cầu, Hoa hồng, Hoa cúc mini, Hoa thủy tiên Nhật, Các loại hoa phụ khác', 'Kệ hoa kết hợp nhiều màu sắc rất bắt mắt và không kém phần sang trọng. Kệ hoa là lời chúc mừng tốt đẹp nhất gửi đến đối tác, khách hàng, bạn bè nhân ngày kỉ niệm thành lập, khai trương công ti, văn phòng, nhà hàng...', 'hoa_chuc_mung_2.jpg', 4, '2016-07-27', 20),
(63, 'Thịnh vượng', 'thinh-vuong', 1300000, 1200000, 'Hoa lan mokara 3 tầng, Các loại lá phụ', 'Chọn tông vàng làm màu sắc chủ đạo, kệ hoa sử dụng hoa lan mokara mang đến vẻ đẹp thanh nhã. Màu sắc ôn hòa của kệ hoa kết hợp thiết kế 3 tầng sẽ khiến không gian của bạn thêm phần sang trọng. Kệ hoa thích hợp tặng bạn bè, khách hàng, đối tác nhân dịp khai trương', 'hoa_chuc_mung_3.jpg', 4, '2016-05-30', 20),
(64, 'Phát tài - Phát lộc', 'phat-tai-phat-loc', 800000, 570000, 'Hoa hồng môn đỏ, Hoa ly, Hoa lan mokara, Hoa hồng đỏ, Hoa thiên điểu, Các loại lá phụ', 'Những đóa hoa tươi màu đỏ bắt mắt được cắm theo phong cách sóng đôi sẽ trở thành món quà nổi bật của bạn. Lẵng hoa được thiết kế với hoa hồng đỏ, hồng môn đỏ kết hợp hoa ly, hoa lan vàng biểu trưng cho sự phát tài, phát lộc. Hoa dành cho khai trương nhà hàng, công ti với thông điệp chúc đối tác ngày càng vươn xa.', 'hoa_chuc_mung_4.jpg', 4, '2016-07-27', 20),
(65, 'Niềm tin', 'niem-tin', 600000, 470000, 'Hoa thiên điểu, Hoa hồng, Hoa tú cầu, Hoa hoàng anh, Các loại lá phụ', 'Trong những dịp khai trương, chúc mừng, giỏ hoa này sẽ là lựa chọn dành cho bạn. Mang vẻ đẹp tươi sáng và nét lịch sự, giỏ hoa là sự kết hợp giữa hoa tú cầu, hoa hồng xanh và hoa thiên điểu.', 'hoa_binh_1.jpg', 5, '2016-06-10', 16),
(66, 'Rạng rỡ', 'rang-ro', 650000, 560000, 'Hoa hồng vàng, Hoa hướng dương, Hoa baby, Hoa cẩm chướng Nhật, Các loại lá phụ', '\"Rạng rỡ\" là một món quà thích hợp tặng người thân, những người mà bạn quí trọng. Bình hoa là sự kết hợp những bông hoa hướng dương vàng rực, hoa hồng duyên dáng trên nền hoa baby mỏng manh. Bình hoa thể hiện sự trân trọng, niềm tự hào mà bạn muốn gửi tới người nhận.', 'hoa_binh_2.jpg', 5, '2016-06-03', 17),
(67, 'Gắn kết yêu thương', 'gan-ket-yeu-thuong', 650000, 570000, 'Hoa hồng da, Hoa hồng đỏ, Hoa tú cầu, Hoa baby', 'Gắn Kết Yêu Thương gồm hoa hoa hồng nhiều màu kết hơp cùng các loại lá phụ cao cấp. Những sắc màu tươi tắn, trẻ trung, đáng yêu và đầy cá tính của hai trái tim trẻ nguyện sánh bước và gắn kết cùng nhau trên con đường đời. Thích hợp để tặng chúc sức khỏe, kỉ niệm,..', 'hoa_binh_3.jpg', 5, '2016-06-10', 20),
(68, 'Dịu dàng', 'diu-dang', 680000, 540000, 'Hoa hồng, Hoa cát tường tím, Hoa cúc tím, Hoa baby, Các loại hoa lá phụ', 'Được thiết kế với tông màu hồng tím, bình hoa Dịu dàng mang lại một vẻ đẹp dịu dàng, ngọt ngào và không kém phần lãng mạn. Những hoa cát tường tím điểm xuyết trên nền hoa hồng kết hợp đồng cúc, baby. Một bình hoa thế này sẽ là món quà tuyệt vời để chúc người luôn hạnh phúc và ngập tràn tình yêu', 'hoa_binh_4.jpg', 5, '2016-06-05', 20),
(69, 'Sum họp', 'sum-hop', 700000, 530000, 'Hoa hồng đỏ, Hoa cát tường tím, Hoa sen đá, Các loai hoa phụ khác', '\"Một chiều thênh thang,về nơi con sóng tràn Nơi đây bình yên một màu xanh gió trong lành...\". Bình hoa như nhắn gửi yêu thương đến hạnh phúc gia đình, sự sum họp quây quần bên nhau.', 'hoa_binh_5.jpg', 5, '2016-05-28', 8),
(70, 'Tia nắng ban mai', 'tia-nang-ban-mai', 450000, 0, 'Hoa thiên điểu, Hoa lan mokara, Hoa hướng dương, Hoa hồng, Hoa cúc xanh', 'Rực rỡ và ấm áp như những tia nắng ban mai, mẫu hoa được thiết kế theo tông màu vàng này chắc chắn sẽ mang đến cho người nhận niềm hạnh phúc và may mắn. Mẫu hoa thích hợp tặng các dịp chúc mừng, cảm ơn v.v...', 'hoa_binh_6.jpg', 5, '2025-07-29', 9),
(71, 'Tình yêu ngọt ngào', 'tinh-yeu-ngot-ngao', 750000, 560000, 'Hoa hồng, Hoa tú cầu hồng, Hoa cát tường, Các loại hoa lá phụ khác', '\"Tình yêu ngọt ngào\" là sự kết hợp dễ thương của các loại hoa màu hồng và bình sứ cao cấp. Những đóa hoa đang nở rộ khoe sắc tươi tắn chứa đựng một tình yêu mãnh liệt, nồng cháy của một trái tim sôi nổi. Thích hợp để tặng người yêu, kỉ niệm, sinh nhật,...', 'hoa_binh_7.jpg', 5, '2016-07-27', 14),
(72, 'An nhiên', 'an-nhien', 400000, 230000, 'Hoa hồng trắng, Hoa tú cầu, Hoa hồng da, Lá khuynh diệp', 'Sắc trắng kết hợp cùng một chút màu xanh mát rượi của tú cầu luôn mang lại một cảm giác bình yên, trong trẻo đến lạ. \"An nhiên\" sẽ mang đến cho người nhận lời chúc an lành, bình yên trong tâm hồn và nhiều niềm vui trong cuộc sống.', 'hoa_binh_8.jpg', 5, '2016-06-06', 14),
(74, 'Sắc vàng', 'sac-vang', 800000, 680000, 'Hoa lan vữ nữ, Hoa hồng vàng,Các loại hoa lá phụ', 'Bình hoa với tông màu vàng là chủ đạo, mang đến cảm giác tươi mới cho người nhận. Ngoài ra với sự kết hợp tinh tế của các loại hoa làm cho \"Sắc vàng\" mang vẻ đẹp sang trọng. Thích hợp để trưng bày, hoặc giành tặng cho bạn bè, người thân, đối tác…', 'hoa_binh_10.jpg', 5, '2016-07-27', 13),
(75, 'Give love', 'give-love', 380000, 0, 'Hoa hồng, Hoa cúc tím, Hoa baby', 'Chọn tông hồng - trắng làm màu sắc chủ đạo, “Give love” tạo nên một tổng thể nhẹ nhàng, khơi gợi cảm giác thư thái, vui tươi khi ngắm nhìn. Tên gọi “Give love” gửi gắm thông điệp: Tình yêu vốn dĩ không phải là điều ta nhận đuợc mà là những gì ta cho đi. Hãy chia sẻ yêu thương khi ta còn có thể vì chính tình yêu sẽ làm cuộc sống thêm tươi vui, hạnh phúc! Tách hoa “Give love” phù hợp tặng cho bạn bè, người thân và cả người ấy. Đặc biệt, với kích thước nhỏ gọn, “Give love” phù hợp trưng bày ở nhiều không gian khác nhau.', 'hoa_binh_11.jpg', 5, '2025-08-05', 4),
(76, 'Ngày cuối tuần', 'ngay-cuoi-tuan', 450000, 0, 'Hoa hồng, Hoa tú cầu, Hoa hoàng anh', 'Sau một tuần làm việc mệt nhoài, chúng ta đều có quyền tự thưởng cho mình những ngày nghỉ để phục hồi năng lượng. Những ngày cuối tuần có thể trôi qua nhẹ nhàng và tùy ý, miễn sao chúng khiến bản thân cảm thấy thoải mái, dễ chịu. Dựa trên ý tưởng đó, “Ngày cuối tuần” ra đời với sự tập hợp của nhiều loại hoa có điểm chung là dịu nhẹ, tinh khiết. Hy vọng rằng món quà này sẽ đem đến cho khách hàng “một làn gió mát”, giảm bớt áp lực giữa cuộc sống bộn bề lo toan, tiếp sức cho những ngày dài phía trước.', 'hoa_binh_12.jpg', 5, '2025-08-05', 1);

-- --------------------------------------------------------

--
-- Table structure for table `hoa_don`
--

CREATE TABLE `hoa_don` (
  `ma_hoa_don` int(11) NOT NULL,
  `ma_khach_hang` int(11) NOT NULL,
  `ngay_dat` datetime NOT NULL,
  `trang_thai` varchar(225) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `tong_thanh_tien` int(11) NOT NULL,
  `phuong_thuc` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hoa_don`
--

INSERT INTO `hoa_don` (`ma_hoa_don`, `ma_khach_hang`, `ngay_dat`, `trang_thai`, `tong_thanh_tien`, `phuong_thuc`) VALUES
(1, 12, '2025-08-03 06:45:08', 'Hoàn tiền', 270000, 'Thanh toán khi nhận hàng'),
(2, 12, '2025-08-03 06:59:55', 'Chờ thanh toán', 550000, 'Chuyển khoản ngân hàng'),
(3, 12, '2025-08-03 07:04:52', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(4, 12, '2025-08-03 07:07:25', 'Chờ thanh toán', 350000, 'Chuyển khoản ngân hàng'),
(5, 12, '2025-08-03 07:10:09', 'Chờ xác nhận', 350000, 'Thanh toán khi nhận hàng'),
(6, 12, '2025-08-03 07:19:06', 'Chờ xác nhận', 350000, 'Thanh toán khi nhận hàng'),
(7, 12, '2025-08-03 07:35:35', 'Chờ xác nhận', 350000, 'Thanh toán khi nhận hàng'),
(8, 12, '2025-08-03 07:44:29', 'Chờ xác nhận', 300000, 'Thanh toán khi nhận hàng'),
(9, 12, '2025-08-03 07:50:54', 'Chờ xác nhận', 0, 'Thanh toán khi nhận hàng'),
(10, 12, '2025-08-03 07:51:17', 'Chờ xác nhận', 270000, 'Thanh toán khi nhận hàng'),
(11, 12, '2025-08-03 07:54:40', 'Chờ xác nhận', 300000, 'Thanh toán khi nhận hàng'),
(12, 12, '2025-08-03 07:57:18', 'Chờ xác nhận', 140000, 'Thanh toán khi nhận hàng'),
(13, 12, '2025-08-03 08:02:02', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(14, 12, '2025-08-03 08:04:26', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(15, 12, '2025-08-03 08:13:39', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(16, 12, '2025-08-03 08:23:57', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(17, 12, '2025-08-03 08:25:46', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(18, 12, '2025-08-03 08:28:07', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(19, 12, '2025-08-03 08:29:20', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(20, 12, '2025-08-03 08:30:59', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(21, 12, '2025-08-03 08:32:56', 'Chờ xác nhận', 0, 'Thanh toán khi nhận hàng'),
(22, 12, '2025-08-03 08:33:39', 'Chờ xác nhận', 0, 'Thanh toán khi nhận hàng'),
(23, 12, '2025-08-03 08:34:21', 'Chờ xác nhận', 0, 'Thanh toán khi nhận hàng'),
(24, 12, '2025-08-03 08:34:49', 'Chờ xác nhận', 680000, 'Thanh toán khi nhận hàng'),
(25, 12, '2025-08-03 08:37:23', 'Chờ xác nhận', 270000, 'Thanh toán khi nhận hàng'),
(26, 12, '2025-08-03 08:38:14', 'Chờ xác nhận', 270000, 'Thanh toán khi nhận hàng'),
(27, 12, '2025-08-03 08:38:18', 'Chờ xác nhận', 270000, 'Thanh toán khi nhận hàng'),
(28, 12, '2025-08-03 08:39:02', 'Chờ xác nhận', 270000, 'Thanh toán khi nhận hàng'),
(29, 12, '2025-08-03 08:39:15', 'Chờ xác nhận', 270000, 'Thanh toán khi nhận hàng'),
(30, 12, '2025-08-03 08:46:44', 'Chờ xác nhận', 270000, 'Thanh toán khi nhận hàng'),
(31, 12, '2025-08-03 08:49:22', 'Chờ xác nhận', 0, 'Thanh toán khi nhận hàng'),
(32, 12, '2025-08-03 08:49:56', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(33, 12, '2025-08-03 08:52:43', 'Chờ xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(34, 12, '2025-08-03 09:43:14', 'Chờ thanh toán', 270000, 'Chuyển khoản ngân hàng'),
(35, 12, '2025-08-03 10:37:19', 'Chờ thanh toán', 250000, 'Chuyển khoản ngân hàng'),
(36, 12, '2025-08-03 10:41:50', 'Đã thanh toán', 0, 'Chuyển khoản ngân hàng'),
(37, 12, '2025-08-03 10:47:44', 'Hủy', 270000, 'Thanh toán khi nhận hàng'),
(38, 12, '2025-08-03 10:58:52', 'Đang giao', 550000, 'Thanh toán khi nhận hàng'),
(39, 12, '2025-08-03 11:12:55', 'Đã xác nhận', 550000, 'Thanh toán khi nhận hàng'),
(40, 12, '2025-08-03 11:18:43', 'Đã xác nhận', 250000, 'Thanh toán khi nhận hàng'),
(41, 12, '2025-08-03 11:35:14', 'Đã xác nhận', 0, 'Thanh toán khi nhận hàng'),
(42, 12, '2025-08-03 11:36:51', 'Đã xác nhận', 550000, 'Thanh toán khi nhận hàng'),
(43, 12, '2025-08-03 11:46:52', 'Đã xác nhận', 550000, 'Thanh toán khi nhận hàng'),
(44, 12, '2025-08-03 11:53:46', 'Đã giao', 550000, 'Thanh toán khi nhận hàng'),
(45, 12, '2025-08-03 11:57:27', 'Đã giao', 550000, 'Thanh toán khi nhận hàng'),
(46, 12, '2025-08-03 12:45:46', 'Hủy', 550000, 'Thanh toán khi nhận hàng'),
(47, 12, '2025-08-04 05:34:59', 'Chờ xác nhận', 560000, 'Thanh toán khi nhận hàng'),
(48, 12, '2025-08-04 05:50:30', 'Đã giao', 200000, 'Chuyển khoản ngân hàng'),
(49, 12, '2025-08-04 05:58:42', 'Đã xác nhận', 300000, 'Thanh toán khi nhận hàng'),
(50, 12, '2025-08-04 07:27:01', 'Chờ xác nhận', 550000, 'Thanh toán khi nhận hàng'),
(51, 12, '2025-08-04 10:13:42', 'Chờ xác nhận', 430000, 'Thanh toán khi nhận hàng'),
(52, 12, '2025-08-04 10:14:39', 'Đã giao', 230000, 'Chuyển khoản ngân hàng'),
(53, 12, '2025-08-04 10:17:11', 'Đã giao', 560000, 'Thanh toán khi nhận hàng');

-- --------------------------------------------------------

--
-- Table structure for table `khach_hang`
--

CREATE TABLE `khach_hang` (
  `ma_khach_hang` int(11) NOT NULL,
  `ten_khach_hang` varchar(100) NOT NULL,
  `phai` tinyint(1) NOT NULL DEFAULT 0,
  `email` varchar(50) NOT NULL,
  `dia_chi` varchar(100) NOT NULL,
  `dien_thoai` varchar(20) NOT NULL,
  `matKhau` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `khach_hang`
--

INSERT INTO `khach_hang` (`ma_khach_hang`, `ten_khach_hang`, `phai`, `email`, `dia_chi`, `dien_thoai`, `matKhau`) VALUES
(1, 'Tran My Duyen', 1, 'aec@gmail.com', '123 Lạc Long Quân phường 8 quận tân bình TPHCM', '0909123456', '$2y$10$hArnA.e6P0CXzLgQu4cgn.ppdaAloG.W6RVrqICV4zAfxLj53qsdG'),
(5, 'nguyên a', 1, 'tienhai@gmail.com', '123 le loi', '0908542924', '$2y$10$yfcW2P.6cQbINWiXCZbNhubHZQKWR0rIKTVw57.Sg0JWpXqESpAGO'),
(8, 'abc', 1, 'thanhthuy@gmail.com', '123 le loi', '0908542927', '$2y$10$8WXwrcbfRDqumK3imll2.exbNRQEyzbU5KeYDzFLcSDm.xxC1zQXO'),
(10, 'abd', 1, 'c@gmail.com', '123 le loi', '0908542930', '$2y$10$88ETzeomnPD2uAB1YJsslOACjHbjsL5c4mg5he3pPJQ5RMcELABZO'),
(11, 'duyên', 0, 'd@gmail.com', '888/87/7 Lạc Long Quân phường 8 quận tân bình TPHCM', '0908542928', '$2y$10$aREPsLJ8CsRDV/BTgqw7KOPDGZf/qcqzFDx0sP6nMaTkBJ0DEQlQO'),
(12, 'Tran My Duy', 0, 'ca@gmail.com', '99 Le Loi', '0908542978', '$2y$10$0jv1qMQej8mDJm82v6cQuOSVwtKkRPoiVIVzA5mjdP5sqbJqeDSPy');

-- --------------------------------------------------------

--
-- Table structure for table `loai_hoa`
--

CREATE TABLE `loai_hoa` (
  `MaLoai` int(11) NOT NULL,
  `TenLoai` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `loai_hoa`
--

INSERT INTO `loai_hoa` (`MaLoai`, `TenLoai`) VALUES
(2, 'Hoa hộp'),
(3, 'Hoa cắm giỏ'),
(4, 'Hoa đại sảnh'),
(5, 'Hoa cắm bình'),
(6, 'Hoa cầm tay');

-- --------------------------------------------------------

--
-- Table structure for table `logo`
--

CREATE TABLE `logo` (
  `id` int(11) NOT NULL,
  `hinh` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `logo`
--

INSERT INTO `logo` (`id`, `hinh`) VALUES
(1, 'logo.png');

-- --------------------------------------------------------

--
-- Table structure for table `quan_tri_vien`
--

CREATE TABLE `quan_tri_vien` (
  `ma_quan_tri` int(11) NOT NULL,
  `ho_ten` varchar(30) NOT NULL,
  `ten_dang_nhap` varchar(30) NOT NULL,
  `mat_khau` varchar(225) NOT NULL,
  `quyen_han` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `quan_tri_vien`
--

INSERT INTO `quan_tri_vien` (`ma_quan_tri`, `ho_ten`, `ten_dang_nhap`, `mat_khau`, `quyen_han`) VALUES
(1, 'Trần Mỹ Duyên', 'Trduyen', '$2y$10$haimuoihaihaimuoihai2ukcypX1XdQZIURgfT7XvDfiDqBy87Hom', 1),
(8, 'ql đơn hàng', 'donhang', '$2y$10$haimuoihaihaimuoihai2uYmG63iKfsrA/VglIi1z9AaICytB.WHO', 0),
(9, 'QL Sản Phẩm', 'sanpham', '$2y$10$haimuoihaihaimuoihai2uGb5oiUToKpE0yZjaCvISO5PTX/egm2m', 2),
(0, 'Quản Trị Viên', 'admin', '$2y$10$.aVzlj.rxXIi4rc2Hm8Zqe7SLVpHgmSIASgInOix5vA1IQoXOQIim', 0),
(1, 'Trần Mỹ Duyên', 'Trduyen', '$2y$10$haimuoihaihaimuoihai2ukcypX1XdQZIURgfT7XvDfiDqBy87Hom', 1),
(8, 'ql đơn hàng', 'donhang', '$2y$10$haimuoihaihaimuoihai2uYmG63iKfsrA/VglIi1z9AaICytB.WHO', 0),
(9, 'QL Sản Phẩm', 'sanpham', '$2y$10$haimuoihaihaimuoihai2uGb5oiUToKpE0yZjaCvISO5PTX/egm2m', 2),
(0, 'Quản Trị Viên', 'admin', '$2y$10$.aVzlj.rxXIi4rc2Hm8Zqe7SLVpHgmSIASgInOix5vA1IQoXOQIim', 0),
(1, 'Trần Mỹ Duyên', 'Trduyen', '$2y$10$haimuoihaihaimuoihai2ukcypX1XdQZIURgfT7XvDfiDqBy87Hom', 1),
(8, 'ql đơn hàng', 'donhang', '$2y$10$haimuoihaihaimuoihai2uYmG63iKfsrA/VglIi1z9AaICytB.WHO', 0),
(9, 'QL Sản Phẩm', 'sanpham', '$2y$10$haimuoihaihaimuoihai2uGb5oiUToKpE0yZjaCvISO5PTX/egm2m', 2),
(0, 'Quản Trị Viên', 'admin', '$2y$10$.aVzlj.rxXIi4rc2Hm8Zqe7SLVpHgmSIASgInOix5vA1IQoXOQIim', 0);

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `TieuDe` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `Hinh` varchar(100) NOT NULL,
  `DuongDan` varchar(255) NOT NULL,
  `ThoiGian` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `TieuDe`, `Hinh`, `DuongDan`, `ThoiGian`) VALUES
(1, 'Khai trương shop', '1.png', 'danh-sach-hoa', '2017-12-17 13:03:06'),
(2, 'Khuyến mãi noel', '2.jpg', 'danh-sach-hoa', '2017-12-17 11:47:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chi_tiet_hoa_don`
--
ALTER TABLE `chi_tiet_hoa_don`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gio_hang`
--
ALTER TABLE `gio_hang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hoa`
--
ALTER TABLE `hoa`
  ADD PRIMARY KEY (`MaHoa`);

--
-- Indexes for table `hoa_don`
--
ALTER TABLE `hoa_don`
  ADD PRIMARY KEY (`ma_hoa_don`);

--
-- Indexes for table `khach_hang`
--
ALTER TABLE `khach_hang`
  ADD PRIMARY KEY (`ma_khach_hang`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `loai_hoa`
--
ALTER TABLE `loai_hoa`
  ADD PRIMARY KEY (`MaLoai`);

--
-- Indexes for table `logo`
--
ALTER TABLE `logo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chi_tiet_hoa_don`
--
ALTER TABLE `chi_tiet_hoa_don`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `gio_hang`
--
ALTER TABLE `gio_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `hoa`
--
ALTER TABLE `hoa`
  MODIFY `MaHoa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `hoa_don`
--
ALTER TABLE `hoa_don`
  MODIFY `ma_hoa_don` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
