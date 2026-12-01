const idade = document.getElementById("idade");

idade.addEventListener("input", () => {
    if (idade.validity.rangeUnderflow) {
        idade.value = idade.min;
    }
});
