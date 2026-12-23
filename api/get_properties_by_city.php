<?php
session_start();

header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json');

require "../includes/database_connect.php";

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
$city_name = isset($_GET["city"]) ? trim($_GET["city"]) : "";
$search_safe = mysqli_real_escape_string($conn, $city_name);

if ($search_safe === "") {
    echo json_encode(array());
    return;
}

// 1. Try exact city match OR detect a city name inside a phrase like "pg in hyderabad"
$sql_1 = "SELECT * FROM cities WHERE LOWER(name) = LOWER('$search_safe')";
$result_1 = mysqli_query($conn, $sql_1);
if (!$result_1) {
    echo json_encode(array("success" => false, "message" => "Something went wrong!"));
    return;
}
$city = mysqli_fetch_assoc($result_1);

if (!$city) {
    $all_cities_res = mysqli_query($conn, "SELECT * FROM cities");
    while ($row = mysqli_fetch_assoc($all_cities_res)) {
        if (stripos($city_name, $row['name']) !== false) {
            $city = $row;
            break;
        }
    }
}

if ($city) {
    $city_id = (int)$city['id'];
    $sql_2 = "SELECT * FROM properties WHERE city_id = $city_id";
    $sql_3 = "SELECT iup.* 
              FROM interested_users_properties iup
              INNER JOIN properties p ON iup.property_id = p.id
              WHERE p.city_id = $city_id";
} else {
    // 2. Fallback: search PG names and addresses
    $sql_2 = "SELECT * FROM properties 
              WHERE LOWER(name) LIKE LOWER('%$search_safe%') 
                 OR LOWER(address) LIKE LOWER('%$search_safe%')";
    $sql_3 = "SELECT iup.* 
              FROM interested_users_properties iup
              INNER JOIN properties p ON iup.property_id = p.id
              WHERE LOWER(p.name) LIKE LOWER('%$search_safe%') 
                 OR LOWER(p.address) LIKE LOWER('%$search_safe%')";
}

$result_2 = mysqli_query($conn, $sql_2);
if (!$result_2) {
    echo json_encode(array("success" => false, "message" => "Something went wrong!"));
    return;
}
$properties = mysqli_fetch_all($result_2, MYSQLI_ASSOC);

$result_3 = mysqli_query($conn, $sql_3);
if (!$result_3) {
    echo json_encode(array("success" => false, "message" => "Something went wrong!"));
    return;
}
$interested_users_properties = mysqli_fetch_all($result_3, MYSQLI_ASSOC);

$new_properties = array();
foreach ($properties as $property) {
    $property_images = glob("../img/properties/" . $property['id'] . "/*");
    if (!empty($property_images)) {
        $property_image = "img/properties/" . $property['id'] . "/" . basename($property_images[0]);
    } else {
        $property_image = "";
    }

    $interested_users_count = 0;
    $is_interested = false;
    foreach ($interested_users_properties as $interested_user_property) {
        if ($interested_user_property['property_id'] == $property['id']) {
            $interested_users_count++;

            if ($interested_user_property['user_id'] == $user_id) {
                $is_interested = true;
            }
        }
    }
    $property['interested_users_count'] = $interested_users_count;
    $property['is_interested'] = $is_interested;
    $property['image'] = $property_image;
    $new_properties[] = $property;
}

echo json_encode($new_properties);