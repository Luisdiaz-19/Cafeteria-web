document.getElementById("form-registro").addEventListener("submit", async function(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    formData.append('ajax', '1');
    const alerta = document.getElementById("alerta-mensaje");

    alerta.classList.remove("mostrar");
    alerta.innerHTML = `<div class="alert alert-info text-center">⏳ Procesando...</div>`;
    setTimeout(() => alerta.classList.add("mostrar"), 50);

    try {
        const res = await fetch("", { method: "POST", body: formData });
        const data = await res.json();
        alerta.innerHTML = `
            <div class="alert alert-${data.status === 'ok' ? 'success' : 'danger'} text-center">
                ${data.mensaje}
            </div>
        `;
        alerta.classList.add("mostrar");
        if (data.status === "ok") form.reset();
    } catch (err) {
        alerta.innerHTML = `<div class="alert alert-danger text-center">❌ Error de conexión.</div>`;
        alerta.classList.add("mostrar");
     }
});