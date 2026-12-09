<?php
// Общие функции проекта

// ---------- Меню (как в лекции 15) ----------

// Достаёт все категории и раскладывает их в массив по родителям:
// ключ — id родительской категории, значение — массив её дочерних категорий.
// $arr[0] — категории верхнего уровня, $arr[3] — дочерние категории «Кустарников» и т. д.
function get_category($pdo)
{
    $rows = $pdo->query("SELECT * FROM plant_category ORDER BY id")->fetchAll();

    $arr_cat = [];
    foreach ($rows as $row) {
        $arr_cat[$row["id_parent_category"]][] = $row;
    }

    return $arr_cat;
}

// Выводит меню. Рекурсия: для каждого пункта функция вызывает саму себя,
// чтобы вывести его подпункты. Поэтому уровней вложенности может быть сколько угодно.
function view_category($arr, $parent_id = 0)
{
    // Выход из рекурсии: у этой категории нет дочерних
    if (empty($arr[$parent_id])) {
        return;
    }

    echo "<ul>";
    foreach ($arr[$parent_id] as $category) {
        echo "<li>";
        echo "<a href='catalog.php?id=" . $category["id"] . "'>" . htmlspecialchars($category["category"]) . "</a>";
        view_category($arr, $category["id"]);   // подпункты этого пункта
        echo "</li>";
    }
    echo "</ul>";
}

// id категории и всех её дочерних категорий на любой глубине.
// Нужна каталогу: в «Кустарниках» показываем и гортензии, и спиреи.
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

// Пункты <option> для выпадающего списка категорий — та же рекурсия, что в view_category.
// Перед названием ставится «— » за каждый уровень вложенности, чтобы было видно дерево.
// $selected — id категории, которую отметить выбранной.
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

// ---------- Загрузка картинки ----------

// Сохраняет загруженную картинку в папку img/plants.
// Возвращает: имя нового файла;
//             "" — если файл не выбрали;
//             false — если это не картинка или загрузка не удалась.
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

    $newName = uniqid() . "." . $ext;   // уникальное имя, чтобы не затереть чужой файл
    move_uploaded_file($file["tmp_name"], "img/plants/" . $newName);

    return $newName;
}

// ---------- Мелочи ----------

// Путь к картинке растения (или заглушка, если картинки нет)
function plant_image($image)
{
    if ($image === "") {
        return "img/no-photo.svg";
    }
    return "img/plants/" . $image;
}

// Цена в виде «25.00 руб.»
function format_price($price)
{
    return number_format($price, 2, ".", " ") . " руб.";
}
