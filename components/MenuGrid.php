<?php
function renderMenuGrid($items) {
    echo "<div class='menu-grid'>";
    foreach ($items as $item) {
        echo "<a href='{$item['link']}' class='menu-item'>";
        echo "<div class='menu-icon'>{$item['icon']}</div>";
        echo "<span>{$item['title']}</span>";
        echo "</a>";
    }
    echo "</div>";
}
?>