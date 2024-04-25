<?php

$endpoint = "/api/rssi";
$portNumber = 5001;
$urls = array();
$ips = array("http://127.0.0.1", "http://192.168.1.131");
foreach ($ips as $ip) {
    $url = $ip . ":" . $portNumber . $endpoint;
    $urls[] = $url;
}
$data = array();

$hostname = "127.0.0.1";
$username = "root";
$pwd = "";
$db = "fyp";
$conn = mysqli_connect($hostname, $username, $pwd, $db) or die(mysqli_connect_error());

foreach ($urls as $url) {
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $response = (String) curl_exec($curl);
    curl_close($curl);
    //echo ($response);
//    $response ='{"sensor2":{"C8:06:E2:3C:DD:5B":1778.2794100389228}}';
    $resData = json_decode($response, true);
    if ($response !== "" && $response !== null) {
        foreach ($resData as $location => $watchData) {
            foreach ($watchData as $address => $distance) {
                if (array_key_exists($address, $data)) {
                    if ($distance < $data[$address]['distance']) {
                        $data[$address]['location'] = $location;
                    }
                } else {
                    $data[$address] = array('location' => $location, 'distance' => $distance);
                }
            }
        }
    }
}
print_r($data);
echo "<br />";
$updateQuery = "UPDATE `watchChildren` SET `locationName` = NULL";
$conn->query($updateQuery);

foreach ($data as $macAddress => $d) {
    $updteLocation = "UPDATE watchchildren
    LEFT JOIN watch ON watch.watchId = watchchildren.watchId
    SET watchchildren.locationName = '" . $d['location'] . "'
    WHERE watch.MacAddress = '" . $macAddress . "'";
    print_r($d);
    $result = $conn->query($updteLocation);
    if ($result === false) {
        echo "Query failed: " . $conn->error;
    } else {
        echo "Query executed successfully. Affected rows: " . $conn->affected_rows;
    }
}
//echo (($data));
$conn->close();
exit();

?>