function get_max_order($conn, $table) {
    $query = "SELECT MAX(`order`) FROM $table";
    if ($result = $conn->query($query)) {
        return intval($result->fetch_array()[0]);
    } else {
        return 0;
    }
}