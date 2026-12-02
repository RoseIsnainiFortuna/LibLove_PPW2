document.addEventListener("DOMContentLoaded", function () {

    const catalogDropdowns =
        document.querySelectorAll(".catalog-dropdown");

    catalogDropdowns.forEach(function (dropdown) {
        dropdown.addEventListener("toggle", function () {
            if (dropdown.open) {
                catalogDropdowns.forEach(function (otherDropdown) {
                    if (otherDropdown !== dropdown) {
                        otherDropdown.open = false;
                    }
                });
            }
        });
    });


    console.log(
        "Sistem Informasi Katalog Buku berhasil dimuat!"
    );


    const searchInput =
        document.getElementById("searchBook");

    const bookGrid =
        document.getElementById("bookGrid");

    const emptyMessage =
        document.getElementById("emptyMessage");


    if (searchInput && bookGrid) {

        searchInput.addEventListener("input", function () {

            const keyword =
                searchInput.value.toLowerCase();

            const books =
                bookGrid.querySelectorAll(".book-card");

            let found = 0;


            books.forEach(function (book) {

                const text =
                    book.textContent.toLowerCase();


                if (text.includes(keyword)) {

                    book.style.display = "";

                    found++;

                } else {

                    book.style.display = "none";

                }

            });


            if (emptyMessage) {

                if (found === 0) {

                    emptyMessage.style.display = "block";

                } else {

                    emptyMessage.style.display = "none";

                }

            }

        });

    }

});