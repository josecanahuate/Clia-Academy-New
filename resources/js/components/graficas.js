import ApexCharts from "apexcharts";

const CELESTE = "#3D9DAB";
const AMARILLO = "#E0B92D";

export function iniciar() {
    const datos = JSON.parse(document.querySelector("#graficas-datos").textContent);
    const base = { fontFamily: "Outfit, sans-serif", toolbar: { show: false } };
    const vacio = { text: "Sin datos para los filtros seleccionados" };
    // Los conteos son enteros: evita marcas repetidas cuando los valores son pequeños.
    const enteros = (valores) => {
        const max = Math.max(1, ...valores);
        return { min: 0, max: max <= 5 ? max : undefined, tickAmount: Math.min(max, 5), labels: { formatter: (v) => Math.round(v) } };
    };
    const pintar = (id, opciones) => new ApexCharts(document.querySelector(id), { noData: vacio, ...opciones }).render();

    pintar("#grafica-estados", {
        chart: { ...base, type: "donut", height: 300 },
        series: datos.estados.valores.some(Boolean) ? datos.estados.valores : [],
        labels: datos.estados.etiquetas,
        colors: ["#98a2b3", AMARILLO, "#f0d680", CELESTE, "#1f6f7a"],
        legend: { position: "bottom" },
        dataLabels: { enabled: false },
    });

    pintar("#grafica-grados", {
        chart: { ...base, type: "bar", height: 300 },
        series: [
            { name: "Estudiantes", data: datos.grados.inscritos },
            { name: "Matriculados", data: datos.grados.matriculados },
        ],
        xaxis: { categories: datos.grados.etiquetas },
        yaxis: enteros(datos.grados.inscritos),
        colors: [CELESTE, AMARILLO],
        plotOptions: { bar: { borderRadius: 4, columnWidth: "60%" } },
        dataLabels: { enabled: false },
    });

    pintar("#grafica-meses", {
        chart: { ...base, type: "area", height: 260, zoom: { enabled: false } },
        series: [{ name: "Registros", data: datos.meses.valores }],
        xaxis: { categories: datos.meses.etiquetas },
        yaxis: enteros(datos.meses.valores),
        colors: [CELESTE],
        dataLabels: { enabled: false },
        stroke: { curve: "smooth", width: 2 },
    });
}
