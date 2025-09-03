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

 Date: 02/09/2025 13:39:27
*/


-- ----------------------------
-- Table structure for permissions
-- ----------------------------
DROP TABLE IF EXISTS "public"."permissions";
CREATE TABLE "public"."permissions" (
  "id" int8 NOT NULL DEFAULT nextval('permissions_id_seq'::regclass),
  "name" varchar(125) COLLATE "pg_catalog"."default" NOT NULL,
  "guard_name" varchar(125) COLLATE "pg_catalog"."default" NOT NULL,
  "created_at" timestamp(0),
  "updated_at" timestamp(0)
)
;

-- ----------------------------
-- Records of permissions
-- ----------------------------
INSERT INTO "public"."permissions" VALUES (1, 'viewAny user', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (2, 'view user', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (3, 'create user', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (4, 'update user', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (5, 'delete user', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (6, 'restore user', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (7, 'forceDelete user', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (15, 'viewAny role', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (16, 'view role', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (17, 'create role', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (18, 'update role', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (19, 'delete role', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (22, 'viewAny permission', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (23, 'view permission', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (24, 'create permission', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (25, 'update permission', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (26, 'delete permission', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (30, 'view profile', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (36, 'viewAny organization', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (37, 'view organization', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (38, 'create organization', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (39, 'update organization', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (40, 'delete organization', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (43, 'viewAny address', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (44, 'view address', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (45, 'create address', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (46, 'update address', 'api', '2023-02-08 22:22:17', '2023-02-08 22:22:17');
INSERT INTO "public"."permissions" VALUES (47, 'delete address', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (48, 'restore address', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (49, 'forceDelete address', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (50, 'viewAny postal_code', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (51, 'view postal_code', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (52, 'create postal_code', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (53, 'update postal_code', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (54, 'delete postal_code', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (57, 'viewAny village', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (58, 'view village', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (59, 'create village', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (60, 'update village', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (61, 'delete village', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (64, 'viewAny district', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (65, 'view district', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (66, 'create district', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (67, 'update district', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (68, 'delete district', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (71, 'viewAny city', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (72, 'view city', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (73, 'create city', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (74, 'update city', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (75, 'delete city', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (78, 'viewAny province', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (79, 'view province', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (80, 'create province', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (81, 'update province', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (82, 'delete province', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (85, 'viewAny country', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (86, 'view country', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (87, 'create country', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (88, 'update country', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (89, 'delete country', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (92, 'viewAny coordinate', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (93, 'view coordinate', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (94, 'create coordinate', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (95, 'update coordinate', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (96, 'delete coordinate', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (97, 'restore coordinate', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (98, 'forceDelete coordinate', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (99, 'viewAny geopositioning_method', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (100, 'view geopositioning_method', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (101, 'create geopositioning_method', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (102, 'update geopositioning_method', 'api', '2023-02-08 22:22:18', '2023-02-08 22:22:18');
INSERT INTO "public"."permissions" VALUES (103, 'delete geopositioning_method', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (106, 'viewAny declared_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (107, 'view declared_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (108, 'create declared_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (109, 'update declared_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (110, 'delete declared_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (113, 'viewAny operating_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (114, 'view operating_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (115, 'create operating_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (116, 'update operating_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (117, 'delete operating_status', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (120, 'viewAny station_type', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (121, 'view station_type', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (122, 'create station_type', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (123, 'update station_type', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (124, 'delete station_type', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (127, 'viewAny station', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (128, 'view station', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (129, 'create station', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (130, 'update station', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (131, 'delete station', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (132, 'restore station', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (133, 'forceDelete station', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (134, 'viewAny station_assignment', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (135, 'view station_assignment', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (136, 'create station_assignment', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (137, 'update station_assignment', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (138, 'delete station_assignment', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (139, 'restore station_assignment', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (140, 'forceDelete station_assignment', 'api', '2023-02-08 22:22:19', '2023-02-08 22:22:19');
INSERT INTO "public"."permissions" VALUES (141, 'viewAny station_observation', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (142, 'view station_observation', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (143, 'create station_observation', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (144, 'update station_observation', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (145, 'delete station_observation', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (148, 'viewAny station_contact', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (149, 'view station_contact', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (150, 'create station_contact', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (151, 'update station_contact', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (152, 'delete station_contact', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (162, 'viewAny station_bibliography', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (163, 'view station_bibliography', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (164, 'create station_bibliography', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (165, 'update station_bibliography', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (166, 'delete station_bibliography', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (169, 'viewAny station_document', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (170, 'view station_document', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (171, 'create station_document', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (172, 'update station_document', 'api', '2023-02-08 22:22:20', '2023-02-08 22:22:20');
INSERT INTO "public"."permissions" VALUES (173, 'delete station_document', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (176, 'viewAny parameter_text', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (177, 'view parameter_text', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (178, 'create parameter_text', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (179, 'update parameter_text', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (180, 'delete parameter_text', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (183, 'viewAny news', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (184, 'view news', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (185, 'create news', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (186, 'update news', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (187, 'delete news', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (190, 'viewAny menu', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (191, 'view menu', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (192, 'create menu', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (193, 'update menu', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (194, 'delete menu', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (195, 'restore menu', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (196, 'forceDelete menu', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (198, 'view menu_dashboard_adm', 'api', '2023-02-08 22:22:21', '2023-02-08 22:22:21');
INSERT INTO "public"."permissions" VALUES (205, 'view menu_dashboard_pic', 'api', '2023-02-08 22:22:22', '2023-02-08 22:22:22');
INSERT INTO "public"."permissions" VALUES (212, 'view menu_dashboard_user', 'api', '2023-02-08 22:22:22', '2023-02-08 22:22:22');
INSERT INTO "public"."permissions" VALUES (219, 'view menu_metadata', 'api', '2023-02-08 22:22:22', '2023-02-08 22:22:22');
INSERT INTO "public"."permissions" VALUES (226, 'view menu_my_station', 'api', '2023-02-08 22:22:23', '2023-02-08 22:22:23');
INSERT INTO "public"."permissions" VALUES (233, 'view menu_station_characteristic', 'api', '2023-02-08 22:22:23', '2023-02-08 22:22:23');
INSERT INTO "public"."permissions" VALUES (240, 'view menu_station_observation', 'api', '2023-02-08 22:22:23', '2023-02-08 22:22:23');
INSERT INTO "public"."permissions" VALUES (247, 'view menu_station_document', 'api', '2023-02-08 22:22:24', '2023-02-08 22:22:24');
INSERT INTO "public"."permissions" VALUES (254, 'view menu_station_bibliography', 'api', '2023-02-08 22:22:24', '2023-02-08 22:22:24');
INSERT INTO "public"."permissions" VALUES (261, 'view menu_station_contact', 'api', '2023-02-08 22:22:25', '2023-02-08 22:22:25');
INSERT INTO "public"."permissions" VALUES (268, 'view menu_setting', 'api', '2023-02-08 22:22:25', '2023-02-08 22:22:25');
INSERT INTO "public"."permissions" VALUES (275, 'view menu_portal', 'api', '2023-02-08 22:22:25', '2023-02-08 22:22:25');
INSERT INTO "public"."permissions" VALUES (282, 'view menu_user_adm', 'api', '2023-02-08 22:22:26', '2023-02-08 22:22:26');
INSERT INTO "public"."permissions" VALUES (289, 'view menu_user_pic', 'api', '2023-02-08 22:22:26', '2023-02-08 22:22:26');
INSERT INTO "public"."permissions" VALUES (296, 'view menu_station_assignment_adm', 'api', '2023-02-08 22:22:27', '2023-02-08 22:22:27');
INSERT INTO "public"."permissions" VALUES (303, 'view menu_station_assignment_pic', 'api', '2023-02-08 22:22:27', '2023-02-08 22:22:27');
INSERT INTO "public"."permissions" VALUES (310, 'view menu_wigos_id', 'api', '2023-02-08 22:22:28', '2023-02-08 22:22:28');
INSERT INTO "public"."permissions" VALUES (317, 'view menu_organization', 'api', '2023-02-08 22:22:28', '2023-02-08 22:22:28');
INSERT INTO "public"."permissions" VALUES (324, 'view menu_ingest', 'api', '2023-02-08 22:22:29', '2023-02-08 22:22:29');
INSERT INTO "public"."permissions" VALUES (331, 'view menu_information', 'api', '2023-02-08 22:22:29', '2023-02-08 22:22:29');
INSERT INTO "public"."permissions" VALUES (338, 'view menu_news', 'api', '2023-02-08 22:22:29', '2023-02-08 22:22:29');
INSERT INTO "public"."permissions" VALUES (345, 'view menu_auditrail', 'api', '2023-02-08 22:22:30', '2023-02-08 22:22:30');
INSERT INTO "public"."permissions" VALUES (352, 'view menu_other', 'api', '2023-02-08 22:22:31', '2023-02-08 22:22:31');
INSERT INTO "public"."permissions" VALUES (359, 'view menu_home', 'api', '2023-02-08 22:22:31', '2023-02-08 22:22:31');

-- ----------------------------
-- Uniques structure for table permissions
-- ----------------------------
ALTER TABLE "public"."permissions" ADD CONSTRAINT "permissions_name_guard_name_unique" UNIQUE ("name", "guard_name");

-- ----------------------------
-- Primary Key structure for table permissions
-- ----------------------------
ALTER TABLE "public"."permissions" ADD CONSTRAINT "permissions_pkey" PRIMARY KEY ("id");
