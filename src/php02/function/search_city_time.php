<?php
function searchCityTime($city_name)
{
    require("config/cities.php");
    foreach($cities as $city){
        if($city["name"] === $city_name){
            // Datetimeの()が空白の場合現在時刻が作成される
            $date_time = new DateTime("", new DateTimeZone($city["time_zone"]));
            $time = $date_time->format("H:i");
            $city["time"] = $time;
            return $city;
        }
    }
}
