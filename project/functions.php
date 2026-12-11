<?php
function get_category($pdo)
{
    $rows = $pdo->query("SELECT * FROM plant_category ORDER BY id")->fetchAll();

    $arr_cat = [];
    foreach ($rows as $row) {
        $arr_cat[$row["id_parent_category"]][] = $row;
    }

    return $arr_cat;
}

function view_category($arr, $parent_id = 0)
{
    if (empty($arr[$parent_id])) {
        return;
    }

    echo "<ul>";
    foreach ($arr[$parent_id] as $category) {
        echo "<li>";
        echo "<a href='catalog.php?id=" . $category["id"] . "'>" . htmlspecialchars($category["category"]) . "</a>";
        view_category($arr, $category["id"]);   
        echo "</li>";
    }
    echo "</ul>";
}

function get_category_ids($arr, $id)
{
    $ids = [$id];

    if (!empty($arr[$id])) {
        foreach ($arr[$id] as $child) {
            $ids = array_merge($ids, get_category_ids($arr, $child["id"]));
        }
    }

    return $ids;
}

function category_options($arr, $selected, $parent_id = 0, $level = 0)
{
    if (empty($arr[$parent_id])) {
        return;
    }

    foreach ($arr[$parent_id] as $category) {
        $mark = ($category["id"] == $selected) ? "selected" : "";
        echo "<option value='" . $category["id"] . "' $mark>";
        echo str_repeat("— ", $level) . htmlspecialchars($category["category"]);
        echo "</option>";
        category_options($arr, $selected, $category["id"], $level + 1);
    }
}

function save_image($file)
{
    if ($file["error"] === UPLOAD_ERR_NO_FILE) {
        return "";
    }
    if ($file["error"] !== UPLOAD_ERR_OK) {
        return false;
    }

    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if (!in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
        return false;
    }

    $newName = uniqid() . "." . $ext;   
    move_uploaded_file($file["tmp_name"], "img/plants/" . $newName);

    return $newName;
}

function plant_image($image)
{
    if ($image === "") {
        return "img/no-photo.svg";
    }
    return "img/plants/" . $image;
}

function format_price($price)
{
    return number_format($price, 2, ".", " ") . " руб.";
}
