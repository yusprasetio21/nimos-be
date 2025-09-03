<?php

return [
    'roles' => [
        'superadmin', 'admin', 'pic', 'station',
    ],
    'permissions' => [
        'va' => 'viewAny',
        'v' => 'view',
        'c' => 'create',
        'u' => 'update',
        'd' => 'delete',
        'r' => 'restore',
        'fd' => 'forceDelete',
    ],
    'role_has_permissions' => [
        'superadmin' => [],
        'admin' => [
            // Menu
            'menu_dashboard_adm' => 'v',

            'menu_setting' => 'v',
            'menu_portal' => 'v',
            'menu_user_adm' => 'v',
            'menu_station_assignment_adm' => 'v',
            'menu_wigos_id' => 'v',
            'menu_organization' => 'v',
            'menu_ingest' => 'v',

            'menu_information' => 'v',
            'menu_news' => 'v',
            'menu_auditrail' => 'v',

            'menu_other' => 'v',
            'menu_home' => 'v',

            // Domain _auth
            'user' => 'va,c,v,u,d,r,fd',
            'profile' => 'v',
            'role' => 'va,c,v,u,d',
            'permission' => 'va,c,v,u,d',
            'organization' => 'va,c,v,u,d',
            // Domain Location
            'address' => 'va,c,v,u,d,r,fd',
            'postal_code' => 'va,c,v,u,d',
            'village' => 'va,c,v,u,d',
            'district' => 'va,c,v,u,d',
            'city' => 'va,c,v,u,d',
            'province' => 'va,c,v,u,d',
            'country' => 'va,c,v,u,d',
            'coordinate' => 'va,c,v,u,d,r,fd',
            // Domain UnitType
            'geopositioning_method' => 'va,c,v,u,d',
            'declared_status' => 'va,c,v,u,d',
            'operating_status' => 'va,c,v,u,d',
            'station_type' => 'va,c,v,u,d',
            // Domain Station
            'station' => 'va,v',
            'station_bibliography' => 'va,v',
            'station_contact' => 'va,v',
            'station_assignment' => 'va,v',
            'station_observation' => 'va,v',
            'station_document' => 'va,v',
            // Domain Menu
            'menu' => 'va,c,v,u,d,r,fd',
            // Domain Management
            'parameter_text' => 'va,c,v,u,d',
            'news' => 'va,c,v,u,d',
        ],
        'pic' => [
            // Menu
            'menu_dashboard_pic' => 'v',

            'menu_metadata' => 'v',
            'menu_my_station' => 'v',
            'menu_station_characteristic' => 'v',
            'menu_station_observation' => 'v',
            'menu_station_document' => 'v',
            'menu_station_bibliography' => 'v',
            'menu_station_contact' => 'v',

            'menu_setting' => 'v',
            'menu_user_pic' => 'v',
            'menu_station_assignment_pic' => 'v',

            'menu_other' => 'v',
            'menu_home' => 'v',

            // Domain _auth
            'user' => 'va,c,v,u,d,r,fd',
            'profile' => 'v',
            'role' => 'va,v',
            'permission' => 'va,v',
            'organization' => 'va,v',
            // Domain Location
            'address' => 'va,c,v,u,d,r,fd',
            'postal_code' => 'va,c,v,u,d',
            'village' => 'va,c,v,u,d',
            'district' => 'va,c,v,u,d',
            'city' => 'va,c,v,u,d',
            'province' => 'va,c,v,u,d',
            'country' => 'va,c,v,u,d',
            'coordinate' => 'va,c,v,u,d,r,fd',
            // Domain UnitType
            'geopositioning_method' => 'va,c,v,u,d',
            'declared_status' => 'va,c,v,u,d',
            'operating_status' => 'va,c,v,u,d',
            'station_type' => 'va,c,v,u,d',
            // Domain Station
            'station' => 'va,c,v,u,d,r,fd',
            'station_bibliography' => 'va,v,c,u,d',
            'station_contact' => 'va,v,c,u,d',
            'station_assignment' => 'va,c,v,u,d,r,fd',
            'station_observation' => 'va,c,v,u,d',
            'station_document' => 'va,c,v,u,d',
            // Domain Menu
            'menu' => 'va,v',
            // Domain Management
            'parameter_text' => 'va,v',
            'news' => 'va,v',
        ],
        'station' => [
            'menu_dashboard_user' => 'v',

            'menu_metadata' => 'v',
            'menu_my_station' => 'v',
            'menu_station_characteristic' => 'v',
            'menu_station_observation' => 'v',
            'menu_station_document' => 'v',
            'menu_station_bibliography' => 'v',
            'menu_station_contact' => 'v',

            'menu_other' => 'v',
            'menu_home' => 'v',

            // Domain _auth
            'profile' => 'v',
            'role' => 'va,v',
            'permission' => 'va,v',
            'organization' => 'va,v',
            // Domain Location
            'address' => 'va,c,v,u,d,r,fd',
            'postal_code' => 'va,c,v,u,d',
            'village' => 'va,c,v,u,d',
            'district' => 'va,c,v,u,d',
            'city' => 'va,c,v,u,d',
            'province' => 'va,c,v,u,d',
            'country' => 'va,c,v,u,d',
            'coordinate' => 'va,c,v,u,d,r,fd',
            // Domain UnitType
            'geopositioning_method' => 'va,c,v,u,d',
            'declared_status' => 'va,c,v,u,d',
            'operating_status' => 'va,c,v,u,d',
            'station_type' => 'va,c,v,u,d',
            // Domain Station
            'station' => 'va,c,v,u,d,r,fd',
            'station_bibliography' => 'va,v,c,u,d',
            'station_contact' => 'va,v,c,u,d',
            'station_assignment' => 'va,c,v,u,d,r,fd',
            'station_observation' => 'va,c,v,u,d',
            'station_document' => 'va,c,v,u,d',
            // Domain Menu
            'menu' => 'va,v',
            // Domain Management
            'parameter_text' => 'va,v',
            'news' => 'va,v',
        ],
    ],
    'models' => [
        // Domain _auth
        'user', 'user_station', 'role', 'permission', 'profile', 'organization',
        // Domain Location
        'address', 'postal_code', 'village', 'district', 'city', 'province', 'country', 'coordinate',
        // Domain UnitType
        'geopositioning_method', 'declared_status', 'operating_status', 'station_type',
        // Domain Station
        'station', 'station_assignment', 'station_observation', 'station_contact', 'station_user',
        'station_bibliography', 'station_document',
        // Domain Management
        'parameter_text', 'news',
        // Domain Menu
        'menu',
        // Menu Related View
        'menu_dashboard_adm', 'menu_dashboard_pic', 'menu_dashboard_user',

        'menu_metadata',
        'menu_my_station',
        'menu_station_characteristic',
        'menu_station_observation',
        'menu_station_document',
        'menu_station_bibliography',
        'menu_station_contact',

        'menu_setting',
        'menu_portal',
        'menu_user_adm', 'menu_user_pic',
        'menu_station_assignment_adm', 'menu_station_assignment_pic',
        'menu_wigos_id',
        'menu_organization',
        'menu_ingest',

        'menu_information',
        'menu_news',
        'menu_auditrail',

        'menu_other',
        'menu_home',

        'menu_location', 'menu_unit_type',
        'menu_administrative_area',
        'menu_permission',
        'menu_profile',

    ],
    'test' => [],
];
