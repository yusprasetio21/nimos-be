/*
 Navicat Premium Data Transfer

 Source Server         : LAPTOP
 Source Server Type    : PostgreSQL
 Source Server Version : 140004 (140004)
 Source Host           : localhost:5432
 Source Catalog        : backapp
 Source Schema         : public

 Target Server Type    : PostgreSQL
 Target Server Version : 140004 (140004)
 File Encoding         : 65001

 Date: 02/09/2025 12:15:58
*/


-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS "public"."users";
CREATE TABLE "public"."users" (
  "id" int8 NOT NULL DEFAULT nextval('users_id_seq'::regclass),
  "name" varchar(125) COLLATE "pg_catalog"."default" NOT NULL,
  "password" varchar(125) COLLATE "pg_catalog"."default" NOT NULL,
  "category" int4,
  "email" varchar(125) COLLATE "pg_catalog"."default" NOT NULL,
  "email_verified_at" timestamp(0),
  "is_active" int4 NOT NULL,
  "remember_token" varchar(100) COLLATE "pg_catalog"."default",
  "created_at" timestamp(0),
  "updated_at" timestamp(0),
  "deleted_at" timestamp(0),
  "parent_id" int8,
  "email_organization" varchar(125) COLLATE "pg_catalog"."default",
  "organization_id" int8
)
;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO "public"."users" VALUES (1, 'Carlie Bogan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'superadmin@localhost', '2023-02-08 22:23:24', 1, 'OjAttS2r1a', '2023-02-08 22:23:24', '2023-02-08 22:23:24', NULL, NULL, 'jacobi.deanna@herzog.net', 56);
INSERT INTO "public"."users" VALUES (4, 'Gideon Schulist', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'station@localhost', '2023-02-08 22:23:24', 1, 'ufpt6dj8Wh', '2023-02-08 22:23:24', '2023-02-08 22:23:24', NULL, 3, 'louvenia.walker@miller.org', 56);
INSERT INTO "public"."users" VALUES (3, 'PIC Station', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'pic@localhost', '2023-02-08 22:23:24', 1, 'HfBSu2q5e6', '2023-02-08 22:23:24', '2025-04-21 14:35:11', NULL, NULL, 'bauch.clinton@gmail.com', 56);
INSERT INTO "public"."users" VALUES (18, '96535', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'paloh@test.com', NULL, 1, NULL, '2025-04-21 15:00:02', '2025-04-21 15:00:02', NULL, NULL, 'paloh@bmkg.go.id', 56);
INSERT INTO "public"."users" VALUES (6, 'rizki', '$2y$10$yGq4NHulR10sfS9f3uC3yuEj4XwOn2V5yOFyXSGv38Kh/Gozg8TVW', 1, 'rizkinovianti89@gmail.com_deleted_20230307143105', '2023-02-21 09:25:31', 1, NULL, '2023-02-21 09:25:15', '2023-03-07 14:31:05', '2023-03-07 14:31:05', NULL, 'rizkiovianti@bmkg.go.id', 1);
INSERT INTO "public"."users" VALUES (7, 'rizki', '$2y$10$GmRttf/W7D2Hc30ysk04FeMQqxLlda7by1rrbRbzxDM/HybG9CNDa', 1, 'rizkinovianti89@gmail.com', NULL, 1, NULL, '2023-03-07 14:31:19', '2023-03-07 14:37:35', NULL, NULL, 'rizkinovianti@bmkg.co.id', 4);
INSERT INTO "public"."users" VALUES (8, 'rizki', '$2y$10$vDxDAKSYyoAU88rn/OMjc.xK8R7PKENgQ3qIV28Mlv7N3VRkxYYnq', 1, 'rizkinovianti17@gmail.com', NULL, 1, NULL, '2023-03-07 14:40:44', '2023-03-07 14:40:44', NULL, NULL, 'rizkinovianti17@bmkg.co.id', 56);
INSERT INTO "public"."users" VALUES (9, 'Test 123', '$2y$10$GJcBA4.SLPK26cxUnv.ZBuH/J09InlES.EllSj7e1EfK7LNW6dQtW', 1, 'mahisaajy@gmail.com', NULL, 1, NULL, '2023-03-08 08:34:24', '2023-03-08 08:34:24', NULL, NULL, 'mahisa.ajy@bmkg.go.id', 56);
INSERT INTO "public"."users" VALUES (10, 'gfdogd', '$2y$10$tRW.T0Ut3tRXhM0YZDZOEu3RBJ./mgraEgJi0kXtQySsDflrAhNp6', 1, 'fdsf@res', NULL, 1, NULL, '2023-03-08 13:33:56', '2023-03-08 13:33:56', NULL, NULL, 'gd@rs', 2794);
INSERT INTO "public"."users" VALUES (11, 'rizki', '$2y$10$BkkAVSVfWAg2x7vyPvF6TuEor3Vv5iD4MKcErg8nGn0TA84MLm.7y', 1, 'hanapi@bmkg.go.id', '2023-03-10 10:00:13', 1, NULL, '2023-03-10 09:59:42', '2023-03-10 10:00:13', NULL, NULL, 'coba@gmail', 2793);
INSERT INTO "public"."users" VALUES (12, 'siabah', '$2y$10$pmBvt0HwAxIXGb3isRZFG.dTYP2dsFXAJnplJWud19ACpKBhYpNCS', 1, 'siabah.kmy@gmail.com', NULL, 1, NULL, '2023-03-10 10:00:18', '2023-03-10 10:00:18', NULL, NULL, 'siabah.kmy@gmail.com', 56);
INSERT INTO "public"."users" VALUES (5, 'riza', '$2y$10$kdPRVM.J8JHpi7GyORQdGOoQ7alvXbIsjJdQjEBQimRdQExnbCV/y', 1, 'choirurizaa@gmail.com', '2023-02-09 11:58:09', 1, NULL, '2023-02-09 11:57:05', '2023-04-15 00:54:00', NULL, NULL, 'choirurizaa@gmail.com', 2824);
INSERT INTO "public"."users" VALUES (13, 'Putri', '$2y$10$rb2w1/2rv/MIzv2GU/wZa.xi04XB/A9Ges4kUHTiP6T4lf0pAD/2G', 1, 'wahabputri@gmail.com', '2023-06-12 10:59:29', 1, NULL, '2023-06-12 10:58:14', '2023-06-12 10:59:29', NULL, NULL, 'putri.wahab@bmkg.go.id', 2);
INSERT INTO "public"."users" VALUES (14, 'Naira Lentera', '$2y$10$uvVubZORGblcT0b4yMTWIOHcHfcQnGqGjjAvtfNWOffFYr/AYhmf6', 1, 'putri.wahab@bmkg.go.id', '2023-06-12 13:32:11', 1, NULL, '2023-06-12 13:30:18', '2023-06-12 13:32:11', NULL, NULL, 'wahabputri@gmail.com', 2);
INSERT INTO "public"."users" VALUES (15, 'sulkhi coba', '$2y$10$wmVnmqwV/rdPjBB5AoUmAuyphse7aZFEnPxeyXwm6IO8DN8XazRoK', 2, 'sulkhi@agusibrah.im_deleted_20240124144454', NULL, 1, NULL, '2024-01-24 14:40:38', '2024-01-24 14:44:54', '2024-01-24 14:44:54', NULL, NULL, NULL);
INSERT INTO "public"."users" VALUES (24, 'pengguna55', '$2y$10$wE6OqpZbSdvzZeX3R22Ya.IMUlkctJzpd6OHPDRiRU987iaOziEYa', 1, 'dimonluceshin@glowible.com', '2025-08-20 14:11:41', 1, NULL, '2025-08-20 14:10:57', '2025-08-20 14:11:41', NULL, NULL, 'dimonluceshin@glowible.com', 56);
INSERT INTO "public"."users" VALUES (16, 'sulkhilagi', '$2y$10$TErMojaBt1CGG66k3O7H7e4b8Je8rycurA6CWGd1rawFfpcFqb6Vu', 1, 'sulkhi25@gmail.com', '2024-01-24 15:08:53', 1, NULL, '2024-01-24 14:46:05', '2024-01-24 15:11:25', NULL, NULL, 'sulkhi@bmkg.go.id', 56);
INSERT INTO "public"."users" VALUES (17, 'sulkhi1', '$2y$10$INwGM1q9R52K7a0q0Drq2.6zgGA28lzAn5ny0Yq2whK6oZwpIsKk2', 1, 'sulkhi@bmkg.go.id', '2024-02-12 14:12:25', 1, NULL, '2024-02-12 13:59:20', '2024-02-12 14:12:25', NULL, NULL, 'sulkhi@bmkg.go.id', 56);
INSERT INTO "public"."users" VALUES (19, 'Pengguna1', '$2y$10$vx1IXjO2UfNO9Mh8ZMLAyutuJjwjtExn2MNyOu8YRIv2cWxnh7YNu', 1, 'deebmg@gmail.com', '2025-08-19 14:10:50', 1, 'qoqhbSGL5knhuBawLN9AyMuOPWlzJ72BupCFifehSAMwWLSSaLRlxwEYM2Cn', '2025-08-19 14:05:49', '2025-08-19 14:20:15', NULL, NULL, 'bmkg@bmkg.go.id', 56);
INSERT INTO "public"."users" VALUES (2, 'Administrator', '$2y$10$/PHtKqveYVtEaqAuadXTMOMf0DUaum19MoIBgXjaCameyKqd5KVK.', 1, 'admin@localhost', '2023-02-08 22:23:24', 1, 'TAJXz2iZqC', '2023-02-08 22:23:24', '2025-04-21 14:23:23', NULL, NULL, 'admin.nimos@bmkg.go.id', 56);
INSERT INTO "public"."users" VALUES (20, 'zulkarnain', '$2y$10$tXn4zHrTbSg4Du5VgH1fNuUkYVOMhRQk6MUVxsSsdMbP1CWUCn96O', 1, 'zulkarnain.adnan@gmail.com', '2025-08-19 14:25:18', 1, NULL, '2025-08-19 14:24:41', '2025-08-19 14:25:18', NULL, NULL, 'zulkarnain.adnan@bmkg.go.id', 56);
INSERT INTO "public"."users" VALUES (22, 'Sulkhis', '$2y$10$Q5gRfP9MxKUZ9Uo/iWk9zeJvXtp/ZbsGdGf9ZiGA85ctxFMbpKOqS', 1, 'smile123@anhvip9999.com', '2025-08-19 20:44:22', 1, NULL, '2025-08-19 20:41:39', '2025-08-19 20:44:22', NULL, NULL, 'smile12@anhvip9999.com', 24);
INSERT INTO "public"."users" VALUES (21, 'Sulkhiii', '$2y$10$rfuN6unEYNZRdlaoCfEHju..z/F5ht4qW7.QSrqQbyQJDitAoV7Vm', 1, 'smile1@anhvip9999.com_deleted_20250819204707', '2025-08-19 20:35:33', 1, NULL, '2025-08-19 20:33:04', '2025-08-19 20:47:07', '2025-08-19 20:47:07', NULL, 'rezmax@anhvip9999.com', 66);
INSERT INTO "public"."users" VALUES (23, 'Stasiun Meteorologi Ranai', '$2y$10$ah.1TvI./CQD1P7QFvNt5uqkSjrRk.3TC1a/CYnH4nIKovF0kLF8e', 1, 'fun1@anhvip9999.com', '2025-08-19 21:04:08', 1, NULL, '2025-08-19 20:58:36', '2025-08-19 21:04:08', NULL, NULL, 'fun1@anhvip9999.com', 56);

-- ----------------------------
-- Uniques structure for table users
-- ----------------------------
ALTER TABLE "public"."users" ADD CONSTRAINT "users_email_unique" UNIQUE ("email");

-- ----------------------------
-- Primary Key structure for table users
-- ----------------------------
ALTER TABLE "public"."users" ADD CONSTRAINT "users_pkey" PRIMARY KEY ("id");

-- ----------------------------
-- Foreign Keys structure for table users
-- ----------------------------
ALTER TABLE "public"."users" ADD CONSTRAINT "users_organization_id_foreign" FOREIGN KEY ("organization_id") REFERENCES "public"."organizations" ("id") ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE "public"."users" ADD CONSTRAINT "users_parent_id_foreign" FOREIGN KEY ("parent_id") REFERENCES "public"."users" ("id") ON DELETE CASCADE ON UPDATE CASCADE;
