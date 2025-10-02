<?php
$conn = new mysqli("localhost", "root", "", "ebgr");
$site = isset($_GET['site']) ? $conn->real_escape_string($_GET['site']) : '';

if ($site !== '') {
    $stmt = $conn->prepare("SELECT DISTINCT id_name FROM data_asset WHERE site = ? ORDER BY id_name ASC");
    $stmt->bind_param("s", $site);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . htmlspecialchars($row['id_name']) . "'>" . htmlspecialchars($row['id_name']) . "</option>";
    }
    $stmt->close();
}
$conn->close();
?>
