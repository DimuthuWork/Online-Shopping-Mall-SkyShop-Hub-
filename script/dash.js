// Search, sort and list/grid buttons for the shop, cart and dashboard tables
(function () {
  var area = document.querySelector(".products-area-wrapper");
  var grid = document.querySelector(".action-button.grid");
  var list = document.querySelector(".action-button.list");
  var modeSwitch = document.querySelector(".mode-switch");

  function setView(isGrid) {
    grid.classList.toggle("active", isGrid);
    list.classList.toggle("active", !isGrid);
    area.classList.toggle("gridView", isGrid);
    area.classList.toggle("tableView", !isGrid);
  }
  if (area && grid && list) {
    grid.addEventListener("click", function () { setView(true); });
    list.addEventListener("click", function () { setView(false); });
  }

  if (modeSwitch) {
    modeSwitch.addEventListener("click", function () {
      document.documentElement.classList.toggle("light");
      modeSwitch.classList.toggle("active");
    });
  }

  var search = document.querySelector(".search-bar");
  if (area && search) {
    var filter = function () {
      var q = search.value.trim().toLowerCase();
      area.querySelectorAll(".products-row").forEach(function (row) {
        row.style.display = row.textContent.toLowerCase().indexOf(q) === -1 ? "none" : "";
      });
    };
    search.addEventListener("input", filter);
    var q = new URLSearchParams(window.location.search).get("q");
    if (q) { search.value = q; filter(); }
  }

  // Sort by the column whose header button was clicked
  document.querySelectorAll(".products-header .product-cell").forEach(function (head, index) {
    var button = head.querySelector(".sort-button");
    if (!button) return;
    var direction = 1;
    button.addEventListener("click", function () {
      var rows = Array.from(area.querySelectorAll(".products-row"));
      var label = head.textContent.trim();
      if (label === "Buttons" || !rows.length) return;
      var value = function (row) {
        var cell = row.children[index].cloneNode(true);
        cell.querySelectorAll(".cell-label").forEach(function (l) { l.remove(); });
        var img = cell.querySelector("img");
        return cell.textContent.trim() || (img ? img.getAttribute("src") : "");
      };
      rows.sort(function (a, b) {
        return direction * value(a).localeCompare(value(b), undefined, { numeric: true });
      });
      direction = -direction;
      var after = rows.length ? area.querySelector(".products-row:last-of-type").nextSibling : null;
      rows.forEach(function (row) { area.insertBefore(row, after); });
    });
  });
})();
