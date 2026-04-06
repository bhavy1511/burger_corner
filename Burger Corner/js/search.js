document.getElementById("search").addEventListener("keyup", function () {

    let filter = this.value.toLowerCase();

    let items = document.querySelectorAll(".item");

    items.forEach(function (item) {

        let name = item.dataset.name;

        if (name.includes(filter)) {
            item.style.display = "block";
        }
        else {
            item.style.display = "none";
        }

    })

})