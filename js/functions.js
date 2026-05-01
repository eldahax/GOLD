const posts = document.querySelectorAll(".container");
const catg = document.querySelectorAll(".catBtn");

catg.forEach(cat => {
    cat.addEventListener("click", () => {

        const a = cat.dataset.category.toLowerCase();
        console.log("clicked " + a);

        posts.forEach(p => {
            const text = p.querySelector(".description")
                          .textContent
                          .toLowerCase();

            if (text.includes(a)) {
                p.style.display = "block";
            } else {
                p.style.display = "none";
            }
        });

    });
});




