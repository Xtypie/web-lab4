document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("myForm");

    form.addEventListener("submit", function (e) {
        const name = document.querySelector("[name='name']").value;
        const age = document.querySelector("[name='age']").value;
        const course = document.querySelector("[name='course']").value;
        
        alert("Вы ввели:\nИмя: " + name + "\nВозраст: " + age + "\nКурс: " + course + "\n\nФорма будет отправлена на сервер.");
        
    });
});