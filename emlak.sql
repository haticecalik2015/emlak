-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 08 Şub 2026, 15:06:36
-- Sunucu sürümü: 10.1.37-MariaDB
-- PHP Sürümü: 7.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `github50`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `agents`
--

CREATE TABLE `agents` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Tablo döküm verisi `agents`
--

INSERT INTO `agents` (`id`, `name`, `email`, `phone`, `created_at`) VALUES
(1, 'Alice Agent', 'alice@example.com', '555-0100', '2026-01-15 09:46:11'),
(2, 'Hatice Emlak', 'a@b.com', '555-0100', '2026-01-15 09:46:11');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` mediumtext,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `rooms` varchar(10) DEFAULT NULL,
  `area` decimal(8,2) DEFAULT NULL,
  `address` varchar(255) DEFAULT '',
  `province` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `neighborhood` varchar(100) DEFAULT NULL,
  `type` enum('Satılık','Kiralık') NOT NULL DEFAULT 'Satılık',
  `category` enum('Konut','İşyeri','Arsa') NOT NULL DEFAULT 'Konut',
  `status` varchar(50) DEFAULT 'aktif',
  `agent_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP,
  `slide` enum('Evet','Hayır') NOT NULL DEFAULT 'Hayır',
  `firsat` enum('Evet','Hayır') NOT NULL DEFAULT 'Hayır',
  `ada` int(64) DEFAULT NULL,
  `parsel` int(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Tablo döküm verisi `properties`
--

INSERT INTO `properties` (`id`, `title`, `description`, `price`, `rooms`, `area`, `address`, `province`, `district`, `neighborhood`, `type`, `category`, `status`, `agent_id`, `created_at`, `updated_at`, `slide`, `firsat`, `ada`, `parsel`) VALUES
(20, 'KİRALIK 3+1 DAİRE MASRAFSIZ', 'MASRAFSIZ \r\n3+1\r\nASANSÖRLÜ\r\n GENİŞ  BALKON \r\n ÇİFT BALKON \r\n DUŞAKABİN \r\n CAM BALKON TAKILI \r\n VESTİYER  \r\n BANYO DOLABI \r\n MANTOLAMA \r\n 130 NET M2 \r\n 115 BRÜT M2', '52500.00', '3+1', '130.00', '', 'İSTANBUL', 'ATAŞEHİR', 'ESATPAŞA', 'Kiralık', 'Konut', 'aktif', NULL, '2026-01-29 15:01:14', '2026-02-07 18:11:55', 'Evet', '', NULL, NULL),
(21, 'BAYRAKLI GÜMÜŞPARKEVLERİ ASANSÖRLÜ 3+1 KİRALIK DUBLEKS', 'Ebeveyn Banyolu\r\n2 Balkonlu\r\nAnkastre\r\nAçık Otopark\r\nIsı yalıtımı\r\nAsansörlü\r\nSığınaklı\r\nMerkezi ısınması olan', '150000.00', '4+2', '250.00', '', 'İZMİR', 'BAYRAKLI', 'GÜMÜŞPALA MAH.', 'Kiralık', 'Konut', 'aktif', NULL, '2026-01-29 15:13:25', '2026-02-08 09:38:02', 'Hayır', 'Evet', NULL, NULL),
(22, 'FULL DEKORLU 2+1 SATILIK İŞYERİ', '2+1​\r\n\r\n 100m²', '2580000.00', '2+1', '100.00', '', 'KONYA', 'SELÇUKLU', 'BELEDİYE-MALİYE', 'Satılık', 'İşyeri', 'aktif', NULL, '2026-01-29 15:17:09', '2026-02-08 09:39:26', 'Hayır', 'Evet', NULL, NULL),
(23, 'BEYLİKDÜZÜ İHLAS MARMARA EVLERİ YANI 3+1 ARA KAT', 'KONUM : BEYLİKDÜZÜ DİŞ HASTANESİNİN HEMEN ALTINDA\r\n\r\n LÜKS TASARIM LED & SPOT AYDINLATMA- Ebeveyn banyolu\r\n\r\n E5 VE TEM BAĞLANTI YOLUNA YAKINDIR\r\n\r\n Konforlu Ve Kaliteli Bir Yaşam İçin Tasarlanmış\r\n Bölgesel Olarak Güvenli, Dayanaklı, Ferah Ve Sessiz\r\n\r\n Hastanelere, Semt Pazarına, Marketlere Yakın Konum.', '4800000.00', '3+1', '127.00', '', 'İSTANBUL', 'BEYLİKDÜZÜ', 'MARMARA', 'Satılık', 'İşyeri', 'aktif', NULL, '2026-01-29 15:20:35', '2026-02-07 17:54:24', 'Hayır', 'Evet', NULL, NULL),
(24, 'ANKARA BALGAT\'TA 3+1 OFİS', '9.257 m²\r\n\r\nAda Parsel No: 1657-7', '60000.00', '3+1', '9257.00', '', 'ANKARA', 'ÇANKAYA', 'BALGAT MAH.', 'Kiralık', 'İşyeri', 'aktif', NULL, '2026-01-29 15:46:34', '2026-02-07 17:29:05', 'Evet', 'Evet', NULL, NULL),
(25, 'İVEDİK\'TE 900 M2 ÜRETİM ALANLI İŞYERİ', '900 m²\r\n\r\nAda Parsel No: 1657-7', '150000.00', '5+2', '900.00', '', 'ANKARA', 'YENİMAHALLE', 'İVEDİK MAH.', 'Kiralık', 'İşyeri', 'aktif', NULL, '2026-01-29 15:46:34', '2026-02-08 09:36:21', 'Hayır', 'Evet', NULL, NULL),
(26, 'ESKİŞEHİR YOLUNDA KİRALIK OFİS', '120 m² GÜNEY CEPHE, FULL YAPILI', '40000.00', '3+1', '120.00', '', 'ANKARA', 'ÇANKAYA', 'MUSTAFAKEMAL MAH.', 'Kiralık', 'İşyeri', 'aktif', NULL, '2026-01-29 15:46:34', '2026-02-08 09:37:31', 'Hayır', 'Hayır', NULL, NULL),
(27, 'KIRKKONAKLAR\'DA SATILIK 3 KATLI FULL BİNA İŞYERİ ACİL', '3 KATLI TOPLAM 480 m²', '42000000.00', '6+2', '480.00', '', 'ANKARA', 'ÇANKAYA', 'KIRKKONAKLAR MAH.', 'Satılık', 'İşyeri', 'aktif', NULL, '2026-01-29 15:46:34', '2026-02-07 17:51:17', 'Hayır', 'Evet', NULL, NULL),
(28, 'KİRALIK 3+1 DAİRE MASRAFSIZ', 'MASRAFSIZ \r\n3+1\r\nASANSÖRLÜ\r\n GENİŞ  BALKON \r\n ÇİFT BALKON \r\n DUŞAKABİN \r\n CAM BALKON TAKILI \r\n VESTİYER  \r\n BANYO DOLABI \r\n MANTOLAMA \r\n 120 NET M2 \r\n 115 BRÜT M2', '62750.00', '3+1', '120.00', '', 'İSTANBUL', 'BEYKOZ', 'ÇENGELDERE', 'Kiralık', 'Konut', 'aktif', NULL, '2026-01-29 15:01:14', '2026-02-07 18:13:44', 'Hayır', '', NULL, NULL),
(29, 'MÜSTAKİL BAHÇELİ VERANDALI BALKONLU MUTFAK AYRI*36 AY O FAİZ İLE', '', '8550000.00', '2+1', '90.00', '', 'SAKARYA', 'KARASU', 'YALI MAH.', 'Satılık', 'Konut', 'available', NULL, '2026-02-07 18:16:38', '0000-00-00 00:00:00', 'Hayır', 'Hayır', NULL, NULL),
(30, 'METROBÜSE YÜRÜME MESAFESİNDE 2+2 LÜX DEKORLU DUBLEX', '', '2750000.00', '2+1', '120.00', '', 'İSTANBUL', 'ESENYURT', 'MEHMET AKİF ERSOY', 'Satılık', 'Konut', 'aktif', NULL, '2026-02-07 18:19:00', '2026-02-07 18:19:12', 'Hayır', 'Hayır', NULL, NULL),
(31, 'BEYKENT MERKEZDE KONSEPT SİTE İÇERİSİNDE 3+1', 'PROJE ÖZELLİKLERİ  \r\n\r\nÇOCUK OYUN GRUBU, SU DEPOSU ,BİNA GÖREVLİSİ,HAVUZ\r\n\r\nDAİRE ÖZELLİKLERİ\r\n\r\n ŞIK VE SADE TASARIMLI ,KOMBİ\r\n\r\nÇEVRE ve LOKASYON\r\n\r\n EĞİTİM KURUMLARI ,SAĞLIK TESİSLERİ VE ULAŞIMA YÜRÜME MESAFESİ', '6575000.00', '3+1', '140.00', '', 'İSTANBUL', 'BEYLİKDÜZÜ', 'ADNAN KAHVECİ', 'Satılık', 'Konut', 'aktif', NULL, '2026-02-08 18:21:06', '2026-02-08 18:21:18', 'Hayır', 'Hayır', NULL, NULL),
(33, 'ALTYAPISI HAZIR VERİMLİ BAHÇE', 'KREDİ KARTINA 6 AYA KADAR TAKSİT İMKANI\r\n\r\nARAÇ TAKAS DESTEĞİ', '185000.00', NULL, '235.00', 'Asmabağ Köyü -Altınyayla Burdur', 'BURDUR', 'ALTINYAYLA', 'ASMABAĞ KÖYÜ', 'Satılık', 'Arsa', 'aktif', NULL, '2026-02-08 09:58:02', '2026-02-08 12:12:38', 'Evet', 'Hayır', 80, 160),
(34, 'KADASTRO YOLU OLAN KÖYE YAKIN SATILIK TARLA', '​4.060 m² Kadastrolu Yolu Olan Satılık Tarla', '895000.00', NULL, '4060.00', '', 'KIRKLARELİ', 'PINARHİSAR', 'HACIFAKILI KÖYÜ', 'Satılık', 'Arsa', 'aktif', NULL, '2026-02-07 11:37:39', '2026-02-07 12:13:00', 'Hayır', 'Evet', 120, 66);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `property_images`
--

CREATE TABLE `property_images` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Tablo döküm verisi `property_images`
--

INSERT INTO `property_images` (`id`, `property_id`, `filename`, `original_name`, `created_at`) VALUES
(80, 24, '1770479168_704d295b9ffc895a.jpg', '40976769-ai-generated-8704765_1920.jpg', '2026-02-07 15:46:08'),
(81, 24, '1770479169_b28ff51dc2b36475.jpg', 'devilsapricot-office-248888_1920.jpg', '2026-02-07 15:46:09'),
(82, 24, '1770479169_1f73b243a2578665.jpg', 'fudowakira0-window-770535_1920.jpg', '2026-02-07 15:46:09'),
(83, 24, '1770479169_39467934fe486b05.jpg', 'jdpereiro-office-space-1744801_1920.jpg', '2026-02-07 15:46:09'),
(84, 24, '1770479169_8e9bda07c4b87acd.jpg', 'jhenning-chairs-7951845_1920.jpg', '2026-02-07 15:46:09'),
(85, 24, '1770479169_f710df0aae9b8fa8.jpg', 'no_name_friend-building-226812_1920.jpg', '2026-02-07 15:46:09'),
(86, 24, '1770479169_5a15b7f5ded492a2.jpg', 'shahidalf-ai-generated-8983501_1920.jpg', '2026-02-07 15:46:09'),
(87, 24, '1770479169_cf6e715d534ff552.jpg', 'shahidalf-ai-generated-8983507_1920.jpg', '2026-02-07 15:46:09'),
(88, 24, '1770479169_c3b4eb0a04ca8932.jpg', 'skeeling221-office-1094830_1920.jpg', '2026-02-07 15:46:10'),
(89, 24, '1770479170_31cf8170c2366007.jpg', 'thedigitalartist-ai-generated-8012886_1920.jpg', '2026-02-07 15:46:10'),
(90, 24, '1770479170_bbb8f0af35948971.jpg', 'thedigitalartist-ai-generated-8016447_1920.jpg', '2026-02-07 15:46:10'),
(91, 24, '1770479170_5cd2a0eb1d654a83.jpg', 'wuwow-night-view-888678_1920.jpg', '2026-02-07 15:46:10'),
(92, 25, '1770485509_794b4e3d131b43d7.jpg', '4366904-office-2009693_1920.jpg', '2026-02-07 17:31:49'),
(93, 25, '1770485509_84dc0074965f8269.jpg', 'afveda-ai-generated-8774766_1920.jpg', '2026-02-07 17:31:49'),
(94, 25, '1770485510_6601ece13691d000.jpg', 'darkmoon_art-space-3197606_1920.jpg', '2026-02-07 17:31:50'),
(95, 25, '1770485510_df2a121480410e4e.jpg', 'pexels-chairs-1840377_1920.jpg', '2026-02-07 17:31:50'),
(96, 25, '1770485510_ebff2d73a3dd0492.jpg', 'pexels-chairs-2181951_1920.jpg', '2026-02-07 17:31:50'),
(97, 25, '1770485510_74e2bdcc81e057e8.jpg', 'piro4d-kitchen-1543487_1920.jpg', '2026-02-07 17:31:50'),
(98, 25, '1770485510_c4daad08800971b0.jpg', 'sigre-business-man-1572059_1920.jpg', '2026-02-07 17:31:50'),
(99, 25, '1770485510_5424860735287948.jpg', 'stocksnap-interior-2591366_1920.jpg', '2026-02-07 17:31:50'),
(100, 25, '1770485510_15821b3226fc99ee.jpg', 'stocksnap-office-2617383_1920.jpg', '2026-02-07 17:31:50'),
(101, 25, '1770485510_7a501e5d081b7b16.jpg', 'thedigitalartist-empty-8012889_1920.jpg', '2026-02-07 17:31:51'),
(102, 25, '1770485511_982a13d1f28052e9.jpg', 'websubs-iocenters-2673328_1920.jpg', '2026-02-07 17:31:51'),
(103, 25, '1770485520_2716294d81837b2a.jpg', '6277974-office-2697321_1920.jpg', '2026-02-07 17:32:00'),
(104, 26, '1770486475_5c35a45a5c02595b.jpg', 'artisticoperations-buildings-2862807_1920.jpg', '2026-02-07 17:47:55'),
(105, 26, '1770486475_1c8824002008c40e.jpg', 'engin_akyurt-furniture-4701796_1920.jpg', '2026-02-07 17:47:55'),
(106, 26, '1770486475_b9fc1471efc5a99f.jpg', 'engin_akyurt-house-3831851_1920.jpg', '2026-02-07 17:47:56'),
(107, 26, '1770486476_f1249e46e1356833.jpg', 'fancycrave1-workspace-820315_1920.jpg', '2026-02-07 17:47:56'),
(108, 26, '1770486476_f2fb854346bf605b.png', 'focuspurely-ai-generated-8935829_1920.png', '2026-02-07 17:47:56'),
(109, 26, '1770486476_a51fa329eb3784ea.png', 'mikiwazang-ai-generated-8227107_1920.png', '2026-02-07 17:47:56'),
(110, 26, '1770486476_07bfc03d3af3325d.jpg', 'parentrap-aquarium-1942109_1920.jpg', '2026-02-07 17:47:56'),
(112, 26, '1770486476_f7049adc53f77968.jpg', 'pexels-chairs-2181968_1920.jpg', '2026-02-07 17:47:57'),
(113, 26, '1770486477_d5bb1f4c118e992d.jpg', 'ray_shrewsberry-ai-generated-8428726_1920.jpg', '2026-02-07 17:47:57'),
(114, 26, '1770486477_40a120dcac707345.jpg', 'ricardorv30-workplace-5517758_1920.jpg', '2026-02-07 17:47:57'),
(115, 26, '1770486485_60dc5d3645ffdbec.jpg', 'davemeier-workstation-405768_1920.jpg', '2026-02-07 17:48:05'),
(116, 26, '1770486510_cadccd60c9fd9a94.jpg', 'pexels-chairs-2181947_1920.jpg', '2026-02-07 17:48:30'),
(117, 27, '1770486630_9bc61c070154f31d.jpg', 'adammalycha-architecture-5371139_1920.jpg', '2026-02-07 17:50:30'),
(118, 27, '1770486630_339419dc26df53a9.jpg', 'randyjost-architecture-5339245_1920.jpg', '2026-02-07 17:50:30'),
(119, 27, '1770486630_e43a95959fce0a5e.jpg', 'shahidalf-ai-generated-8983506_1920.jpg', '2026-02-07 17:50:30'),
(120, 27, '1770486630_48cb500dc763ce4e.jpg', 'stocksnap-people-2572981_1920.jpg', '2026-02-07 17:50:30'),
(121, 27, '1770486630_d9beb339d18de8f1.jpg', 'stocksnap-white-2591360_1920.jpg', '2026-02-07 17:50:30'),
(122, 27, '1770486630_2d3538c6552d6289.jpg', 'stuartlimedigital-modern-office-1044807_1920.jpg', '2026-02-07 17:50:30'),
(123, 27, '1770486630_0202cb2418e1cb51.jpg', 'thedigitalartist-ai-generated-8012888_1920.jpg', '2026-02-07 17:50:31'),
(124, 27, '1770486640_5d46395a8bda532a.jpg', 'thedigitalartist-ai-generated-8016448_1920.jpg', '2026-02-07 17:50:40'),
(125, 27, '1770486640_d83f7c30f71646f2.jpg', 'thedigitalartist-empty-8012889_1920.jpg', '2026-02-07 17:50:40'),
(126, 27, '1770486640_96925a16f1c9f6fa.jpg', 'thedigitalartist-office-8954263_1920.jpg', '2026-02-07 17:50:40'),
(127, 27, '1770486640_ad0d3fad5827658c.jpg', 'theotherworkspace-office-4848548_1920.jpg', '2026-02-07 17:50:40'),
(128, 27, '1770486648_e989901f09e38e13.jpg', 'thedigitalartist-ai-generated-8016447_1920.jpg', '2026-02-07 17:50:48'),
(129, 23, '1770486831_6eb4bab0fbe6c9d0.jpg', 'lovingimages-home-5003501_1920.jpg', '2026-02-07 17:53:51'),
(130, 23, '1770486831_3b10c54f0db907ed.jpg', 'magicdesk-interior-4406027_1920.jpg', '2026-02-07 17:53:51'),
(131, 23, '1770486831_fc37169d06d2f210.jpg', 'magicdesk-interior-4406028_1920.jpg', '2026-02-07 17:53:52'),
(132, 23, '1770486832_db96a70be7a4aeda.jpg', 'magicdesk-interior-4406030_1920.jpg', '2026-02-07 17:53:52'),
(133, 23, '1770486832_a43bf63508fe7b12.jpg', 'magicdesk-office-730681_1920.jpg', '2026-02-07 17:53:52'),
(134, 23, '1770486832_ef7fe42b3a77b9ef.jpg', 'photosbychalo-business-4837890_1920.jpg', '2026-02-07 17:53:52'),
(135, 23, '1770486832_e708e97b7309eb17.jpg', 'printondemandlibrary-ai-generated-9116867_1920.jpg', '2026-02-07 17:53:52'),
(136, 23, '1770486832_40c19e31fb0e72a3.jpg', 'printondemandlibrary-ai-generated-9116872_1920.jpg', '2026-02-07 17:53:52'),
(137, 23, '1770486832_385315c42a5ba933.jpg', 'startupstockphotos-conference-table-593355_1920.jpg', '2026-02-07 17:53:52'),
(138, 23, '1770486832_d580be1bc13a59c0.jpg', 'stocksnap-table-2577998_1920.jpg', '2026-02-07 17:53:52'),
(139, 23, '1770486840_b29de5c711e0d908.jpg', 'lixiao496168-office-4959788_1920.jpg', '2026-02-07 17:54:00'),
(140, 22, '1770486995_b6ef51aa2f7031d3.jpg', '1323354-office-945348_1920.jpg', '2026-02-07 17:56:35'),
(141, 22, '1770486995_d38c998ed2b15851.jpg', '40976769-ai-generated-8704765_1920.jpg', '2026-02-07 17:56:35'),
(142, 22, '1770486995_08160d555678412b.jpg', '40976769-ai-generated-8708622_1920.jpg', '2026-02-07 17:56:35'),
(143, 22, '1770486995_2c24ac5c9d5da314.jpg', '40976769-ai-generated-8713673_1920.jpg', '2026-02-07 17:56:35'),
(144, 22, '1770486995_e495b1d9336f7ec1.jpg', 'altnet-job-interview-4010991_1920.jpg', '2026-02-07 17:56:35'),
(145, 22, '1770486995_abc233e900061590.png', 'graphixmade-office-8990041_1920.png', '2026-02-07 17:56:36'),
(146, 22, '1770486996_551aeb15ebbbafab.jpg', 'hansuan_fabregas-living-room-modern-tv-4813589_1920.jpg', '2026-02-07 17:56:36'),
(147, 22, '1770486996_9aae00a260f9d036.png', 'javastocks-ai-generated-9447492_1920.png', '2026-02-07 17:56:36'),
(148, 22, '1770486996_887a180eea01a32b.jpg', 'jdpereiro-office-space-1744801_1920.jpg', '2026-02-07 17:56:36'),
(149, 22, '1770486996_aa27729669a24529.jpg', 'jdpereiro-office-space-1744805_1920.jpg', '2026-02-07 17:56:36'),
(150, 22, '1770486996_211ecb95956aefd0.jpg', 'jraffin-meeting-room-2170534_1920.jpg', '2026-02-07 17:56:36'),
(151, 22, '1770487003_ae7a909ba771d550.jpg', 'vale_photography-building-5523630_1920.jpg', '2026-02-07 17:56:44'),
(152, 21, '1770487722_0984e3817f32b79a.jpg', '23555986-bedroom-8428516_1920.jpg', '2026-02-07 18:08:42'),
(153, 21, '1770487722_ff019ee9bc511d20.jpg', '23555986-bedroom-8714864_1920.jpg', '2026-02-07 18:08:42'),
(154, 21, '1770487723_6604a428b950090c.jpg', '23555986-building-8323956_1920.jpg', '2026-02-07 18:08:43'),
(155, 21, '1770487723_e38a6b32d95984b1.jpg', '23555986-building-8428563_1920.jpg', '2026-02-07 18:08:43'),
(156, 21, '1770487723_633caf9617b18395.jpg', '23555986-dining-room-8539236_1920.jpg', '2026-02-07 18:08:43'),
(157, 21, '1770487723_4801303421991bd9.jpg', '23555986-interior-8323946_1920.jpg', '2026-02-07 18:08:43'),
(158, 21, '1770487723_9899029103bd2a7e.jpg', '23555986-kitchen-6893082_1920.jpg', '2026-02-07 18:08:43'),
(159, 21, '1770487723_57e0593f0f9adfb3.jpg', '23555986-kitchen-8403075_1920.jpg', '2026-02-07 18:08:43'),
(160, 21, '1770487723_3911fd0dbfe9c75a.jpg', '23555986-kitchen-8900762_1920.jpg', '2026-02-07 18:08:43'),
(161, 21, '1770487723_e5374df83bf20c2a.jpg', '23555986-kitchen-9071354_1920.jpg', '2026-02-07 18:08:44'),
(162, 21, '1770487724_8364ac919830936a.jpg', 'shadowfirearts-kitchen-1940175_1920.jpg', '2026-02-07 18:08:44'),
(163, 21, '1770487753_3666a3f65f5c6dcf.jpg', 'paulbr75-new-home-1633889_1920.jpg', '2026-02-07 18:09:14'),
(164, 20, '1770487879_1cccd910cd26d468.jpg', '23555986-bedroom-8428424_1920.jpg', '2026-02-07 18:11:19'),
(165, 20, '1770487879_b100497adcb7f902.jpg', '23555986-building-8323953_1920.jpg', '2026-02-07 18:11:19'),
(166, 20, '1770487879_e26911e6c6f450f4.jpg', '23555986-kitchen-8874296_1920.jpg', '2026-02-07 18:11:20'),
(167, 20, '1770487880_cd9345d4860f184b.jpg', '23555986-kitchen-9011234_1920.jpg', '2026-02-07 18:11:20'),
(168, 20, '1770487880_765bfaabd1d8dc53.jpg', '23555986-kitchen-island-8260381_1920.jpg', '2026-02-07 18:11:20'),
(169, 20, '1770487880_596655c5033d21be.jpg', '23555986-living-room-8260384_1920.jpg', '2026-02-07 18:11:20'),
(170, 20, '1770487880_1b29e839cb36eac7.jpg', '23555986-real-estate-9142435_1920.jpg', '2026-02-07 18:11:20'),
(171, 20, '1770487880_8b67b42b7d6116c1.jpg', '23555986-table-8403047_1920.jpg', '2026-02-07 18:11:20'),
(172, 20, '1770487880_56d4483ad0e37db8.jpg', 'atanaspaskalev-interior-4226020_1920.jpg', '2026-02-07 18:11:20'),
(173, 20, '1770487880_4e0e990ada3b4345.jpg', 'paulbr75-multi-family-1693705_1920.jpg', '2026-02-07 18:11:21'),
(174, 20, '1770487881_a5760398df585aef.jpg', 'rizwankhewa-home-437206_1920.jpg', '2026-02-07 18:11:21'),
(175, 20, '1770487894_9ca3a54a5c5e2631.jpg', '23555986-kitchen-9011264_1920.jpg', '2026-02-07 18:11:34'),
(176, 28, '1770488024_99f4b3730d9199ba.jpg', '23555986-real-estate-6893060_1920.jpg', '2026-02-07 18:13:44'),
(177, 28, '1770488024_0a59f7e32cfc1433.jpg', '23555986-real-estate-7132382_1920.jpg', '2026-02-07 18:13:44'),
(178, 28, '1770488024_995675b0722ccb9d.jpg', '23555986-room-9011229_1920.jpg', '2026-02-07 18:13:44'),
(179, 28, '1770488024_b18ccb3b380476c8.jpg', 'johnphotographyangers-real-estate-8760600_1920.jpg', '2026-02-07 18:13:44'),
(180, 28, '1770488024_ca7d5084e094bd9a.jpg', 'medinalab-living-room-1821636_1920.jpg', '2026-02-07 18:13:45'),
(181, 28, '1770488025_7a63fe4e4ab9070a.jpg', 'piro4d-hallway-2228277_1920.jpg', '2026-02-07 18:13:45'),
(182, 28, '1770488025_a9cab9ece1d996e1.jpg', 'piro4d-kitchen-1687121_1920.jpg', '2026-02-07 18:13:45'),
(183, 28, '1770488025_9379a90bcb89b6aa.jpg', 'piro4d-living-room-1643855_1920.jpg', '2026-02-07 18:13:45'),
(184, 28, '1770488025_6b084bfb76dbdc12.jpg', 'randyjost-architecture-5339245_1920.jpg', '2026-02-07 18:13:45'),
(185, 28, '1770488025_58e82d2b57e6f1be.jpg', 'shadowfirearts-bedroom-1940168_1920.jpg', '2026-02-07 18:13:45'),
(186, 28, '1770488025_41f4677e8eeb03d1.jpg', 'sunriseforever-closet-4730589_1920.jpg', '2026-02-07 18:13:45'),
(187, 28, '1770488034_f5fabc8ee0ff91db.jpg', 'artisticoperations-family-home-2727636_1920.jpg', '2026-02-07 18:13:54'),
(188, 29, '1770488198_6c8f7aeb72343d08.jpg', '23555986-hallway-8896571_1920.jpg', '2026-02-07 18:16:38'),
(189, 29, '1770488198_3f1587c603e44777.jpg', '23555986-kitchen-8260356_1920.jpg', '2026-02-07 18:16:39'),
(190, 29, '1770488199_2e2650d357458596.jpg', '23555986-kitchen-8260412_1920.jpg', '2026-02-07 18:16:39'),
(191, 29, '1770488199_a274f24b7ad0c9f5.jpg', '23555986-living-room-8260397_1920.jpg', '2026-02-07 18:16:39'),
(192, 29, '1770488199_3ed1c4189df30386.jpg', '23555986-living-room-8260413_1920.jpg', '2026-02-07 18:16:39'),
(193, 29, '1770488199_ba499f1c8a9821df.jpg', '23555986-living-room-8874224_1920.jpg', '2026-02-07 18:16:39'),
(194, 29, '1770488199_c3f765f5e25f283c.jpg', '23555986-living-room-8896505_1920.jpg', '2026-02-07 18:16:40'),
(195, 29, '1770488200_9a777b5b2f4388fd.jpg', '23555986-living-room-8896524_1920.jpg', '2026-02-07 18:16:40'),
(196, 29, '1770488200_5d6623b04acceaa6.jpg', '23555986-living-room-9011266_1920.jpg', '2026-02-07 18:16:40'),
(197, 29, '1770488200_23764a465b8f0666.jpg', '23555986-real-estate-8900764_1920.jpg', '2026-02-07 18:16:40'),
(198, 29, '1770488200_22eb3037c976a2d8.jpg', '23555986-real-estate-9142543_1920.jpg', '2026-02-07 18:16:40'),
(199, 29, '1770488200_bf952f81e19d2850.jpg', 'getlostmike-real-estate-6846366_1920.jpg', '2026-02-07 18:16:40'),
(200, 30, '1770488352_23b3289d36984a5c.jpg', '23555986-bathroom-6893077_1920.jpg', '2026-02-07 18:19:12'),
(201, 30, '1770488352_3247da56fa651839.jpg', '23555986-bedroom-8501744_1920.jpg', '2026-02-07 18:19:13'),
(202, 30, '1770488353_a1b4df9461c1b44e.jpg', '23555986-building-8323952_1920.jpg', '2026-02-07 18:19:13'),
(203, 30, '1770488353_bcd464a269f82314.jpg', '23555986-building-8428561_1920.jpg', '2026-02-07 18:19:13'),
(204, 30, '1770488353_36a8b396401abedc.jpg', '23555986-building-8428562_1920.jpg', '2026-02-07 18:19:13'),
(205, 30, '1770488353_3580b9c33c7e1f0f.jpg', '23555986-dining-room-9011268_1920.jpg', '2026-02-07 18:19:13'),
(206, 30, '1770488353_bf60a1c78dffced6.jpg', '23555986-hallway-8385162_1920.jpg', '2026-02-07 18:19:13'),
(207, 30, '1770488353_69052da5f0ab5987.jpg', '23555986-hallway-8539140_1920.jpg', '2026-02-07 18:19:13'),
(208, 30, '1770488353_377e32cf486f0dc1.jpg', '23555986-hallway-9011227_1920.jpg', '2026-02-07 18:19:13'),
(209, 30, '1770488353_6f7975e9e7edc250.jpg', '23555986-kids-room-8896520_1920.jpg', '2026-02-07 18:19:14'),
(210, 30, '1770488354_b3727b619494b944.jpg', '23555986-kitchen-8403074_1920.jpg', '2026-02-07 18:19:14'),
(211, 30, '1770488354_2d5881c4a3033263.jpg', 'ajs1-food-5391386_1920.jpg', '2026-02-07 18:19:14'),
(212, 31, '1770488478_e53c557e446ac1fb.jpg', '23555986-apartment-8896530_1920.jpg', '2026-02-07 18:21:18'),
(213, 31, '1770488479_a59e7db39a15704f.jpg', '23555986-bathroom-6893066_1920.jpg', '2026-02-07 18:21:19'),
(214, 31, '1770488479_d91c3a1e483867cd.jpg', '23555986-dining-area-8260415_1920.jpg', '2026-02-07 18:21:19'),
(215, 31, '1770488479_df9004c19d9aa516.jpg', '23555986-kitchen-8368672_1920(1).jpg', '2026-02-07 18:21:19'),
(216, 31, '1770488479_b4f5ab9716158588.jpg', '23555986-kitchen-8368672_1920.jpg', '2026-02-07 18:21:19'),
(217, 31, '1770488479_c01927ea8c212d9e.jpg', '23555986-living-room-8260315_1920.jpg', '2026-02-07 18:21:19'),
(218, 31, '1770488479_ef1cd4ee967c1ea5.jpg', '23555986-living-room-8260354_1920.jpg', '2026-02-07 18:21:19'),
(219, 31, '1770488479_b0920267c17658e9.jpg', '23555986-living-room-8368638_1920.jpg', '2026-02-07 18:21:19'),
(220, 31, '1770488479_90e10d62054f324f.jpg', 'piro4d-gallery-1448047_1920.jpg', '2026-02-07 18:21:20'),
(221, 31, '1770488480_a3da91c4cd2e1b61.jpg', 'piro4d-kitchen-1543493_1920.jpg', '2026-02-07 18:21:20'),
(222, 31, '1770488480_efaa3323b2c6437a.jpg', 'qimono-bedroom-3778695_1920.jpg', '2026-02-07 18:21:20'),
(223, 31, '1770488487_9dc871817f726615.jpg', 'leohoho-condominium-6377942_1920.jpg', '2026-02-07 18:21:27'),
(225, 33, '1770550380_07b067e1cbc4badd.jpg', 'bergslay-blue-wells-5201229_1920.jpg', '2026-02-08 11:33:00'),
(226, 33, '1770550380_780bde1e6f460a77.jpg', 'bergslay-gondava-5202064_1920.jpg', '2026-02-08 11:33:00'),
(227, 33, '1770550380_8bf02dba7cd66609.jpg', 'bergslay-gondava-5202066_1920.jpg', '2026-02-08 11:33:00'),
(228, 33, '1770550380_52b35e0286cc797e.jpg', 'chiemseherin-forest-6828983_1920.jpg', '2026-02-08 11:33:00'),
(229, 33, '1770550380_4b4f68bb7863d1b4.jpg', 'couleur-fall-2800880_1920.jpg', '2026-02-08 11:33:01'),
(231, 33, '1770550381_73a6d29581c9535c.jpg', 'ductinh91-mountains-8404362_1920.jpg', '2026-02-08 11:33:01'),
(232, 33, '1770550381_49853e0b51721b92.jpg', 'fietzfotos-fall-8404115_1920.jpg', '2026-02-08 11:33:01'),
(233, 33, '1770550381_91200f57d9a4b0cb.jpg', 'fietzfotos-nature-6620939_1920.jpg', '2026-02-08 11:33:01'),
(234, 33, '1770550381_2ad9efcf703983be.jpg', 'fietzfotos-trees-3076834_1920.jpg', '2026-02-08 11:33:01'),
(235, 33, '1770550381_a372fc718f807d7a.jpg', 'glavo-field-5932123_1920.jpg', '2026-02-08 11:33:02'),
(237, 33, '1770550423_073aaaa8d0a282c3.jpg', 'bergslay-blue-wells-5201227_1920.jpg', '2026-02-08 11:33:43'),
(238, 33, '1770550434_4917bc085fcdbd7c.jpg', 'day_nice1107-park-1973434_1920.jpg', '2026-02-08 11:33:54'),
(239, 34, '1770550659_ed09e79329dbed17.jpg', 'jason_reid_photography-mountain-9726891_1920.jpg', '2026-02-08 11:37:39'),
(240, 34, '1770550659_27c5a5bd1eb0f549.jpg', 'jplenio-tree-lined-path-3163913_1920.jpg', '2026-02-08 11:37:39'),
(241, 34, '1770550660_c7e30c621d27679f.jpg', 'kapa65-chestnut-tree-5138962_1920.jpg', '2026-02-08 11:37:40'),
(242, 34, '1770550660_e6d0d5553c67d880.jpg', 'kodl68-autumn-9251331_1920.jpg', '2026-02-08 11:37:40'),
(243, 34, '1770550660_3b1df9e803b0dda7.jpg', 'neighingmustang-cardiff-2607588_1920.jpg', '2026-02-08 11:37:40'),
(244, 34, '1770550660_a8155577f29140c2.jpg', 'peggychoucair-trees-6855857_1920.jpg', '2026-02-08 11:37:40'),
(245, 34, '1770550660_d8048920aaab98eb.jpg', 'shogun-nature-7897683_1920.jpg', '2026-02-08 11:37:40'),
(246, 34, '1770550660_f166ec787180a517.jpg', 'shogun-trees-8451481_1920.jpg', '2026-02-08 11:37:40'),
(247, 34, '1770550660_178a76a75d62a014.jpg', 'shogun-trees-8458466_1920.jpg', '2026-02-08 11:37:40'),
(248, 34, '1770550661_64f6b6074713a07d.jpg', 'shogun-trees-8458467_1920.jpg', '2026-02-08 11:37:41'),
(249, 34, '1770550661_7ac20e0e0838d566.jpg', 'vikino-winter-4779061_1920.jpg', '2026-02-08 11:37:41'),
(250, 34, '1770550671_58529026f1e00a75.jpg', 'jupilu-countryside-6700296_1920.jpg', '2026-02-08 11:37:51');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `role` enum('admin','agent','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$y603rlHaFd3X4m9dFw104uMg2Ji83WyafYuqVCd0qCM8Fz9pzXHQ2', 'Administrator', 'admin', '2026-01-15 09:46:11');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `agent_id` (`agent_id`);

--
-- Tablo için indeksler `property_images`
--
ALTER TABLE `property_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_id` (`property_id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `agents`
--
ALTER TABLE `agents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Tablo için AUTO_INCREMENT değeri `property_images`
--
ALTER TABLE `property_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `properties`
--
ALTER TABLE `properties`
  ADD CONSTRAINT `properties_ibfk_1` FOREIGN KEY (`agent_id`) REFERENCES `agents` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `property_images`
--
ALTER TABLE `property_images`
  ADD CONSTRAINT `property_images_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
