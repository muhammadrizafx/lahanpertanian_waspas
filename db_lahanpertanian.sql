/*
 Navicat Premium Data Transfer

 Source Server         : mysql
 Source Server Type    : MySQL
 Source Server Version : 50624
 Source Host           : localhost:3306
 Source Schema         : db_lahanpertanian

 Target Server Type    : MySQL
 Target Server Version : 50624
 File Encoding         : 65001

 Date: 14/09/2022 11:28:04
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for tbl_alternatif
-- ----------------------------
DROP TABLE IF EXISTS `tbl_alternatif`;
CREATE TABLE `tbl_alternatif`  (
  `kode` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nama` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `kesuburan` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `ketinggian` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `temperatur` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `curah` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `daerah` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_alternatif
-- ----------------------------
INSERT INTO `tbl_alternatif` VALUES ('A1', 'Kelurahan tanah merah', '60', '60', '40', '30', NULL);
INSERT INTO `tbl_alternatif` VALUES ('A2', 'Jl bhakti karya', '60', '60', '60', '30', NULL);
INSERT INTO `tbl_alternatif` VALUES ('A3', 'Kelurahan tunggoro', '40', '60', '20', '20', NULL);
INSERT INTO `tbl_alternatif` VALUES ('A4', 'Jl binjai kuala', '60', '60', '60', '30', NULL);
INSERT INTO `tbl_alternatif` VALUES ('A5', 'Jl padang brahrang', '40', '60', '40', '30', NULL);
INSERT INTO `tbl_alternatif` VALUES ('A6', 'Jl sei lepan', '40', '60', '40', '20', NULL);
INSERT INTO `tbl_alternatif` VALUES ('A7', 'jl gugus depan', '60', '60', '60', '30', NULL);
INSERT INTO `tbl_alternatif` VALUES ('A8', 'Jl gn kawi', '60', '60', '20', '20', NULL);
INSERT INTO `tbl_alternatif` VALUES ('A9', 'Jl gn selamet', '40', '60', '20', '20', NULL);
INSERT INTO `tbl_alternatif` VALUES ('A10', 'Kelurahan Mencirim', '40', '60', '20', '20', NULL);

-- ----------------------------
-- Table structure for tbl_rangking
-- ----------------------------
DROP TABLE IF EXISTS `tbl_rangking`;
CREATE TABLE `tbl_rangking`  (
  `id_prediksi` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nama_lahan` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nilai_akhir` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `daerah` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_rangking
-- ----------------------------
INSERT INTO `tbl_rangking` VALUES ('P0001', 'Kelurahan tanah merah', '1.0044225212084', '');
INSERT INTO `tbl_rangking` VALUES ('P0002', 'Jl bhakti karya', '0.95769667570315', '');
INSERT INTO `tbl_rangking` VALUES ('P0003', 'Kelurahan tunggoro', '0.96783807329228', '');
INSERT INTO `tbl_rangking` VALUES ('P0004', 'Jl binjai kuala', '0.96460160486322', '');
INSERT INTO `tbl_rangking` VALUES ('P0005', 'Jl padang brahrang', '0.97671458776615', '');
INSERT INTO `tbl_rangking` VALUES ('P0006', 'Jl sei lepan', '0.94899222849069', '');
INSERT INTO `tbl_rangking` VALUES ('P0007', 'jl gugus depan', '0.97172907181314', '');
INSERT INTO `tbl_rangking` VALUES ('P0008', 'Jl gn kawi', '1.0201499073197', '');
INSERT INTO `tbl_rangking` VALUES ('P0009', 'Jl gn selamet', '0.98485338836749', '');
INSERT INTO `tbl_rangking` VALUES ('P00010', 'Kelurahan Mencirim', '1.0074999394758', '');

-- ----------------------------
-- Table structure for tbl_tampung
-- ----------------------------
DROP TABLE IF EXISTS `tbl_tampung`;
CREATE TABLE `tbl_tampung`  (
  `K1` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `K2` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `K3` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `K4` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_tampung
-- ----------------------------
INSERT INTO `tbl_tampung` VALUES ('1', '1', '0.9375', '0.84');
INSERT INTO `tbl_tampung` VALUES ('0.963636', '1', '0.78125', '0.84');
INSERT INTO `tbl_tampung` VALUES ('0.815385', '1', '0.96875', '1');
INSERT INTO `tbl_tampung` VALUES ('0.981481', '1', '0.78125', '0.84');
INSERT INTO `tbl_tampung` VALUES ('0.929825', '1', '0.9375', '0.84');
INSERT INTO `tbl_tampung` VALUES ('0.84127', '1', '0.9375', '0.88');
INSERT INTO `tbl_tampung` VALUES ('1', '1', '0.78125', '0.84');
INSERT INTO `tbl_tampung` VALUES ('0.981481', '1', '0.96875', '0.92');
INSERT INTO `tbl_tampung` VALUES ('0.84127', '1', '1', '1');
INSERT INTO `tbl_tampung` VALUES ('0.929825', '1', '0.96875', '0.96');

-- ----------------------------
-- Table structure for tbl_user
-- ----------------------------
DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE `tbl_user`  (
  `username` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `kategori` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_user
-- ----------------------------
INSERT INTO `tbl_user` VALUES ('admin', 'admin1', 'admin');
INSERT INTO `tbl_user` VALUES ('admin', 'admin', 'user');

SET FOREIGN_KEY_CHECKS = 1;
