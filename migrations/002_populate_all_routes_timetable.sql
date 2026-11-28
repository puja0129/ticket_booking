-- Migration 002: Populate realistic bus timetable schedules across all 45 existing route_master routes
-- Preserves all existing 13 timetable records cleanly and avoids duplicates.
START TRANSACTION;

-- Route #1: Surendranagar-Dhrangadhra | Bus Type #5 (Gurjar Nagari) | Fare Rs.50
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 1, 5, 2, '10:45', '11:40', '00:55:00', '50' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 1 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '10:45');
-- Route #1: Surendranagar-Dhrangadhra | Bus Type #2 (Express) | Fare Rs.51
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 1, 2, 1, '18:45', '19:35', '00:50:00', '51' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 1 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '18:45');
-- Route #2: Dhrangadhra-Ahmedabad | Bus Type #2 (Express) | Fare Rs.185
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 2, 2, 1, '14:00', '17:05', '03:05:00', '185' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 2 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '14:00');
-- Route #2: Dhrangadhra-Ahmedabad | Bus Type #3 (Volvo) | Fare Rs.350
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 2, 3, 1, '18:30', '21:30', '03:00:00', '350' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 2 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '18:30');
-- Route #2: Dhrangadhra-Ahmedabad | Bus Type #9 (Luxury) | Fare Rs.265
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 2, 9, 2, '21:45', '01:00', '03:15:00', '265' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 2 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '21:45');
-- Route #3: Dhrangadhra-Surendranagar | Bus Type #2 (Express) | Fare Rs.51
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 3, 2, 1, '09:15', '10:05', '00:50:00', '51' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 3 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '09:15');
-- Route #3: Dhrangadhra-Surendranagar | Bus Type #5 (Gurjar Nagari) | Fare Rs.50
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 3, 5, 2, '17:30', '18:25', '00:55:00', '50' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 3 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '17:30');
-- Route #4: Dhrangadhra-Rajkot | Bus Type #5 (Gurjar Nagari) | Fare Rs.210
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 4, 5, 2, '17:45', '21:20', '03:35:00', '210' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 4 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '17:45');
-- Route #5: Rajkot-Dhrangadhra | Bus Type #1 (Local) | Fare Rs.145
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 5, 1, 2, '07:30', '11:30', '04:00:00', '145' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 5 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '07:30');
-- Route #5: Rajkot-Dhrangadhra | Bus Type #2 (Express) | Fare Rs.195
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 5, 2, 2, '13:00', '16:30', '03:30:00', '195' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 5 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:00');
-- Route #5: Rajkot-Dhrangadhra | Bus Type #3 (Volvo) | Fare Rs.370
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 5, 3, 1, '18:30', '21:45', '03:15:00', '370' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 5 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '18:30');
-- Route #6: Ahmedabad-Dhrangadhra | Bus Type #4 (Sleeper Coach) | Fare Rs.290
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 6, 4, 2, '22:00', '01:30', '03:30:00', '290' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 6 AND `bt_id` = 4 AND TRIM(`arrival_time`) = '22:00');
-- Route #7: Limbdi-Surendranagar | Bus Type #1 (Local) | Fare Rs.25
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 7, 1, 1, '06:45', '07:30', '00:45:00', '25' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 7 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:45');
-- Route #7: Limbdi-Surendranagar | Bus Type #2 (Express) | Fare Rs.35
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 7, 2, 1, '11:15', '11:55', '00:40:00', '35' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 7 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '11:15');
-- Route #7: Limbdi-Surendranagar | Bus Type #5 (Gurjar Nagari) | Fare Rs.40
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 7, 5, 2, '16:30', '17:10', '00:40:00', '40' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 7 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '16:30');
-- Route #7: Limbdi-Surendranagar | Bus Type #1 (Local) | Fare Rs.25
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 7, 1, 1, '19:30', '20:15', '00:45:00', '25' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 7 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '19:30');
-- Route #8: Surendranagar-Limbdi | Bus Type #1 (Local) | Fare Rs.25
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 8, 1, 1, '08:15', '09:00', '00:45:00', '25' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 8 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '08:15');
-- Route #8: Surendranagar-Limbdi | Bus Type #2 (Express) | Fare Rs.35
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 8, 2, 1, '13:00', '13:40', '00:40:00', '35' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 8 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:00');
-- Route #8: Surendranagar-Limbdi | Bus Type #5 (Gurjar Nagari) | Fare Rs.40
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 8, 5, 2, '18:00', '18:40', '00:40:00', '40' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 8 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '18:00');
-- Route #8: Surendranagar-Limbdi | Bus Type #1 (Local) | Fare Rs.25
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 8, 1, 1, '20:45', '21:30', '00:45:00', '25' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 8 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '20:45');
-- Route #9: Limbdi-Dhrangadhra | Bus Type #1 (Local) | Fare Rs.60
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 9, 1, 2, '09:30', '11:15', '01:45:00', '60' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 9 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '09:30');
-- Route #9: Limbdi-Dhrangadhra | Bus Type #2 (Express) | Fare Rs.80
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 9, 2, 1, '15:30', '16:55', '01:25:00', '80' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 9 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '15:30');
-- Route #9: Limbdi-Dhrangadhra | Bus Type #1 (Local) | Fare Rs.60
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 9, 1, 2, '20:15', '22:00', '01:45:00', '60' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 9 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '20:15');
-- Route #10: Dhrangadhra-Limbdi | Bus Type #1 (Local) | Fare Rs.60
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 10, 1, 2, '07:00', '08:45', '01:45:00', '60' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 10 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '07:00');
-- Route #10: Dhrangadhra-Limbdi | Bus Type #2 (Express) | Fare Rs.80
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 10, 2, 1, '13:15', '14:40', '01:25:00', '80' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 10 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:15');
-- Route #10: Dhrangadhra-Limbdi | Bus Type #1 (Local) | Fare Rs.60
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 10, 1, 2, '18:00', '19:45', '01:45:00', '60' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 10 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '18:00');
-- Route #11: Dhrangadhra-Sayla | Bus Type #1 (Local) | Fare Rs.65
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 11, 1, 2, '06:45', '08:40', '01:55:00', '65' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 11 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:45');
-- Route #11: Dhrangadhra-Sayla | Bus Type #2 (Express) | Fare Rs.90
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 11, 2, 1, '12:30', '14:05', '01:35:00', '90' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 11 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '12:30');
-- Route #11: Dhrangadhra-Sayla | Bus Type #1 (Local) | Fare Rs.65
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 11, 1, 2, '17:30', '19:25', '01:55:00', '65' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 11 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '17:30');
-- Route #12: Sayla-Dhrangadhra | Bus Type #1 (Local) | Fare Rs.65
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 12, 1, 2, '09:15', '11:10', '01:55:00', '65' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 12 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '09:15');
-- Route #12: Sayla-Dhrangadhra | Bus Type #2 (Express) | Fare Rs.90
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 12, 2, 1, '14:45', '16:20', '01:35:00', '90' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 12 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '14:45');
-- Route #12: Sayla-Dhrangadhra | Bus Type #1 (Local) | Fare Rs.65
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 12, 1, 2, '19:45', '21:40', '01:55:00', '65' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 12 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '19:45');
-- Route #13: Surendranagar-Ahmedabad | Bus Type #2 (Express) | Fare Rs.180
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 13, 2, 1, '07:15', '10:15', '03:00:00', '180' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 13 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '07:15');
-- Route #13: Surendranagar-Ahmedabad | Bus Type #3 (Volvo) | Fare Rs.350
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 13, 3, 1, '11:30', '14:15', '02:45:00', '350' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 13 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '11:30');
-- Route #13: Surendranagar-Ahmedabad | Bus Type #5 (Gurjar Nagari) | Fare Rs.200
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 13, 5, 2, '16:30', '19:25', '02:55:00', '200' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 13 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '16:30');
-- Route #13: Surendranagar-Ahmedabad | Bus Type #9 (Luxury) | Fare Rs.260
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 13, 9, 1, '20:45', '23:35', '02:50:00', '260' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 13 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '20:45');
-- Route #14: Ahemdabad-Surendranagar | Bus Type #3 (Volvo) | Fare Rs.350
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 14, 3, 1, '06:00', '08:45', '02:45:00', '350' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 14 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '06:00');
-- Route #14: Ahemdabad-Surendranagar | Bus Type #2 (Express) | Fare Rs.180
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 14, 2, 1, '10:30', '13:30', '03:00:00', '180' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 14 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '10:30');
-- Route #14: Ahemdabad-Surendranagar | Bus Type #5 (Gurjar Nagari) | Fare Rs.200
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 14, 5, 2, '15:00', '17:55', '02:55:00', '200' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 14 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '15:00');
-- Route #14: Ahemdabad-Surendranagar | Bus Type #9 (Luxury) | Fare Rs.260
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 14, 9, 1, '19:30', '22:20', '02:50:00', '260' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 14 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '19:30');
-- Route #15: Halvad-Dhrangadhra | Bus Type #1 (Local) | Fare Rs.35
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 15, 1, 2, '08:15', '09:20', '01:05:00', '35' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 15 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '08:15');
-- Route #15: Halvad-Dhrangadhra | Bus Type #2 (Express) | Fare Rs.50
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 15, 2, 2, '14:00', '14:55', '00:55:00', '50' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 15 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '14:00');
-- Route #15: Halvad-Dhrangadhra | Bus Type #1 (Local) | Fare Rs.35
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 15, 1, 1, '19:15', '20:20', '01:05:00', '35' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 15 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '19:15');
-- Route #16: Dhrangadhra-Halvad | Bus Type #1 (Local) | Fare Rs.35
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 16, 1, 2, '06:30', '07:35', '01:05:00', '35' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 16 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:30');
-- Route #16: Dhrangadhra-Halvad | Bus Type #2 (Express) | Fare Rs.50
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 16, 2, 2, '12:15', '13:10', '00:55:00', '50' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 16 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '12:15');
-- Route #16: Dhrangadhra-Halvad | Bus Type #1 (Local) | Fare Rs.35
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 16, 1, 1, '17:45', '18:50', '01:05:00', '35' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 16 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '17:45');
-- Route #17: Surendranagar-Halvad | Bus Type #1 (Local) | Fare Rs.70
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 17, 1, 1, '08:45', '10:45', '02:00:00', '70' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 17 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '08:45');
-- Route #17: Surendranagar-Halvad | Bus Type #2 (Express) | Fare Rs.95
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 17, 2, 2, '13:30', '15:10', '01:40:00', '95' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 17 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:30');
-- Route #17: Surendranagar-Halvad | Bus Type #5 (Gurjar Nagari) | Fare Rs.100
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 17, 5, 1, '18:45', '20:30', '01:45:00', '100' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 17 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '18:45');
-- Route #18: Halvad-Surendranagar | Bus Type #1 (Local) | Fare Rs.70
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 18, 1, 1, '06:15', '08:15', '02:00:00', '70' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 18 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:15');
-- Route #18: Halvad-Surendranagar | Bus Type #2 (Express) | Fare Rs.95
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 18, 2, 2, '11:00', '12:40', '01:40:00', '95' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 18 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '11:00');
-- Route #18: Halvad-Surendranagar | Bus Type #5 (Gurjar Nagari) | Fare Rs.100
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 18, 5, 1, '16:15', '18:00', '01:45:00', '100' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 18 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '16:15');
-- Route #19: Surendranagar-Mehsana | Bus Type #1 (Local) | Fare Rs.155
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 19, 1, 1, '08:00', '12:00', '04:00:00', '155' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 19 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '08:00');
-- Route #19: Surendranagar-Mehsana | Bus Type #2 (Express) | Fare Rs.200
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 19, 2, 2, '14:15', '17:45', '03:30:00', '200' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 19 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '14:15');
-- Route #19: Surendranagar-Mehsana | Bus Type #9 (Luxury) | Fare Rs.290
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 19, 9, 1, '19:00', '22:20', '03:20:00', '290' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 19 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '19:00');
-- Route #20: Mehsana-Surendranagar | Bus Type #1 (Local) | Fare Rs.155
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 20, 1, 1, '06:30', '10:30', '04:00:00', '155' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 20 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:30');
-- Route #20: Mehsana-Surendranagar | Bus Type #2 (Express) | Fare Rs.200
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 20, 2, 2, '12:45', '16:15', '03:30:00', '200' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 20 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '12:45');
-- Route #20: Mehsana-Surendranagar | Bus Type #9 (Luxury) | Fare Rs.290
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 20, 9, 1, '17:30', '20:50', '03:20:00', '290' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 20 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '17:30');
-- Route #21: Surendranagar-Barvala | Bus Type #1 (Local) | Fare Rs.90
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 21, 1, 1, '10:00', '12:30', '02:30:00', '90' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 21 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '10:00');
-- Route #21: Surendranagar-Barvala | Bus Type #2 (Express) | Fare Rs.120
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 21, 2, 2, '16:30', '18:35', '02:05:00', '120' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 21 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '16:30');
-- Route #21: Surendranagar-Barvala | Bus Type #1 (Local) | Fare Rs.90
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 21, 1, 1, '20:30', '23:00', '02:30:00', '90' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 21 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '20:30');
-- Route #22: Barvala-Surendranagar | Bus Type #1 (Local) | Fare Rs.90
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 22, 1, 1, '07:00', '09:30', '02:30:00', '90' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 22 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '07:00');
-- Route #22: Barvala-Surendranagar | Bus Type #2 (Express) | Fare Rs.120
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 22, 2, 2, '13:45', '15:50', '02:05:00', '120' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 22 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:45');
-- Route #22: Barvala-Surendranagar | Bus Type #1 (Local) | Fare Rs.90
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 22, 1, 1, '17:45', '20:15', '02:30:00', '90' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 22 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '17:45');
-- Route #23: Morbi-Limbdi | Bus Type #1 (Local) | Fare Rs.125
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 23, 1, 1, '07:00', '11:15', '04:15:00', '125' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 23 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '07:00');
-- Route #23: Morbi-Limbdi | Bus Type #9 (Luxury) | Fare Rs.235
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 23, 9, 1, '18:45', '22:30', '03:45:00', '235' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 23 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '18:45');
-- Route #24: Limbdi-Morbi | Bus Type #1 (Local) | Fare Rs.125
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 24, 1, 1, '06:30', '10:45', '04:15:00', '125' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 24 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:30');
-- Route #24: Limbdi-Morbi | Bus Type #2 (Express) | Fare Rs.165
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 24, 2, 2, '13:15', '17:15', '04:00:00', '165' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 24 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:15');
-- Route #24: Limbdi-Morbi | Bus Type #9 (Luxury) | Fare Rs.235
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 24, 9, 1, '18:30', '22:15', '03:45:00', '235' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 24 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '18:30');
-- Route #25: Morbi-Jamnagar | Bus Type #2 (Express) | Fare Rs.270
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 25, 2, 2, '07:00', '12:00', '05:00:00', '270' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 25 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '07:00');
-- Route #25: Morbi-Jamnagar | Bus Type #9 (Luxury) | Fare Rs.385
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 25, 9, 1, '13:15', '18:00', '04:45:00', '385' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 25 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '13:15');
-- Route #25: Morbi-Jamnagar | Bus Type #3 (Volvo) | Fare Rs.515
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 25, 3, 2, '19:00', '23:35', '04:35:00', '515' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 25 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '19:00');
-- Route #26: Jamnagar-Morbi | Bus Type #2 (Express) | Fare Rs.270
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 26, 2, 2, '06:15', '11:15', '05:00:00', '270' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 26 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '06:15');
-- Route #26: Jamnagar-Morbi | Bus Type #9 (Luxury) | Fare Rs.385
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 26, 9, 1, '12:30', '17:15', '04:45:00', '385' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 26 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '12:30');
-- Route #26: Jamnagar-Morbi | Bus Type #3 (Volvo) | Fare Rs.515
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 26, 3, 2, '18:00', '22:35', '04:35:00', '515' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 26 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '18:00');
-- Route #27: Surendranagar-Bhavnagar | Bus Type #2 (Express) | Fare Rs.230
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 27, 2, 1, '07:30', '11:30', '04:00:00', '230' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 27 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '07:30');
-- Route #27: Surendranagar-Bhavnagar | Bus Type #5 (Gurjar Nagari) | Fare Rs.250
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 27, 5, 2, '13:00', '17:00', '04:00:00', '250' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 27 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '13:00');
-- Route #27: Surendranagar-Bhavnagar | Bus Type #3 (Volvo) | Fare Rs.445
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 27, 3, 1, '18:00', '21:45', '03:45:00', '445' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 27 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '18:00');
-- Route #28: Bhavnagar-Surendranagar | Bus Type #2 (Express) | Fare Rs.230
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 28, 2, 1, '06:00', '10:00', '04:00:00', '230' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 28 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '06:00');
-- Route #28: Bhavnagar-Surendranagar | Bus Type #5 (Gurjar Nagari) | Fare Rs.250
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 28, 5, 2, '11:30', '15:30', '04:00:00', '250' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 28 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '11:30');
-- Route #28: Bhavnagar-Surendranagar | Bus Type #3 (Volvo) | Fare Rs.445
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 28, 3, 1, '16:30', '20:15', '03:45:00', '445' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 28 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '16:30');
-- Route #29: Surendranagar-Dwarka | Bus Type #2 (Express) | Fare Rs.420
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 29, 2, 1, '06:45', '14:15', '07:30:00', '420' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 29 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '06:45');
-- Route #29: Surendranagar-Dwarka | Bus Type #9 (Luxury) | Fare Rs.605
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 29, 9, 1, '14:00', '21:15', '07:15:00', '605' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 29 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '14:00');
-- Route #29: Surendranagar-Dwarka | Bus Type #4 (Sleeper Coach) | Fare Rs.655
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 29, 4, 2, '22:00', '05:30', '07:30:00', '655' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 29 AND `bt_id` = 4 AND TRIM(`arrival_time`) = '22:00');
-- Route #30: Dwarka-Surendranagar | Bus Type #2 (Express) | Fare Rs.420
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 30, 2, 1, '06:00', '13:30', '07:30:00', '420' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 30 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '06:00');
-- Route #30: Dwarka-Surendranagar | Bus Type #3 (Volvo) | Fare Rs.810
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 30, 3, 1, '13:00', '20:00', '07:00:00', '810' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 30 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '13:00');
-- Route #30: Dwarka-Surendranagar | Bus Type #4 (Sleeper Coach) | Fare Rs.655
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 30, 4, 2, '21:30', '05:00', '07:30:00', '655' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 30 AND `bt_id` = 4 AND TRIM(`arrival_time`) = '21:30');
-- Route #31: Surendranagar-Viramgam | Bus Type #1 (Local) | Fare Rs.60
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 31, 1, 1, '06:30', '08:05', '01:35:00', '60' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 31 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:30');
-- Route #31: Surendranagar-Viramgam | Bus Type #2 (Express) | Fare Rs.75
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 31, 2, 1, '11:45', '13:00', '01:15:00', '75' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 31 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '11:45');
-- Route #31: Surendranagar-Viramgam | Bus Type #5 (Gurjar Nagari) | Fare Rs.85
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 31, 5, 2, '16:45', '18:05', '01:20:00', '85' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 31 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '16:45');
-- Route #32: Viramgam-Surendranagar | Bus Type #1 (Local) | Fare Rs.60
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 32, 1, 1, '08:45', '10:20', '01:35:00', '60' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 32 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '08:45');
-- Route #32: Viramgam-Surendranagar | Bus Type #2 (Express) | Fare Rs.75
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 32, 2, 1, '14:00', '15:15', '01:15:00', '75' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 32 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '14:00');
-- Route #32: Viramgam-Surendranagar | Bus Type #5 (Gurjar Nagari) | Fare Rs.85
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 32, 5, 2, '19:00', '20:20', '01:20:00', '85' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 32 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '19:00');
-- Route #33: Lakhatar-Surendranagar | Bus Type #1 (Local) | Fare Rs.25
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 33, 1, 1, '07:30', '08:15', '00:45:00', '25' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 33 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '07:30');
-- Route #33: Lakhatar-Surendranagar | Bus Type #2 (Express) | Fare Rs.30
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 33, 2, 1, '12:45', '13:25', '00:40:00', '30' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 33 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '12:45');
-- Route #33: Lakhatar-Surendranagar | Bus Type #1 (Local) | Fare Rs.25
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 33, 1, 2, '17:15', '18:00', '00:45:00', '25' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 33 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '17:15');
-- Route #34: Surendranagar-Lakhatar | Bus Type #1 (Local) | Fare Rs.25
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 34, 1, 1, '09:00', '09:45', '00:45:00', '25' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 34 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '09:00');
-- Route #34: Surendranagar-Lakhatar | Bus Type #2 (Express) | Fare Rs.30
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 34, 2, 1, '14:15', '14:55', '00:40:00', '30' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 34 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '14:15');
-- Route #34: Surendranagar-Lakhatar | Bus Type #1 (Local) | Fare Rs.25
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 34, 1, 2, '18:45', '19:30', '00:45:00', '25' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 34 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '18:45');
-- Route #35: Sayla-Surendranagar | Bus Type #1 (Local) | Fare Rs.40
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 35, 1, 1, '07:15', '08:25', '01:10:00', '40' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 35 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '07:15');
-- Route #35: Sayla-Surendranagar | Bus Type #2 (Express) | Fare Rs.50
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 35, 2, 1, '13:30', '14:25', '00:55:00', '50' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 35 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:30');
-- Route #35: Sayla-Surendranagar | Bus Type #1 (Local) | Fare Rs.40
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 35, 1, 2, '18:15', '19:25', '01:10:00', '40' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 35 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '18:15');
-- Route #36: Surendranagar-Sayla | Bus Type #1 (Local) | Fare Rs.40
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 36, 1, 1, '09:00', '10:10', '01:10:00', '40' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 36 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '09:00');
-- Route #36: Surendranagar-Sayla | Bus Type #2 (Express) | Fare Rs.50
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 36, 2, 1, '15:15', '16:10', '00:55:00', '50' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 36 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '15:15');
-- Route #36: Surendranagar-Sayla | Bus Type #1 (Local) | Fare Rs.40
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 36, 1, 2, '19:45', '20:55', '01:10:00', '40' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 36 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '19:45');
-- Route #37: Halvad-Khambhat | Bus Type #2 (Express) | Fare Rs.350
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 37, 2, 2, '13:00', '20:00', '07:00:00', '350' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 37 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:00');
-- Route #38: Khambhat-Halvad | Bus Type #1 (Local) | Fare Rs.364
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 38, 1, 2, '06:15', '14:15', '08:00:00', '364' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 38 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:15');
-- Route #38: Khambhat-Halvad | Bus Type #2 (Express) | Fare Rs.350
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 38, 2, 1, '14:00', '21:00', '07:00:00', '350' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 38 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '14:00');
-- Route #38: Khambhat-Halvad | Bus Type #4 (Sleeper Coach) | Fare Rs.550
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 38, 4, 2, '22:00', '04:45', '06:45:00', '550' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 38 AND `bt_id` = 4 AND TRIM(`arrival_time`) = '22:00');
-- Route #39: Bhuj-Surendranagar | Bus Type #2 (Express) | Fare Rs.360
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 39, 2, 2, '06:30', '13:00', '06:30:00', '360' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 39 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '06:30');
-- Route #39: Bhuj-Surendranagar | Bus Type #9 (Luxury) | Fare Rs.520
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 39, 9, 1, '13:30', '19:45', '06:15:00', '520' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 39 AND `bt_id` = 9 AND TRIM(`arrival_time`) = '13:30');
-- Route #39: Bhuj-Surendranagar | Bus Type #4 (Sleeper Coach) | Fare Rs.565
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 39, 4, 2, '22:15', '04:45', '06:30:00', '565' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 39 AND `bt_id` = 4 AND TRIM(`arrival_time`) = '22:15');
-- Route #40: Surendranagar-Bhuj | Bus Type #2 (Express) | Fare Rs.360
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 40, 2, 1, '07:15', '13:45', '06:30:00', '360' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 40 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '07:15');
-- Route #40: Surendranagar-Bhuj | Bus Type #3 (Volvo) | Fare Rs.695
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 40, 3, 1, '14:30', '20:30', '06:00:00', '695' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 40 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '14:30');
-- Route #40: Surendranagar-Bhuj | Bus Type #4 (Sleeper Coach) | Fare Rs.565
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 40, 4, 2, '22:30', '05:00', '06:30:00', '565' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 40 AND `bt_id` = 4 AND TRIM(`arrival_time`) = '22:30');
-- Route #41: Suerendranagar-Botad | Bus Type #1 (Local) | Fare Rs.95
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 41, 1, 1, '09:45', '12:25', '02:40:00', '95' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 41 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '09:45');
-- Route #41: Suerendranagar-Botad | Bus Type #2 (Express) | Fare Rs.125
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 41, 2, 1, '15:00', '17:15', '02:15:00', '125' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 41 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '15:00');
-- Route #41: Suerendranagar-Botad | Bus Type #5 (Gurjar Nagari) | Fare Rs.140
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 41, 5, 2, '20:00', '22:20', '02:20:00', '140' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 41 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '20:00');
-- Route #42: Botad-Sureandranagar | Bus Type #1 (Local) | Fare Rs.95
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 42, 1, 1, '06:30', '09:10', '02:40:00', '95' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 42 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:30');
-- Route #42: Botad-Sureandranagar | Bus Type #2 (Express) | Fare Rs.125
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 42, 2, 1, '12:15', '14:30', '02:15:00', '125' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 42 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '12:15');
-- Route #42: Botad-Sureandranagar | Bus Type #5 (Gurjar Nagari) | Fare Rs.140
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 42, 5, 2, '17:15', '19:35', '02:20:00', '140' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 42 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '17:15');
-- Route #43: Halvad-Morbi | Bus Type #1 (Local) | Fare Rs.45
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 43, 1, 2, '06:45', '08:05', '01:20:00', '45' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 43 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '06:45');
-- Route #43: Halvad-Morbi | Bus Type #2 (Express) | Fare Rs.60
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 43, 2, 2, '11:30', '12:35', '01:05:00', '60' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 43 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '11:30');
-- Route #43: Halvad-Morbi | Bus Type #5 (Gurjar Nagari) | Fare Rs.70
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 43, 5, 1, '17:00', '18:05', '01:05:00', '70' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 43 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '17:00');
-- Route #44: Morbi-Halvad | Bus Type #1 (Local) | Fare Rs.45
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 44, 1, 2, '08:45', '10:05', '01:20:00', '45' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 44 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '08:45');
-- Route #44: Morbi-Halvad | Bus Type #2 (Express) | Fare Rs.60
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 44, 2, 2, '13:30', '14:35', '01:05:00', '60' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 44 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:30');
-- Route #44: Morbi-Halvad | Bus Type #5 (Gurjar Nagari) | Fare Rs.70
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 44, 5, 1, '19:00', '20:05', '01:05:00', '70' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 44 AND `bt_id` = 5 AND TRIM(`arrival_time`) = '19:00');
-- Route #330: Rajkot-Dhrangadhra | Bus Type #1 (Local) | Fare Rs.145
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 330, 1, 2, '08:15', '12:15', '04:00:00', '145' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 330 AND `bt_id` = 1 AND TRIM(`arrival_time`) = '08:15');
-- Route #330: Rajkot-Dhrangadhra | Bus Type #2 (Express) | Fare Rs.195
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 330, 2, 2, '13:45', '17:15', '03:30:00', '195' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 330 AND `bt_id` = 2 AND TRIM(`arrival_time`) = '13:45');
-- Route #330: Rajkot-Dhrangadhra | Bus Type #3 (Volvo) | Fare Rs.370
INSERT INTO `time_table_master` (`route_id`, `bt_id`, `dm_id`, `arrival_time`, `departure_time`, `total_hours`, `fair_charge`) SELECT 330, 3, 1, '19:15', '22:30', '03:15:00', '370' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `time_table_master` WHERE `route_id` = 330 AND `bt_id` = 3 AND TRIM(`arrival_time`) = '19:15');

COMMIT;
